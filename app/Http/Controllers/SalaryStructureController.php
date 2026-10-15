<?php

namespace App\Http\Controllers;

use App\Models\SalaryComponent;
use App\Models\SalaryStructure;
use App\Models\SalaryStructureComponent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SalaryStructureController extends Controller
{
    /**
     * Display a listing of salary structures.
     */
    public function index(Request $request): View
    {
        $query = SalaryStructure::query()
            ->withCount([
                'structureComponents',
                'employeeSalaryStructures',
            ])
            ->with([
                'structureComponents.salaryComponent',
                'employeeSalaryStructures.employee',
            ]);

        /*
         * Search
         */
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('code', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        /*
         * Status filter
         */
        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }

        /*
         * Effective date filters
         */
        if ($request->filled('effective_from')) {
            $query->whereDate(
                'effective_date',
                '>=',
                $request->input('effective_from')
            );
        }

        if ($request->filled('effective_to')) {
            $query->whereDate(
                'effective_date',
                '<=',
                $request->input('effective_to')
            );
        }

        /*
         * Ordering
         */
        $query
            ->orderByDesc('effective_date')
            ->orderBy('name');

        /*
         * Pagination
         */
        $salaryStructures = $query
            ->paginate(15)
            ->withQueryString();

        /*
         * Dashboard statistics
         */
        $stats = [
            'total' => SalaryStructure::count(),

            'active' => SalaryStructure::where(
                'status',
                'active'
            )->count(),

            'inactive' => SalaryStructure::where(
                'status',
                'inactive'
            )->count(),

            'with_employees' => SalaryStructure::whereHas(
                'employeeSalaryStructures'
            )->count(),
        ];

        return view(
            'salary-structures.index',
            compact(
                'salaryStructures',
                'stats'
            )
        );
    }

    /**
     * Show the form for creating a new salary structure.
     */
    public function create(): View
    {
        return view('salary-structures.create');
    }

    /**
     * Store a newly created salary structure.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                'unique:salary_structures,code',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                Rule::in([
                    'active',
                    'inactive',
                ]),
            ],

            'effective_date' => [
                'nullable',
                'date',
            ],
        ]);

        $validated['name'] = trim($validated['name']);
        $validated['code'] = strtoupper(trim($validated['code']));

        $salaryStructure = SalaryStructure::create($validated);

        return redirect()
            ->route(
                'salary-structures.show',
                $salaryStructure
            )
            ->with(
                'success',
                'Salary structure created successfully.'
            );
    }

    /**
     * Display the specified salary structure.
     */
    public function show(
        SalaryStructure $salaryStructure
    ): View {
        $salaryStructure->load([
            'structureComponents' => function ($query) {
                $query
                    ->orderBy('sort_order')
                    ->orderBy('id');
            },
            'structureComponents.salaryComponent',
            'employeeSalaryStructures' => function ($query) {
                $query
                    ->orderByDesc('effective_from')
                    ->orderByDesc('id');
            },
            'employeeSalaryStructures.employee',
        ]);

        /*
         * Active components that have not already been assigned
         * to this salary structure.
         */
        $assignedComponentIds = $salaryStructure
            ->structureComponents
            ->pluck('salary_component_id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        $availableComponents = SalaryComponent::query()
            ->where('status', 'active')
            ->when(
                ! empty($assignedComponentIds),
                fn ($query) => $query->whereNotIn(
                    'id',
                    $assignedComponentIds
                )
            )
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view(
            'salary-structures.show',
            compact(
                'salaryStructure',
                'availableComponents',
                'assignedComponentIds'
            )
        );
    }

    /**
     * Show the form for editing the specified salary structure.
     */
    public function edit(
        SalaryStructure $salaryStructure
    ): View {
        $salaryStructure->load([
            'structureComponents' => function ($query) {
                $query
                    ->orderBy('sort_order')
                    ->orderBy('id');
            },
            'structureComponents.salaryComponent',
        ]);

        $assignedComponentIds = $salaryStructure
            ->structureComponents
            ->pluck('salary_component_id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        $availableComponents = SalaryComponent::query()
            ->where('status', 'active')
            ->when(
                ! empty($assignedComponentIds),
                fn ($query) => $query->whereNotIn(
                    'id',
                    $assignedComponentIds
                )
            )
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view(
            'salary-structures.edit',
            compact(
                'salaryStructure',
                'availableComponents',
                'assignedComponentIds'
            )
        );
    }

    /**
     * Update the specified salary structure.
     */
    public function update(
        Request $request,
        SalaryStructure $salaryStructure
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique(
                    'salary_structures',
                    'code'
                )->ignore($salaryStructure->id),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                Rule::in([
                    'active',
                    'inactive',
                ]),
            ],

            'effective_date' => [
                'nullable',
                'date',
            ],
        ]);

        $validated['name'] = trim($validated['name']);
        $validated['code'] = strtoupper(trim($validated['code']));

        /*
         * Prevent manually setting an assigned/current structure
         * to inactive through the edit form.
         */
        if (
            $validated['status'] === 'inactive'
            && $salaryStructure->status === 'active'
            && $salaryStructure
                ->employeeSalaryStructures()
                ->current()
                ->exists()
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'This salary structure cannot be deactivated because it is currently assigned to one or more employees.'
                );
        }

        $salaryStructure->update($validated);

        return redirect()
            ->route(
                'salary-structures.show',
                $salaryStructure
            )
            ->with(
                'success',
                'Salary structure updated successfully.'
            );
    }

    /**
     * Remove the specified salary structure.
     */
    public function destroy(
        SalaryStructure $salaryStructure
    ): RedirectResponse {
        if (
            $salaryStructure
                ->employeeSalaryStructures()
                ->exists()
        ) {
            return redirect()
                ->route('salary-structures.index')
                ->with(
                    'error',
                    'This salary structure cannot be deleted because it has employee salary assignments.'
                );
        }

        DB::transaction(function () use ($salaryStructure) {
            $salaryStructure
                ->structureComponents()
                ->delete();

            $salaryStructure->delete();
        });

        return redirect()
            ->route('salary-structures.index')
            ->with(
                'success',
                'Salary structure deleted successfully.'
            );
    }

    /**
     * Assign a salary component to a structure.
     */
    public function assignComponent(
        Request $request,
        SalaryStructure $salaryStructure
    ): RedirectResponse {
        if ($salaryStructure->status !== 'active') {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Components can only be assigned to an active salary structure.'
                );
        }

        $validated = $request->validate([
            'salary_component_id' => [
                'required',
                'integer',
                'exists:salary_components,id',
            ],

            'calculation_type' => [
                'nullable',
                Rule::in([
                    'fixed',
                    'percentage',
                    'percentage_of_basic',
                ]),
            ],

            'value' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'minimum_value' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'maximum_value' => [
                'nullable',
                'numeric',
                'min:0',
                'gte:minimum_value',
            ],

            'enabled' => [
                'nullable',
                'boolean',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        $component = SalaryComponent::findOrFail(
            $validated['salary_component_id']
        );

        if ($component->status !== 'active') {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Only active salary components can be assigned.'
                );
        }

        $alreadyAssigned = $salaryStructure
            ->structureComponents()
            ->where(
                'salary_component_id',
                $component->id
            )
            ->exists();

        if ($alreadyAssigned) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'This salary component is already assigned to the structure.'
                );
        }

        $min = $validated['minimum_value'] ?? null;
        $max = $validated['maximum_value'] ?? null;

        if (
            $min !== null &&
            $max !== null &&
            (float) $min > (float) $max
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Minimum value cannot be greater than maximum value.'
                );
        }

        $nextSortOrder = $salaryStructure
            ->structureComponents()
            ->max('sort_order');

        $nextSortOrder = $nextSortOrder === null
            ? 0
            : ((int) $nextSortOrder + 1);

        DB::transaction(function () use (
            $salaryStructure,
            $component,
            $validated,
            $nextSortOrder
        ) {
            $salaryStructure->structureComponents()->create([
                'salary_component_id' => $component->id,

                'calculation_type' =>
                    $validated['calculation_type']
                    ?? $component->calculation_type,

                'value' =>
                    array_key_exists('value', $validated)
                        ? $validated['value']
                        : $component->default_value,

                'minimum_value' =>
                    array_key_exists(
                        'minimum_value',
                        $validated
                    )
                        ? $validated['minimum_value']
                        : $component->minimum_value,

                'maximum_value' =>
                    array_key_exists(
                        'maximum_value',
                        $validated
                    )
                        ? $validated['maximum_value']
                        : $component->maximum_value,

                'enabled' =>
                    array_key_exists(
                        'enabled',
                        $validated
                    )
                        ? (bool) $validated['enabled']
                        : true,

                'sort_order' =>
                    array_key_exists(
                        'sort_order',
                        $validated
                    )
                        ? (int) $validated['sort_order']
                        : $nextSortOrder,

                'notes' =>
                    $validated['notes'] ?? null,
            ]);
        });

        return back()
            ->with(
                'success',
                'Salary component assigned successfully.'
            );
    }

    /**
     * Update a component assigned to a salary structure.
     */
    public function updateComponent(
        Request $request,
        SalaryStructure $salaryStructure,
        SalaryStructureComponent $structureComponent
    ): RedirectResponse {
        if (
            $structureComponent->salary_structure_id
            !== $salaryStructure->id
        ) {
            abort(404);
        }

        $validated = $request->validate([
            'calculation_type' => [
                'nullable',
                Rule::in([
                    'fixed',
                    'percentage',
                    'percentage_of_basic',
                ]),
            ],

            'value' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'minimum_value' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'maximum_value' => [
                'nullable',
                'numeric',
                'min:0',
                'gte:minimum_value',
            ],

            'enabled' => [
                'nullable',
                'boolean',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        $min = $validated['minimum_value'] ?? null;
        $max = $validated['maximum_value'] ?? null;

        if (
            $min !== null &&
            $max !== null &&
            (float) $min > (float) $max
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Minimum value cannot be greater than maximum value.'
                );
        }

        /*
         * Only update fields that were actually submitted.
         *
         * This prevents an edit form from accidentally clearing
         * existing configuration when a field is omitted.
         */
        $updates = [];

        if (array_key_exists('calculation_type', $validated)) {
            $updates['calculation_type'] =
                $validated['calculation_type'];
        }

        if (array_key_exists('value', $validated)) {
            $updates['value'] = $validated['value'];
        }

        if (array_key_exists('minimum_value', $validated)) {
            $updates['minimum_value'] =
                $validated['minimum_value'];
        }

        if (array_key_exists('maximum_value', $validated)) {
            $updates['maximum_value'] =
                $validated['maximum_value'];
        }

        if (array_key_exists('enabled', $validated)) {
            $updates['enabled'] =
                (bool) $validated['enabled'];
        }

        if (array_key_exists('sort_order', $validated)) {
            $updates['sort_order'] =
                (int) $validated['sort_order'];
        }

        if (array_key_exists('notes', $validated)) {
            $updates['notes'] =
                $validated['notes'];
        }

        if (! empty($updates)) {
            $structureComponent->update($updates);
        }

        return back()
            ->with(
                'success',
                'Salary component configuration updated successfully.'
            );
    }

    /**
     * Remove a component from a salary structure.
     */
    public function removeComponent(
        SalaryStructure $salaryStructure,
        SalaryStructureComponent $structureComponent
    ): RedirectResponse {
        if (
            $structureComponent->salary_structure_id
            !== $salaryStructure->id
        ) {
            abort(404);
        }

        $structureComponent->delete();

        return back()
            ->with(
                'success',
                'Salary component removed from the structure.'
            );
    }

    /**
     * Enable a structure component.
     */
    public function enableComponent(
        SalaryStructure $salaryStructure,
        SalaryStructureComponent $structureComponent
    ): RedirectResponse {
        if (
            $structureComponent->salary_structure_id
            !== $salaryStructure->id
        ) {
            abort(404);
        }

        if ($salaryStructure->status !== 'active') {
            return back()
                ->with(
                    'error',
                    'Components cannot be enabled while the salary structure is inactive.'
                );
        }

        $structureComponent->enable();

        return back()
            ->with(
                'success',
                'Salary component enabled.'
            );
    }

    /**
     * Disable a structure component.
     */
    public function disableComponent(
        SalaryStructure $salaryStructure,
        SalaryStructureComponent $structureComponent
    ): RedirectResponse {
        if (
            $structureComponent->salary_structure_id
            !== $salaryStructure->id
        ) {
            abort(404);
        }

        $structureComponent->disable();

        return back()
            ->with(
                'success',
                'Salary component disabled.'
            );
    }

    /**
     * Reorder salary structure components.
     */
    public function reorderComponents(
        Request $request,
        SalaryStructure $salaryStructure
    ): RedirectResponse {
        $validated = $request->validate([
            'component_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'component_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:salary_structure_components,id',
            ],
        ]);

        /*
         * Ensure every submitted component actually belongs
         * to the selected salary structure.
         */
        $submittedIds = collect(
            $validated['component_ids']
        )
            ->map(fn ($id) => (int) $id)
            ->values();

        $ownedIds = $salaryStructure
            ->structureComponents()
            ->whereIn('id', $submittedIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values();

        if (
            $submittedIds->count() !== $ownedIds->count()
            || $submittedIds->diff($ownedIds)->isNotEmpty()
        ) {
            return back()
                ->with(
                    'error',
                    'One or more selected salary components do not belong to this salary structure.'
                );
        }

        DB::transaction(function () use (
            $salaryStructure,
            $submittedIds
        ) {
            foreach (
                $submittedIds as $index => $componentId
            ) {
                $salaryStructure
                    ->structureComponents()
                    ->where('id', $componentId)
                    ->update([
                        'sort_order' => $index,
                    ]);
            }
        });

        return back()
            ->with(
                'success',
                'Salary components reordered successfully.'
            );
    }

    /**
     * Activate a salary structure.
     */
    public function activate(
        SalaryStructure $salaryStructure
    ): RedirectResponse {
        if ($salaryStructure->status === 'active') {
            return back()
                ->with(
                    'info',
                    'Salary structure is already active.'
                );
        }

        $salaryStructure->activate();

        return back()
            ->with(
                'success',
                'Salary structure activated successfully.'
            );
    }

    /**
     * Deactivate a salary structure.
     */
    public function deactivate(
        SalaryStructure $salaryStructure
    ): RedirectResponse {
        $hasCurrentAssignments = $salaryStructure
            ->employeeSalaryStructures()
            ->current()
            ->exists();

        if ($hasCurrentAssignments) {
            return back()
                ->with(
                    'error',
                    'This salary structure cannot be deactivated because it is currently assigned to one or more employees.'
                );
        }

        if ($salaryStructure->status === 'inactive') {
            return back()
                ->with(
                    'info',
                    'Salary structure is already inactive.'
                );
        }

        $salaryStructure->deactivate();

        return back()
            ->with(
                'success',
                'Salary structure deactivated successfully.'
            );
    }
}