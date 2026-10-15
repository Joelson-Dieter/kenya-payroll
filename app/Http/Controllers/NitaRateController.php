<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNitaRateRequest;
use App\Http\Requests\UpdateNitaRateRequest;
use App\Models\NitaRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NitaRateController extends Controller
{
    /**
     * Display a listing of NITA rates.
     */
    public function index(Request $request): View
    {
        $query = NitaRate::query();

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());

            $query->where(function ($query) use ($search) {
                $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            }

            if ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $nitaRates = $query
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('nita-rates.index', compact('nitaRates'));
    }

    /**
     * Show the form for creating a new NITA rate.
     */
    public function create(): View
    {
        return view('nita-rates.create');
    }

    /**
     * Store a newly created NITA rate.
     */
    public function store(
        StoreNitaRateRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        /*
         * Only one NITA rate should normally be active at a time.
         * Historical rates remain available for reference and
         * historical payroll calculations.
         */
        if ($data['is_active'] ?? false) {
            NitaRate::query()->update([
                'is_active' => false,
            ]);
        }

        NitaRate::create($data);

        return redirect()
            ->route('nita-rates.index')
            ->with(
                'success',
                'NITA rate created successfully.'
            );
    }

    /**
     * Display the specified NITA rate.
     */
    public function show(NitaRate $nitaRate): View
    {
        return view('nita-rates.show', compact('nitaRate'));
    }

    /**
     * Show the form for editing the specified NITA rate.
     */
    public function edit(NitaRate $nitaRate): View
    {
        return view('nita-rates.edit', compact('nitaRate'));
    }

    /**
     * Update the specified NITA rate.
     */
    public function update(
        UpdateNitaRateRequest $request,
        NitaRate $nitaRate
    ): RedirectResponse {
        $data = $request->validated();

        /*
         * If this rate is being activated, deactivate all
         * other NITA configurations first.
         */
        if ($data['is_active'] ?? false) {
            NitaRate::query()
                ->where('id', '!=', $nitaRate->id)
                ->update([
                    'is_active' => false,
                ]);
        }

        $nitaRate->update($data);

        return redirect()
            ->route('nita-rates.show', $nitaRate)
            ->with(
                'success',
                'NITA rate updated successfully.'
            );
    }

    /**
     * Remove the specified NITA rate.
     */
    public function destroy(NitaRate $nitaRate): RedirectResponse
    {
        /*
         * Prevent accidental deletion of the currently active
         * NITA rate. Deactivate it first if it should no longer
         * be used.
         */
        if ($nitaRate->isActive()) {
            return redirect()
                ->route('nita-rates.index')
                ->with(
                    'error',
                    'The active NITA rate cannot be deleted. Deactivate it first.'
                );
        }

        $nitaRate->delete();

        return redirect()
            ->route('nita-rates.index')
            ->with(
                'success',
                'NITA rate deleted successfully.'
            );
    }
}