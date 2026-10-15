<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePayrollAdjustmentRequest;
use App\Http\Requests\UpdatePayrollAdjustmentRequest;
use App\Models\PayrollAdjustment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayrollAdjustmentController extends Controller
{
    /**
     * Display a listing of payroll adjustments.
     */
    public function index(Request $request): View
    {
        $query = PayrollAdjustment::query();

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        $query->search(
            $request->input('search')
        );

        /*
        |--------------------------------------------------------------------------
        | Filters
        |--------------------------------------------------------------------------
        */

        if ($request->filled('adjustment_type')) {
            $query->where(
                'adjustment_type',
                $request->input('adjustment_type')
            );
        }

        if ($request->filled('calculation_type')) {
            $query->where(
                'calculation_type',
                $request->input('calculation_type')
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }

        if ($request->filled('taxable')) {
            $query->where(
                'taxable',
                $request->input('taxable') === '1'
            );
        }

        if ($request->filled('pensionable')) {
            $query->where(
                'pensionable',
                $request->input('pensionable') === '1'
            );
        }

        if ($request->filled('statutory')) {
            $query->where(
                'statutory',
                $request->input('statutory') === '1'
            );
        }

        if ($request->filled('recurring')) {
            $query->where(
                'recurring',
                $request->input('recurring') === '1'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Effective date filters
        |--------------------------------------------------------------------------
        */

        if ($request->filled('effective_from')) {
            $query->whereDate(
                'effective_from',
                '>=',
                $request->input('effective_from')
            );
        }

        if ($request->filled('effective_to')) {
            $query->whereDate(
                'effective_to',
                '<=',
                $request->input('effective_to')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Ordering
        |--------------------------------------------------------------------------
        */

        $query->ordered();

        /*
        |--------------------------------------------------------------------------
        | Statistics
        |--------------------------------------------------------------------------
        */

        $stats = [
            'total' => PayrollAdjustment::count(),

            'active' => PayrollAdjustment::active()->count(),

            'allowances' => PayrollAdjustment::allowances()->count(),

            'benefits' => PayrollAdjustment::benefits()->count(),

            'deductions' => PayrollAdjustment::deductions()->count(),

            'taxable' => PayrollAdjustment::taxable()->count(),

            'statutory' => PayrollAdjustment::statutory()->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | Results
        |--------------------------------------------------------------------------
        */

        $adjustments = $query
            ->paginate(15)
            ->withQueryString();

        return view(
            'payroll-adjustments.index',
            compact(
                'adjustments',
                'stats'
            )
        );
    }

    /**
     * Show the form for creating a new payroll adjustment.
     */
    public function create(): View
    {
        return view(
            'payroll-adjustments.create'
        );
    }

    /**
     * Store a newly created payroll adjustment.
     */
    public function store(
        StorePayrollAdjustmentRequest $request
    ): RedirectResponse {
        $adjustment = PayrollAdjustment::create(
            $request->validatedForStorage()
        );

        return redirect()
            ->route(
                'payroll-adjustments.index'
            )
            ->with(
                'success',
                "{$adjustment->type_label} \"{$adjustment->name}\" was created successfully."
            );
    }

    /**
     * Display the specified payroll adjustment.
     */
    public function show(
        PayrollAdjustment $payrollAdjustment
    ): View {
        return view(
            'payroll-adjustments.show',
            compact('payrollAdjustment')
        );
    }

    /**
     * Show the form for editing the specified payroll adjustment.
     */
    public function edit(
        PayrollAdjustment $payrollAdjustment
    ): View {
        return view(
            'payroll-adjustments.edit',
            compact('payrollAdjustment')
        );
    }

    /**
     * Update the specified payroll adjustment.
     */
    public function update(
        UpdatePayrollAdjustmentRequest $request,
        PayrollAdjustment $payrollAdjustment
    ): RedirectResponse {
        $payrollAdjustment->update(
            $request->validatedForStorage()
        );

        return redirect()
            ->route(
                'payroll-adjustments.show',
                $payrollAdjustment
            )
            ->with(
                'success',
                "{$payrollAdjustment->type_label} \"{$payrollAdjustment->name}\" was updated successfully."
            );
    }

    /**
     * Remove the specified payroll adjustment.
     *
     * Payroll adjustment master records are not permanently deleted
     * through normal administration. They are deactivated instead
     * so historical payroll configuration can be preserved.
     */
    public function destroy(
        PayrollAdjustment $payrollAdjustment
    ): RedirectResponse {
        /*
        |--------------------------------------------------------------------------
        | Protect statutory configurations
        |--------------------------------------------------------------------------
        */

        if ($payrollAdjustment->statutory) {
            return redirect()
                ->route(
                    'payroll-adjustments.index'
                )
                ->with(
                    'error',
                    'Statutory payroll adjustments should not be permanently deleted. Deactivate the adjustment instead.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Deactivate instead of deleting
        |--------------------------------------------------------------------------
        */

        $payrollAdjustment->deactivate();

        return redirect()
            ->route(
                'payroll-adjustments.index'
            )
            ->with(
                'success',
                "\"{$payrollAdjustment->name}\" was deactivated successfully."
            );
    }

    /**
     * Activate a payroll adjustment.
     */
    public function activate(
        PayrollAdjustment $payrollAdjustment
    ): RedirectResponse {
        if ($payrollAdjustment->isActive()) {
            return back()->with(
                'info',
                "\"{$payrollAdjustment->name}\" is already active."
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent activation of expired configurations
        |--------------------------------------------------------------------------
        */

        if (
            $payrollAdjustment->effective_to &&
            $payrollAdjustment->effective_to->lt(
                now()->startOfDay()
            )
        ) {
            return back()->with(
                'error',
                'This adjustment has an effective end date in the past. Update the effective period before activating it.'
            );
        }

        $payrollAdjustment->activate();

        return back()->with(
            'success',
            "\"{$payrollAdjustment->name}\" was activated successfully."
        );
    }

    /**
     * Deactivate a payroll adjustment.
     */
    public function deactivate(
        PayrollAdjustment $payrollAdjustment
    ): RedirectResponse {
        if ($payrollAdjustment->isInactive()) {
            return back()->with(
                'info',
                "\"{$payrollAdjustment->name}\" is already inactive."
            );
        }

        $payrollAdjustment->deactivate();

        return back()->with(
            'success',
            "\"{$payrollAdjustment->name}\" was deactivated successfully."
        );
    }
}
