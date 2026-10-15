<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShifRateRequest;
use App\Http\Requests\UpdateShifRateRequest;
use App\Models\ShifRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShifController extends Controller
{
    /**
     * Display SHIF configuration and rates.
     */
    public function index(Request $request): View
    {
        $query = ShifRate::query()
            ->latest('effective_from')
            ->latest('id');

        if ($request->filled('status')) {
            match ($request->status) {
                'active' => $query->where('is_active', true),
                'inactive' => $query->where('is_active', false),
                default => null,
            };
        }

        $shifRates = $query->paginate(15)->withQueryString();

        $activeRate = ShifRate::query()
            ->active()
            ->latest('effective_from')
            ->first();

        return view('shif.index', compact(
            'shifRates',
            'activeRate'
        ));
    }

    /**
     * Show the form for creating a SHIF rate.
     */
    public function create(): View
    {
        return view('shif.create');
    }

    /**
     * Store a new SHIF rate.
     */
    public function store(StoreShifRateRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if (!empty($validated['is_active'])) {
            ShifRate::query()
                ->where('is_active', true)
                ->update(['is_active' => false]);
        }

        $shifRate = ShifRate::create($validated);

        return redirect()
            ->route('shif.show', $shifRate)
            ->with('success', 'SHIF rate has been created successfully.');
    }

    /**
     * Display a specific SHIF rate.
     */
    public function show(ShifRate $shifRate): View
    {
        return view('shif.show', compact('shifRate'));
    }

    /**
     * Show the form for editing a SHIF rate.
     */
    public function edit(ShifRate $shifRate): View
    {
        return view('shif.edit', compact('shifRate'));
    }

    /**
     * Update a SHIF rate.
     */
    public function update(
        UpdateShifRateRequest $request,
        ShifRate $shifRate
    ): RedirectResponse {
        $validated = $request->validated();

        if (!empty($validated['is_active'])) {
            ShifRate::query()
                ->whereKeyNot($shifRate->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);
        }

        $shifRate->update($validated);

        return redirect()
            ->route('shif.show', $shifRate)
            ->with('success', 'SHIF rate has been updated successfully.');
    }

    /**
     * Activate a SHIF rate.
     */
    public function activate(ShifRate $shifRate): RedirectResponse
    {
        ShifRate::query()
            ->whereKeyNot($shifRate->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        $shifRate->update([
            'is_active' => true,
        ]);

        return redirect()
            ->route('shif.index')
            ->with('success', 'SHIF rate has been activated successfully.');
    }

    /**
     * Deactivate a SHIF rate.
     */
    public function deactivate(ShifRate $shifRate): RedirectResponse
    {
        $shifRate->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('shif.index')
            ->with('success', 'SHIF rate has been deactivated successfully.');
    }

    /**
     * Delete a SHIF rate.
     */
    public function destroy(ShifRate $shifRate): RedirectResponse
    {
        $shifRate->delete();

        return redirect()
            ->route('shif.index')
            ->with('success', 'SHIF rate has been deleted successfully.');
    }
}