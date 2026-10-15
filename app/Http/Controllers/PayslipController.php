<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use App\Models\Payslip;
use App\Services\PayslipGenerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class PayslipController extends Controller
{
    /**
     * Display the payslip directory.
     */
    public function index(Request $request): View
    {
        $baseQuery = Payslip::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $baseQuery->where(function ($query) use ($search) {
                $query->where('payslip_number', 'like', "%{$search}%")
                    ->orWhere('employee_number', 'like', "%{$search}%")
                    ->orWhere('employee_name', 'like', "%{$search}%")
                    ->orWhere('payroll_period_name', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($employeeQuery) use ($search) {
                        $employeeQuery
                            ->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $baseQuery->where('status', $request->input('status'));
        }

        if ($request->filled('payroll_run_id')) {
            $baseQuery->where(
                'payroll_run_id',
                $request->input('payroll_run_id')
            );
        }

        if ($request->filled('employee_id')) {
            $baseQuery->where(
                'employee_id',
                $request->input('employee_id')
            );
        }

        if ($request->filled('from_date')) {
            $baseQuery->whereDate(
                'pay_date',
                '>=',
                $request->input('from_date')
            );
        }

        if ($request->filled('to_date')) {
            $baseQuery->whereDate(
                'pay_date',
                '<=',
                $request->input('to_date')
            );
        }

        $matchingCurrentFilters = (clone $baseQuery)->count();

        $payslips = (clone $baseQuery)
            ->with([
                'employee',
                'payrollRun',
                'payrollRun.payrollPeriod',
            ])
            ->orderByDesc('pay_date')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $payrollRuns = PayrollRun::query()
            ->with('payrollPeriod')
            ->where('status', PayrollRun::STATUS_POSTED)
            ->orderByDesc('id')
            ->get();

        $statuses = Payslip::statusOptions();

        $allPayslips = Payslip::query();

        $totalPayslips = (clone $allPayslips)->count();

        $issuedCount = (clone $allPayslips)
            ->where('status', Payslip::STATUS_ISSUED)
            ->count();

        $cancelledCount = (clone $allPayslips)
            ->where('status', Payslip::STATUS_CANCELLED)
            ->count();

        $draftCount = (clone $allPayslips)
            ->where('status', Payslip::STATUS_DRAFT)
            ->count();

        $generatedCount = (clone $allPayslips)
            ->where('status', Payslip::STATUS_GENERATED)
            ->count();

        $notYetIssuedCount = (clone $allPayslips)
            ->whereIn('status', [
                Payslip::STATUS_DRAFT,
                Payslip::STATUS_GENERATED,
            ])
            ->count();

        $issuedNetPay = (clone $allPayslips)
            ->where('status', Payslip::STATUS_ISSUED)
            ->sum('net_pay');

        $summary = [
            'total' => $totalPayslips,
            'total_payslips' => $totalPayslips,
            'matching_current_filters' => $matchingCurrentFilters,
            'matching' => $matchingCurrentFilters,
            'issued' => $issuedCount,
            'issued_count' => $issuedCount,
            'draft' => $draftCount,
            'draft_count' => $draftCount,
            'generated' => $generatedCount,
            'generated_count' => $generatedCount,
            'not_yet_issued' => $notYetIssuedCount,
            'not_issued' => $notYetIssuedCount,
            'cancelled' => $cancelledCount,
            'cancelled_count' => $cancelledCount,
            'total_net_pay' => $issuedNetPay,
            'issued_net_pay' => $issuedNetPay,
        ];

        return view('payslips.index', compact(
            'payslips',
            'employees',
            'payrollRuns',
            'statuses',
            'summary'
        ));
    }

    /**
     * Display an individual payslip.
     */
    public function show(Payslip $payslip): View
    {
        $payslip->load([
            'employee',
            'payrollRun',
            'payrollRun.payrollPeriod',
            'payrollRunItem',
            'issuedBy',
            'cancelledBy',
        ]);

        return view('payslips.show', compact('payslip'));
    }

    /**
     * Generate a payslip from a payroll run item.
     */
    public function generate(
        PayrollRunItem $payrollRunItem,
        PayslipGenerationService $service
    ): RedirectResponse {
        try {
            $payslip = $service->generate(
                $payrollRunItem,
                auth()->id()
            );

            return redirect()
                ->route('payslips.show', $payslip)
                ->with('success', 'Payslip generated successfully.');
        } catch (RuntimeException $exception) {
            return back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }
    }

    /**
     * Generate payslips for a payroll run.
     */
    public function generateForPayrollRun(
        PayrollRun $payrollRun,
        PayslipGenerationService $service
    ): RedirectResponse {
        try {
            $payslips = $service->generateForPayrollRun(
                $payrollRun,
                auth()->id()
            );

            return redirect()
                ->route('payslips.index', [
                    'payroll_run_id' => $payrollRun->id,
                ])
                ->with(
                    'success',
                    count($payslips) . ' payslip(s) generated successfully.'
                );
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    /**
     * Generate a payslip for a specific employee in a payroll run.
     */
    public function generateForEmployee(
        PayrollRun $payrollRun,
        Employee $employee,
        PayslipGenerationService $service
    ): RedirectResponse {
        try {
            $payslip = $service->generateForEmployee(
                $payrollRun,
                $employee,
                auth()->id()
            );

            return redirect()
                ->route('payslips.show', $payslip)
                ->with(
                    'success',
                    'Employee payslip generated successfully.'
                );
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    /**
     * Issue all eligible payslips for a posted payroll run.
     *
     * Issuing payslips does not record or confirm salary payments.
     */
    public function issueForPayrollRun(
        PayrollRun $payrollRun
    ): RedirectResponse {
        if ($payrollRun->status !== PayrollRun::STATUS_POSTED) {
            return redirect()
                ->route('payslips.payroll-run', $payrollRun)
                ->with(
                    'error',
                    'Payslips can only be issued after the payroll run has been posted.'
                );
        }

        $issuedCount = DB::transaction(function () use ($payrollRun) {
            $payslips = Payslip::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->whereIn('status', [
                    Payslip::STATUS_DRAFT,
                    Payslip::STATUS_GENERATED,
                ])
                ->lockForUpdate()
                ->get();

            if ($payslips->isEmpty()) {
                return 0;
            }

            $issuedAt = now();
            $issuedBy = auth()->id();
            $count = 0;

            foreach ($payslips as $payslip) {
                // Recheck eligibility before changing the record.
                if (!$payslip->canBeIssued()) {
                    continue;
                }

                $payslip->status = Payslip::STATUS_ISSUED;
                $payslip->issued_at = $issuedAt;
                $payslip->issued_by = $issuedBy;
                $payslip->save();

                $count++;
            }

            return $count;
        });

        if ($issuedCount === 0) {
            return redirect()
                ->route('payslips.payroll-run', $payrollRun)
                ->with(
                    'info',
                    'There are no draft or generated payslips available to issue for this payroll run.'
                );
        }

        return redirect()
            ->route('payslips.payroll-run', $payrollRun)
            ->with(
                'success',
                "{$issuedCount} payslip(s) issued successfully. Issuance does not confirm salary payment."
            );
    }

    /**
     * Display a printable payslip.
     */
    public function print(Payslip $payslip): View
    {
        $payslip->load([
            'employee',
            'payrollRun',
            'payrollRun.payrollPeriod',
            'payrollRunItem',
            'issuedBy',
        ]);

        return view('payslips.print', compact('payslip'));
    }

    /**
     * Cancel a payslip.
     */
    public function cancel(
        Request $request,
        Payslip $payslip
    ): RedirectResponse {
        $validated = $request->validate([
            'cancellation_reason' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        if (!$payslip->canBeCancelled()) {
            return back()->with(
                'error',
                'This payslip cannot be cancelled in its current status.'
            );
        }

        $payslip->cancel(
            auth()->id(),
            $validated['cancellation_reason']
        );

        return redirect()
            ->route('payslips.show', $payslip)
            ->with('success', 'Payslip cancelled successfully.');
    }

    /**
     * Display payslips belonging to an employee.
     */
    public function employee(
        Employee $employee,
        Request $request
    ): View {
        $query = Payslip::query()
            ->where('employee_id', $employee->id)
            ->with([
                'payrollRun',
                'payrollRun.payrollPeriod',
            ]);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('from_date')) {
            $query->whereDate(
                'pay_date',
                '>=',
                $request->input('from_date')
            );
        }

        if ($request->filled('to_date')) {
            $query->whereDate(
                'pay_date',
                '<=',
                $request->input('to_date')
            );
        }

        $payslips = $query
            ->orderByDesc('pay_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('payslips.employee', compact(
            'employee',
            'payslips'
        ));
    }

    /**
     * Display payslips belonging to a payroll run.
     */
    public function payrollRun(PayrollRun $payrollRun): View
    {
        $payrollRun->load('payrollPeriod');

        $query = Payslip::query()
            ->where('payroll_run_id', $payrollRun->id);

        $payslips = (clone $query)
            ->with('employee')
            ->orderBy('employee_name')
            ->paginate(25);

        $summary = [
            'total' => (clone $query)->count(),

            'issued' => (clone $query)
                ->where('status', Payslip::STATUS_ISSUED)
                ->count(),

            'draft' => (clone $query)
                ->where('status', Payslip::STATUS_DRAFT)
                ->count(),

            'generated' => (clone $query)
                ->where('status', Payslip::STATUS_GENERATED)
                ->count(),

            'not_yet_issued' => (clone $query)
                ->whereIn('status', [
                    Payslip::STATUS_DRAFT,
                    Payslip::STATUS_GENERATED,
                ])
                ->count(),

            'cancelled' => (clone $query)
                ->where('status', Payslip::STATUS_CANCELLED)
                ->count(),

            // Only issued payslips are included in this figure.
            'net_pay' => (clone $query)
                ->where('status', Payslip::STATUS_ISSUED)
                ->sum('net_pay'),
        ];

        $isPosted = $payrollRun->status === PayrollRun::STATUS_POSTED;

        $notYetIssuedCount = $summary['not_yet_issued'];

        return view('payslips.payroll-run', compact(
            'payrollRun',
            'payslips',
            'summary',
            'isPosted',
            'notYetIssuedCount'
        ));
    }
}