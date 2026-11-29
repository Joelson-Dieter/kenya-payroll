<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHousingLevyRateRequest;
use App\Http\Requests\UpdateHousingLevyRateRequest;
use App\Models\HousingLevyRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HousingLevyController extends Controller
{
    /**
     * Display all Housing Levy rate configurations.
     */
    public function index(): View
    {
        $housingLevies = HousingLevyRate::query()
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('housing-levies.index', compact('housingLevies'));
    }

    /**
     * Show the form for creating a new configuration.
     */
    public function create(): View
    {
        return view('housing-levies.create');
    }

    /**
     * Store a new Housing Levy rate configuration.
     */
    public function store(
        StoreHousingLevyRateRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        HousingLevyRate::create($data);

        return redirect()
            ->route('housing-levies.index')
            ->with(
                'success',
                'Housing Levy rate configuration created successfully.'
            );
    }

    /**
     * Display a specific configuration.
     */
    public function show(HousingLevyRate $housingLevy): View
    {
        return view('housing-levies.show', compact('housingLevy'));
    }

    /**
     * Show the edit form.
     */
    public function edit(HousingLevyRate $housingLevy): View
    {
        return view('housing-levies.edit', compact('housingLevy'));
    }

    /**
     * Update an existing configuration.
     */
    public function update(
        UpdateHousingLevyRateRequest $request,
        HousingLevyRate $housingLevy
    ): RedirectResponse {
        $housingLevy->update($request->validated());

        return redirect()
            ->route('housing-levies.index')
            ->with(
                'success',
                'Housing Levy rate configuration updated successfully.'
            );
    }

    /**
     * Delete a configuration.
     */
    public function destroy(
        HousingLevyRate $housingLevy
    ): RedirectResponse {
        $housingLevy->delete();

        return redirect()
            ->route('housing-levies.index')
            ->with(
                'success',
                'Housing Levy rate configuration deleted successfully.'
            );
    }

    /**
     * Activate a configuration.
     */
    public function activate(
        HousingLevyRate $housingLevy
    ): RedirectResponse {
        $housingLevy->update([
            'is_active' => true,
        ]);

        return redirect()
            ->route('housing-levies.index')
            ->with(
                'success',
                'Housing Levy rate configuration activated successfully.'
            );
    }

    /**
     * Deactivate a configuration.
     */
    public function deactivate(
        HousingLevyRate $housingLevy
    ): RedirectResponse {
        $housingLevy->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('housing-levies.index')
            ->with(
                'success',
                'Housing Levy rate configuration deactivated successfully.'
            );
    }
}
