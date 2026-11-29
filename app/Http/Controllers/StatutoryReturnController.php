<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\StatutoryReturn;
use App\Services\Payroll\P10ReturnService;
use App\Services\Payroll\StatutoryReturnService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StatutoryReturnController extends Controller
{
    /**
     * Supported statutory return types.
     */
    protected array $returnTypes = [
        'paye',
        'nssf',
        'shif',
        'housing_levy',
        'nita',
        'pension',
        'helb',
    ];

    /**
     * Supported workflow statuses.
     */
    protected array $statuses = [
        'draft',
        'generated',
        'reviewed',
        'submitted',
        'paid',
        'filed',
        'rejected',
        'cancelled',
    ];

    public function __construct(
        protected StatutoryReturnService $statutoryReturnService,
        protected P10ReturnService $p10ReturnService
    ) {
    }

    /**
     * Get the authenticated user's company ID.
     */
    protected function companyId(): int
    {
        $companyId = auth()->user()?->company_id;

        if (! $companyId) {
            abort(403, 'Your account is not linked to a company.');
        }

        return (int) $companyId;
    }

    /**
     * Ensure a statutory return belongs to the current company.
     */
    protected function ensureCompanyOwnership(
        StatutoryReturn $statutoryReturn
    ): void {
        if ((int) $statutoryReturn->company_id !== $this->companyId()) {
            abort(404, 'Statutory return not found.');
        }
    }

    /**
     * Retrieve a payroll run belonging to the current company.
     */
    protected function companyPayrollRun(int $runId): PayrollRun
    {
        return PayrollRun::query()
            ->where('company_id', $this->companyId())
            ->with('payrollPeriod')
            ->findOrFail($runId);
    }

    /**
     * Display statutory returns.
     */
    public function index(Request $request): View
    {
        $companyId = $this->companyId();

        $query = StatutoryReturn::query()
            ->where('company_id', $companyId)
            ->with([
                'payrollPeriod',
                'payrollRun',
            ]);

        if ($request->filled('return_type')) {
            $query->where(
                'return_type',
                $request->string('return_type')->toString()
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->string('status')->toString()
            );
        }

        if ($request->filled('payroll_period_id')) {
            $query->where(
                'payroll_period_id',
                $request->integer('payroll_period_id')
            );
        }

        $statutoryReturns = $query
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $payrollPeriods = PayrollPeriod::query()
            ->where('company_id', $companyId)
            ->orderByDesc('start_date')
            ->get();

        return view('statutory-returns.index', [
            'statutoryReturns' => $statutoryReturns,
            'payrollPeriods' => $payrollPeriods,
            'returnTypes' => $this->returnTypes,
            'statuses' => $this->statuses,
        ]);
    }

    /**
     * Show statutory return generation form.
     */
    public function create(): View
    {
        $companyId = $this->companyId();

        $payrollPeriods = PayrollPeriod::query()
            ->where('company_id', $companyId)
            ->orderByDesc('start_date')
            ->get();

        $payrollRuns = PayrollRun::query()
            ->where('company_id', $companyId)
            ->with('payrollPeriod')
            ->latest()
            ->get();

        return view('statutory-returns.create', [
            'payrollPeriods' => $payrollPeriods,
            'payrollRuns' => $payrollRuns,
            'returnTypes' => $this->returnTypes,
        ]);
    }

    /**
     * Generate a statutory return from a payroll run.
     */
    public function store(Request $request): RedirectResponse
    {
        $companyId = $this->companyId();

        $validated = $request->validate([
            'payroll_run_id' => [
                'required',
                'integer',
                Rule::exists('payroll_runs', 'id')
                    ->where(fn ($query) => $query->where(
                        'company_id',
                        $companyId
                    )),
            ],

            'return_type' => [
                'required',
                'string',
                'in:' . implode(',', $this->returnTypes),
            ],

            'due_date' => [
                'nullable',
                'date',
            ],

            'return_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $payrollRun = $this->companyPayrollRun(
            (int) $validated['payroll_run_id']
        );

        $statutoryReturn = $this->statutoryReturnService->generateReturn(
            $payrollRun,
            $validated['return_type']
        );

        $this->ensureCompanyOwnership($statutoryReturn);

        $updates = [];

        if (! empty($validated['due_date'])) {
            $updates['due_date'] = $validated['due_date'];
        }

        if (! empty($validated['return_number'])) {
            $updates['return_number'] = $validated['return_number'];
        }

        if (array_key_exists('notes', $validated)) {
            $updates['notes'] = $validated['notes'];
        }

        if (! empty($updates)) {
            $statutoryReturn->update($updates);
        }

        return redirect()
            ->route('statutory-returns.show', $statutoryReturn)
            ->with(
                'success',
                'Statutory return generated successfully.'
            );
    }

    /**
     * Prepare the original P10 revision for a PAYE return.
     *
     * This uses the existing posted payroll snapshot.
     * It does not recalculate or repost payroll.
     */
    public function prepareP10(
        StatutoryReturn $statutoryReturn
    ): RedirectResponse {
        $this->ensureCompanyOwnership($statutoryReturn);

        if ($statutoryReturn->return_type !== 'paye') {
            return back()->with(
                'error',
                'P10 preparation is only available for PAYE returns.'
            );
        }

        if (! $statutoryReturn->payroll_run_id) {
            return back()->with(
                'error',
                'This PAYE return is not linked to a payroll run.'
            );
        }

        try {
            $payrollRun = $this->companyPayrollRun(
                (int) $statutoryReturn->payroll_run_id
            );

            if ($payrollRun->status !== 'posted') {
                return back()->with(
                    'error',
                    'P10 can only be prepared from posted payroll.'
                );
            }

            $revision = $this->p10ReturnService->generate(
                $payrollRun
            );

            if (
                (int) $revision->statutory_return_id
                !== (int) $statutoryReturn->id
            ) {
                throw new \RuntimeException(
                    'The generated P10 revision does not belong to this PAYE return.'
                );
            }

            return redirect()
                ->route(
                    'statutory-returns.p10-review',
                    $statutoryReturn
                )
                ->with(
                    'success',
                    'P10 has been prepared successfully. Review the employee details before exporting.'
                );

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'P10 preparation failed: ' . $e->getMessage()
            );
        }
    }

    /**
     * Display a statutory return.
     */
    public function show(StatutoryReturn $statutoryReturn): View
    {
        $this->ensureCompanyOwnership($statutoryReturn);

        $statutoryReturn->load([
            'payrollPeriod',
            'payrollRun',
        ]);

        return view('statutory-returns.show', [
            'statutoryReturn' => $statutoryReturn,
        ]);
    }

    /**
     * Edit statutory return details.
     */
    public function edit(
        StatutoryReturn $statutoryReturn
    ): View|RedirectResponse {
        $this->ensureCompanyOwnership($statutoryReturn);

        if ($this->isFinalized($statutoryReturn)) {
            return redirect()
                ->route('statutory-returns.show', $statutoryReturn)
                ->with(
                    'error',
                    'A finalized statutory return cannot be edited.'
                );
        }

        $statutoryReturn->load([
            'payrollPeriod',
            'payrollRun',
        ]);

        return view('statutory-returns.edit', [
            'statutoryReturn' => $statutoryReturn,
        ]);
    }

    /**
     * Update statutory return details.
     */
    public function update(
        Request $request,
        StatutoryReturn $statutoryReturn
    ): RedirectResponse {
        $this->ensureCompanyOwnership($statutoryReturn);

        if ($this->isFinalized($statutoryReturn)) {
            return back()->with(
                'error',
                'A finalized statutory return cannot be edited.'
            );
        }

        $validated = $request->validate([
            'due_date' => [
                'nullable',
                'date',
            ],

            'return_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'submission_reference' => [
                'nullable',
                'string',
                'max:150',
            ],

            'payment_reference' => [
                'nullable',
                'string',
                'max:150',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $statutoryReturn->update($validated);

        return redirect()
            ->route('statutory-returns.show', $statutoryReturn)
            ->with(
                'success',
                'Statutory return updated successfully.'
            );
    }

    /**
     * Mark a generated return as reviewed.
     */
    public function review(
        StatutoryReturn $statutoryReturn
    ): RedirectResponse {
        $this->ensureCompanyOwnership($statutoryReturn);

        try {
            $this->statutoryReturnService->review(
                $statutoryReturn
            );

            return redirect()
                ->route('statutory-returns.show', $statutoryReturn)
                ->with(
                    'success',
                    'Statutory return reviewed successfully.'
                );
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    /**
     * Submit a statutory return.
     */
    public function submit(
        Request $request,
        StatutoryReturn $statutoryReturn
    ): RedirectResponse {
        $this->ensureCompanyOwnership($statutoryReturn);

        $validated = $request->validate([
            'submission_reference' => [
                'required',
                'string',
                'max:150',
            ],
        ]);

        try {
            $this->statutoryReturnService->submit(
                $statutoryReturn,
                $validated['submission_reference']
            );

            return redirect()
                ->route('statutory-returns.show', $statutoryReturn)
                ->with(
                    'success',
                    'Statutory return submitted successfully.'
                );
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    /**
     * Record statutory payment.
     */
    public function recordPayment(
        Request $request,
        StatutoryReturn $statutoryReturn
    ): RedirectResponse {
        $this->ensureCompanyOwnership($statutoryReturn);

        $validated = $request->validate([
            'paid_amount' => [
                'required',
                'numeric',
                'min:0',
            ],

            'payment_reference' => [
                'required',
                'string',
                'max:150',
            ],

            'paid_at' => [
                'required',
                'date',
            ],
        ]);

        try {
            $this->statutoryReturnService->recordPayment(
                $statutoryReturn,
                (float) $validated['paid_amount'],
                $validated['payment_reference'],
                $validated['paid_at']
            );

            return redirect()
                ->route('statutory-returns.show', $statutoryReturn)
                ->with(
                    'success',
                    'Statutory return payment recorded successfully.'
                );
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    /**
     * Mark a paid return as filed.
     */
    public function file(
        StatutoryReturn $statutoryReturn
    ): RedirectResponse {
        $this->ensureCompanyOwnership($statutoryReturn);

        try {
            $this->statutoryReturnService->markAsFiled(
                $statutoryReturn
            );

            return redirect()
                ->route('statutory-returns.show', $statutoryReturn)
                ->with(
                    'success',
                    'Statutory return marked as filed.'
                );
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    /**
     * Reject a statutory return.
     *
     * The rejection reason is stored in the notes field.
     */
    public function reject(
        Request $request,
        StatutoryReturn $statutoryReturn
    ): RedirectResponse {
        $this->ensureCompanyOwnership($statutoryReturn);

        if ($this->isFinalized($statutoryReturn)) {
            return back()->with(
                'error',
                'A finalized statutory return cannot be rejected.'
            );
        }

        $validated = $request->validate([
            'reason' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        try {
            $notes = trim((string) $statutoryReturn->notes);

            $rejectionNote =
                'Rejection reason: ' . trim($validated['reason']);

            if ($notes !== '') {
                $notes .= PHP_EOL . PHP_EOL . $rejectionNote;
            } else {
                $notes = $rejectionNote;
            }

            $statutoryReturn->update([
                'status' => 'rejected',
                'notes' => $notes,
            ]);

            return redirect()
                ->route('statutory-returns.show', $statutoryReturn)
                ->with(
                    'success',
                    'Statutory return rejected and returned for correction.'
                );
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    /**
     * Reopen a rejected statutory return.
     */
    public function reopen(
        StatutoryReturn $statutoryReturn
    ): RedirectResponse {
        $this->ensureCompanyOwnership($statutoryReturn);

        if ($statutoryReturn->status !== 'rejected') {
            return back()->with(
                'error',
                'Only rejected statutory returns can be reopened.'
            );
        }

        try {
            $statutoryReturn->update([
                'status' => 'generated',
            ]);

            return redirect()
                ->route('statutory-returns.show', $statutoryReturn)
                ->with(
                    'success',
                    'Statutory return reopened for correction.'
                );
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    /**
     * Cancel a statutory return.
     */
    public function cancel(
        StatutoryReturn $statutoryReturn
    ): RedirectResponse {
        $this->ensureCompanyOwnership($statutoryReturn);

        try {
            $this->statutoryReturnService->cancel(
                $statutoryReturn
            );

            return redirect()
                ->route('statutory-returns.index')
                ->with(
                    'success',
                    'Statutory return cancelled successfully.'
                );
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    /**
     * Regenerate a statutory return using its associated payroll run.
     */
    public function regenerate(
        StatutoryReturn $statutoryReturn
    ): RedirectResponse {
        $this->ensureCompanyOwnership($statutoryReturn);

        try {
            if (! $statutoryReturn->payroll_run_id) {
                return back()->with(
                    'error',
                    'This statutory return is not linked to a payroll run.'
                );
            }

            $payrollRun = $this->companyPayrollRun(
                (int) $statutoryReturn->payroll_run_id
            );

            $newReturn = $this->statutoryReturnService->regenerate(
                $payrollRun,
                $statutoryReturn->return_type
            );

            $this->ensureCompanyOwnership($newReturn);

            return redirect()
                ->route('statutory-returns.show', $newReturn)
                ->with(
                    'success',
                    'Statutory return regenerated successfully.'
                );
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    /**
     * Render the statutory return as a print-friendly document.
     */
    public function print(
        StatutoryReturn $statutoryReturn
    ): View {
        $this->ensureCompanyOwnership($statutoryReturn);

        $statutoryReturn->load([
            'payrollPeriod',
            'payrollRun',
        ]);

        $company = Company::query()
            ->whereKey($this->companyId())
            ->find($statutoryReturn->company_id);

        return view('statutory-returns.print', [
            'statutoryReturn' => $statutoryReturn,
            'company' => $company,
        ]);
    }

    /**
     * Export a statutory return to CSV.
     */
    public function exportCsv(
        StatutoryReturn $statutoryReturn
    ): StreamedResponse {
        $this->ensureCompanyOwnership($statutoryReturn);

        $statutoryReturn->load([
            'payrollPeriod',
            'payrollRun',
        ]);

        $returnType = strtoupper(
            str_replace(
                '_',
                ' ',
                $statutoryReturn->return_type
            )
        );

        $filename = 'statutory-return-'
            . strtolower($statutoryReturn->return_type)
            . '-'
            . (
                $statutoryReturn->period_end?->format('Y-m-d')
                ?? 'return'
            )
            . '.csv';

        return response()->streamDownload(
            function () use (
                $statutoryReturn,
                $returnType
            ): void {
                $handle = fopen('php://output', 'w');

                if ($handle === false) {
                    return;
                }

                fputcsv($handle, [
                    'Kenya Payroll - Statutory Return',
                ]);

                fputcsv($handle, []);

                fputcsv($handle, [
                    'Return Type',
                    $returnType,
                ]);

                fputcsv($handle, [
                    'Return Number',
                    $statutoryReturn->return_number ?: '',
                ]);

                fputcsv($handle, [
                    'Authority',
                    $statutoryReturn->authority ?: '',
                ]);

                fputcsv($handle, [
                    'Period Start',
                    $statutoryReturn->period_start?->format('Y-m-d') ?? '',
                ]);

                fputcsv($handle, [
                    'Period End',
                    $statutoryReturn->period_end?->format('Y-m-d') ?? '',
                ]);

                fputcsv($handle, [
                    'Due Date',
                    $statutoryReturn->due_date?->format('Y-m-d') ?? '',
                ]);

                fputcsv($handle, [
                    'Status',
                    $statutoryReturn->status ?: '',
                ]);

                fputcsv($handle, []);

                fputcsv($handle, [
                    'Employee Amount',
                    number_format(
                        (float) $statutoryReturn->employee_amount,
                        2,
                        '.',
                        ''
                    ),
                ]);

                fputcsv($handle, [
                    'Employer Amount',
                    number_format(
                        (float) $statutoryReturn->employer_amount,
                        2,
                        '.',
                        ''
                    ),
                ]);

                fputcsv($handle, [
                    'Total Amount',
                    number_format(
                        (float) $statutoryReturn->total_amount,
                        2,
                        '.',
                        ''
                    ),
                ]);

                fputcsv($handle, [
                    'Paid Amount',
                    number_format(
                        (float) $statutoryReturn->paid_amount,
                        2,
                        '.',
                        ''
                    ),
                ]);

                $outstanding = max(
                    0,
                    (float) $statutoryReturn->total_amount
                    - (float) $statutoryReturn->paid_amount
                );

                fputcsv($handle, [
                    'Outstanding Amount',
                    number_format(
                        $outstanding,
                        2,
                        '.',
                        ''
                    ),
                ]);

                fputcsv($handle, []);

                fputcsv($handle, [
                    'Submission Reference',
                    $statutoryReturn->submission_reference ?: '',
                ]);

                fputcsv($handle, [
                    'Submitted At',
                    $statutoryReturn->submitted_at?->format(
                        'Y-m-d H:i:s'
                    ) ?? '',
                ]);

                fputcsv($handle, [
                    'Payment Reference',
                    $statutoryReturn->payment_reference ?: '',
                ]);

                fputcsv($handle, [
                    'Paid At',
                    $statutoryReturn->paid_at?->format(
                        'Y-m-d H:i:s'
                    ) ?? '',
                ]);

                fputcsv($handle, []);

                fputcsv($handle, [
                    'Notes',
                    $statutoryReturn->notes ?: '',
                ]);

                fclose($handle);
            },
            $filename,
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' =>
                    'attachment; filename="' . $filename . '"',
                'Cache-Control' => 'no-store, no-cache',
            ]
        );
    }

    /**
     * Delete a statutory return.
     */
    public function destroy(
        StatutoryReturn $statutoryReturn
    ): RedirectResponse {
        $this->ensureCompanyOwnership($statutoryReturn);

        if ($this->isFinalized($statutoryReturn)) {
            return back()->with(
                'error',
                'A finalized statutory return cannot be deleted.'
            );
        }

        $statutoryReturn->delete();

        return redirect()
            ->route('statutory-returns.index')
            ->with(
                'success',
                'Statutory return deleted successfully.'
            );
    }

    /**
     * Determine whether a return is finalized.
     */
    protected function isFinalized(
        StatutoryReturn $statutoryReturn
    ): bool {
        return in_array(
            $statutoryReturn->status,
            [
                'submitted',
                'paid',
                'filed',
                'cancelled',
            ],
            true
        );
    }
}
