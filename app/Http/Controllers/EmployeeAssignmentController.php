<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeAssignment;
use App\Models\Position;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EmployeeAssignmentController extends Controller
{
    /**
     * Display employee assignments.
     */
    public function index(Request $request): View
    {
        $companyId = auth()->user()->company_id;

        $query = EmployeeAssignment::query()
            ->with(['employee', 'department', 'position', 'supervisor']);

        if ($companyId !== null) {
            $query->whereHas('employee', function ($employeeQuery) use ($companyId) {
                $employeeQuery->where('company_id', $companyId);
            });
        } elseif (! auth()->user()->isSuperAdmin()) {
            abort(403, 'Your account is not linked to a company.');
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->whereHas('employee', function ($employeeQuery) use ($search) {
                $employeeQuery->where(function ($q) use ($search) {
                    $q->where('employee_number', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $assignments = $query
            ->ordered()
            ->paginate(20)
            ->withQueryString();

        $statsQuery = EmployeeAssignment::query();

        if ($companyId !== null) {
            $statsQuery->whereHas('employee', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });
        } elseif (! auth()->user()->isSuperAdmin()) {
            abort(403, 'Your account is not linked to a company.');
        }

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'active' => (clone $statsQuery)
                ->where('status', EmployeeAssignment::STATUS_ACTIVE)
                ->count(),
            'ended' => (clone $statsQuery)
                ->where('status', EmployeeAssignment::STATUS_ENDED)
                ->count(),
        ];

        return view('employee-assignments.index', compact(
            'assignments',
            'stats'
        ));
    }

    /**
     * Show the create form.
     */
    public function create(): View
    {
        [$employees, $departments, $positions, $supervisors] =
            $this->formOptions();

        return view('employee-assignments.create', compact(
            'employees',
            'departments',
            'positions',
            'supervisors'
        ));
    }

    /**
     * Store a new assignment.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $employee = $this->findAccessibleEmployee(
            (int) $data['employee_id']
        );

        $this->validateRelatedRecords($data, $employee);
        $this->ensureNoOverlap($data);

        $assignment = DB::transaction(function () use ($data) {
            $data['created_by'] = auth()->id();
            $data['updated_by'] = auth()->id();

            return EmployeeAssignment::create($data);
        });

        return redirect()
            ->route('employee-assignments.show', $assignment)
            ->with('success', 'Employee assignment created successfully.');
    }

    /**
     * Display an assignment.
     */
    public function show(
        EmployeeAssignment $employee_assignment
    ): View {
        $this->ensureAssignmentAccess($employee_assignment);

        $employee_assignment->load([
            'employee',
            'department',
            'position',
            'supervisor',
            'creator',
            'updater',
        ]);

        return view('employee-assignments.show', [
            'assignment' => $employee_assignment,
        ]);
    }

    /**
     * Show the edit form.
     */
    public function edit(
        EmployeeAssignment $employee_assignment
    ): View {
        $this->ensureAssignmentAccess($employee_assignment);

        [
            $employees,
            $departments,
            $positions,
            $supervisors
        ] = $this->formOptions($employee_assignment);

        return view('employee-assignments.edit', [
            'assignment' => $employee_assignment->load([
                'employee',
                'department',
                'position',
                'supervisor',
            ]),
            'employees' => $employees,
            'departments' => $departments,
            'positions' => $positions,
            'supervisors' => $supervisors,
        ]);
    }

    /**
     * Update an assignment.
     */
    public function update(
        Request $request,
        EmployeeAssignment $employee_assignment
    ): RedirectResponse {
        $this->ensureAssignmentAccess($employee_assignment);

        if (
            $employee_assignment->status
            === EmployeeAssignment::STATUS_ENDED
        ) {
            return back()->with(
                'error',
                'Ended assignments cannot be edited.'
            );
        }

        $data = $this->validatedData($request);

        $employee = $this->findAccessibleEmployee(
            (int) $data['employee_id']
        );

        $this->validateRelatedRecords($data, $employee);

        $this->ensureNoOverlap(
            $data,
            $employee_assignment->id
        );

        DB::transaction(function () use (
            $employee_assignment,
            $data
        ) {
            $data['updated_by'] = auth()->id();

            $employee_assignment->update($data);
        });

        return redirect()
            ->route('employee-assignments.show', $employee_assignment)
            ->with('success', 'Employee assignment updated successfully.');
    }

    /**
     * End an assignment without deleting its history.
     */
    public function end(
        Request $request,
        EmployeeAssignment $employee_assignment
    ): RedirectResponse {
        $this->ensureAssignmentAccess($employee_assignment);

        if (
            $employee_assignment->status
            === EmployeeAssignment::STATUS_ENDED
        ) {
            return back()->with(
                'info',
                'This assignment has already ended.'
            );
        }

        $data = $request->validate([
            'effective_to' => [
                'required',
                'date',
                'after_or_equal:' .
                    $employee_assignment->effective_from->toDateString(),
                'before_or_equal:today',
            ],
        ]);

        DB::transaction(function () use (
            $employee_assignment,
            $data
        ) {
            $employee_assignment->update([
                'effective_to' => $data['effective_to'],
                'status' => EmployeeAssignment::STATUS_ENDED,
                'updated_by' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('employee-assignments.show', $employee_assignment)
            ->with('success', 'Employee assignment ended successfully.');
    }

    /**
     * Validate submitted fields.
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'employee_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],

            'department_id' => [
                'nullable',
                'integer',
                'exists:departments,id',
            ],

            'position_id' => [
                'nullable',
                'integer',
                'exists:positions,id',
            ],

            'supervisor_id' => [
                'nullable',
                'integer',
                'exists:employees,id',
            ],

            'employment_type' => [
                'nullable',
                'string',
                'max:50',
                Rule::in([
                    'permanent',
                    'contract',
                    'temporary',
                    'casual',
                    'part_time',
                    'intern',
                    'apprentice',
                ]),
            ],

            'work_location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'basic_salary' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],

            'salary_frequency' => [
                'required',
                Rule::in([
                    'monthly',
                    'weekly',
                    'bi_weekly',
                    'daily',
                ]),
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

            'reason' => [
                'nullable',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:10000',
            ],
        ]);
    }

    /**
     * Verify that related records belong to the employee's company.
     */
    private function validateRelatedRecords(
        array $data,
        Employee $employee
    ): void {
        $companyId = $employee->company_id;

        if (
            $companyId === null
            && ! auth()->user()->isSuperAdmin()
        ) {
            throw ValidationException::withMessages([
                'employee_id' =>
                    'This employee is not linked to a company.',
            ]);
        }

        if (! $employee->isActive()) {
            throw ValidationException::withMessages([
                'employee_id' =>
                    'Only active employees can receive a new assignment.',
            ]);
        }

        if (! empty($data['department_id'])) {
            $departmentQuery = Department::query()
                ->whereKey($data['department_id'])
                ->where('status', 'active');

            if ($companyId !== null) {
                $departmentQuery->where('company_id', $companyId);
            }

            if (! $departmentQuery->exists()) {
                throw ValidationException::withMessages([
                    'department_id' =>
                        'Select an active department belonging to the employee’s company.',
                ]);
            }
        }

        if (! empty($data['position_id'])) {
            $positionQuery = Position::query()
                ->whereKey($data['position_id'])
                ->where('is_active', true);

            if ($companyId !== null) {
                $positionQuery->where('company_id', $companyId);
            }

            if (! $positionQuery->exists()) {
                throw ValidationException::withMessages([
                    'position_id' =>
                        'Select an active position belonging to the employee’s company.',
                ]);
            }
        }

        if (! empty($data['supervisor_id'])) {
            $supervisorQuery = Employee::query()
                ->whereKey($data['supervisor_id'])
                ->where('status', 'active');

            if ($companyId !== null) {
                $supervisorQuery->where('company_id', $companyId);
            }

            if (! $supervisorQuery->exists()) {
                throw ValidationException::withMessages([
                    'supervisor_id' =>
                        'Select an active supervisor belonging to the same company.',
                ]);
            }

            if (
                (int) $data['supervisor_id']
                === (int) $employee->id
            ) {
                throw ValidationException::withMessages([
                    'supervisor_id' =>
                        'An employee cannot supervise themselves.',
                ]);
            }
        }
    }

    /**
     * Prevent overlapping active assignment periods.
     */
    private function ensureNoOverlap(
        array $data,
        ?int $ignoreId = null
    ): void {
        $newFrom = $data['effective_from'];
        $newTo = $data['effective_to'] ?? null;

        $query = EmployeeAssignment::query()
            ->where('employee_id', $data['employee_id'])
            ->where(
                'status',
                EmployeeAssignment::STATUS_ACTIVE
            )
            ->whereDate(
                'effective_from',
                '<=',
                $newTo ?? '9999-12-31'
            )
            ->where(function ($q) use ($newFrom) {
                $q->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $newFrom);
            });

        if ($ignoreId !== null) {
            $query->whereKeyNot($ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'effective_from' =>
                    'This employee already has an active assignment overlapping the selected dates. End or correct the existing assignment first.',
            ]);
        }
    }

    /**
     * Find an employee accessible to the signed-in user.
     */
    private function findAccessibleEmployee(
        int $employeeId
    ): Employee {
        $user = auth()->user();
        $companyId = $user->company_id;

        $query = Employee::query()
            ->whereKey($employeeId);

        if ($companyId !== null) {
            $query->where('company_id', $companyId);
        } elseif (! $user->isSuperAdmin()) {
            abort(403, 'Your account is not linked to a company.');
        }

        return $query->firstOrFail();
    }

    /**
     * Prevent access to another company's assignment.
     */
    private function ensureAssignmentAccess(
        EmployeeAssignment $assignment
    ): void {
        $user = auth()->user();
        $companyId = $user->company_id;

        if ($companyId !== null) {
            abort_unless(
                (int) $assignment->employee()->value('company_id')
                    === (int) $companyId,
                404
            );
        } elseif (! $user->isSuperAdmin()) {
            abort(403, 'Your account is not linked to a company.');
        }
    }

    /**
     * Load company-scoped form options.
     *
     * All company employees are included in the employee dropdown,
     * regardless of status. Assignment creation still validates that
     * the selected employee is active.
     */
    private function formOptions(
        ?EmployeeAssignment $current = null
    ): array {
        $user = auth()->user();
        $companyId = $user->company_id;

        if (
            $companyId === null
            && ! $user->isSuperAdmin()
        ) {
            abort(403, 'Your account is not linked to a company.');
        }

        /*
         * Employees:
         * Do not filter by status here. This ensures that every
         * employee belonging to the company is available in the
         * dropdown, including employees with other status values.
         */
        $employeesQuery = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->orderBy('employee_number');

        /*
         * Departments.
         */
        $departmentsQuery = Department::query()
            ->where('status', 'active')
            ->orderBy('name');

        /*
         * Positions.
         */
        $positionsQuery = Position::query()
            ->where('is_active', true)
            ->orderBy('title');

        /*
         * Supervisors remain restricted to active employees.
         */
        $supervisorsQuery = Employee::query()
            ->where('status', 'active')
            ->orderBy('first_name')
            ->orderBy('last_name');

        /*
         * Apply company isolation to every dropdown query.
         */
        if ($companyId !== null) {
            $employeesQuery->where('company_id', $companyId);

            $departmentsQuery->where(
                'company_id',
                $companyId
            );

            $positionsQuery->where(
                'company_id',
                $companyId
            );

            $supervisorsQuery->where(
                'company_id',
                $companyId
            );
        }

        /*
         * Ensure the employee currently assigned remains available
         * in the edit form, even if their status has changed.
         *
         * The current assignment has already passed the access check.
         */
        if ($current !== null) {
            $employeesQuery->orWhere(function ($query) use (
                $current,
                $companyId
            ) {
                $query->whereKey($current->employee_id);

                if ($companyId !== null) {
                    $query->where(
                        'company_id',
                        $companyId
                    );
                }
            });
        }

        return [
            $employeesQuery->get(),
            $departmentsQuery->get(),
            $positionsQuery->get(),
            $supervisorsQuery->get(),
        ];
    }
}