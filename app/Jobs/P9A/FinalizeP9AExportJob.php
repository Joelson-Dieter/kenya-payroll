<?php

namespace App\Jobs\P9A;

use App\Models\Company;
use App\Models\Employee;
use App\Models\P9AExportRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;
use ZipArchive;
use setasign\Fpdi\Fpdi;

class FinalizeP9AExportJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 2;

    public int $timeout = 900;

    private const FIELDS = [
        'A', 'B', 'C', 'D', 'E1', 'E2', 'E3', 'E',
        'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O',
    ];

    public function __construct(public int $exportRequestId)
    {
        $this->onQueue('reports');
    }

    public function handle(): void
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

        try {
            $company = Company::query()->findOrFail($export->company_id);

            $baseDirectory = "p9a-exports/{$export->id}";
            $dataDirectory = "{$baseDirectory}/data";
            $pdfDirectory = "{$baseDirectory}/individual-pdfs";

            $disk->makeDirectory($baseDirectory);

            $snapshots = [];

            foreach ($disk->files($dataDirectory) as $path) {
                if (! preg_match('/employee-\d+\.json$/', $path)) {
                    continue;
                }

                $contents = $disk->get($path);
                $snapshot = json_decode($contents, true);

                if (is_array($snapshot)) {
                    $snapshots[] = $snapshot;
                }
            }

            usort(
                $snapshots,
                fn (array $a, array $b): int =>
                    (int) ($a['employee_id'] ?? 0)
                    <=> (int) ($b['employee_id'] ?? 0)
            );

            if ($snapshots === []) {
                throw new RuntimeException(
                    'No employee reports were generated. '
                    . 'Review the export processing errors before retrying.'
                );
            }

            $totals = array_fill_keys(self::FIELDS, 0.0);
            $employeesWithWarnings = 0;
            $employeesWithMissingMonths = 0;
            $employeesMarkedComplete = 0;

            foreach ($snapshots as $snapshot) {
                foreach (self::FIELDS as $field) {
                    $totals[$field] += (float) (
                        $snapshot['totals'][$field] ?? 0
                    );
                }

                if (! empty($snapshot['warnings'])) {
                    $employeesWithWarnings++;
                }

                if (! empty($snapshot['missing_months'])) {
                    $employeesWithMissingMonths++;
                }

                if (! empty($snapshot['complete'])) {
                    $employeesMarkedComplete++;
                }
            }

            foreach ($totals as $field => $amount) {
                $totals[$field] = round($amount, 2);
            }

            $year = (int) $export->year;
            $companyName = $company->trading_name ?: $company->name;

            $fileName = null;
            $filePath = null;

            switch ($export->export_type) {
                case P9AExportRequest::TYPE_P9A_ZIP:
                    [$filePath, $fileName] = $this->createZip(
                        $disk,
                        $baseDirectory,
                        $pdfDirectory,
                        $export,
                        $year
                    );
                    break;

                case P9AExportRequest::TYPE_P9A_COMBINED:
                    [$filePath, $fileName] = $this->createCombinedPdf(
                        $disk,
                        $baseDirectory,
                        $pdfDirectory,
                        $export,
                        $year
                    );
                    break;

                case P9AExportRequest::TYPE_EMPLOYER_CSV:
                    $fileName = "Employer-Annual-P9A-{$year}.csv";
                    $filePath = "{$baseDirectory}/{$fileName}";

                    $this->createCsv(
                        $disk,
                        $filePath,
                        $snapshots,
                        $totals,
                        $year
                    );
                    break;

                case P9AExportRequest::TYPE_EMPLOYER_PDF:
                    $fileName = "Employer-Annual-P9A-{$year}.pdf";
                    $filePath = "{$baseDirectory}/{$fileName}";

                    $this->createEmployerPdf(
                        $disk,
                        $filePath,
                        $companyName,
                        $year,
                        $snapshots,
                        $totals,
                        $employeesWithWarnings,
                        $employeesWithMissingMonths,
                        $employeesMarkedComplete,
                        (int) $export->failed_employees
                    );
                    break;

                default:
                    throw new RuntimeException(
                        'Unsupported P9A export type: '
                        . $export->export_type
                    );
            }

            if (! $filePath || ! $disk->exists($filePath)) {
                throw new RuntimeException(
                    'The export file could not be created.'
                );
            }

            $partial = (int) $export->failed_employees > 0;

            $export->forceFill([
                'status' => P9AExportRequest::STATUS_COMPLETED,
                'file_path' => $filePath,
                'file_name' => $fileName,
                'error_message' => $partial
                    ? 'Partial export: one or more employees failed. '
                        . 'Review the processing errors before relying '
                        . 'on this report.'
                    : null,
                'completed_at' => now(),
            ])->save();
        } catch (Throwable $exception) {
            report($exception);

            $export->refresh();

            $export->forceFill([
                'status' => P9AExportRequest::STATUS_FAILED,
                'error_message' => 'The export could not be finalized. '
                    . 'Check the Laravel application logs.',
                'completed_at' => now(),
            ])->save();

            throw $exception;
        }
    }

    private function createZip(
        $disk,
        string $baseDirectory,
        string $pdfDirectory,
        P9AExportRequest $export,
        int $year
    ): array {
        $pdfFiles = $disk->files($pdfDirectory);

        $pdfFiles = array_values(array_filter(
            $pdfFiles,
            fn (string $path): bool =>
                strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'pdf'
        ));

        sort($pdfFiles, SORT_NATURAL);

        if ($pdfFiles === []) {
            throw new RuntimeException(
                'No individual P9A PDFs were available for the ZIP.'
            );
        }

        $fileName = "P9A-Individual-Forms-{$year}.zip";
        $relativePath = "{$baseDirectory}/{$fileName}";
        $absolutePath = $disk->path($relativePath);

        $zip = new ZipArchive();

        $opened = $zip->open(
            $absolutePath,
            ZipArchive::CREATE | ZipArchive::OVERWRITE
        );

        if ($opened !== true) {
            throw new RuntimeException(
                'Could not open the ZIP archive for writing.'
            );
        }

        try {
            foreach ($pdfFiles as $path) {
                $zip->addFile(
                    $disk->path($path),
                    basename($path)
                );
            }

            $errorFiles = $disk->files("{$baseDirectory}/data");

            foreach ($errorFiles as $errorPath) {
                if (! str_ends_with($errorPath, '-ERROR.txt')) {
                    continue;
                }

                $zip->addFile(
                    $disk->path($errorPath),
                    'processing-errors/' . basename($errorPath)
                );
            }
        } finally {
            $zip->close();
        }

        return [$relativePath, $fileName];
    }

    private function createCombinedPdf(
        $disk,
        string $baseDirectory,
        string $pdfDirectory,
        P9AExportRequest $export,
        int $year
    ): array {
        $pdfFiles = $disk->files($pdfDirectory);

        $pdfFiles = array_values(array_filter(
            $pdfFiles,
            fn (string $path): bool =>
                strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'pdf'
        ));

        sort($pdfFiles, SORT_NATURAL);

        if ($pdfFiles === []) {
            throw new RuntimeException(
                'No individual P9A PDFs were available to merge.'
            );
        }

        $fileName = "P9A-Combined-{$year}.pdf";
        $relativePath = "{$baseDirectory}/{$fileName}";
        $absolutePath = $disk->path($relativePath);

        $merged = new Fpdi();
        $merged->SetAutoPageBreak(false);

        $mergedCount = 0;

        foreach ($pdfFiles as $path) {
            $sourcePath = $disk->path($path);

            try {
                $pageCount = $merged->setSourceFile($sourcePath);

                for ($page = 1; $page <= $pageCount; $page++) {
                    $templateId = $merged->importPage($page);
                    $size = $merged->getTemplateSize($templateId);

                    $merged->AddPage(
                        $size['orientation'],
                        [$size['width'], $size['height']]
                    );

                    $merged->useTemplate($templateId);
                }

                $mergedCount++;
            } catch (Throwable $exception) {
                report($exception);

                // Continue with other PDFs, but record that the merge
                // was incomplete and prevent a misleading success.
                throw new RuntimeException(
                    'Could not merge an individual P9A PDF. '
                    . 'The combined export has been stopped.',
                    previous: $exception
                );
            }
        }

        if ($mergedCount === 0) {
            throw new RuntimeException(
                'No P9A PDFs could be merged.'
            );
        }

        $merged->Output('F', $absolutePath);

        return [$relativePath, $fileName];
    }

    private function createCsv(
        $disk,
        string $filePath,
        array $snapshots,
        array $totals,
        int $year
    ): void {
        $absolutePath = $disk->path($filePath);
        $handle = fopen($absolutePath, 'wb');

        if ($handle === false) {
            throw new RuntimeException(
                'Could not create the employer annual CSV.'
            );
        }

        try {
            // UTF-8 BOM improves compatibility with Microsoft Excel.
            fwrite($handle, "\xEF\xBB\xBF");

            $headers = [
                'Tax year',
                'Employee ID',
                'Employee number',
                'Employee name',
                'KRA PIN',
                'Review status',
                'Months with posted payroll',
                'Missing months',
                'Warnings',
            ];

            foreach (self::FIELDS as $field) {
                $headers[] = "P9A Column {$field}";
            }

            fputcsv($handle, $headers);

            foreach ($snapshots as $snapshot) {
                $annualTotals = $snapshot['totals'] ?? [];

                $row = [
                    $year,
                    $snapshot['employee_id'] ?? '',
                    $this->safeCsvText(
                        $snapshot['employee_number'] ?? ''
                    ),
                    $this->safeCsvText(
                        $snapshot['employee_name'] ?? ''
                    ),
                    $this->safeCsvText(
                        $snapshot['kra_pin'] ?? ''
                    ),
                    'PROVISIONAL - REVIEW REQUIRED',
                    (int) (
                        $annualTotals['months_with_posted_payroll'] ?? 0
                    ),
                    $this->safeCsvText(implode(
                        ', ',
                        $snapshot['missing_months'] ?? []
                    )),
                    $this->safeCsvText(implode(
                        ' | ',
                        $snapshot['warnings'] ?? []
                    )),
                ];

                foreach (self::FIELDS as $field) {
                    $row[] = round(
                        (float) ($annualTotals[$field] ?? 0),
                        2
                    );
                }

                fputcsv($handle, $row);
            }

            $summary = [
                $year,
                '',
                '',
                'EMPLOYER TOTALS - MANAGEMENT SUMMARY',
                '',
                'PROVISIONAL - REVIEW REQUIRED',
                '',
                '',
                '',
            ];

            foreach (self::FIELDS as $field) {
                $summary[] = $totals[$field] ?? 0;
            }

            fputcsv($handle, []);
            fputcsv($handle, $summary);
        } finally {
            fclose($handle);
        }
    }

    private function createEmployerPdf(
        $disk,
        string $filePath,
        string $companyName,
        int $year,
        array $snapshots,
        array $totals,
        int $employeesWithWarnings,
        int $employeesWithMissingMonths,
        int $employeesMarkedComplete,
        int $failedEmployees
    ): void {
        $escape = static fn (mixed $value): string =>
            htmlspecialchars(
                (string) $value,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            );

        $money = static fn (mixed $value): string =>
            number_format((float) $value, 2);

        $rows = '';

        foreach (self::FIELDS as $field) {
            $rows .= '<tr>'
                . '<td>' . $escape($field) . '</td>'
                . '<td class="amount">'
                . $escape($money($totals[$field] ?? 0))
                . '</td></tr>';
        }

        $html = '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
            . '<style>'
            . '@page{size:A4 landscape;margin:14mm}'
            . 'body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#222}'
            . 'h1{color:#0d4154;font-size:20px;margin-bottom:4px}'
            . 'h2{color:#0d4154;font-size:14px;margin-top:18px}'
            . '.status{border:1px solid #b7791f;padding:9px;margin:14px 0}'
            . 'table{width:100%;border-collapse:collapse;margin-top:8px}'
            . 'th,td{border:1px solid #999;padding:6px;text-align:left}'
            . 'th{background:#0d4154;color:white}'
            . '.amount{text-align:right}'
            . '.footer{margin-top:18px;border-top:1px solid #aaa;padding-top:8px}'
            . '</style></head><body>'
            . '<h1>' . $escape($companyName) . '</h1>'
            . '<p>Employer Annual P9A Management Summary</p>'
            . '<p>Tax year: <strong>' . $year . '</strong></p>'
            . '<div class="status"><strong>'
            . 'PROVISIONAL - REVIEW REQUIRED'
            . '</strong><br>'
            . 'This report is not a verified tax filing or confirmation '
            . 'of compliance with current KRA requirements.</div>'
            . '<h2>Processing summary</h2>'
            . '<table><tbody>'
            . '<tr><th>Employees with generated snapshots</th><td>'
            . count($snapshots) . '</td></tr>'
            . '<tr><th>Employees with warnings</th><td>'
            . $employeesWithWarnings . '</td></tr>'
            . '<tr><th>Employees with missing months</th><td>'
            . $employeesWithMissingMonths . '</td></tr>'
            . '<tr><th>Employees marked complete by the service</th><td>'
            . $employeesMarkedComplete . '</td></tr>'
            . '<tr><th>Employees with processing failures</th><td>'
            . $failedEmployees . '</td></tr>'
            . '</tbody></table>'
            . '<h2>Aggregated P9A columns</h2>'
            . '<table><thead><tr><th>P9A column</th>'
            . '<th>Aggregated amount (KES)</th></tr></thead><tbody>'
            . $rows
            . '</tbody></table>'
            . '<div class="footer"><strong>Important:</strong> '
            . 'These figures are aggregated from employee report snapshots. '
            . 'They are management totals, not a substitute for validating '
            . 'individual P9A cards, tax rules, benefits, reliefs, deductions '
            . 'and payroll records. Review the accompanying employee-level '
            . 'CSV and resolve all warnings before using these figures for '
            . 'statutory reporting.<br><br>'
            . 'Generated: ' . $escape(now()->format('d M Y H:i'))
            . '</div></body></html>';

        $pdf = Pdf::loadHTML($html)->setPaper('a4', 'landscape');

        $disk->put($filePath, $pdf->output());

        unset($pdf);
    }

    private function safeCsvText(mixed $value): string
    {
        $value = (string) $value;

        // Prevent spreadsheet formula injection in untrusted text cells.
        if (
            $value !== ''
            && preg_match('/^[\s]*[=+\-@]/u', $value)
        ) {
            return "'" . $value;
        }

        return $value;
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
            'error_message' => 'The export finalization job failed. '
                . 'Check the Laravel application logs.',
            'completed_at' => now(),
        ])->save();

        if ($exception) {
            report($exception);
        }
    }
}
