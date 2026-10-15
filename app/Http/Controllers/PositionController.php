<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePositionRequest;
use App\Http\Requests\UpdatePositionRequest;
use App\Models\Company;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PositionController extends Controller
{
    /**
     * Display a listing of positions.
     */
    public function index(Request $request): View
    {
        $query = Position::query()
            ->with([
                'company:id,name,trading_name',
                'department:id,company_id,name,code',
            ]);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('job_level', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Company Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('company_id')) {
            $query->where(
                'company_id',
                $request->integer('company_id')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Department Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('department_id')) {
            $query->where(
                'department_id',
                $request->integer('department_id')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Employment Category Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('employment_category')) {
            $query->where(
                'employment_category',
                $request->input('employment_category')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Status Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {
            match ($request->input('status')) {
                'active' => $query->where('is_active', true),
                'inactive' => $query->where('is_active', false),
                default => null,
            };
        }

        /*
        |--------------------------------------------------------------------------
        | Ordering
        |--------------------------------------------------------------------------
        */

        $positions = $query
            ->orderBy('title')
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Statistics
        |--------------------------------------------------------------------------
        */

        $totalPositions = Position::count();

        $activePositions = Position::active()->count();

        $inactivePositions = Position::inactive()->count();

        $companyCount = Position::query()
            ->distinct('company_id')
            ->count('company_id');

        $departmentCount = Position::query()
            ->whereNotNull('department_id')
            ->distinct('department_id')
            ->count('department_id');

        /*
        |--------------------------------------------------------------------------
        | Filter Data
        |--------------------------------------------------------------------------
        */

        $companies = Company::query()
            ->active()
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'trading_name',
            ]);

        $departments = Department::query()
            ->active()
            ->orderBy('name')
            ->get([
                'id',
                'company_id',
                'name',
                'code',
            ]);

        return view('positions.index', compact(
            'positions',
            'totalPositions',
            'activePositions',
            'inactivePositions',
            'companyCount',
            'departmentCount',
            'companies',
            'departments'
        ));
    }

    /**
     * Show the form for creating a new position.
     */
    public function create(): View
    {
        $companies = Company::query()
            ->active()
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'trading_name',
            ]);

        $departments = Department::query()
            ->active()
            ->orderBy('name')
            ->get([
                'id',
                'company_id',
                'name',
                'code',
            ]);

        return view('positions.create', compact(
            'companies',
            'departments'
        ));
    }

    /**
     * Store a newly created position.
     */
    public function store(
        StorePositionRequest $request
    ): RedirectResponse {
        $validated = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Normalize Boolean Status
        |--------------------------------------------------------------------------
        */

        $validated['is_active'] = $request->boolean(
            'is_active',
            true
        );

        /*
        |--------------------------------------------------------------------------
        | Create Position
        |--------------------------------------------------------------------------
        */

        $position = Position::create($validated);

        return redirect()
            ->route('positions.show', $position)
            ->with(
                'success',
                "Position \"{$position->title}\" was created successfully."
            );
    }

    /**
     * Display the specified position.
     */
    public function show(Position $position): View
    {
        $position->load([
            'company:id,name,trading_name',
            'department:id,company_id,name,code',
        ]);

        return view('positions.show', compact('position'));
    }

    /**
     * Show the form for editing the specified position.
     */
    public function edit(Position $position): View
    {
        $companies = Company::query()
            ->active()
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'trading_name',
            ]);

        /*
        |--------------------------------------------------------------------------
        | Include Current Company
        |--------------------------------------------------------------------------
        |
        | If the current company was deactivated after this position was
        | created, keep it available in the edit form so the existing
        | relationship can still be displayed.
        |
        */

        if (
            $position->company_id &&
            ! $companies->contains('id', $position->company_id)
        ) {
            $currentCompany = Company::query()
                ->whereKey($position->company_id)
                ->first([
                    'id',
                    'name',
                    'trading_name',
                ]);

            if ($currentCompany) {
                $companies->push($currentCompany);
                $companies = $companies
                    ->sortBy('name')
                    ->values();
            }
        }

        $departments = Department::query()
            ->where(function ($query) use ($position) {
                $query
                    ->where('company_id', $position->company_id)
                    ->where('is_active', true)
                    ->orWhere(function ($query) use ($position) {
                        $query
                            ->where('company_id', $position->company_id)
                            ->whereKey($position->department_id);
                    });
            })
            ->orderBy('name')
            ->get([
                'id',
                'company_id',
                'name',
                'code',
                'is_active',
            ]);

        return view('positions.edit', compact(
            'position',
            'companies',
            'departments'
        ));
    }

    /**
     * Update the specified position.
     */
    public function update(
        UpdatePositionRequest $request,
        Position $position
    ): RedirectResponse {
        $validated = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Normalize Boolean Status
        |--------------------------------------------------------------------------
        */

        $validated['is_active'] = $request->boolean(
            'is_active',
            false
        );

        /*
        |--------------------------------------------------------------------------
        | Update Position
        |--------------------------------------------------------------------------
        */

        $position->update($validated);

        return redirect()
            ->route('positions.show', $position)
            ->with(
                'success',
                "Position \"{$position->title}\" was updated successfully."
            );
    }

    /**
     * Remove the specified position.
     */
    public function destroy(Position $position): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | Prevent Deletion of Active Positions
        |--------------------------------------------------------------------------
        |
        | Active positions should not be hard-deleted from the system.
        | They should first be marked inactive to preserve HR history.
        |
        */

        if ($position->isActive()) {
            return redirect()
                ->route('positions.index')
                ->with(
                    'error',
                    'Active positions cannot be deleted. Mark the position as inactive first.'
                );
        }

        $title = $position->title;

        $position->delete();

        return redirect()
            ->route('positions.index')
            ->with(
                'success',
                "Position \"{$title}\" was removed successfully."
            );
    }
}