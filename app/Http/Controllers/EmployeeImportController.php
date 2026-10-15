<?php

namespace App\Http\Controllers;

use App\Exports\EmployeeImportTemplateExport;
use App\Imports\EmployeeBulkImport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class EmployeeImportController extends Controller
{
    /**
     * Download the employee bulk-import workbook.
     */
    public function downloadTemplate(): BinaryFileResponse
    {
        return Excel::download(
            new EmployeeImportTemplateExport(),
            'dieterai-payroll-employee-import-template.xlsx'
        );
    }

    /**
     * Display the employee import page.
     */
    public function importForm(): View
    {
        return view('employees.import');
    }

    /**
     * Validate and process an uploaded employee workbook.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'employee_file' => [
                'required',
                'file',
                'max:10240',
                'mimes:xlsx,xls,csv',
            ],
        ], [
            'employee_file.required' => 'Please select an employee import file.',
            'employee_file.file' => 'The uploaded item must be a valid file.',
            'employee_file.max' => 'The import file must not exceed 10 MB.',
            'employee_file.mimes' => 'Upload an Excel (.xlsx or .xls) or CSV (.csv) file.',
        ]);

        $import = new EmployeeBulkImport();

        try {
            Excel::import(
                $import,
                $request->file('employee_file')
            );

            $results = $import->results();

            if ($results['imported'] === 0 && $results['failed'] === 0) {
                return back()->with(
                    'error',
                    'No employee records were found. Complete the template and try again.'
                );
            }

            return redirect()
                ->route('employees.import.form')
                ->with('import_results', $results)
                ->with(
                    $results['failed'] > 0 ? 'warning' : 'success',
                    sprintf(
                        'Employee import finished: %d imported, %d failed.',
                        $results['imported'],
                        $results['failed']
                    )
                );
        } catch (Throwable $exception) {
            Log::error('Employee bulk import failed.', [
                'user_id' => $request->user()?->id,
                'exception' => $exception->getMessage(),
            ]);

            return back()->withInput()->with(
                'error',
                'The file could not be processed. Confirm that it uses the Dieterai Payroll template and try again.'
            );
        }
    }
}
