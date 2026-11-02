<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Jobs\P9A\ProcessP9AExportChunkJob;
use App\Models\Company;
use App\Models\Employee;
use App\Models\P9AExportRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class P9AExportController extends Controller
{
    /**
     * Create a background export for the authenticated user.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        abort_unless($user, 401);

        $isSuperAdmin = $user->isSuperAdmin();

        $validated = $request->validate([
            'company_id' => [
                'nullable',
                'integer',
                Rule::exists('companies', 'id'),
            ],
            'year' => [
                'required',
                'integer',
                'min:2000',
                'max:' . (now()->year + 1),
            ],
            'export_type' => [
                'required',
                Rule::in([
                    P9AExportRequest::TYPE_P9A_ZIP,
                    P9AExportRequest::TYPE_P9A_COMBINED,
                    P9AExportRequest::TYPE_EMPLOYER_CSV,
                    P9AExportRequest::TYPE_EMPLOYER_PDF,
                ]),
            ],
        ]);

        // Ordinary users cannot override their assigned company.
        $companyId = $isSuperAdmin
            ? (int) ($validated['company_id'] ?? $user->company_id)
            : (int) $user->company_id;

        abort_if(
            $companyId < 1,
            403,
            'Your account is not assigned to a company.'
        );

        $company = Company::query()->findOrFail($companyId);

        if (! $isSuperAdmin) {
            abort_unless(
                (int) $company->id === (int) $user->company_id,
                403
            );
        }

        // Include former employees too: they may have earned taxable
        // income during the selected year.
        $employeeQuery = Employee::query()
            ->where('company_id', $company->id);

        $employeeCount = (clone $employeeQuery)->count();

        if ($employeeCount === 0) {
            throw ValidationException::withMessages([
                'export_type' => 'This company has no employee records to export.',
            ]);
        }

        $export = P9AExportRequest::query()->create([
            'user_id' => $user->id,
            'company_id' => $company->id,
            'year' => (int) $validated['year'],
            'export_type' => $validated['export_type'],
            'status' => P9AExportRequest::STATUS_QUEUED,
            'total_employees' => $employeeCount,
            'processed_employees' => 0,
            'failed_employees' => 0,
            'warnings_count' => 0,
        ]);

        try {
            ProcessP9AExportChunkJob::dispatch($export->id)
                ->onQueue('reports');
        } catch (\Throwable $exception) {
            report($exception);

            $export->forceFill([
                'status' => P9AExportRequest::STATUS_FAILED,
                'error_message' => 'The export could not be added to the queue.',
                'completed_at' => now(),
            ])->save();

            return redirect()
                ->route('reports.p9a.exports.index')
                ->withErrors([
                    'export' => 'The export could not be queued. Check the application logs.',
                ]);
        }

        return redirect()
            ->route('reports.p9a.exports.index')
            ->with(
                'success',
                "Export request #{$export->id} has been queued for {$employeeCount} employees."
            );
    }

    /**
     * List only export requests created by the authenticated user.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless($user, 401);

        $exports = P9AExportRequest::query()
            ->where('user_id', $user->id)
            ->with('company:id,name,trading_name')
            ->orderByDesc('created_at')
            ->paginate(25);

        return view('reports.p9a.exports', [
            'exports' => $exports,
        ]);
    }

    /**
     * Display one export request owned by the authenticated user.
     */
    public function show(Request $request, int $export)
    {
        $record = $this->ownedExport($request, $export);

        return view('reports.p9a.export-show', [
            'export' => $record,
        ]);
    }

    /**
     * Download the completed private export.
     */
    public function download(Request $request, int $export)
    {
        $record = $this->ownedExport($request, $export);

        abort_unless(
            $record->canDownload(),
            409,
            'This export is not ready for download.'
        );

        // Prevent arbitrary storage paths from being downloaded.
        $expectedPrefix = "p9a-exports/{$record->id}/";

        abort_unless(
            str_starts_with((string) $record->file_path, $expectedPrefix),
            404
        );

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($record->file_path),
            404,
            'The export file is no longer available.'
        );

        return response()->download(
            $disk->path($record->file_path),
            $record->file_name
        );
    }

    private function ownedExport(
        Request $request,
        int $exportId
    ): P9AExportRequest {
        $user = $request->user();

        abort_unless($user, 401);

        // Even superadmins may access only requests they created
        // through this controller.
        $export = P9AExportRequest::query()
            ->where('user_id', $user->id)
            ->whereKey($exportId)
            ->firstOrFail();

        if (! $user->isSuperAdmin()) {
            abort_unless(
                (int) $export->company_id === (int) $user->company_id,
                404
            );
        }

        return $export;
    }
}
