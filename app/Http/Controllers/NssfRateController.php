<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNssfRateRequest;
use App\Http\Requests\UpdateNssfRateRequest;
use App\Models\NssfRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NssfRateController extends Controller
{
    /**
     * Display a listing of NSSF rate configurations.
     */
    public function index(Request $request): View
    {
        $query = NssfRate::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('notes', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'active') {
                $query->where('is_active', true);
            }

            if ($request->input('status') === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $nssfRates = $query
            ->latest('effective_from')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $summary = [
            'total' => NssfRate::query()->count(),

            'active' => NssfRate::query()
                ->where('is_active', true)
                ->count(),

            'inactive' => NssfRate::query()
                ->where('is_active', false)
                ->count(),

            'current' => NssfRate::query()
                ->active()
                ->effectiveOn(now())
                ->latestFirst()
                ->count(),
        ];

        return view(
            'nssf-rates.index',
            compact('nssfRates', 'summary')
        );
    }

    /**
     * Show the form for creating a new NSSF rate configuration.
     */
    public function create(): View
    {
        return view('nssf-rates.create');
    }

    /**
     * Store a newly created NSSF rate configuration.
     */
    public function store(
        StoreNssfRateRequest $request
    ): RedirectResponse {
        $data = $request->validatedData();

        $nssfRate = NssfRate::create($data);

        return redirect()
            ->route('nssf-rates.show', $nssfRate)
            ->with(
                'success',
                'NSSF rate configuration created successfully.'
            );
    }

    /**
     * Display the specified NSSF rate configuration.
     */
    public function show(NssfRate $nssfRate): View
    {
        return view(
            'nssf-rates.show',
            compact('nssfRate')
        );
    }

    /**
     * Show the form for editing an NSSF rate configuration.
     */
    public function edit(NssfRate $nssfRate): View
    {
        return view(
            'nssf-rates.edit',
            compact('nssfRate')
        );
    }

    /**
     * Update the specified NSSF rate configuration.
     */
    public function update(
        UpdateNssfRateRequest $request,
        NssfRate $nssfRate
    ): RedirectResponse {
        $data = $request->validatedData();

        $nssfRate->update($data);

        return redirect()
            ->route('nssf-rates.show', $nssfRate)
            ->with(
                'success',
                'NSSF rate configuration updated successfully.'
            );
    }

    /**
     * Activate an NSSF rate configuration.
     */
    public function activate(NssfRate $nssfRate): RedirectResponse
    {
        if ($nssfRate->isActive()) {
            return back()->with(
                'info',
                'This NSSF rate configuration is already active.'
            );
        }

        $nssfRate->update([
            'is_active' => true,
        ]);

        return back()->with(
            'success',
            'NSSF rate configuration activated successfully.'
        );
    }

    /**
     * Deactivate an NSSF rate configuration.
     */
    public function deactivate(NssfRate $nssfRate): RedirectResponse
    {
        if ($nssfRate->isInactive()) {
            return back()->with(
                'info',
                'This NSSF rate configuration is already inactive.'
            );
        }

        $nssfRate->update([
            'is_active' => false,
        ]);

        return back()->with(
            'success',
            'NSSF rate configuration deactivated successfully.'
        );
    }

    /**
     * Remove the specified NSSF rate configuration.
     */
    public function destroy(NssfRate $nssfRate): RedirectResponse
    {
        /*
         * Statutory rate configurations are historical records.
         * We allow deletion only when the configuration has never
         * been used as an effective payroll configuration.
         *
         * At this stage there is no direct foreign-key relationship
         * from payroll items to NSSF rates, so the safest approach
         * is to prevent deletion of active configurations.
         */
        if ($nssfRate->isActive()) {
            return back()->with(
                'error',
                'Active NSSF rate configurations cannot be deleted. Deactivate the configuration instead.'
            );
        }

        $nssfRate->delete();

        return redirect()
            ->route('nssf-rates.index')
            ->with(
                'success',
                'NSSF rate configuration deleted successfully.'
            );
    }
}