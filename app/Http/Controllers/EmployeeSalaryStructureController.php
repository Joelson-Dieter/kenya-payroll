<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeSalaryStructure;
use App\Models\SalaryStructure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmployeeSalaryStructureController extends Controller
{
    /**
     * Display a listing of employee salary structure assignments.
     */
    public function index(Request $request): View
    {
        $query = EmployeeSalaryStructure::query()
            ->with([
                'employee',
                'salaryStructure',
            ]);

        /*
         * Search employee, employee number or salary structure.
         */
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->whereHas('employee', function ($employeeQuery) use ($search) {
                    $employeeQuery
                        ->where('first_name', 'like', '%' . $search . '%')
                        ->orWhere('middle_name', 'like', '%' . $search . '%')
                        ->orWhere('last_name', 'like', '%' . $search . '%')
                        ->orWhere('employee_number', 'like', '%' . $search . '%')
                        ->orWhere('national_id', 'like', '%' . $search . '%');
                })
                ->orWhereHas('salaryStructure', function ($structureQuery) use ($search) {
                    $structureQuery
                        ->where('name', 'like', '%' . $search . '%')
                        ->orWhere('code', 'like', '%' . $search . '%');
                });
            });
        }

        /*
         * Assignment status filter.
         */
        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }

        /*
         * Salary structure filter.
         */
        if ($request->filled('salary_structure_id')) {
            $query->where(
                'salary_structure_id',
                $request->input('salary_structure_id')
            );
        }

        /*
         * Employee filter.
         */
        if ($request->filled('employee_id')) {
            $query->where(
                'employee_id',
                $request->input('employee_id')
            );
        }

        /*
         * Effective date filters.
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
                'effective_from',
                '<=',
                $request->input('effective_to')
            );
        }

        /*
         * Current / upcoming / expired filter.
         */
        if ($request->filled('period')) {
            match ($request->input('period')) {
                'current' => $query->current(),

                'upcoming' => $query->upcoming(),

                'expired' => $query->expired(),

                default => null,
            };
        }

        /*
         * Ordering.
         */
        $query
            ->orderByDesc('effective_from')
            ->orderByDesc('id');

        /*
         * Pagination.
         */
        $assignments = $query
            ->paginate(20)
            ->withQueryString();

        /*
         * Filter data.
         */
        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $salaryStructures = SalaryStructure::query()
            ->orderBy('name')
            ->get();

        /*
         * Dashboard statistics.
         */
        $stats = [
            'total' => EmployeeSalaryStructure::count(),

            'active' => EmployeeSalaryStructure::where(
                'status',
                'active'
            )->count(),

            'current' => EmployeeSalaryStructure::current()->count(),

            'upcoming' => EmployeeSalaryStructure::upcoming()->count(),

            'expired' => EmployeeSalaryStructure::expired()->count(),

            'inactive' => EmployeeSalaryStructure::where(
                'status',
                'inactive'
            )->count(),
        ];

        return view(
            'employee-salary-structures.index',
            compact(
                'assignments',
                'employees',
                'salaryStructures',
                'stats'
            )
        );
    }

    /**
     * Show the form for creating a new employee salary assignment.
     */
    public function create(Request $request): View
    {
        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $salaryStructures = SalaryStructure::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        /*
         * Allow an employee to be pre-selected from a query string.
         *
         * Example:
         * /employee-salary-structures/create?employee_id=5
         */
        $selectedEmployeeId = $request->integer('employee_id');

        /*
         * Load the employee's current assignment when an employee
         * has already been selected.
         */
        $currentAssignment = null;

        if ($selectedEmployeeId) {
            $currentAssignment = EmployeeSalaryStructure::query()
                ->with('salaryStructure')
                ->where('employee_id', $selectedEmployeeId)
                ->current()
                ->first();
        }

        return view(
            'employee-salary-structures.create',
            compact(
                'employees',
                'salaryStructures',
                'selectedEmployeeId',
                'currentAssignment'
            )
        );
    }

    /**
     * Store a newly created employee salary assignment.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAssignment($request);

        $employee = Employee::findOrFail(
            $validated['employee_id']
        );

        $salaryStructure = SalaryStructure::findOrFail(
            $validated['salary_structure_id']
        );

        /*
         * The salary structure must be active before it can be
         * assigned to an employee.
         */
        if ($salaryStructure->status !== 'active') {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Only active salary structures can be assigned to employees.'
                );
        }

        $effectiveFrom = Carbon::parse(
            $validated['effective_from']
        );

        $effectiveTo = !empty($validated['effective_to'])
            ? Carbon::parse($validated['effective_to'])
            : null;

        /*
         * Prevent an invalid date range.
         */
        if (
            $effectiveTo !== null
            && $effectiveTo->lt($effectiveFrom)
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'The effective-to date cannot be earlier than the effective-from date.'
                );
        }

        /*
         * Check for overlapping active assignments.
         */
        $overlappingAssignment = $this->findOverlappingAssignment(
            employeeId: $employee->id,
            startDate: $effectiveFrom,
            endDate: $effectiveTo
        );

        if ($overlappingAssignment) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'The employee already has an active salary structure assignment covering part or all of this period.'
                );
        }

        /*
         * If this is a new assignment that starts after the
         * employee's current open-ended assignment, close the
         * previous assignment one day before the new one begins.
         *
         * Example:
         * Current assignment: 01 Jan 2026 - open ended
         * New assignment:     01 Oct 2026
         *
         * Previous becomes:   01 Jan 2026 - 30 Sep 2026
         */
        DB::transaction(function () use (
            $validated,
            $employee,
            $effectiveFrom,
            $effectiveTo
        ) {
            $previousAssignment = EmployeeSalaryStructure::query()
                ->where('employee_id', $employee->id)
                ->where('status', 'active')
                ->whereDate(
                    'effective_from',
                    '<',
                    $effectiveFrom->toDateString()
                )
                ->where(function ($query) use ($effectiveFrom) {
                    $query
                        ->whereNull('effective_to')
                        ->orWhereDate(
                            'effective_to',
                            '>=',
                            $effectiveFrom
                                ->copy()
                                ->subDay()
                                ->toDateString()
                        );
                })
                ->orderByDesc('effective_from')
                ->first();

            if ($previousAssignment) {
                /*
                 * Only close an open-ended or overlapping previous
                 * assignment. A properly closed historical record
                 * remains unchanged.
                 */
                if (
                    $previousAssignment->effective_to === null
                    || $previousAssignment->effective_to->gte(
                        $effectiveFrom->copy()->subDay()
                    )
                ) {
                    $previousAssignment->update([
                        'effective_to' => $effectiveFrom
                            ->copy()
                            ->subDay()
                            ->toDateString(),
                    ]);
                }
            }

            EmployeeSalaryStructure::create([
                'employee_id' => $validated['employee_id'],

                'salary_structure_id' =>
                    $validated['salary_structure_id'],

                'effective_from' =>
                    $effectiveFrom->toDateString(),

                'effective_to' =>
                    $effectiveTo?->toDateString(),

                'basic_salary' =>
                    $validated['basic_salary'] ?? null,

                'notes' =>
                    $validated['notes'] ?? null,

                'status' =>
                    $validated['status'] ?? 'active',
            ]);
        });

        return redirect()
            ->route('employee-salary-structures.index')
            ->with(
                'success',
                'Employee salary structure assigned successfully.'
            );
    }

    /**
     * Display the specified employee salary assignment.
     */
    public function show(
        EmployeeSalaryStructure $employeeSalaryStructure
    ): View {
        $employeeSalaryStructure->load([
            'employee',
            'salaryStructure.structureComponents.salaryComponent',
        ]);

        /*
         * Retrieve the employee's complete salary assignment history.
         */
        $history = EmployeeSalaryStructure::query()
            ->with('salaryStructure')
            ->where(
                'employee_id',
                $employeeSalaryStructure->employee_id
            )
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->get();

        /*
         * Enabled components for this assignment.
         */
        $components = $employeeSalaryStructure
            ->enabledComponents();

        return view(
            'employee-salary-structures.show',
            compact(
                'employeeSalaryStructure',
                'history',
                'components'
            )
        );
    }

    /**
     * Show the form for editing the specified assignment.
     */
    public function edit(
        EmployeeSalaryStructure $employeeSalaryStructure
    ): View {
        $employeeSalaryStructure->load([
            'employee',
            'salaryStructure',
        ]);

        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $salaryStructures = SalaryStructure::query()
            ->where(function ($query) use ($employeeSalaryStructure) {
                $query
                    ->where('status', 'active')
                    ->orWhere(
                        'id',
                        $employeeSalaryStructure->salary_structure_id
                    );
            })
            ->orderBy('name')
            ->get();

        /*
         * Find the assignment immediately before this one.
         */
        $previousAssignment = EmployeeSalaryStructure::query()
            ->with('salaryStructure')
            ->where(
                'employee_id',
                $employeeSalaryStructure->employee_id
            )
            ->where(
                'id',
                '!=',
                $employeeSalaryStructure->id
            )
            ->whereDate(
                'effective_from',
                '<',
                $employeeSalaryStructure->effective_from
            )
            ->orderByDesc('effective_from')
            ->first();

        return view(
            'employee-salary-structures.edit',
            compact(
                'employeeSalaryStructure',
                'employees',
                'salaryStructures',
                'previousAssignment'
            )
        );
    }

    /**
     * Update the specified employee salary assignment.
     */
    public function update(
        Request $request,
        EmployeeSalaryStructure $employeeSalaryStructure
    ): RedirectResponse {
        $validated = $this->validateAssignment(
            $request,
            $employeeSalaryStructure
        );

        $salaryStructure = SalaryStructure::findOrFail(
            $validated['salary_structure_id']
        );

        if (
            $salaryStructure->status !== 'active'
            && (int) $validated['salary_structure_id']
            !== (int) $employeeSalaryStructure->salary_structure_id
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Only active salary structures can be assigned to employees.'
                );
        }

        $effectiveFrom = Carbon::parse(
            $validated['effective_from']
        );

        $effectiveTo = !empty($validated['effective_to'])
            ? Carbon::parse($validated['effective_to'])
            : null;

        if (
            $effectiveTo !== null
            && $effectiveTo->lt($effectiveFrom)
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'The effective-to date cannot be earlier than the effective-from date.'
                );
        }

        /*
         * Prevent overlap with another active assignment.
         */
        $overlappingAssignment = $this->findOverlappingAssignment(
            employeeId: (int) $validated['employee_id'],
            startDate: $effectiveFrom,
            endDate: $effectiveTo,
            exceptId: $employeeSalaryStructure->id
        );

        if ($overlappingAssignment) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'The employee already has another active salary structure assignment covering part or all of this period.'
                );
        }

        /*
         * Prevent changing an assignment to another employee while
         * the original assignment has already been used as part of
         * that employee's salary history.
         */
        if (
            (int) $validated['employee_id']
            !== (int) $employeeSalaryStructure->employee_id
        ) {
            $hasOtherHistory = EmployeeSalaryStructure::query()
                ->where(
                    'employee_id',
                    $employeeSalaryStructure->employee_id
                )
                ->where(
                    'id',
                    '!=',
                    $employeeSalaryStructure->id
                )
                ->exists();

            if ($hasOtherHistory) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'This assignment is part of an employee salary history and cannot be moved to another employee.'
                    );
            }
        }

        DB::transaction(function () use (
            $validated,
            $employeeSalaryStructure,
            $effectiveFrom,
            $effectiveTo
        ) {
            /*
             * If the assignment is moved forward and there is a
             * previous open-ended assignment, close it before the
             * updated assignment starts.
             */
            $previousAssignment = EmployeeSalaryStructure::query()
                ->where(
                    'employee_id',
                    $validated['employee_id']
                )
                ->where(
                    'id',
                    '!=',
                    $employeeSalaryStructure->id
                )
                ->where('status', 'active')
                ->whereDate(
                    'effective_from',
                    '<',
                    $effectiveFrom->toDateString()
                )
                ->orderByDesc('effective_from')
                ->first();

            if ($previousAssignment) {
                $previousEndDate = $effectiveFrom
                    ->copy()
                    ->subDay();

                if (
                    $previousAssignment->effective_to === null
                    || $previousAssignment->effective_to->gte(
                        $previousEndDate
                    )
                ) {
                    $previousAssignment->update([
                        'effective_to' =>
                            $previousEndDate->toDateString(),
                    ]);
                }
            }

            $employeeSalaryStructure->update([
                'employee_id' =>
                    $validated['employee_id'],

                'salary_structure_id' =>
                    $validated['salary_structure_id'],

                'effective_from' =>
                    $effectiveFrom->toDateString(),

                'effective_to' =>
                    $effectiveTo?->toDateString(),

                'basic_salary' =>
                    $validated['basic_salary'] ?? null,

                'notes' =>
                    $validated['notes'] ?? null,

                'status' =>
                    $validated['status'] ?? $employeeSalaryStructure->status,
            ]);
        });

        return redirect()
            ->route(
                'employee-salary-structures.show',
                $employeeSalaryStructure
            )
            ->with(
                'success',
                'Employee salary structure updated successfully.'
            );
    }

    /**
     * Remove an employee salary assignment.
     */
    public function destroy(
        EmployeeSalaryStructure $employeeSalaryStructure
    ): RedirectResponse {
        /*
         * Do not allow deletion of historical assignments that have
         * already ended. Salary history should remain auditable.
         */
        if ($employeeSalaryStructure->isExpired()) {
            return back()
                ->with(
                    'error',
                    'Expired salary assignments are historical records and should not be deleted.'
                );
        }

        /*
         * Current assignments should normally be deactivated rather
         * than deleted so payroll history remains intact.
         */
        if ($employeeSalaryStructure->isCurrent()) {
            return back()
                ->with(
                    'error',
                    'The current salary assignment cannot be deleted. Deactivate it instead.'
                );
        }

        $employeeSalaryStructure->delete();

        return redirect()
            ->route('employee-salary-structures.index')
            ->with(
                'success',
                'Employee salary structure assignment deleted successfully.'
            );
    }

    /**
     * Activate an employee salary assignment.
     */
    public function activate(
        EmployeeSalaryStructure $employeeSalaryStructure
    ): RedirectResponse {
        if ($employeeSalaryStructure->isActive()) {
            return back()
                ->with(
                    'info',
                    'This employee salary assignment is already active.'
                );
        }

        $salaryStructure = $employeeSalaryStructure
            ->salaryStructure;

        if (!$salaryStructure) {
            return back()
                ->with(
                    'error',
                    'The salary structure associated with this assignment could not be found.'
                );
        }

        if ($salaryStructure->status !== 'active') {
            return back()
                ->with(
                    'error',
                    'The salary structure must be active before this employee assignment can be activated.'
                );
        }

        if (!$employeeSalaryStructure->effective_from) {
            return back()
                ->with(
                    'error',
                    'This assignment cannot be activated because it has no effective-from date.'
                );
        }

        /*
         * Check for another active assignment covering the same
         * effective period.
         */
        $overlap = $this->findOverlappingAssignment(
            employeeId: $employeeSalaryStructure->employee_id,
            startDate: $employeeSalaryStructure->effective_from,
            endDate: $employeeSalaryStructure->effective_to,
            exceptId: $employeeSalaryStructure->id
        );

        if ($overlap) {
            return back()
                ->with(
                    'error',
                    'This assignment cannot be activated because it overlaps another active salary assignment for the employee.'
                );
        }

        $employeeSalaryStructure->activate();

        return back()
            ->with(
                'success',
                'Employee salary structure assignment activated successfully.'
            );
    }

    /**
     * Deactivate an employee salary assignment.
     */
    public function deactivate(
        EmployeeSalaryStructure $employeeSalaryStructure
    ): RedirectResponse {
        if ($employeeSalaryStructure->isInactive()) {
            return back()
                ->with(
                    'info',
                    'This employee salary assignment is already inactive.'
                );
        }

        $employeeSalaryStructure->deactivate();

        return back()
            ->with(
                'success',
                'Employee salary structure assignment deactivated successfully.'
            );
    }

    /**
     * Display the salary assignment history for an employee.
     */
    public function employeeHistory(
        Employee $employee
    ): View {
        $employee->load([
            'salaryStructures.salaryStructure',
        ]);

        $assignments = EmployeeSalaryStructure::query()
            ->with('salaryStructure')
            ->where(
                'employee_id',
                $employee->id
            )
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->get();

        $currentAssignment = $assignments
            ->first(
                fn (
                    EmployeeSalaryStructure $assignment
                ) => $assignment->isCurrent()
            );

        return view(
            'employee-salary-structures.history',
            compact(
                'employee',
                'assignments',
                'currentAssignment'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Validation Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Validate an employee salary assignment.
     */
    protected function validateAssignment(
        Request $request,
        ?EmployeeSalaryStructure $assignment = null
    ): array {
        $employeeExists = Employee::query()
            ->where('id', $request->input('employee_id'))
            ->exists();

        $structureExists = SalaryStructure::query()
            ->where(
                'id',
                $request->input('salary_structure_id')
            )
            ->exists();

        /*
         * Keep the validation errors clear rather than allowing
         * obscure relationship errors later in the request.
         */
        if (!$employeeExists) {
            $request->validate([
                'employee_id' => [
                    'required',
                    'integer',
                    'exists:employees,id',
                ],
            ]);
        }

        if (!$structureExists) {
            $request->validate([
                'salary_structure_id' => [
                    'required',
                    'integer',
                    'exists:salary_structures,id',
                ],
            ]);
        }

        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],

            'salary_structure_id' => [
                'required',
                'integer',
                'exists:salary_structures,id',
            ],

            'effective_from' => [
                'required',
                'date',
            ],

            'effective_to' => [
                'nullable',
                'date',
                'after_or_equal:effective_from',
            ],

            'basic_salary' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'status' => [
                'nullable',
                Rule::in([
                    'active',
                    'inactive',
                ]),
            ],
        ]);

        /*
         * New assignments default to active.
         */
        if (!array_key_exists('status', $validated)) {
            $validated['status'] = 'active';
        }

        return $validated;
    }

    /**
     * Find an overlapping active assignment for an employee.
     *
     * Both start and end dates are inclusive.
     */
    protected function findOverlappingAssignment(
        int $employeeId,
        Carbon|string $startDate,
        Carbon|string|null $endDate = null,
        ?int $exceptId = null
    ): ?EmployeeSalaryStructure {
        $startDate = Carbon::parse($startDate)->toDateString();

        $endDate = $endDate
            ? Carbon::parse($endDate)->toDateString()
            : null;

        $query = EmployeeSalaryStructure::query()
            ->where(
                'employee_id',
                $employeeId
            )
            ->where(
                'status',
                'active'
            )
            ->whereDate(
                'effective_from',
                '<=',
                $endDate ?? '9999-12-31'
            )
            ->where(function ($query) use ($startDate) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate(
                        'effective_to',
                        '>=',
                        $startDate
                    );
            });

        if ($exceptId !== null) {
            $query->where(
                'id',
                '!=',
                $exceptId
            );
        }

        return $query
            ->with([
                'employee',
                'salaryStructure',
            ])
            ->orderByDesc('effective_from')
            ->first();
    }

    /**
     * Validate that an assignment date range is valid.
     */
    protected function validateDateRange(
        Carbon|string $startDate,
        Carbon|string|null $endDate
    ): bool {
        $startDate = Carbon::parse($startDate);

        if ($endDate === null) {
            return true;
        }

        return Carbon::parse($endDate)->gte($startDate);
    }
}