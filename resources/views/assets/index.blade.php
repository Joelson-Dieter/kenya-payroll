<x-app-layout title="Asset Register" pageTitle="Asset Register">

    <div class="kp-assets-page">

        {{-- PAGE HEADER --}}
        <div class="kp-page-header">
            <div>
                <div class="kp-breadcrumb">
                    <span>Asset Management</span>
                    <span>/</span>
                    <strong>Asset Register</strong>
                </div>

                <h1>Asset Register</h1>
                <p>Monitor, track and manage your organisation's assets.</p>
            </div>

            <div class="kp-header-actions">
                <a href="{{ route('assets.create') }}" class="kp-btn kp-btn-primary">
                    <span>+</span>
                    Register New Asset
                </a>
            </div>
        </div>

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
            <div class="kp-alert kp-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="kp-alert kp-alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="kp-alert kp-alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- SUMMARY CARDS --}}
        <div class="kp-summary-grid">

            <div class="kp-summary-card">
                <div class="kp-summary-top">
                    <span class="kp-summary-label">Total Assets</span>
                    <span class="kp-summary-icon kp-icon-total">▤</span>
                </div>
                <div class="kp-summary-value">
                    {{ number_format($totalAssets) }}
                </div>
                <div class="kp-summary-description">Registered asset records</div>
            </div>

            <div class="kp-summary-card">
                <div class="kp-summary-top">
                    <span class="kp-summary-label">Total Asset Value</span>
                    <span class="kp-summary-icon kp-icon-value">KSh</span>
                </div>
                <div class="kp-summary-value kp-summary-value-money">
                    KSh {{ number_format((float) $totalAssetValue, 2) }}
                </div>
                <div class="kp-summary-description">Current value of active assets</div>
            </div>

            <div class="kp-summary-card">
                <div class="kp-summary-top">
                    <span class="kp-summary-label">Available</span>
                    <span class="kp-summary-icon kp-icon-available">✓</span>
                </div>
                <div class="kp-summary-value">
                    {{ number_format($availableAssets) }}
                </div>
                <div class="kp-summary-description">Records with available stock</div>
            </div>

            <div class="kp-summary-card">
                <div class="kp-summary-top">
                    <span class="kp-summary-label">Assigned</span>
                    <span class="kp-summary-icon kp-icon-assigned">↗</span>
                </div>
                <div class="kp-summary-value">
                    {{ number_format($assignedAssets) }}
                </div>
                <div class="kp-summary-description">Records with assigned stock</div>
            </div>

            <div class="kp-summary-card">
                <div class="kp-summary-top">
                    <span class="kp-summary-label">Under Maintenance</span>
                    <span class="kp-summary-icon kp-icon-maintenance">⚙</span>
                </div>
                <div class="kp-summary-value">
                    {{ number_format($maintenanceAssets) }}
                </div>
                <div class="kp-summary-description">Records with maintenance stock</div>
            </div>

        </div>

        {{-- ASSET REGISTER CARD --}}
        <div class="kp-register-card">

            <div class="kp-register-heading">
                <div>
                    <h2>Registered Assets</h2>
                    <p>Search and manage assets recorded in the system.</p>
                </div>

                <div class="kp-register-count">
                    {{ $assets->total() }} Records
                </div>
            </div>

            {{-- FILTERS --}}
            <form method="GET" action="{{ route('assets.index') }}" class="kp-filter-form">

                <div class="kp-filter-search">
                    <label for="search">Search Assets</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search asset tag, name, serial number..."
                    >
                </div>

                <div class="kp-filter-field">
                    <label for="category_id">Category</label>
                    <select name="category_id" id="category_id">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected((string) request('category_id') === (string) $category->id)
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="kp-filter-field">
                    <label for="status">Status</label>
                    <select name="status" id="status">
                        <option value="">All Statuses</option>
                        @foreach(['available', 'assigned', 'maintenance', 'damaged', 'disposed'] as $status)
                            <option
                                value="{{ $status }}"
                                @selected(request('status') === $status)
                            >
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="kp-filter-field">
                    <label for="condition">Condition</label>
                    <select name="condition" id="condition">
                        <option value="">All Conditions</option>
                        @foreach(['good', 'fair', 'poor', 'damaged'] as $condition)
                            <option
                                value="{{ $condition }}"
                                @selected(request('condition') === $condition)
                            >
                                {{ ucfirst($condition) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="kp-filter-field">
                    <label for="tracking_type">Tracking Type</label>
                    <select name="tracking_type" id="tracking_type">
                        <option value="">All Types</option>
                        <option value="individual" @selected(request('tracking_type') === 'individual')>
                            Individual
                        </option>
                        <option value="quantity" @selected(request('tracking_type') === 'quantity')>
                            Quantity
                        </option>
                    </select>
                </div>

                @if(auth()->user()->isSuperAdmin())
                    <div class="kp-filter-field">
                        <label for="company_id">Company</label>
                        <select name="company_id" id="company_id">
                            <option value="">All Companies</option>
                            @foreach($companies as $company)
                                <option
                                    value="{{ $company->id }}"
                                    @selected((string) request('company_id') === (string) $company->id)
                                >
                                    {{ $company->display_name ?? $company->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="kp-filter-actions">
                    <button type="submit" class="kp-btn kp-btn-primary">
                        <span>⌕</span> Apply Filters
                    </button>

                    <a href="{{ route('assets.index') }}" class="kp-btn kp-btn-light">
                        Reset
                    </a>
                </div>

            </form>

            {{-- BULK LOCATION MOVEMENT FORM --}}
            <form
                method="POST"
                action="{{ route('assets.bulk-move-location') }}"
                id="bulkMoveForm"
            >
                @csrf

                <div class="kp-bulk-panel">

                    <div class="kp-bulk-heading">
                        <div>
                            <h3>Bulk Location Movement</h3>
                            <p>
                                Select assets below, enter the quantity to move for each asset,
                                then choose the source and destination locations.
                            </p>
                        </div>

                        <div class="kp-selected-counter">
                            <strong id="selectedAssetCount">0</strong>
                            <span>assets selected</span>
                        </div>
                    </div>

                    <div class="kp-bulk-fields">

                        <div class="kp-bulk-field">
                            <label for="source_location_id">From Location</label>
                            <select
                                name="source_location_id"
                                id="source_location_id"
                                required
                            >
                                <option value="">Select source location</option>
                                @foreach($locations as $location)
                                    <option
                                        value="{{ $location->id }}"
                                        data-company-id="{{ $location->company_id }}"
                                    >
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="kp-bulk-field">
                            <label for="destination_location_id">To Location</label>
                            <select
                                name="destination_location_id"
                                id="destination_location_id"
                                required
                            >
                                <option value="">Select destination location</option>
                                @foreach($locations as $location)
                                    <option
                                        value="{{ $location->id }}"
                                        data-company-id="{{ $location->company_id }}"
                                    >
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="kp-bulk-field">
                            <label for="bulk_movement_date">Movement Date</label>
                            <input
                                type="date"
                                name="movement_date"
                                id="bulk_movement_date"
                                value="{{ now()->toDateString() }}"
                            >
                        </div>

                        <div class="kp-bulk-field kp-bulk-reason">
                            <label for="bulk_reason">Movement Reason / Notes</label>
                            <input
                                type="text"
                                name="reason"
                                id="bulk_reason"
                                maxlength="1000"
                                placeholder="Optional movement reason or reference"
                            >
                        </div>

                    </div>

                    <div class="kp-bulk-instructions">
                        <span>i</span>
                        <p>
                            Enter the quantity to transfer for each selected asset.
                            The quantity cannot exceed the available stock at the source location.
                            Individual-tracking assets can only be moved one unit at a time.
                        </p>
                    </div>

                    <div class="kp-bulk-footer">
                        <span id="bulkSelectionMessage">
                            Select one or more assets from the table below.
                        </span>

                        <button
                            type="submit"
                            class="kp-btn kp-btn-primary kp-bulk-submit"
                            id="bulkMoveButton"
                            disabled
                        >
                            Move Selected Assets
                        </button>
                    </div>

                </div>

                {{-- ASSET TABLE --}}
                <div class="kp-table-container">

                    <table class="kp-assets-table">
                        <thead>
                            <tr>
                                <th class="kp-select-column">
                                    <input
                                        type="checkbox"
                                        id="selectAllAssets"
                                        aria-label="Select all assets on this page"
                                    >
                                </th>
                                <th>Asset Details</th>
                                <th>Category</th>
                                <th>Company</th>
                                <th>Location</th>
                                <th>Quantity</th>
                                <th>Move Qty</th>
                                <th>Condition</th>
                                <th>Status</th>
                                <th>Purchase Cost</th>
                                <th class="kp-action-heading">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($assets as $asset)
                                <tr>
                                    <td class="kp-select-column">
                                        <input
                                            type="checkbox"
                                            class="asset-row-checkbox"
                                            name="asset_ids[]"
                                            value="{{ $asset->id }}"
                                            data-company-id="{{ $asset->company_id }}"
                                            data-asset-name="{{ $asset->asset_name }}"
                                            aria-label="Select {{ $asset->asset_name }}"
                                        >
                                    </td>

                                    <td>
                                        <div class="kp-asset-identity">
                                            <div class="kp-asset-avatar">
                                                {{ strtoupper(substr($asset->asset_name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <a
                                                    href="{{ route('assets.show', $asset) }}"
                                                    class="kp-asset-name"
                                                >
                                                    {{ $asset->asset_name }}
                                                </a>

                                                <span class="kp-asset-tag">
                                                    {{ $asset->asset_tag }}
                                                </span>

                                                @if($asset->serial_number)
                                                    <span class="kp-asset-serial">
                                                        S/N: {{ $asset->serial_number }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="kp-category-name">
                                            {{ $asset->category?->name ?? 'Uncategorised' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="kp-company-name">
                                            {{ $asset->company?->display_name ?? $asset->company?->name ?? '—' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="kp-location-name">
                                            {{ $asset->location_summary ?? $asset->location?->name ?? 'Not assigned' }}
                                        </span>

                                        @if($asset->locationStocks->where('quantity', '>', 0)->count() > 1)
                                            <div class="kp-location-breakdown">
                                                @foreach($asset->locationStocks->where('quantity', '>', 0) as $stock)
                                                    <span>
                                                        {{ $stock->location?->name ?? 'Location' }}:
                                                        {{ number_format($stock->quantity) }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="kp-quantity">
                                            <strong>{{ number_format($asset->total_quantity) }}</strong>
                                            <span>
                                                {{ $asset->tracking_type === 'individual' ? 'Individual' : 'Units' }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <input
                                            type="number"
                                            class="kp-move-quantity"
                                            name="quantities[{{ $asset->id }}]"
                                            value="1"
                                            min="1"
                                            step="1"
                                            inputmode="numeric"
                                            aria-label="Quantity to move for {{ $asset->asset_name }}"
                                        >
                                    </td>

                                    <td>
                                        <span class="kp-condition kp-condition-{{ $asset->condition }}">
                                            {{ ucfirst($asset->condition) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="kp-status kp-status-{{ $asset->status }}">
                                            <span></span>
                                            {{ ucfirst($asset->status) }}
                                        </span>
                                    </td>

                                    <td class="kp-money">
                                        @if($asset->purchase_cost !== null)
                                            KSh {{ number_format((float) $asset->purchase_cost, 2) }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td>
                                        <div class="kp-row-actions">
                                            <a
                                                href="{{ route('assets.show', $asset) }}"
                                                class="kp-action-view"
                                                title="View Asset"
                                            >
                                                View
                                            </a>

                                            <a
                                                href="{{ route('assets.edit', $asset) }}"
                                                class="kp-action-edit"
                                                title="Edit Asset"
                                            >
                                                Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11">
                                        <div class="kp-empty-state">
                                            <div class="kp-empty-icon">▤</div>

                                            <h3>No Assets Found</h3>

                                            <p>
                                                @if(request()->hasAny([
                                                    'search',
                                                    'category_id',
                                                    'status',
                                                    'condition',
                                                    'tracking_type',
                                                    'company_id'
                                                ]))
                                                    No assets match your current search or filters.
                                                    Try changing your filters.
                                                @else
                                                    Your asset register is currently empty.
                                                    Start by registering your first asset.
                                                @endif
                                            </p>

                                            <a
                                                href="{{ route('assets.create') }}"
                                                class="kp-btn kp-btn-primary"
                                            >
                                                + Register New Asset
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>

            </form>

            {{-- PAGINATION --}}
            @if($assets->hasPages())
                <div class="kp-pagination">
                    <div class="kp-pagination-info">
                        Showing
                        <strong>{{ $assets->firstItem() ?? 0 }}</strong>
                        to
                        <strong>{{ $assets->lastItem() ?? 0 }}</strong>
                        of
                        <strong>{{ $assets->total() }}</strong>
                        assets
                    </div>

                    <div class="kp-pagination-links">
                        {{ $assets->links() }}
                    </div>
                </div>
            @endif

        </div>

        {{-- INFORMATION FOOTER --}}
        <div class="kp-register-note">
            <div class="kp-note-icon">ℹ</div>
            <div>
                <strong>Asset Register Information</strong>
                <p>
                    This register displays assets belonging to your accessible
                    company records. Asset quantities are managed through
                    controlled operations such as assignments, returns,
                    maintenance, location movements and disposals.
                </p>
            </div>
        </div>

    </div>

    <style>
        .kp-assets-page {
            width: 100%;
            color: #263b43;
            font-size: 16px;
        }

        .kp-assets-page * {
            box-sizing: border-box;
        }

        .kp-page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 24px;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #87949a;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .kp-breadcrumb strong {
            color: #0d4154;
            font-weight: 650;
        }

        .kp-page-header h1 {
            margin: 0;
            color: #0d4154;
            font-size: 28px;
            font-weight: 750;
        }

        .kp-page-header p {
            margin: 7px 0 0;
            color: #77868c;
            font-size: 16px;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 15px;
            font-weight: 650;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: .2s ease;
        }

        .kp-btn-primary {
            color: #fff;
            background: #0d4154;
        }

        .kp-btn-primary:hover:not(:disabled) {
            background: #092f3d;
        }

        .kp-btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .kp-btn-light {
            color: #53666e;
            background: #fff;
            border-color: #dce4e7;
        }

        .kp-btn-light:hover {
            background: #f2f6f7;
        }

        .kp-alert {
            padding: 14px 17px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 15px;
        }

        .kp-alert-success {
            color: #216b3a;
            background: #edf8f1;
            border: 1px solid #c9e8d3;
        }

        .kp-alert-error {
            color: #a52e27;
            background: #fff1f0;
            border: 1px solid #f2cfcc;
        }

        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 23px;
        }

        .kp-summary-card {
            padding: 19px;
            border: 1px solid #e1e8ea;
            border-radius: 9px;
            background: #fff;
            box-shadow: 0 3px 12px rgba(15, 45, 55, .035);
        }

        .kp-summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .kp-summary-label {
            color: #75858c;
            font-size: 14px;
            font-weight: 600;
        }

        .kp-summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            font-size: 20px;
            font-weight: 700;
        }

        .kp-icon-total {
            color: #0d4154;
            background: #eaf1f3;
        }

        .kp-icon-value {
            color: #2768a0;
            background: #edf4fb;
            font-size: 12px;
            letter-spacing: -.3px;
        }

        .kp-icon-available {
            color: #21844c;
            background: #eaf6ef;
        }

        .kp-icon-assigned {
            color: #2768a0;
            background: #edf4fb;
        }

        .kp-icon-maintenance {
            color: #9a6b19;
            background: #fff6e5;
        }

        .kp-summary-value {
            margin-top: 12px;
            color: #0d4154;
            font-size: 29px;
            font-weight: 750;
            line-height: 1.2;
        }

        .kp-summary-value-money {
            font-size: 23px;
            overflow-wrap: anywhere;
        }

        .kp-summary-description {
            margin-top: 6px;
            color: #91a0a5;
            font-size: 13px;
        }

        .kp-register-card {
            overflow: hidden;
            border: 1px solid #e1e8ea;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 3px 12px rgba(15, 45, 55, .035);
        }

        .kp-register-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 21px 22px;
            border-bottom: 1px solid #edf0f1;
        }

        .kp-register-heading h2 {
            margin: 0;
            color: #0d4154;
            font-size: 19px;
            font-weight: 750;
        }

        .kp-register-heading p {
            margin: 5px 0 0;
            color: #87949a;
            font-size: 14px;
        }

        .kp-register-count {
            padding: 7px 12px;
            border-radius: 20px;
            color: #0d4154;
            background: #eaf1f3;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .kp-filter-form {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 13px;
            padding: 19px 22px;
            border-bottom: 1px solid #edf0f1;
            background: #fafcfc;
        }

        .kp-filter-search {
            flex: 2 1 240px;
            min-width: 180px;
        }

        .kp-filter-field {
            flex: 1 1 135px;
            min-width: 120px;
        }

        .kp-filter-form label {
            display: block;
            margin-bottom: 7px;
            color: #52666e;
            font-size: 13px;
            font-weight: 700;
        }

        .kp-filter-form input,
        .kp-filter-form select {
            width: 100%;
            height: 41px;
            padding: 8px 11px;
            border: 1px solid #d9e2e5;
            border-radius: 6px;
            background: #fff;
            color: #344951;
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        .kp-filter-form input:focus,
        .kp-filter-form select:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .08);
        }

        .kp-filter-actions {
            display: flex;
            align-items: flex-end;
            gap: 8px;
        }

        .kp-filter-actions .kp-btn {
            min-height: 41px;
            padding: 9px 13px;
            font-size: 14px;
        }

        /* BULK MOVEMENT PANEL */
        .kp-bulk-panel {
            padding: 20px 22px;
            border-bottom: 1px solid #e5ecee;
            background: #f5f9fa;
        }

        .kp-bulk-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 18px;
        }

        .kp-bulk-heading h3 {
            margin: 0;
            color: #0d4154;
            font-size: 17px;
            font-weight: 750;
        }

        .kp-bulk-heading p {
            margin: 5px 0 0;
            color: #718188;
            font-size: 13px;
            line-height: 1.5;
        }

        .kp-selected-counter {
            flex: 0 0 auto;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border: 1px solid #d7e4e8;
            border-radius: 7px;
            background: #fff;
            color: #718188;
            font-size: 13px;
        }

        .kp-selected-counter strong {
            color: #0d4154;
            font-size: 17px;
        }

        .kp-bulk-fields {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
        }

        .kp-bulk-field label {
            display: block;
            margin-bottom: 7px;
            color: #52666e;
            font-size: 13px;
            font-weight: 700;
        }

        .kp-bulk-field input,
        .kp-bulk-field select {
            width: 100%;
            height: 42px;
            padding: 9px 11px;
            border: 1px solid #d9e2e5;
            border-radius: 6px;
            background: #fff;
            color: #344951;
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        .kp-bulk-field input:focus,
        .kp-bulk-field select:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .08);
        }

        .kp-bulk-reason {
            grid-column: span 2;
        }

        .kp-bulk-instructions {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 15px;
            padding: 11px 13px;
            border: 1px solid #dce8eb;
            border-radius: 6px;
            background: #fff;
        }

        .kp-bulk-instructions > span {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 19px;
            width: 19px;
            height: 19px;
            border-radius: 50%;
            background: #eaf1f3;
            color: #0d4154;
            font-size: 12px;
            font-weight: 800;
        }

        .kp-bulk-instructions p {
            margin: 0;
            color: #718188;
            font-size: 12px;
            line-height: 1.6;
        }

        .kp-bulk-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-top: 17px;
        }

        .kp-bulk-footer > span {
            color: #718188;
            font-size: 13px;
        }

        .kp-bulk-submit {
            min-width: 190px;
        }

        .kp-table-container {
            width: 100%;
            overflow-x: auto;
        }

        .kp-assets-table {
            width: 100%;
            min-width: 1320px;
            border-collapse: collapse;
            text-align: left;
        }

        .kp-assets-table thead th {
            padding: 14px 13px;
            background: #f7f9fa;
            border-bottom: 1px solid #e8edef;
            color: #718188;
            font-size: 12px;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: .35px;
            white-space: nowrap;
        }

        .kp-assets-table tbody td {
            padding: 15px 13px;
            border-bottom: 1px solid #edf0f1;
            color: #445860;
            font-size: 14px;
            vertical-align: middle;
        }

        .kp-assets-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-assets-table tbody tr:hover {
            background: #fafcfc;
        }

        .kp-select-column {
            width: 45px;
            text-align: center !important;
        }

        .kp-select-column input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: #0d4154;
            cursor: pointer;
        }

        .kp-move-quantity {
            width: 82px;
            height: 36px;
            padding: 6px 8px;
            border: 1px solid #d9e2e5;
            border-radius: 5px;
            color: #344951;
            font-family: inherit;
            font-size: 14px;
            text-align: center;
        }

        .kp-move-quantity:focus {
            border-color: #0d4154;
            outline: none;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .08);
        }

        .kp-asset-identity {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 195px;
        }

        .kp-asset-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 37px;
            width: 37px;
            height: 37px;
            border-radius: 8px;
            background: #eaf1f3;
            color: #0d4154;
            font-size: 16px;
            font-weight: 750;
        }

        .kp-asset-identity > div:last-child {
            min-width: 0;
        }

        .kp-asset-name {
            display: block;
            max-width: 220px;
            color: #0d4154;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .kp-asset-name:hover {
            text-decoration: underline;
        }

        .kp-asset-tag,
        .kp-asset-serial {
            display: block;
            margin-top: 4px;
            color: #849299;
            font-size: 12px;
        }

        .kp-category-name,
        .kp-company-name,
        .kp-location-name {
            color: #52666e;
            font-size: 13px;
        }

        .kp-location-breakdown {
            display: flex;
            flex-direction: column;
            gap: 3px;
            margin-top: 5px;
        }

        .kp-location-breakdown span {
            color: #87949a;
            font-size: 11px;
        }

        .kp-quantity strong {
            display: block;
            color: #344951;
            font-size: 15px;
        }

        .kp-quantity span {
            display: block;
            margin-top: 3px;
            color: #929ea3;
            font-size: 11px;
        }

        .kp-condition,
        .kp-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .kp-condition-good {
            color: #24794a;
            background: #eaf6ef;
        }

        .kp-condition-fair {
            color: #91691c;
            background: #fff6e5;
        }

        .kp-condition-poor {
            color: #a45c25;
            background: #fff1e6;
        }

        .kp-condition-damaged {
            color: #b33b33;
            background: #fff0ee;
        }

        .kp-status > span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .kp-status-available {
            color: #24794a;
            background: #eaf6ef;
        }

        .kp-status-available > span {
            background: #29945a;
        }

        .kp-status-assigned {
            color: #2768a0;
            background: #edf4fb;
        }

        .kp-status-assigned > span {
            background: #367fb7;
        }

        .kp-status-maintenance {
            color: #91691c;
            background: #fff6e5;
        }

        .kp-status-maintenance > span {
            background: #c48c2a;
        }

        .kp-status-damaged {
            color: #b33b33;
            background: #fff0ee;
        }

        .kp-status-damaged > span {
            background: #c54c42;
        }

        .kp-status-disposed {
            color: #68767c;
            background: #eef1f2;
        }

        .kp-status-disposed > span {
            background: #89969b;
        }

        .kp-money {
            color: #344951 !important;
            font-weight: 650;
            white-space: nowrap;
        }

        .kp-action-heading {
            text-align: right;
        }

        .kp-row-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 7px;
        }

        .kp-action-view,
        .kp-action-edit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 30px;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .kp-action-view {
            color: #0d4154;
            background: #eaf1f3;
        }

        .kp-action-edit {
            color: #426d85;
            background: #edf4f8;
        }

        .kp-action-view:hover,
        .kp-action-edit:hover {
            filter: brightness(.96);
        }

        .kp-empty-state {
            padding: 55px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            border-radius: 13px;
            background: #eaf1f3;
            color: #0d4154;
            font-size: 29px;
        }

        .kp-empty-state h3 {
            margin: 0;
            color: #344951;
            font-size: 19px;
            font-weight: 750;
        }

        .kp-empty-state p {
            max-width: 450px;
            margin: 9px auto 19px;
            color: #87949a;
            font-size: 14px;
            line-height: 1.6;
        }

        .kp-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 17px 22px;
            border-top: 1px solid #edf0f1;
        }

        .kp-pagination-info {
            color: #849197;
            font-size: 13px;
        }

        .kp-pagination-info strong {
            color: #344951;
        }

        .kp-pagination-links {
            font-size: 14px;
        }

        .kp-register-note {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 18px;
            padding: 16px 18px;
            border: 1px solid #dce7ea;
            border-radius: 8px;
            background: #f5f9fa;
        }

        .kp-note-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 30px;
            width: 30px;
            height: 30px;
            border-radius: 7px;
            background: #e3edf0;
            color: #0d4154;
            font-weight: 750;
        }

        .kp-register-note strong {
            display: block;
            color: #0d4154;
            font-size: 14px;
        }

        .kp-register-note p {
            margin: 5px 0 0;
            color: #718188;
            font-size: 13px;
            line-height: 1.6;
        }

        @media (max-width: 1100px) {
            .kp-summary-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .kp-bulk-fields {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .kp-page-header {
                flex-direction: column;
            }

            .kp-header-actions,
            .kp-header-actions .kp-btn {
                width: 100%;
            }

            .kp-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .kp-summary-card {
                padding: 14px;
            }

            .kp-summary-value {
                font-size: 24px;
            }

            .kp-register-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-filter-form {
                padding: 15px;
            }

            .kp-filter-search,
            .kp-filter-field {
                flex: 1 1 100%;
            }

            .kp-filter-actions {
                width: 100%;
            }

            .kp-filter-actions .kp-btn {
                flex: 1;
            }

            .kp-bulk-panel {
                padding: 15px;
            }

            .kp-bulk-heading {
                flex-direction: column;
            }

            .kp-bulk-fields {
                grid-template-columns: 1fr;
            }

            .kp-bulk-reason {
                grid-column: auto;
            }

            .kp-bulk-footer {
                align-items: stretch;
                flex-direction: column;
            }

            .kp-bulk-submit {
                width: 100%;
            }

            .kp-pagination {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 380px) {
            .kp-summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('bulkMoveForm');

            if (!form) {
                return;
            }

            const checkboxes = Array.from(
                form.querySelectorAll('.asset-row-checkbox')
            );

            const selectAll = document.getElementById('selectAllAssets');
            const selectedCount = document.getElementById('selectedAssetCount');
            const selectionMessage = document.getElementById('bulkSelectionMessage');
            const moveButton = document.getElementById('bulkMoveButton');

            const sourceSelect = document.getElementById('source_location_id');
            const destinationSelect = document.getElementById('destination_location_id');

            function selectedCheckboxes() {
                return checkboxes.filter(function (checkbox) {
                    return checkbox.checked;
                });
            }

            function refreshSelection() {
                const selected = selectedCheckboxes();
                const count = selected.length;

                selectedCount.textContent = count;
                moveButton.disabled = count === 0;

                if (count === 0) {
                    selectionMessage.textContent =
                        'Select one or more assets from the table below.';
                } else {
                    selectionMessage.textContent =
                        count + ' asset record(s) selected for movement.';
                }

                const companyIds = [
                    ...new Set(selected.map(function (checkbox) {
                        return checkbox.dataset.companyId;
                    }))
                ];

                checkboxes.forEach(function (checkbox) {
                    const differentCompany =
                        companyIds.length > 0 &&
                        !companyIds.includes(checkbox.dataset.companyId);

                    checkbox.disabled = differentCompany && !checkbox.checked;
                });

                selectAll.checked =
                    checkboxes.length > 0 &&
                    checkboxes.every(function (checkbox) {
                        return checkbox.checked;
                    });

                selectAll.indeterminate =
                    count > 0 && count < checkboxes.length;
            }

            function filterDestinationLocations() {
                const sourceOption =
                    sourceSelect.options[sourceSelect.selectedIndex];

                const companyId = sourceOption
                    ? sourceOption.dataset.companyId
                    : null;

                Array.from(destinationSelect.options).forEach(function (option) {
                    if (!option.value) {
                        option.hidden = false;
                        return;
                    }

                    const sameCompany =
                        !companyId || option.dataset.companyId === companyId;

                    option.hidden = !sameCompany;
                    option.disabled = !sameCompany;
                });

                const selectedDestination =
                    destinationSelect.options[destinationSelect.selectedIndex];

                if (
                    selectedDestination &&
                    selectedDestination.value &&
                    selectedDestination.disabled
                ) {
                    destinationSelect.value = '';
                }
            }

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', refreshSelection);
            });

            selectAll.addEventListener('change', function () {
                const selected = selectedCheckboxes();

                const companyId = selected.length
                    ? selected[0].dataset.companyId
                    : null;

                checkboxes.forEach(function (checkbox) {
                    if (checkbox.disabled && !checkbox.checked) {
                        return;
                    }

                    if (
                        !companyId ||
                        checkbox.dataset.companyId === companyId
                    ) {
                        checkbox.checked = selectAll.checked;
                    }
                });

                refreshSelection();
            });

            sourceSelect.addEventListener('change', filterDestinationLocations);

            form.addEventListener('submit', function (event) {
                const selected = selectedCheckboxes();

                if (selected.length === 0) {
                    event.preventDefault();
                    alert('Please select at least one asset.');
                    return;
                }

                if (!sourceSelect.value || !destinationSelect.value) {
                    event.preventDefault();
                    alert('Please select both the source and destination locations.');
                    return;
                }

                if (sourceSelect.value === destinationSelect.value) {
                    event.preventDefault();
                    alert('The source and destination locations must be different.');
                    return;
                }

                const sourceCompany =
                    sourceSelect.options[sourceSelect.selectedIndex].dataset.companyId;

                const destinationCompany =
                    destinationSelect.options[destinationSelect.selectedIndex].dataset.companyId;

                if (sourceCompany !== destinationCompany) {
                    event.preventDefault();
                    alert('The source and destination locations must belong to the same company.');
                    return;
                }

                const differentCompanyAsset = selected.some(function (checkbox) {
                    return checkbox.dataset.companyId !== sourceCompany;
                });

                if (differentCompanyAsset) {
                    event.preventDefault();
                    alert('All selected assets must belong to the company owning the selected locations.');
                    return;
                }

                const confirmation = confirm(
                    'Move ' + selected.length +
                    ' selected asset record(s) to the destination location?\n\n' +
                    'The quantities entered for each asset will be transferred.'
                );

                if (!confirmation) {
                    event.preventDefault();
                }
            });

            refreshSelection();
            filterDestinationLocations();
        });
    </script>

</x-app-layout>
