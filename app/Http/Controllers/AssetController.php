<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\AssetLocation;
use App\Models\AssetLocationStock;
use App\Models\AssetMovement;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AssetController extends Controller
{
    /**
     * Display the asset register.
     */
    public function index(Request $request)
    {
        $this->ensureAdministrator();

        $query = Asset::query()->with([
            'company',
            'category',
            'location',
            'locationStocks.location',
        ]);

        $this->scopeToAccessibleCompanies($query);

        if (auth()->user()->isSuperAdmin() && $request->filled('company_id')) {
            $query->where('company_id', $request->integer('company_id'));
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('asset_tag', 'like', "%{$search}%")
                    ->orWhere('asset_name', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%")
                    ->orWhere('manufacturer', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('asset_category_id', $request->integer('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        if ($request->filled('tracking_type')) {
            $query->where('tracking_type', $request->tracking_type);
        }

        $assets = $query->latest()->paginate(20)->withQueryString();

        $summaryQuery = Asset::query();

        $this->scopeToAccessibleCompanies($summaryQuery);

        if (auth()->user()->isSuperAdmin() && $request->filled('company_id')) {
            $summaryQuery->where('company_id', $request->integer('company_id'));
        }

        $totalAssets = (clone $summaryQuery)->count();

        $totalAssetValue = (float) (clone $summaryQuery)
            ->selectRaw('
                COALESCE(
                    SUM(
                        COALESCE(current_value, 0) *
                        GREATEST(
                            COALESCE(total_quantity, 0) -
                            COALESCE(disposed_quantity, 0),
                            0
                        )
                    ),
                    0
                ) AS aggregate
            ')
            ->value('aggregate');

        $availableAssets = (clone $summaryQuery)
            ->where('available_quantity', '>', 0)
            ->count();

        $assignedAssets = (clone $summaryQuery)
            ->where('assigned_quantity', '>', 0)
            ->count();

        $maintenanceAssets = (clone $summaryQuery)
            ->where('maintenance_quantity', '>', 0)
            ->count();

        $categories = AssetCategory::query()
            ->where('is_active', true)
            ->whereIn('company_id', $this->accessibleCompanyIds())
            ->when(
                auth()->user()->isSuperAdmin() && $request->filled('company_id'),
                fn ($query) => $query->where(
                    'company_id',
                    $request->integer('company_id')
                )
            )
            ->orderBy('name')
            ->get();

        $companies = $this->availableCompanies();

        $locations = AssetLocation::query()
            ->where('is_active', true)
            ->whereIn('company_id', $this->accessibleCompanyIds())
            ->when(
                auth()->user()->isSuperAdmin() && $request->filled('company_id'),
                fn ($query) => $query->where(
                    'company_id',
                    $request->integer('company_id')
                )
            )
            ->orderBy('name')
            ->get();

        return view('assets.index', compact(
            'assets',
            'categories',
            'companies',
            'locations',
            'totalAssets',
            'totalAssetValue',
            'availableAssets',
            'assignedAssets',
            'maintenanceAssets'
        ));
    }

    /**
     * Show the asset registration form.
     */
    public function create()
    {
        $this->ensureAdministrator();

        $companies = $this->availableCompanies();

        $companyId = auth()->user()->isCompanyAdmin()
            ? (int) auth()->user()->company_id
            : old('company_id');

        $categories = AssetCategory::query()
            ->where('is_active', true)
            ->when(
                $companyId,
                fn ($query) => $query->where('company_id', $companyId)
            )
            ->orderBy('name')
            ->get();

        $locations = AssetLocation::query()
            ->where('is_active', true)
            ->when(
                $companyId,
                fn ($query) => $query->where('company_id', $companyId)
            )
            ->orderBy('name')
            ->get();

        return view('assets.create', compact(
            'companies',
            'companyId',
            'categories',
            'locations'
        ));
    }

    /**
     * Store a newly registered asset.
     */
    public function store(Request $request)
    {
        $this->ensureAdministrator();

        $companyId = $this->resolveCompanyId($request);

        $validated = $request->validate([
            'asset_category_id' => ['required', 'integer'],
            'asset_location_id' => ['nullable', 'integer'],

            'asset_tag' => [
                'required',
                'string',
                'max:100',
                Rule::unique('assets', 'asset_tag')
                    ->where(fn ($query) => $query->where('company_id', $companyId)),
            ],

            'asset_name' => ['required', 'string', 'max:255'],

            'tracking_type' => [
                'required',
                Rule::in(['individual', 'quantity']),
            ],

            'manufacturer' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'purchase_date' => ['nullable', 'date'],
            'purchase_cost' => ['nullable', 'numeric', 'min:0'],
            'supplier' => ['nullable', 'string', 'max:255'],
            'invoice_number' => ['nullable', 'string', 'max:255'],

            'warranty_expiry' => [
                'nullable',
                'date',
                'after_or_equal:purchase_date',
            ],

            'current_value' => ['nullable', 'numeric', 'min:0'],
            'valuation_date' => ['nullable', 'date'],

            'condition' => [
                'required',
                Rule::in(['good', 'fair', 'poor', 'damaged']),
            ],

            'total_quantity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $this->ensureRelatedRecordsBelongToCompany(
            $companyId,
            (int) $validated['asset_category_id'],
            isset($validated['asset_location_id'])
                ? (int) $validated['asset_location_id']
                : null
        );

        if (
            $validated['tracking_type'] === 'individual'
            && (int) $validated['total_quantity'] !== 1
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'total_quantity' =>
                        'An individually tracked asset must have a quantity of exactly 1.',
                ]);
        }

        $asset = DB::transaction(function () use ($validated, $companyId) {
            $quantity = (int) $validated['total_quantity'];

            $currentValue = $validated['current_value']
                ?? $validated['purchase_cost']
                ?? 0;

            $asset = Asset::create([
                'company_id' => $companyId,
                'asset_category_id' => $validated['asset_category_id'],
                'asset_location_id' => $validated['asset_location_id'] ?? null,

                'asset_tag' => $validated['asset_tag'],
                'asset_name' => $validated['asset_name'],
                'tracking_type' => $validated['tracking_type'],

                'manufacturer' => $validated['manufacturer'] ?? null,
                'model' => $validated['model'] ?? null,
                'serial_number' => $validated['serial_number'] ?? null,

                'purchase_date' => $validated['purchase_date'] ?? null,
                'purchase_cost' => $validated['purchase_cost'] ?? null,
                'supplier' => $validated['supplier'] ?? null,
                'invoice_number' => $validated['invoice_number'] ?? null,
                'warranty_expiry' => $validated['warranty_expiry'] ?? null,

                'current_value' => $currentValue,
                'valuation_date' => $validated['valuation_date'] ?? null,

                'condition' => $validated['condition'],
                'status' => 'available',

                'total_quantity' => $quantity,
                'available_quantity' => $quantity,
                'assigned_quantity' => 0,
                'maintenance_quantity' => 0,
                'damaged_quantity' => 0,
                'disposed_quantity' => 0,

                'description' => $validated['description'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            if (!empty($asset->asset_location_id)) {
                AssetLocationStock::create([
                    'company_id' => $companyId,
                    'asset_id' => $asset->id,
                    'asset_location_id' => $asset->asset_location_id,
                    'quantity' => $quantity,
                ]);
            }

            AssetMovement::create([
                'company_id' => $companyId,
                'asset_id' => $asset->id,
                'movement_type' => 'asset_registered',
                'quantity' => $quantity,
                'to_status' => 'available',
                'to_location_id' => $asset->asset_location_id,
                'unit_value' => $currentValue,
                'total_value' => $currentValue * $quantity,
                'performed_by' => auth()->id(),
                'movement_date' => now(),
                'metadata' => [
                    'description' => 'Initial asset registration',
                ],
            ]);

            return $asset;
        });

        return redirect()
            ->route('assets.show', $asset)
            ->with('success', 'Asset registered successfully.');
    }

    /**
     * Display an asset and its location balances.
     */
    public function show(Asset $asset)
    {
        $this->ensureAdministrator();
        $this->ensureAssetAccess($asset);

        $asset->load([
            'company',
            'category',
            'location',
            'locationStocks.location',
            'assignments.employee',
            'assignments.department',
            'transfers',
            'maintenanceRecords',
            'disposals',

            'movements' => function ($query) {
                $query->with([
                    'fromLocation',
                    'toLocation',
                    'performedBy',
                ])->latest('movement_date');
            },
        ]);

        $companyId = (int) $asset->company_id;

        $locations = AssetLocation::query()
            ->where('company_id', $companyId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $locationsWithStock = $asset->locationStocks
            ->where('quantity', '>', 0)
            ->sortBy(fn ($stock) => $stock->location?->name ?? '');

        $employees = Employee::query()
            ->where('company_id', $companyId)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $departments = Department::query()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        return view('assets.show', compact(
            'asset',
            'locations',
            'locationsWithStock',
            'employees',
            'departments'
        ));
    }

    /**
     * Show the asset editing form.
     */
    public function edit(Asset $asset)
    {
        $this->ensureAdministrator();
        $this->ensureAssetAccess($asset);

        $companyId = (int) $asset->company_id;

        $categories = AssetCategory::query()
            ->where('company_id', $companyId)
            ->where(function ($query) use ($asset) {
                $query->where('is_active', true)
                    ->orWhere('id', $asset->asset_category_id);
            })
            ->orderBy('name')
            ->get();

        $locations = AssetLocation::query()
            ->where('company_id', $companyId)
            ->where(function ($query) use ($asset) {
                $query->where('is_active', true)
                    ->orWhere('id', $asset->asset_location_id);
            })
            ->orderBy('name')
            ->get();

        return view('assets.edit', compact(
            'asset',
            'categories',
            'locations'
        ));
    }

    /**
     * Update ordinary asset details.
     *
     * Registered quantity and tracking method are deliberately excluded
     * from ordinary editing. Use the dedicated correction action instead.
     */
    public function update(Request $request, Asset $asset)
    {
        $this->ensureAdministrator();
        $this->ensureAssetAccess($asset);

        $companyId = (int) $asset->company_id;

        $validated = $request->validate([
            'asset_category_id' => ['required', 'integer'],

            'asset_tag' => [
                'required',
                'string',
                'max:100',
                Rule::unique('assets', 'asset_tag')
                    ->where(fn ($query) => $query->where('company_id', $companyId))
                    ->ignore($asset->id),
            ],

            'asset_name' => ['required', 'string', 'max:255'],
            'manufacturer' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'purchase_date' => ['nullable', 'date'],
            'purchase_cost' => ['nullable', 'numeric', 'min:0'],
            'supplier' => ['nullable', 'string', 'max:255'],
            'invoice_number' => ['nullable', 'string', 'max:255'],

            'warranty_expiry' => [
                'nullable',
                'date',
                'after_or_equal:purchase_date',
            ],

            'current_value' => ['nullable', 'numeric', 'min:0'],
            'valuation_date' => ['nullable', 'date'],

            'condition' => [
                'required',
                Rule::in(['good', 'fair', 'poor', 'damaged']),
            ],

            // The existing edit form may still submit this field.
            // It must match the saved quantity.
            'total_quantity' => ['required', 'integer', 'min:1'],

            'description' => ['nullable', 'string', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        if ((int) $validated['total_quantity'] !== (int) $asset->total_quantity) {
            throw ValidationException::withMessages([
                'total_quantity' =>
                    'Registered quantity cannot be changed from the ordinary edit form. Use the asset correction process.',
            ]);
        }

        $this->ensureRelatedRecordsBelongToCompany(
            $companyId,
            (int) $validated['asset_category_id'],
            null
        );

        DB::transaction(function () use ($validated, $asset) {
            $lockedAsset = Asset::query()
                ->whereKey($asset->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureAssetAccess($lockedAsset);

            if (
                (int) $validated['total_quantity']
                !== (int) $lockedAsset->total_quantity
            ) {
                throw ValidationException::withMessages([
                    'total_quantity' =>
                        'The registered quantity changed while you were editing. Reload the page and use the correction process if a quantity correction is required.',
                ]);
            }

            $lockedAsset->update([
                'asset_category_id' => $validated['asset_category_id'],
                'asset_tag' => $validated['asset_tag'],
                'asset_name' => $validated['asset_name'],
                'manufacturer' => $validated['manufacturer'] ?? null,
                'model' => $validated['model'] ?? null,
                'serial_number' => $validated['serial_number'] ?? null,
                'purchase_date' => $validated['purchase_date'] ?? null,
                'purchase_cost' => $validated['purchase_cost'] ?? null,
                'supplier' => $validated['supplier'] ?? null,
                'invoice_number' => $validated['invoice_number'] ?? null,
                'warranty_expiry' => $validated['warranty_expiry'] ?? null,
                'current_value' => $validated['current_value']
                    ?? $lockedAsset->current_value
                    ?? $validated['purchase_cost']
                    ?? 0,
                'valuation_date' => $validated['valuation_date'] ?? null,
                'condition' => $validated['condition'],
                'description' => $validated['description'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('assets.show', $asset)
            ->with('success', 'Asset details updated successfully.');
    }

    /**
     * Correct an asset's tracking method and/or registered quantity.
     *
     * This is a separate audited operation. It requires a reason and
     * updates available and location stock in the same database transaction.
     */
    public function correct(Request $request, Asset $asset)
    {
        $this->ensureAdministrator();
        $this->ensureAssetAccess($asset);

        $validated = $request->validate([
            'tracking_type' => [
                'required',
                Rule::in(['individual', 'quantity']),
            ],
            'total_quantity' => ['required', 'integer', 'min:1'],
            'adjustment_location_id' => ['nullable', 'integer'],
            'reason' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        $companyId = (int) $asset->company_id;

        if (!empty($validated['adjustment_location_id'])) {
            $locationExists = AssetLocation::query()
                ->where('id', $validated['adjustment_location_id'])
                ->where('company_id', $companyId)
                ->exists();

            if (!$locationExists) {
                throw ValidationException::withMessages([
                    'adjustment_location_id' =>
                        'The selected location does not belong to this asset company.',
                ]);
            }
        }

        if (
            $validated['tracking_type'] === 'individual'
            && (int) $validated['total_quantity'] !== 1
        ) {
            throw ValidationException::withMessages([
                'total_quantity' =>
                    'An individually tracked asset must have a registered quantity of exactly 1.',
            ]);
        }

        DB::transaction(function () use ($validated, $asset, $companyId) {
            $lockedAsset = Asset::query()
                ->whereKey($asset->id)
                ->where('company_id', $companyId)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureAssetAccess($lockedAsset);

            $oldTrackingType = (string) $lockedAsset->tracking_type;
            $newTrackingType = (string) $validated['tracking_type'];

            $oldQuantity = (int) $lockedAsset->total_quantity;
            $newQuantity = (int) $validated['total_quantity'];

            $trackingChanged = $oldTrackingType !== $newTrackingType;
            $quantityChanged = $oldQuantity !== $newQuantity;

            if (!$trackingChanged && !$quantityChanged) {
                throw ValidationException::withMessages([
                    'total_quantity' =>
                        'No correction is required because the tracking method and registered quantity have not changed.',
                ]);
            }

            $allocatedQuantity =
                (int) $lockedAsset->assigned_quantity
                + (int) $lockedAsset->maintenance_quantity
                + (int) $lockedAsset->damaged_quantity
                + (int) $lockedAsset->disposed_quantity;

            if ($newQuantity < $allocatedQuantity) {
                throw ValidationException::withMessages([
                    'total_quantity' =>
                        "The registered quantity cannot be reduced below {$allocatedQuantity}. This quantity is already assigned, under maintenance, damaged or disposed.",
                ]);
            }

            /*
             * Tracking method conversions are more restrictive than
             * ordinary quantity corrections because historical records
             * may have been created using the original tracking method.
             */
            if ($trackingChanged) {
                $this->ensureTrackingMethodCanBeChanged($lockedAsset);

                if ($allocatedQuantity > 0) {
                    throw ValidationException::withMessages([
                        'tracking_type' =>
                            'The tracking method cannot be changed while any quantity is assigned, under maintenance, damaged or disposed.',
                    ]);
                }
            }

            /*
             * Ensure the existing available balance is represented by
             * location stock before applying a quantity adjustment.
             *
             * Older assets may have an available balance but no location
             * stock row. In that case, an administrator must choose a
             * location so the existing balance can be reconciled safely.
             */
            $this->reconcileAvailableLocationStock(
                $lockedAsset,
                isset($validated['adjustment_location_id'])
                    ? (int) $validated['adjustment_location_id']
                    : null
            );

            $quantityDifference = $newQuantity - $oldQuantity;

            if ($quantityDifference < 0) {
                $reduction = abs($quantityDifference);

                if ($reduction > (int) $lockedAsset->available_quantity) {
                    throw ValidationException::withMessages([
                        'total_quantity' =>
                            'The reduction exceeds the available quantity. Assigned, maintenance, damaged and disposed quantities cannot be removed through this correction.',
                    ]);
                }

                $this->removeAvailableLocationStock(
                    $lockedAsset,
                    $reduction
                );

                $lockedAsset->available_quantity =
                    (int) $lockedAsset->available_quantity - $reduction;
            } elseif ($quantityDifference > 0) {
                $this->addAvailableLocationStock(
                    $lockedAsset,
                    $quantityDifference,
                    isset($validated['adjustment_location_id'])
                        ? (int) $validated['adjustment_location_id']
                        : null
                );

                $lockedAsset->available_quantity =
                    (int) $lockedAsset->available_quantity + $quantityDifference;
            }

            $lockedAsset->tracking_type = $newTrackingType;
            $lockedAsset->total_quantity = $newQuantity;
            $lockedAsset->save();

            $unitValue = (float) (
                $lockedAsset->current_value
                ?? $lockedAsset->purchase_cost
                ?? 0
            );

            AssetMovement::create([
                'company_id' => $companyId,
                'asset_id' => $lockedAsset->id,
                'movement_type' => $trackingChanged
                    ? 'tracking_method_adjustment'
                    : 'quantity_adjustment',
                'quantity' => max(1, abs($quantityDifference)),
                'unit_value' => $unitValue,
                'total_value' => $unitValue * max(1, abs($quantityDifference)),
                'performed_by' => auth()->id(),
                'movement_date' => now(),
                'metadata' => [
                    'description' => 'Administrator asset correction',
                    'reason' => $validated['reason'],
                    'previous_tracking_type' => $oldTrackingType,
                    'new_tracking_type' => $newTrackingType,
                    'previous_quantity' => $oldQuantity,
                    'new_quantity' => $newQuantity,
                    'quantity_difference' => $quantityDifference,
                    'adjustment' => $quantityDifference > 0
                        ? 'increase'
                        : ($quantityDifference < 0 ? 'decrease' : 'no_quantity_change'),
                    'tracking_method_changed' => $trackingChanged,
                    'corrected_by' => auth()->id(),
                    'corrected_at' => now()->toDateTimeString(),
                ],
            ]);
        });

        return redirect()
            ->route('assets.show', $asset)
            ->with('success', 'Asset correction completed and recorded in the movement history.');
    }

    /**
     * Prevent tracking-method conversion when operational history exists.
     *
     * A conversion can change how historical quantities are interpreted.
     * We therefore allow it only for assets without assignment, transfer,
     * maintenance, disposal or non-registration movement history.
     */
    protected function ensureTrackingMethodCanBeChanged(Asset $asset): void
    {
        $hasAssignments = DB::table('asset_assignments')
            ->where('company_id', $asset->company_id)
            ->where('asset_id', $asset->id)
            ->exists();

        $hasTransfers = DB::table('asset_transfers')
            ->where('company_id', $asset->company_id)
            ->where('asset_id', $asset->id)
            ->exists();

        $hasMaintenance = DB::table('asset_maintenance')
            ->where('company_id', $asset->company_id)
            ->where('asset_id', $asset->id)
            ->exists();

        $hasDisposals = DB::table('asset_disposals')
            ->where('company_id', $asset->company_id)
            ->where('asset_id', $asset->id)
            ->exists();

        $hasOperationalMovements = DB::table('asset_movements')
            ->where('company_id', $asset->company_id)
            ->where('asset_id', $asset->id)
            ->where('movement_type', '!=', 'asset_registered')
            ->exists();

        if (
            $hasAssignments
            || $hasTransfers
            || $hasMaintenance
            || $hasDisposals
            || $hasOperationalMovements
        ) {
            throw ValidationException::withMessages([
                'tracking_type' =>
                    'The tracking method cannot be changed because this asset already has transaction history. Keep its current tracking method and correct its quantity instead.',
            ]);
        }
    }

    /**
     * Reconcile the asset's available quantity with location stock.
     *
     * If no stock rows exist for an older asset, the administrator must
     * select a company location before the existing available quantity
     * can be placed into location stock.
     */
    protected function reconcileAvailableLocationStock(
        Asset $asset,
        ?int $adjustmentLocationId = null
    ): void {
        $stocks = AssetLocationStock::query()
            ->where('company_id', $asset->company_id)
            ->where('asset_id', $asset->id)
            ->where('quantity', '>', 0)
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $locationQuantity = (int) $stocks->sum('quantity');
        $availableQuantity = (int) $asset->available_quantity;

        if ($locationQuantity === $availableQuantity) {
            return;
        }

        if ($locationQuantity > 0) {
            throw ValidationException::withMessages([
                'adjustment_location_id' =>
                    "The location stock total ({$locationQuantity}) does not match the asset's available quantity ({$availableQuantity}). Correct the stock records before making this adjustment.",
            ]);
        }

        if ($availableQuantity === 0) {
            return;
        }

        $locationId = $adjustmentLocationId
            ?? ($asset->asset_location_id
                ? (int) $asset->asset_location_id
                : null);

        if (!$locationId) {
            throw ValidationException::withMessages([
                'adjustment_location_id' =>
                    'This asset has available quantity that is not assigned to a location. Select a location to reconcile its existing stock before correcting it.',
            ]);
        }

        $locationExists = AssetLocation::query()
            ->where('id', $locationId)
            ->where('company_id', $asset->company_id)
            ->exists();

        if (!$locationExists) {
            throw ValidationException::withMessages([
                'adjustment_location_id' =>
                    'The selected stock location is invalid for this asset.',
            ]);
        }

        AssetLocationStock::create([
            'company_id' => $asset->company_id,
            'asset_id' => $asset->id,
            'asset_location_id' => $locationId,
            'quantity' => $availableQuantity,
        ]);

        $asset->asset_location_id = $locationId;
        $asset->save();
    }

    /**
     * Add an increase in registered quantity to a location stock record.
     */
    protected function addAvailableLocationStock(
        Asset $asset,
        int $quantity,
        ?int $adjustmentLocationId = null
    ): void {
        $stocks = AssetLocationStock::query()
            ->where('company_id', $asset->company_id)
            ->where('asset_id', $asset->id)
            ->where('quantity', '>', 0)
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($adjustmentLocationId !== null) {
            $locationId = $adjustmentLocationId;
        } elseif ($stocks->count() === 1) {
            $locationId = (int) $stocks->first()->asset_location_id;
        } elseif ($stocks->count() > 1) {
            throw ValidationException::withMessages([
                'adjustment_location_id' =>
                    'This asset is stored in multiple locations. Select the location where the additional quantity should be recorded.',
            ]);
        } elseif (!empty($asset->asset_location_id)) {
            $locationId = (int) $asset->asset_location_id;
        } else {
            throw ValidationException::withMessages([
                'adjustment_location_id' =>
                    'Select a location for the additional quantity before increasing the registered quantity.',
            ]);
        }

        $locationExists = AssetLocation::query()
            ->where('id', $locationId)
            ->where('company_id', $asset->company_id)
            ->exists();

        if (!$locationExists) {
            throw ValidationException::withMessages([
                'adjustment_location_id' =>
                    'The selected stock location is invalid for this asset.',
            ]);
        }

        $stock = AssetLocationStock::query()
            ->where('company_id', $asset->company_id)
            ->where('asset_id', $asset->id)
            ->where('asset_location_id', $locationId)
            ->lockForUpdate()
            ->first();

        if ($stock) {
            $stock->quantity = (int) $stock->quantity + $quantity;
            $stock->save();
        } else {
            AssetLocationStock::create([
                'company_id' => $asset->company_id,
                'asset_id' => $asset->id,
                'asset_location_id' => $locationId,
                'quantity' => $quantity,
            ]);
        }

        $positiveLocations = AssetLocationStock::query()
            ->where('company_id', $asset->company_id)
            ->where('asset_id', $asset->id)
            ->where('quantity', '>', 0)
            ->pluck('asset_location_id');

        $asset->asset_location_id = $positiveLocations->count() === 1
            ? (int) $positiveLocations->first()
            : null;
    }

    /**
     * Remove available stock from location balances when reducing quantity.
     */
    protected function removeAvailableLocationStock(
        Asset $asset,
        int $quantity
    ): void {
        $remaining = $quantity;

        $stocks = AssetLocationStock::query()
            ->where('company_id', $asset->company_id)
            ->where('asset_id', $asset->id)
            ->where('quantity', '>', 0)
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $totalLocationStock = (int) $stocks->sum('quantity');

        if ($totalLocationStock < $quantity) {
            throw ValidationException::withMessages([
                'total_quantity' =>
                    "There are only {$totalLocationStock} units recorded in location stock. The requested reduction cannot be completed safely.",
            ]);
        }

        foreach ($stocks as $stock) {
            if ($remaining <= 0) {
                break;
            }

            $deduction = min((int) $stock->quantity, $remaining);

            $stock->quantity = (int) $stock->quantity - $deduction;
            $stock->save();

            $remaining -= $deduction;
        }

        $positiveLocations = AssetLocationStock::query()
            ->where('company_id', $asset->company_id)
            ->where('asset_id', $asset->id)
            ->where('quantity', '>', 0)
            ->pluck('asset_location_id');

        $asset->asset_location_id = $positiveLocations->count() === 1
            ? (int) $positiveLocations->first()
            : null;
    }

    /**
     * Move an individual asset or a quantity of an asset.
     */
    public function moveLocation(Request $request, Asset $asset)
    {
        $this->ensureAdministrator();
        $this->ensureAssetAccess($asset);

        $validated = $request->validate([
            'source_location_id' => ['required', 'integer'],
            'destination_location_id' => [
                'required',
                'integer',
                'different:source_location_id',
            ],
            'quantity' => ['required', 'integer', 'min:1'],
            'movement_date' => ['nullable', 'date'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated, $asset) {
            $lockedAsset = Asset::query()
                ->whereKey($asset->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureAssetAccess($lockedAsset);

            $this->ensureMovementLocationsBelongToCompany(
                (int) $lockedAsset->company_id,
                (int) $validated['source_location_id'],
                (int) $validated['destination_location_id']
            );

            $this->performLocationMovement(
                $lockedAsset,
                (int) $validated['source_location_id'],
                (int) $validated['destination_location_id'],
                (int) $validated['quantity'],
                $validated['movement_date'] ?? now(),
                $validated['reason'] ?? null
            );
        });

        return redirect()
            ->route('assets.show', $asset)
            ->with('success', 'Asset location movement completed successfully.');
    }

    /**
     * Move quantities of multiple assets in one transaction.
     */
    public function bulkMoveLocation(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'asset_ids' => ['required', 'array', 'min:1'],
            'asset_ids.*' => ['required', 'integer', 'distinct'],
            'quantities' => ['required', 'array'],
            'source_location_id' => ['required', 'integer'],
            'destination_location_id' => [
                'required',
                'integer',
                'different:source_location_id',
            ],
            'movement_date' => ['nullable', 'date'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $assetIds = array_map('intval', $validated['asset_ids']);
        $quantities = $validated['quantities'];

        foreach ($assetIds as $assetId) {
            $quantity = $quantities[$assetId] ?? null;

            if (
                !is_numeric($quantity)
                || (int) $quantity < 1
                || (string) (int) $quantity !== (string) $quantity
            ) {
                throw ValidationException::withMessages([
                    "quantities.{$assetId}" =>
                        "Enter a valid whole-number quantity for selected asset ID {$assetId}.",
                ]);
            }
        }

        DB::transaction(function () use (
            $validated,
            $assetIds,
            $quantities
        ) {
            $assets = Asset::query()
                ->whereIn('id', $assetIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($assets->count() !== count($assetIds)) {
                throw ValidationException::withMessages([
                    'asset_ids' => 'One or more selected assets could not be found.',
                ]);
            }

            $companyIds = $assets->pluck('company_id')
                ->unique()
                ->values();

            if ($companyIds->count() !== 1) {
                throw ValidationException::withMessages([
                    'asset_ids' =>
                        'All assets in one bulk movement must belong to the same company.',
                ]);
            }

            $companyId = (int) $companyIds->first();

            foreach ($assets as $asset) {
                $this->ensureAssetAccess($asset);
            }

            $this->ensureMovementLocationsBelongToCompany(
                $companyId,
                (int) $validated['source_location_id'],
                (int) $validated['destination_location_id']
            );

            foreach ($assets as $asset) {
                $this->performLocationMovement(
                    $asset,
                    (int) $validated['source_location_id'],
                    (int) $validated['destination_location_id'],
                    (int) $quantities[$asset->id],
                    $validated['movement_date'] ?? now(),
                    $validated['reason'] ?? null
                );
            }
        });

        return redirect()
            ->route('assets.index')
            ->with('success', 'All selected asset location movements were completed successfully.');
    }

    /**
     * Apply one location movement inside an existing transaction.
     */
    protected function performLocationMovement(
        Asset $asset,
        int $sourceLocationId,
        int $destinationLocationId,
        int $quantity,
        mixed $movementDate,
        ?string $reason
    ): void {
        if (
            $asset->tracking_type === 'individual'
            && $quantity !== 1
        ) {
            throw ValidationException::withMessages([
                'quantity' =>
                    "Individually tracked asset {$asset->asset_name} can only be moved one unit at a time.",
            ]);
        }

        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'The movement quantity must be at least one.',
            ]);
        }

        $sourceStock = AssetLocationStock::query()
            ->where('company_id', $asset->company_id)
            ->where('asset_id', $asset->id)
            ->where('asset_location_id', $sourceLocationId)
            ->lockForUpdate()
            ->first();

        if (!$sourceStock || (int) $sourceStock->quantity < $quantity) {
            $available = (int) ($sourceStock->quantity ?? 0);

            throw ValidationException::withMessages([
                'quantity' =>
                    "Insufficient quantity for {$asset->asset_name} at the selected source location. Available: {$available}.",
            ]);
        }

        $sourceStock->quantity = (int) $sourceStock->quantity - $quantity;
        $sourceStock->save();

        $destinationStock = AssetLocationStock::query()
            ->where('company_id', $asset->company_id)
            ->where('asset_id', $asset->id)
            ->where('asset_location_id', $destinationLocationId)
            ->lockForUpdate()
            ->first();

        if ($destinationStock) {
            $destinationStock->quantity =
                (int) $destinationStock->quantity + $quantity;

            $destinationStock->save();
        } else {
            AssetLocationStock::create([
                'company_id' => $asset->company_id,
                'asset_id' => $asset->id,
                'asset_location_id' => $destinationLocationId,
                'quantity' => $quantity,
            ]);
        }

        $positiveLocations = AssetLocationStock::query()
            ->where('company_id', $asset->company_id)
            ->where('asset_id', $asset->id)
            ->where('quantity', '>', 0)
            ->pluck('asset_location_id');

        $asset->asset_location_id = $positiveLocations->count() === 1
            ? (int) $positiveLocations->first()
            : null;

        $asset->save();

        $unitValue = (float) (
            $asset->current_value
            ?? $asset->purchase_cost
            ?? 0
        );

        AssetMovement::create([
            'company_id' => $asset->company_id,
            'asset_id' => $asset->id,
            'movement_type' => 'location_transfer',
            'quantity' => $quantity,
            'from_location_id' => $sourceLocationId,
            'to_location_id' => $destinationLocationId,
            'unit_value' => $unitValue,
            'total_value' => $unitValue * $quantity,
            'performed_by' => auth()->id(),
            'movement_date' => $movementDate,
            'metadata' => [
                'reason' => $reason,
            ],
        ]);
    }

    /**
     * Verify that both movement locations belong to the asset company.
     */
    protected function ensureMovementLocationsBelongToCompany(
        int $companyId,
        int $sourceLocationId,
        int $destinationLocationId
    ): void {
        if ($sourceLocationId === $destinationLocationId) {
            throw ValidationException::withMessages([
                'destination_location_id' =>
                    'The destination must be different from the source location.',
            ]);
        }

        $locationIds = AssetLocation::query()
            ->where('company_id', $companyId)
            ->whereIn('id', [
                $sourceLocationId,
                $destinationLocationId,
            ])
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (
            !in_array($sourceLocationId, $locationIds, true)
            || !in_array($destinationLocationId, $locationIds, true)
        ) {
            throw ValidationException::withMessages([
                'destination_location_id' =>
                    'Both locations must belong to the asset company.',
            ]);
        }
    }

    /**
     * Soft-delete an asset when it has no outstanding allocation.
     */
    public function destroy(Asset $asset)
    {
        $this->ensureAdministrator();
        $this->ensureAssetAccess($asset);

        if (
            (int) $asset->assigned_quantity > 0
            || (int) $asset->maintenance_quantity > 0
        ) {
            return back()->with(
                'error',
                'This asset cannot be deleted while quantities are assigned or under maintenance.'
            );
        }

        $asset->delete();

        return redirect()
            ->route('assets.index')
            ->with('success', 'Asset removed from the active asset register.');
    }

    /**
     * Require an administrator account.
     */
    protected function ensureAdministrator(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->isAdministrator(),
            403,
            'You are not authorised to manage company assets.'
        );
    }

    /**
     * Get the companies the current user is allowed to access.
     */
    protected function availableCompanies()
    {
        $query = Company::query()
            ->active()
            ->orderBy('name');

        if (auth()->user()->isCompanyAdmin()) {
            $query->where('id', auth()->user()->company_id);
        }

        return $query->get();
    }

    /**
     * Resolve company ownership from the authenticated user or input.
     */
    protected function resolveCompanyId(Request $request): int
    {
        $user = auth()->user();

        if ($user->isCompanyAdmin()) {
            abort_unless(
                $user->company_id,
                403,
                'Your account is not associated with a company.'
            );

            return (int) $user->company_id;
        }

        $validated = $request->validate([
            'company_id' => [
                'required',
                'integer',
                'exists:companies,id',
            ],
        ]);

        return (int) $validated['company_id'];
    }

    /**
     * Restrict a query to companies accessible by the current user.
     */
    protected function scopeToAccessibleCompanies($query): void
    {
        if (auth()->user()->isCompanyAdmin()) {
            $companyId = auth()->user()->company_id;

            abort_unless(
                $companyId,
                403,
                'Your account is not associated with a company.'
            );

            $query->where('company_id', $companyId);
        }
    }

    /**
     * Return company IDs accessible by the current user.
     */
    protected function accessibleCompanyIds(): array
    {
        if (auth()->user()->isCompanyAdmin()) {
            return [(int) auth()->user()->company_id];
        }

        return Company::query()
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Ensure an asset belongs to an accessible company.
     */
    protected function ensureAssetAccess(Asset $asset): void
    {
        if (auth()->user()->isSuperAdmin()) {
            return;
        }

        abort_unless(
            auth()->user()->isCompanyAdmin()
                && (int) auth()->user()->company_id === (int) $asset->company_id,
            404
        );
    }

    /**
     * Ensure the selected category and location belong to the asset company.
     */
    protected function ensureRelatedRecordsBelongToCompany(
        int $companyId,
        int $categoryId,
        ?int $locationId
    ): void {
        $categoryExists = AssetCategory::query()
            ->where('id', $categoryId)
            ->where('company_id', $companyId)
            ->exists();

        abort_unless(
            $categoryExists,
            422,
            'The selected asset category does not belong to this company.'
        );

        if ($locationId !== null) {
            $locationExists = AssetLocation::query()
                ->where('id', $locationId)
                ->where('company_id', $companyId)
                ->exists();

            abort_unless(
                $locationExists,
                422,
                'The selected asset location does not belong to this company.'
            );
        }
    }
}
