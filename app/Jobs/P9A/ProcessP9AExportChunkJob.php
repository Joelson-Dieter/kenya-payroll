<?php

namespace App\Jobs\P9A;

use App\Models\Company;
use App\Models\Employee;
use App\Models\P9AExportRequest;
use App\Services\Reports\P9AReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProcessP9AExportChunkJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 2;

    public int $timeout = 300;

    public function __construct(
        public int $exportRequestId,
        public int $lastEmployeeId = 0,
    ) {
        $this->onQueue('reports');
    }

    public function handle(P9AReportService $reportService): void
    {
        $disk = Storage::disk('local');

        $export = P9AExportRequest::query()
            ->findOrFail($this->exportRequestId);

        if ($export->isFinished()) {
            return;
        }

        $export->forceFill([
            'status' => P9AExportRequest::STATUS_PROCESSING,
            'started_at' => $export->started_at ?? now(),
        ])->save();

        $company = Company::query()
            ->findOrFail($export->company_id);

        // Process a limited number of employees per job.
        $employees = Employee::query()
            ->where('company_id', $export->company_id)
            ->where('id', '>', $this->lastEmployeeId)
            ->orderBy('id')
            ->limit(50)
            ->get();

        if ($employees->isEmpty()) {
            FinalizeP9AExportJob::dispatch($export->id)
                ->onQueue('reports');

            return;
        }

        $directory = "p9a-exports/{$export->id}";

        $dataDirectory = "{$directory}/data";
        $pdfDirectory = "{$directory}/individual-pdfs";

        $disk->makeDirectory($dataDirectory);

        $needsIndividualPdfs = in_array(
            $export->export_type,
            [
                P9AExportRequest::TYPE_P9A_ZIP,
                P9AExportRequest::TYPE_P9A_COMBINED,
            ],
            true
        );

        if ($needsIndividualPdfs) {
            $disk->makeDirectory($pdfDirectory);
        }

        $lastProcessedId = $this->lastEmployeeId;

        foreach ($employees as $employee) {
            $lastProcessedId = $employee->id;

            try {
                // The report service scopes the employee to the company
                // and uses posted, payable payroll snapshots.
                $report = $reportService->generate(
                    (int) $employee->id,
                    (int) $export->year,
                    (int) $export->company_id
                );

                // Save a normalized snapshot for the final annual report.
                $snapshot = [
                    'employee_id' => $employee->id,
                    'employee_number' => $employee->employee_number,
                    'employee_name' => $employee->full_name,
                    'kra_pin' => $employee->kra_pin,
                    'year' => $export->year,
                    'totals' => $report['totals'] ?? [],
                    'months' => $report['months'] ?? [],
                    'missing_months' => $report['missing_months'] ?? [],
                    'warnings' => $report['warnings'] ?? [],
                    'complete' => $report['complete'] ?? false,
                    'run_ids' => $report['run_ids'] ?? [],
                ];

                $disk->put(
                    "{$dataDirectory}/employee-{$employee->id}.json",
                    json_encode(
                        $snapshot,
                        JSON_PRETTY_PRINT
                            | JSON_UNESCAPED_UNICODE
                            | JSON_THROW_ON_ERROR
                    )
                );

                if ($needsIndividualPdfs) {
                    $pdf = Pdf::loadView('reports.p9a.print', [
                        'company' => $company,
                        'report' => $report,
                        'year' => (int) $export->year,
                        'employeeId' => (int) $employee->id,
                    ])->setPaper('a4', 'landscape');

                    $pdfPath = "{$pdfDirectory}/P9A-{$export->year}-Employee-{$employee->id}.pdf";

                    $disk->put($pdfPath, $pdf->output());

                    unset($pdf);
                }

                $warningCount = count($report['warnings'] ?? []);

                $export->increment('warnings_count', $warningCount);
            } catch (Throwable $exception) {
                report($exception);

                $export->increment('failed_employees');

                // Keep a record of the employee-level failure for review.
                $disk->put(
                    "{$dataDirectory}/employee-{$employee->id}-ERROR.txt",
                    "Employee ID: {$employee->id}\n"
                    . "Year: {$export->year}\n"
                    . "The report could not be generated. Check the application logs."
                );
            } finally {
                $export->increment('processed_employees');
            }
        }

        // Dispatch the next chunk. Only one chunk runs after another.
        self::dispatch($export->id, $lastProcessedId)
            ->onQueue('reports');
    }

    public function failed(?Throwable $exception): void
    {
        $export = P9AExportRequest::query()
            ->find($this->exportRequestId);

        if (! $export || $export->isFinished()) {
            return;
        }

        $export->forceFill([
            'status' => P9AExportRequest::STATUS_FAILED,
            'error_message' => 'Export processing stopped unexpectedly. '
                . 'Check the Laravel logs before retrying.',
            'completed_at' => now(),
        ])->save();

        if ($exception) {
            report($exception);
        }
    }
}
