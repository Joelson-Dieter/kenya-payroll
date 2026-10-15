<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePayeTaxBandRequest;
use App\Http\Requests\UpdatePayeTaxBandRequest;
use App\Models\PayeTaxBand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayeTaxBandController extends Controller
{
    /**
     * Display all PAYE tax bands.
     */
    public function index(Request $request): View
    {
        $query = PayeTaxBand::query();

        /*
         * Filter by status.
         */
        if ($request->filled('status')) {
            match ($request->string('status')->toString()) {
                'active' => $query->where('is_active', true),
                'inactive' => $query->where('is_active', false),
                default => null,
            };
        }

        /*
         * Filter by effective date.
         */
        if ($request->filled('effective_date')) {
            $query->effectiveOn($request->input('effective_date'));
        }

        /*
         * Search by band name.
         */
        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('tax_rate', 'like', "%{$search}%");
            });
        }

        $taxBands = $query
            ->orderByDesc('effective_from')
            ->orderBy('sort_order')
            ->paginate(15)
            ->withQueryString();

        /*
         * Current active PAYE bands.
         */
        $currentBands = PayeTaxBand::query()
            ->active()
            ->effectiveOn(now()->toDateString())
            ->forCalculation()
            ->get();

        /*
         * Historical versions.
         */
        $versionCount = PayeTaxBand::query()
            ->select('effective_from')
            ->distinct()
            ->count();

        return view('paye-tax-bands.index', [
            'taxBands' => $taxBands,
            'currentBands' => $currentBands,
            'versionCount' => $versionCount,
        ]);
    }

    /**
     * Show the form for creating a PAYE tax band.
     */
    public function create(): View
    {
        $nextSortOrder = (int) PayeTaxBand::max('sort_order') + 1;

        return view('paye-tax-bands.create', [
            'nextSortOrder' => max(1, $nextSortOrder),
        ]);
    }

    /**
     * Store a newly created PAYE tax band.
     */
    public function store(
        StorePayeTaxBandRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        /*
         * Prevent overlapping effective periods for the same
         * sort order.
         */
        if ($this->hasOverlappingPeriod(
            $data['effective_from'],
            $data['effective_to'] ?? null,
            null,
            (int) $data['sort_order']
        )) {
            return back()
                ->withInput()
                ->withErrors([
                    'effective_from' =>
                        'This PAYE band overlaps an existing band with the same order and effective period.',
                ]);
        }

        /*
         * If this is being created as active, deactivate older
         * versions with the same effective date/order where necessary.
         */
        if (($data['is_active'] ?? true) === true) {
            PayeTaxBand::query()
                ->where('sort_order', $data['sort_order'])
                ->where('effective_from', '<', $data['effective_from'])
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                ]);
        }

        PayeTaxBand::create([
            'name' => $data['name'],
            'minimum_amount' => $data['minimum_amount'],
            'maximum_amount' => $data['maximum_amount'] ?? null,
            'tax_rate' => $data['tax_rate'],
            'sort_order' => $data['sort_order'],
            'effective_from' => $data['effective_from'],
            'effective_to' => $data['effective_to'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);

        return redirect()
            ->route('paye-tax-bands.index')
            ->with('success', 'PAYE tax band created successfully.');
    }

    /**
     * Display a PAYE tax band.
     */
    public function show(PayeTaxBand $payeTaxBand): View
    {
        /*
         * Retrieve bands belonging to the same PAYE version.
         */
        $versionBands = PayeTaxBand::query()
            ->whereDate(
                'effective_from',
                $payeTaxBand->effective_from
            )
            ->orderBy('sort_order')
            ->get();

        return view('paye-tax-bands.show', [
            'payeTaxBand' => $payeTaxBand,
            'versionBands' => $versionBands,
        ]);
    }

    /**
     * Show the form for editing a PAYE tax band.
     */
    public function edit(PayeTaxBand $payeTaxBand): View
    {
        return view('paye-tax-bands.edit', [
            'payeTaxBand' => $payeTaxBand,
        ]);
    }

    /**
     * Update a PAYE tax band.
     */
    public function update(
        UpdatePayeTaxBandRequest $request,
        PayeTaxBand $payeTaxBand
    ): RedirectResponse {
        $data = $request->validated();

        /*
         * Prevent overlapping effective periods for the same
         * sort order.
         */
        if ($this->hasOverlappingPeriod(
            $data['effective_from'],
            $data['effective_to'] ?? null,
            $payeTaxBand->id,
            (int) $data['sort_order']
        )) {
            return back()
                ->withInput()
                ->withErrors([
                    'effective_from' =>
                        'This PAYE band overlaps an existing band with the same order and effective period.',
                ]);
        }

        /*
         * If the effective date is changed, maintain version
         * integrity by deactivating older active versions of
         * the same sort order.
         */
        if (($data['is_active'] ?? false) === true) {
            PayeTaxBand::query()
                ->where('id', '!=', $payeTaxBand->id)
                ->where('sort_order', $data['sort_order'])
                ->where('effective_from', '<', $data['effective_from'])
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                ]);
        }

        $payeTaxBand->update([
            'name' => $data['name'],
            'minimum_amount' => $data['minimum_amount'],
            'maximum_amount' => $data['maximum_amount'] ?? null,
            'tax_rate' => $data['tax_rate'],
            'sort_order' => $data['sort_order'],
            'effective_from' => $data['effective_from'],
            'effective_to' => $data['effective_to'] ?? null,
            'is_active' => $data['is_active'] ?? false,
        ]);

        return redirect()
            ->route('paye-tax-bands.index')
            ->with('success', 'PAYE tax band updated successfully.');
    }

    /**
     * Remove a PAYE tax band.
     *
     * We do not permanently delete statutory history by default.
     * Instead, the record is deactivated.
     */
    public function destroy(
        PayeTaxBand $payeTaxBand
    ): RedirectResponse {
        $payeTaxBand->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('paye-tax-bands.index')
            ->with(
                'success',
                'PAYE tax band has been deactivated. Historical payroll records remain intact.'
            );
    }

    /**
     * Activate a PAYE tax band.
     */
    public function activate(
        PayeTaxBand $payeTaxBand
    ): RedirectResponse {
        $payeTaxBand->update([
            'is_active' => true,
        ]);

        return back()
            ->with('success', 'PAYE tax band activated successfully.');
    }

    /**
     * Deactivate a PAYE tax band.
     */
    public function deactivate(
        PayeTaxBand $payeTaxBand
    ): RedirectResponse {
        $payeTaxBand->update([
            'is_active' => false,
        ]);

        return back()
            ->with('success', 'PAYE tax band deactivated successfully.');
    }

    /**
     * Determine whether a tax band has an overlapping effective period.
     */
    protected function hasOverlappingPeriod(
        string $effectiveFrom,
        ?string $effectiveTo,
        ?int $ignoreId,
        int $sortOrder
    ): bool {
        $query = PayeTaxBand::query()
            ->where('sort_order', $sortOrder);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        $query->where(function ($query) use ($effectiveFrom, $effectiveTo) {
            $query
                ->where(function ($query) use ($effectiveFrom, $effectiveTo) {
                    $query
                        ->where('effective_from', '<=', $effectiveFrom)
                        ->where(function ($query) use ($effectiveFrom) {
                            $query
                                ->whereNull('effective_to')
                                ->orWhere(
                                    'effective_to',
                                    '>=',
                                    $effectiveFrom
                                );
                        });
                })
                ->orWhere(function ($query) use ($effectiveTo) {
                    if ($effectiveTo !== null) {
                        $query
                            ->where(
                                'effective_from',
                                '<=',
                                $effectiveTo
                            )
                            ->where(function ($query) use ($effectiveTo) {
                                $query
                                    ->whereNull('effective_to')
                                    ->orWhere(
                                        'effective_to',
                                        '>=',
                                        $effectiveTo
                                    );
                            });
                    }
                });
        });

        return $query->exists();
    }
}