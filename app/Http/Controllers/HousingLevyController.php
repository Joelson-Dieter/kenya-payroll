<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHousingLevyRequest;
use App\Http\Requests\UpdateHousingLevyRequest;
use App\Models\HousingLevy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HousingLevyController extends Controller
{
    /**
     * Display a listing of housing levy configurations.
     */
    public function index(Request $request): View
    {
        $housingLevies = HousingLevy::query()
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('housing-levies.index', compact('housingLevies'));
    }

    /**
     * Show the form for creating a new housing levy configuration.
     */
    public function create(): View
    {
        return view('housing-levies.create');
    }

    /**
     * Store a newly created housing levy configuration.
     */
    public function store(StoreHousingLevyRequest $request): RedirectResponse
    {
        $data = $request->validated();

        HousingLevy::create($data);

        return redirect()
            ->route('housing-levies.index')
            ->with('success', 'Housing Levy configuration created successfully.');
    }

    /**
     * Display the specified housing levy configuration.
     */
    public function show(HousingLevy $housingLevy): View
    {
        return view('housing-levies.show', compact('housingLevy'));
    }

    /**
     * Show the form for editing the specified housing levy configuration.
     */
    public function edit(HousingLevy $housingLevy): View
    {
        return view('housing-levies.edit', compact('housingLevy'));
    }

    /**
     * Update the specified housing levy configuration.
     */
    public function update(
        UpdateHousingLevyRequest $request,
        HousingLevy $housingLevy
    ): RedirectResponse {
        $data = $request->validated();

        $housingLevy->update($data);

        return redirect()
            ->route('housing-levies.index')
            ->with('success', 'Housing Levy configuration updated successfully.');
    }

    /**
     * Remove the specified housing levy configuration.
     */
    public function destroy(HousingLevy $housingLevy): RedirectResponse
    {
        $housingLevy->delete();

        return redirect()
            ->route('housing-levies.index')
            ->with('success', 'Housing Levy configuration deleted successfully.');
    }

    /**
     * Activate a housing levy configuration.
     */
    public function activate(HousingLevy $housingLevy): RedirectResponse
    {
        $housingLevy->update([
            'is_active' => true,
        ]);

        return redirect()
            ->route('housing-levies.index')
            ->with('success', 'Housing Levy configuration activated successfully.');
    }

    /**
     * Deactivate a housing levy configuration.
     */
    public function deactivate(HousingLevy $housingLevy): RedirectResponse
    {
        $housingLevy->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('housing-levies.index')
            ->with('success', 'Housing Levy configuration deactivated successfully.');
    }
}