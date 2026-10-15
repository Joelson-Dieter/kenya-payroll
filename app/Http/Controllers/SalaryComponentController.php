<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSalaryComponentRequest;
use App\Http\Requests\UpdateSalaryComponentRequest;
use App\Models\SalaryComponent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalaryComponentController extends Controller
{
    /**
     * Display a listing of salary components.
     */
    public function index(Request $request): View
    {
        $query = SalaryComponent::query()
            ->withCount([
                'structureComponents',
                'salaryStructures',
            ]);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */
        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filters
        |--------------------------------------------------------------------------
        */
        foreach ([
            'type',
            'calculation_type',
            'status',
        ] as $filter) {
            if ($request->filled($filter)) {
                $query->where(
                    $filter,
                    $request->string($filter)->toString()
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Boolean Filters
        |--------------------------------------------------------------------------
        */
        foreach ([
            'statutory',
            'taxable',
            'pensionable',
            'recurring',
        ] as $filter) {
            if ($request->has($filter)) {
                $query->where(
                    $filter,
                    $request->boolean($filter)
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Ordering & Pagination
        |--------------------------------------------------------------------------
        */
        $salaryComponents = $query
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Dashboard Statistics
        |--------------------------------------------------------------------------
        */
        $stats = [
            'total' => SalaryComponent::count(),

            'active' => SalaryComponent::where(
                'status',
                'active'
            )->count(),

            'inactive' => SalaryComponent::where(
                'status',
                'inactive'
            )->count(),

            'earnings' => SalaryComponent::where(
                'type',
                'earning'
            )->count(),

            'deductions' => SalaryComponent::where(
                'type',
                'deduction'
            )->count(),

            'employer' => SalaryComponent::where(
                'type',
                'employer'
            )->count(),

            'statutory' => SalaryComponent::where(
                'statutory',
                true
            )->count(),

            'taxable' => SalaryComponent::where(
                'taxable',
                true
            )->count(),

            'pensionable' => SalaryComponent::where(
                'pensionable',
                true
            )->count(),
        ];

        return view(
            'salary-components.index',
            compact('salaryComponents', 'stats')
        );
    }

    /**
     * Show the form for creating a new salary component.
     */
    public function create(): View
    {
        return view('salary-components.create');
    }

    /**
     * Store a newly created salary component.
     */
    public function store(
        StoreSalaryComponentRequest $request
    ): RedirectResponse {
        $validated = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Normalize Component Code
        |--------------------------------------------------------------------------
        */
        if (isset($validated['code'])) {
            $validated['code'] = strtoupper(
                trim($validated['code'])
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Normalize Boolean Values
        |--------------------------------------------------------------------------
        */
        $validated['taxable'] = $request->boolean('taxable');
        $validated['pensionable'] = $request->boolean('pensionable');
        $validated['statutory'] = $request->boolean('statutory');

        $validated['recurring'] = $request->has('recurring')
            ? $request->boolean('recurring')
            : true;

        /*
        |--------------------------------------------------------------------------
        | Defaults
        |--------------------------------------------------------------------------
        */
        $validated['default_value'] =
            $validated['default_value'] ?? 0;

        $validated['sort_order'] =
            $validated['sort_order'] ?? 0;

        /*
        |--------------------------------------------------------------------------
        | Create Component
        |--------------------------------------------------------------------------
        */
        $salaryComponent = SalaryComponent::create($validated);

        return redirect()
            ->route('salary-components.show', $salaryComponent)
            ->with(
                'success',
                'Salary component created successfully.'
            );
    }

    /**
     * Display the specified salary component.
     */
    public function show(
        SalaryComponent $salaryComponent
    ): View {
        $salaryComponent->load([
            'structureComponents.salaryStructure',
            'salaryStructures',
        ]);

        return view(
            'salary-components.show',
            compact('salaryComponent')
        );
    }

    /**
     * Show the form for editing the specified salary component.
     */
    public function edit(
        SalaryComponent $salaryComponent
    ): View {
        return view(
            'salary-components.edit',
            compact('salaryComponent')
        );
    }

    /**
     * Update the specified salary component.
     */
    public function update(
        UpdateSalaryComponentRequest $request,
        SalaryComponent $salaryComponent
    ): RedirectResponse {
        $validated = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Normalize Component Code
        |--------------------------------------------------------------------------
        */
        if (isset($validated['code'])) {
            $validated['code'] = strtoupper(
                trim($validated['code'])
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Normalize Boolean Values
        |--------------------------------------------------------------------------
        */
        $validated['taxable'] = $request->boolean('taxable');
        $validated['pensionable'] = $request->boolean('pensionable');
        $validated['statutory'] = $request->boolean('statutory');

        $validated['recurring'] = $request->has('recurring')
            ? $request->boolean('recurring')
            : true;

        /*
        |--------------------------------------------------------------------------
        | Defaults
        |--------------------------------------------------------------------------
        */
        $validated['default_value'] =
            $validated['default_value'] ?? 0;

        $validated['sort_order'] =
            $validated['sort_order'] ?? 0;

        /*
        |--------------------------------------------------------------------------
        | Update Component
        |--------------------------------------------------------------------------
        */
        $salaryComponent->update($validated);

        return redirect()
            ->route('salary-components.show', $salaryComponent)
            ->with(
                'success',
                'Salary component updated successfully.'
            );
    }

    /**
     * Remove the specified salary component.
     */
    public function destroy(
        SalaryComponent $salaryComponent
    ): RedirectResponse {
        /*
        |--------------------------------------------------------------------------
        | Protect Components Used in Salary Structures
        |--------------------------------------------------------------------------
        */
        if ($salaryComponent->structureComponents()->exists()) {
            return redirect()
                ->route('salary-components.show', $salaryComponent)
                ->with(
                    'error',
                    'This salary component cannot be deleted because it is assigned to one or more salary structures. Deactivate it instead.'
                );
        }

        $salaryComponent->delete();

        return redirect()
            ->route('salary-components.index')
            ->with(
                'success',
                'Salary component deleted successfully.'
            );
    }

    /**
     * Activate the specified salary component.
     */
    public function activate(
        SalaryComponent $salaryComponent
    ): RedirectResponse {
        $salaryComponent->activate();

        return redirect()
            ->back()
            ->with(
                'success',
                'Salary component activated successfully.'
            );
    }

    /**
     * Deactivate the specified salary component.
     */
    public function deactivate(
        SalaryComponent $salaryComponent
    ): RedirectResponse {
        $salaryComponent->deactivate();

        return redirect()
            ->back()
            ->with(
                'success',
                'Salary component deactivated successfully.'
            );
    }
}