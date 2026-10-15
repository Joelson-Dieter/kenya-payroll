<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePensionSchemeRequest;
use App\Http\Requests\UpdatePensionSchemeRequest;
use App\Models\PensionScheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PensionSchemeController extends Controller
{
    /**
     * Display a listing of pension schemes.
     */
    public function index(): View
    {
        $pensionSchemes = PensionScheme::query()
            ->withCount([
                'employeeEnrollments',
                'contributions',
            ])
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(15);

        return view('pension-schemes.index', compact('pensionSchemes'));
    }

    /**
     * Show the form for creating a new pension scheme.
     */
    public function create(): View
    {
        return view('pension-schemes.create');
    }

    /**
     * Store a newly created pension scheme.
     */
    public function store(StorePensionSchemeRequest $request): RedirectResponse
    {
        $data = $request->validated();

        /*
         * Clear irrelevant contribution fields based on
         * the selected contribution type.
         */
        if ($data['employee_contribution_type'] === 'percentage') {
            $data['employee_fixed_amount'] = 0;
        } else {
            $data['employee_contribution_rate'] = 0;
        }

        if ($data['employer_contribution_type'] === 'percentage') {
            $data['employer_fixed_amount'] = 0;
        } else {
            $data['employer_contribution_rate'] = 0;
        }

        PensionScheme::create($data);

        return redirect()
            ->route('pension-schemes.index')
            ->with('success', 'Pension scheme created successfully.');
    }

    /**
     * Display the specified pension scheme.
     */
    public function show(PensionScheme $pensionScheme): View
    {
        $pensionScheme->load([
            'employeeEnrollments.employee',
            'contributions.employee',
            'contributions.payrollPeriod',
        ]);

        $statistics = [
            'employees' => $pensionScheme->employeeEnrollments()
                ->where('is_active', true)
                ->count(),

            'contributions' => $pensionScheme->contributions()->count(),

            'employee_total' => (float) $pensionScheme->contributions()
                ->sum('employee_contribution'),

            'employer_total' => (float) $pensionScheme->contributions()
                ->sum('employer_contribution'),

            'overall_total' => (float) $pensionScheme->contributions()
                ->sum('total_contribution'),
        ];

        return view(
            'pension-schemes.show',
            compact('pensionScheme', 'statistics')
        );
    }

    /**
     * Show the form for editing the specified pension scheme.
     */
    public function edit(PensionScheme $pensionScheme): View
    {
        return view('pension-schemes.edit', compact('pensionScheme'));
    }

    /**
     * Update the specified pension scheme.
     */
    public function update(
        UpdatePensionSchemeRequest $request,
        PensionScheme $pensionScheme
    ): RedirectResponse {
        $data = $request->validated();

        /*
         * Clear irrelevant contribution fields based on
         * the selected contribution type.
         */
        if ($data['employee_contribution_type'] === 'percentage') {
            $data['employee_fixed_amount'] = 0;
        } else {
            $data['employee_contribution_rate'] = 0;
        }

        if ($data['employer_contribution_type'] === 'percentage') {
            $data['employer_fixed_amount'] = 0;
        } else {
            $data['employer_contribution_rate'] = 0;
        }

        $pensionScheme->update($data);

        return redirect()
            ->route('pension-schemes.index')
            ->with('success', 'Pension scheme updated successfully.');
    }

    /**
     * Remove the specified pension scheme.
     */
    public function destroy(PensionScheme $pensionScheme): RedirectResponse
    {
        /*
         * Do not delete a scheme that has historical payroll
         * contributions or employee enrollments.
         *
         * Deactivation should be used instead.
         */
        if (
            $pensionScheme->employeeEnrollments()->exists()
            || $pensionScheme->contributions()->exists()
        ) {
            return redirect()
                ->route('pension-schemes.index')
                ->with(
                    'error',
                    'This pension scheme cannot be deleted because it has employee enrollments or contribution history. Deactivate it instead.'
                );
        }

        $pensionScheme->delete();

        return redirect()
            ->route('pension-schemes.index')
            ->with('success', 'Pension scheme deleted successfully.');
    }

    /**
     * Activate the pension scheme.
     */
    public function activate(PensionScheme $pensionScheme): RedirectResponse
    {
        $pensionScheme->update([
            'is_active' => true,
            'effective_to' => null,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Pension scheme activated successfully.');
    }

    /**
     * Deactivate the pension scheme.
     */
    public function deactivate(PensionScheme $pensionScheme): RedirectResponse
    {
        $pensionScheme->update([
            'is_active' => false,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Pension scheme deactivated successfully.');
    }
}