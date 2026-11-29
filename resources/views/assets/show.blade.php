<x-app-layout>
    
<style>
    :root {
        --asset-primary: #0d4154;
        --asset-dark: #092f3d;
        --asset-border: #dce4e8;
        --asset-muted: #64748b;
        --asset-bg: #f5f8fa;
    }

    /* Standard typography */
    .asset-page {
        width: 100%;
        padding: 18px;
        color: #243746;
        font-size: 16px;
        line-height: 1.5;
    }

    .asset-page * {
        box-sizing: border-box;
    }

    .asset-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .asset-header h2 {
        margin: 0;
        color: var(--asset-primary);
        font-size: 24px;
        font-weight: 700;
    }

    .asset-header p {
        margin: 5px 0 0;
        color: var(--asset-muted);
        font-size: 16px;
    }

    .asset-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .asset-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 9px 16px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .asset-btn-primary {
        background: var(--asset-primary);
        color: #fff;
    }

    .asset-btn-primary:hover {
        background: var(--asset-dark);
        color: #fff;
    }

    .asset-btn-secondary {
        background: #fff;
        color: #34495e;
        border-color: var(--asset-border);
    }

    .asset-btn-danger {
        background: #a33131;
        color: #fff;
    }

    .asset-card {
        background: #fff;
        border: 1px solid var(--asset-border);
        border-radius: 9px;
        margin-bottom: 18px;
        overflow: hidden;
    }

    .asset-card-header {
        padding: 15px 18px;
        background: var(--asset-bg);
        border-bottom: 1px solid var(--asset-border);
        color: var(--asset-primary);
        font-size: 16px;
        font-weight: 700;
    }

    .asset-card-body {
        padding: 18px;
        font-size: 16px;
    }

    .asset-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .asset-summary-card {
        padding: 16px;
        background: #fff;
        border: 1px solid var(--asset-border);
        border-radius: 9px;
    }

    .asset-summary-label {
        color: var(--asset-muted);
        font-size: 16px;
        margin-bottom: 7px;
    }

    .asset-summary-value {
        color: var(--asset-primary);
        font-size: 22px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .asset-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .asset-detail {
        min-width: 0;
    }

    .asset-detail-label {
        color: var(--asset-muted);
        font-size: 16px;
        margin-bottom: 5px;
    }

    .asset-detail-value {
        color: #243746;
        font-size: 16px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .asset-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .asset-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .asset-table th,
    .asset-table td {
        padding: 12px 13px;
        border-bottom: 1px solid #edf1f4;
        text-align: left;
        vertical-align: middle;
        font-size: 16px;
    }

    .asset-table th {
        background: #f8fafb;
        color: #45596a;
        font-weight: 700;
        white-space: nowrap;
    }

    .asset-table tbody tr:last-child td {
        border-bottom: none;
    }

    .asset-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 16px;
        font-weight: 700;
        text-transform: capitalize;
        background: #edf2f5;
        color: #405363;
    }

    .asset-badge.available,
    .asset-badge.completed,
    .asset-badge.returned,
    .asset-badge.approved {
        background: #e6f5ec;
        color: #247044;
    }

    .asset-badge.assigned,
    .asset-badge.in_progress,
    .asset-badge.issued {
        background: #e7f0f8;
        color: #245b84;
    }

    .asset-badge.maintenance,
    .asset-badge.pending {
        background: #fff4df;
        color: #8a5b0a;
    }

    .asset-badge.damaged,
    .asset-badge.disposed,
    .asset-badge.rejected,
    .asset-badge.cancelled {
        background: #fdeaea;
        color: #a33131;
    }

    .asset-empty {
        padding: 25px;
        color: var(--asset-muted);
        text-align: center;
        font-size: 16px;
    }

    .asset-notice {
        padding: 12px 14px;
        margin-bottom: 16px;
        border: 1px solid #d7e7ed;
        border-radius: 6px;
        background: #f2f8fa;
        color: #365666;
        font-size: 16px;
    }

    .asset-notice-error {
        border-color: #f1caca;
        background: #fff5f5;
        color: #9b2929;
    }

    .asset-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .asset-form-group {
        min-width: 0;
    }

    .asset-form-group.full {
        grid-column: 1 / -1;
    }

    .asset-form-group label {
        display: block;
        margin-bottom: 6px;
        color: #45596a;
        font-size: 16px;
        font-weight: 600;
    }

    .asset-form-control {
        width: 100%;
        min-height: 44px;
        padding: 9px 11px;
        border: 1px solid #ccd7dd;
        border-radius: 6px;
        background: #fff;
        color: #243746;
        font-size: 16px;
        font-family: inherit;
    }

    .asset-form-control:focus {
        outline: none;
        border-color: var(--asset-primary);
        box-shadow: 0 0 0 2px rgba(13, 65, 84, .10);
    }

    .asset-form-error {
        margin-top: 5px;
        color: #b42318;
        font-size: 16px;
    }

    .asset-form-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 16px;
    }

    .asset-help {
        margin-top: 5px;
        color: var(--asset-muted);
        font-size: 16px;
    }

    .asset-inline-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }

    .asset-action-details {
        min-width: 230px;
    }

    .asset-action-details summary {
        color: var(--asset-primary);
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        padding: 6px 0;
    }

    .asset-action-panel {
        min-width: 280px;
        max-width: 440px;
        padding: 12px;
        margin-top: 8px;
        border: 1px solid var(--asset-border);
        border-radius: 7px;
        background: #f9fbfc;
    }

    .asset-action-panel .asset-form-group {
        margin-bottom: 10px;
    }

    .asset-action-panel .asset-form-control {
        min-height: 42px;
        font-size: 16px;
    }

    .asset-action-panel label {
        font-size: 16px;
    }

    .asset-action-panel .asset-btn {
        width: 100%;
    }

    .asset-section-note {
        margin: 0 0 14px;
        color: var(--asset-muted);
        font-size: 16px;
    }

    @media (max-width: 950px) {
        .asset-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .asset-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .asset-page {
            padding: 10px;
        }

        .asset-summary,
        .asset-grid,
        .asset-form-grid {
            grid-template-columns: 1fr;
        }

        .asset-card-body {
            padding: 14px;
        }

        .asset-form-group.full {
            grid-column: auto;
        }

        .asset-action-panel {
            min-width: 0;
            width: 100%;
        }
    }
</style>


    @php
        $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);

        $date = fn ($value) => $value
            ? \Illuminate\Support\Carbon::parse($value)->format('d M Y')
            : '—';

        $badge = fn ($value) => str_replace('_', ' ', ucfirst($value ?? 'N/A'));

        $locationStocks = $asset->locationStocks ?? collect();

        $locationsWithStock = $locationStocks
            ->filter(fn ($stock) => (int) $stock->quantity > 0);

        $locationCount = $locationsWithStock->count();

        $displayLocation = match (true) {
            $locationCount > 1 => 'Multiple locations',
            $locationCount === 1 => $locationsWithStock->first()->location->name ?? 'Location recorded',
            default => 'Not assigned',
        };

        $movementLocations = $locations ?? collect();
        $employees = $employees ?? collect();
        $departments = $departments ?? collect();

        $totalLocationQuantity = (int) $locationsWithStock->sum('quantity');
        $today = now()->format('Y-m-d');
    @endphp

    <div class="asset-page">

        {{-- Page heading --}}
        <div class="asset-header">
            <div>
                <h2>{{ $asset->asset_name }}</h2>
                <p>
                    Asset Tag: <strong>{{ $asset->asset_tag }}</strong>
                    &nbsp; | &nbsp;
                    {{ $asset->company->name ?? 'Company not available' }}
                </p>
            </div>

            <div class="asset-actions">
                <a href="{{ route('assets.index') }}" class="asset-btn asset-btn-secondary">
                    Asset Register
                </a>

                <a href="{{ route('assets.edit', $asset) }}" class="asset-btn asset-btn-primary">
                    Edit Asset
                </a>
            </div>
        </div>

        {{-- Notifications --}}
        @if (session('success'))
            <div class="asset-notice">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="asset-notice asset-notice-error">
                <strong>Please correct the following:</strong>
                <ul style="margin:7px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Summary --}}
        <div class="asset-summary">
            <div class="asset-summary-card">
                <div class="asset-summary-label">Purchase Cost</div>
                <div class="asset-summary-value">{{ $money($asset->purchase_cost) }}</div>
            </div>

            <div class="asset-summary-card">
                <div class="asset-summary-label">Current Asset Value</div>
                <div class="asset-summary-value">{{ $money($asset->total_current_value) }}</div>
            </div>

            <div class="asset-summary-card">
                <div class="asset-summary-label">Available Quantity</div>
                <div class="asset-summary-value">{{ number_format($asset->available_quantity) }}</div>
            </div>

            <div class="asset-summary-card">
                <div class="asset-summary-label">Assigned Quantity</div>
                <div class="asset-summary-value">{{ number_format($asset->assigned_quantity) }}</div>
            </div>
        </div>

        {{-- Asset overview --}}
        <div class="asset-card">
            <div class="asset-card-header">Asset Overview</div>

            <div class="asset-card-body">
                <div class="asset-grid">
                    <div class="asset-detail">
                        <div class="asset-detail-label">Asset Name</div>
                        <div class="asset-detail-value">{{ $asset->asset_name }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Asset Tag</div>
                        <div class="asset-detail-value">{{ $asset->asset_tag }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Company</div>
                        <div class="asset-detail-value">{{ $asset->company->name ?? '—' }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Category</div>
                        <div class="asset-detail-value">{{ $asset->category->name ?? '—' }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Location</div>
                        <div class="asset-detail-value">{{ $displayLocation }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Tracking Method</div>
                        <div class="asset-detail-value">{{ $badge($asset->tracking_type) }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Manufacturer</div>
                        <div class="asset-detail-value">{{ $asset->manufacturer ?: '—' }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Model</div>
                        <div class="asset-detail-value">{{ $asset->model ?: '—' }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Serial Number</div>
                        <div class="asset-detail-value">{{ $asset->serial_number ?: '—' }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Condition</div>
                        <div class="asset-detail-value">
                            <span class="asset-badge {{ $asset->condition }}">
                                {{ $badge($asset->condition) }}
                            </span>
                        </div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Status</div>
                        <div class="asset-detail-value">
                            <span class="asset-badge {{ $asset->status }}">
                                {{ $badge($asset->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Registered On</div>
                        <div class="asset-detail-value">{{ $date($asset->created_at) }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Purchase and valuation --}}
        <div class="asset-card">
            <div class="asset-card-header">Purchase and Valuation Information</div>

            <div class="asset-card-body">
                <div class="asset-grid">
                    <div class="asset-detail">
                        <div class="asset-detail-label">Purchase Date</div>
                        <div class="asset-detail-value">{{ $date($asset->purchase_date) }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Purchase Cost Per Unit</div>
                        <div class="asset-detail-value">{{ $money($asset->purchase_cost) }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Total Purchase Value</div>
                        <div class="asset-detail-value">{{ $money($asset->total_purchase_value) }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Current Value Per Unit</div>
                        <div class="asset-detail-value">{{ $money($asset->current_value) }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Valuation Date</div>
                        <div class="asset-detail-value">{{ $date($asset->valuation_date) }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Supplier</div>
                        <div class="asset-detail-value">{{ $asset->supplier ?: '—' }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Invoice Number</div>
                        <div class="asset-detail-value">{{ $asset->invoice_number ?: '—' }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Warranty Expiry</div>
                        <div class="asset-detail-value">{{ $date($asset->warranty_expiry) }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Stock position --}}
        <div class="asset-card">
            <div class="asset-card-header">Stock Position</div>

            <div class="asset-card-body">
                <div class="asset-grid">
                    <div class="asset-detail">
                        <div class="asset-detail-label">Total Registered</div>
                        <div class="asset-detail-value">{{ number_format($asset->total_quantity) }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Available</div>
                        <div class="asset-detail-value">{{ number_format($asset->available_quantity) }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Assigned</div>
                        <div class="asset-detail-value">{{ number_format($asset->assigned_quantity) }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Under Maintenance</div>
                        <div class="asset-detail-value">{{ number_format($asset->maintenance_quantity) }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Damaged</div>
                        <div class="asset-detail-value">{{ number_format($asset->damaged_quantity) }}</div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Disposed</div>
                        <div class="asset-detail-value">{{ number_format($asset->disposed_quantity) }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Asset record correction --}}
        <div class="asset-card">
            <div class="asset-card-header">
                Correct Asset Registration
            </div>

            <div class="asset-card-body">
                <div class="asset-notice">
                    <strong>Important:</strong>
                    Use this section when an asset was registered with the
                    wrong tracking method or quantity. Every correction
                    requires a reason and is recorded in the asset movement
                    ledger.

                    Existing assigned, maintenance, damaged and disposed
                    quantities cannot be reduced or overwritten through
                    this correction process.
                </div>

                <div class="asset-grid" style="margin-bottom:18px;">
                    <div class="asset-detail">
                        <div class="asset-detail-label">Current Tracking Method</div>
                        <div class="asset-detail-value">
                            {{ $badge($asset->tracking_type) }}
                        </div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Current Registered Quantity</div>
                        <div class="asset-detail-value">
                            {{ number_format($asset->total_quantity) }}
                        </div>
                    </div>

                    <div class="asset-detail">
                        <div class="asset-detail-label">Currently Available</div>
                        <div class="asset-detail-value">
                            {{ number_format($asset->available_quantity) }}
                        </div>
                    </div>
                </div>

                <form method="POST"
                      action="{{ route('assets.correct', $asset) }}"
                      onsubmit="return confirm('Are you sure you want to correct this asset record? This action will be recorded in the movement ledger.');">

                    @csrf

                    <div class="asset-form-grid">

                        <div class="asset-form-group">
                            <label for="correction_tracking_type">
                                Correct Tracking Method
                            </label>

                            <select name="tracking_type"
                                    id="correction_tracking_type"
                                    class="asset-form-control"
                                    required>

                                <option value="individual"
                                    {{ old('tracking_type', $asset->tracking_type) === 'individual' ? 'selected' : '' }}>
                                    Individual Asset
                                </option>

                                <option value="quantity"
                                    {{ old('tracking_type', $asset->tracking_type) === 'quantity' ? 'selected' : '' }}>
                                    Quantity Based
                                </option>
                            </select>

                            <div class="asset-help">
                                Individual tracking is for individually
                                identified assets. Quantity tracking is for
                                assets managed as stock.
                            </div>

                            @error('tracking_type')
                                <div class="asset-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="asset-form-group">
                            <label for="correction_total_quantity">
                                Correct Registered Quantity
                            </label>

                            <input type="number"
                                   name="total_quantity"
                                   id="correction_total_quantity"
                                   class="asset-form-control"
                                   min="1"
                                   step="1"
                                   value="{{ old('total_quantity', $asset->total_quantity) }}"
                                   required>

                            <div class="asset-help">
                                Current quantity:
                                {{ number_format($asset->total_quantity) }}.
                                Enter the correct total quantity.
                            </div>

                            @error('total_quantity')
                                <div class="asset-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="asset-form-group full">
                            <label for="adjustment_location_id">
                                Location for Quantity Adjustment
                            </label>

                            <select name="adjustment_location_id"
                                    id="adjustment_location_id"
                                    class="asset-form-control">

                                <option value="">Use the existing/default location</option>

                                @foreach ($movementLocations as $location)
                                    <option value="{{ $location->id }}"
                                        {{ (string) old('adjustment_location_id') === (string) $location->id ? 'selected' : '' }}>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>

                            <div class="asset-help">
                                Required when the available quantity needs
                                to be increased and the system cannot determine
                                which location should receive the additional stock.
                            </div>

                            @error('adjustment_location_id')
                                <div class="asset-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="asset-form-group full">
                            <label for="correction_reason">
                                Reason for Correction
                            </label>

                            <textarea name="reason"
                                      id="correction_reason"
                                      class="asset-form-control"
                                      rows="4"
                                      minlength="5"
                                      maxlength="2000"
                                      required
                                      placeholder="Explain why this asset record needs correction. For example: Supplier delivered 10 laptops, but the original registration incorrectly recorded only 1.">{{ old('reason') }}</textarea>

                            @error('reason')
                                <div class="asset-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="asset-form-actions">
                        <button type="submit"
                                class="asset-btn asset-btn-primary">
                            Record Asset Correction
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Issue asset --}}
        <div class="asset-card">
            <div class="asset-card-header">Issue Asset to Employee or Department</div>

            <div class="asset-card-body">
                <div class="asset-notice">
                    Issue available assets to an employee or department. Select only one destination.
                    The available quantity will decrease and the assigned quantity will increase.
                </div>

                @if ((int) $asset->available_quantity > 0)
                    <form method="POST" action="{{ route('assets.issue', $asset) }}">
                        @csrf

                        <div class="asset-form-grid">
                            <div class="asset-form-group">
                                <label for="issue_employee_id">Employee</label>
                                <select name="employee_id" id="issue_employee_id" class="asset-form-control">
                                    <option value="">Select employee (optional)</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}"
                                            {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('employee_id')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group">
                                <label for="issue_department_id">Department</label>
                                <select name="department_id" id="issue_department_id" class="asset-form-control">
                                    <option value="">Select department (optional)</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}"
                                            {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                                <div class="asset-help">Choose an employee OR a department, not both.</div>
                            </div>

                            <div class="asset-form-group">
                                <label for="issue_quantity">Quantity to Issue</label>
                                <input
                                    type="number"
                                    name="quantity"
                                    id="issue_quantity"
                                    class="asset-form-control"
                                    min="1"
                                    max="{{ $asset->available_quantity }}"
                                    step="1"
                                    value="{{ old('quantity', 1) }}"
                                    required
                                >
                                <div class="asset-help">
                                    Available quantity: {{ number_format($asset->available_quantity) }}
                                </div>
                                @error('quantity')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group">
                                <label for="issued_at">Issue Date</label>
                                <input
                                    type="date"
                                    name="issued_at"
                                    id="issued_at"
                                    class="asset-form-control"
                                    value="{{ old('issued_at', $today) }}"
                                    required
                                >
                                @error('issued_at')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group">
                                <label for="expected_return_at">Expected Return Date</label>
                                <input
                                    type="date"
                                    name="expected_return_at"
                                    id="expected_return_at"
                                    class="asset-form-control"
                                    value="{{ old('expected_return_at') }}"
                                >
                                @error('expected_return_at')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group">
                                <label for="condition_on_issue">Condition at Issue</label>
                                <select name="condition_on_issue" id="condition_on_issue" class="asset-form-control" required>
                                    <option value="good" {{ old('condition_on_issue', 'good') === 'good' ? 'selected' : '' }}>Good</option>
                                    <option value="fair" {{ old('condition_on_issue') === 'fair' ? 'selected' : '' }}>Fair</option>
                                    <option value="poor" {{ old('condition_on_issue') === 'poor' ? 'selected' : '' }}>Poor</option>
                                </select>
                                @error('condition_on_issue')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group full">
                                <label for="issue_notes">Notes</label>
                                <textarea
                                    name="notes"
                                    id="issue_notes"
                                    class="asset-form-control"
                                    rows="3"
                                    placeholder="Optional issue notes..."
                                >{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="asset-form-actions">
                            <button type="submit" class="asset-btn asset-btn-primary">
                                Record Asset Issue
                            </button>
                        </div>
                    </form>
                @else
                    <div class="asset-empty">
                        There is currently no available quantity to issue.
                    </div>
                @endif
            </div>
        </div>

        {{-- Location balances --}}
        <div class="asset-card">
            <div class="asset-card-header">Quantity Available at Each Location</div>

            <div class="asset-card-body">
                <div class="asset-notice">
                    These balances show how the asset quantity is distributed between locations.
                    Moving part of the quantity updates these balances without changing the total registered asset quantity.
                </div>

                <div class="asset-table-wrap">
                    <table class="asset-table">
                        <thead>
                            <tr>
                                <th>Location</th>
                                <th>Quantity at Location</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($locationsWithStock as $stock)
                                <tr>
                                    <td>{{ $stock->location->name ?? 'Location unavailable' }}</td>
                                    <td><strong>{{ number_format($stock->quantity) }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="asset-empty">
                                        No location balances have been recorded for this asset.
                                        Assign an initial location before moving quantities.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($locationsWithStock->isNotEmpty())
                            <tfoot>
                                <tr>
                                    <th>Total quantity across locations</th>
                                    <th>{{ number_format($totalLocationQuantity) }}</th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        {{-- Move between locations --}}
        <div class="asset-card">
            <div class="asset-card-header">Move Asset Quantity to Another Location</div>

            <div class="asset-card-body">
                <div class="asset-notice">
                    Select the source location, destination location and quantity to move.
                    The quantity at the source will decrease and the destination quantity will increase.
                </div>

                @if ($locationsWithStock->isNotEmpty() && $movementLocations->isNotEmpty())
                    <form method="POST" action="{{ route('assets.move-location', $asset) }}">
                        @csrf

                        <div class="asset-form-grid">
                            <div class="asset-form-group">
                                <label for="source_location_id">From Location</label>
                                <select name="source_location_id" id="source_location_id" class="asset-form-control" required>
                                    <option value="">Select source location</option>
                                    @foreach ($locationsWithStock as $stock)
                                        <option
                                            value="{{ $stock->asset_location_id }}"
                                            data-quantity="{{ $stock->quantity }}"
                                            {{ old('source_location_id') == $stock->asset_location_id ? 'selected' : '' }}
                                        >
                                            {{ $stock->location->name ?? 'Location unavailable' }}
                                            ({{ number_format($stock->quantity) }} available)
                                        </option>
                                    @endforeach
                                </select>
                                @error('source_location_id')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group">
                                <label for="destination_location_id">To Location</label>
                                <select name="destination_location_id" id="destination_location_id" class="asset-form-control" required>
                                    <option value="">Select destination location</option>
                                    @foreach ($movementLocations as $location)
                                        <option
                                            value="{{ $location->id }}"
                                            {{ old('destination_location_id') == $location->id ? 'selected' : '' }}
                                        >
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('destination_location_id')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group">
                                <label for="quantity">Quantity to Move</label>
                                <input
                                    type="number"
                                    name="quantity"
                                    id="quantity"
                                    class="asset-form-control"
                                    min="1"
                                    step="1"
                                    value="{{ old('quantity', 1) }}"
                                    required
                                >
                                <div class="asset-help" id="source-quantity-help">
                                    Choose a source location to see its available quantity.
                                </div>
                                @error('quantity')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group">
                                <label for="movement_date">Movement Date</label>
                                <input
                                    type="date"
                                    name="movement_date"
                                    id="movement_date"
                                    class="asset-form-control"
                                    value="{{ old('movement_date', $today) }}"
                                    required
                                >
                                @error('movement_date')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group full">
                                <label for="reason">Reason for Movement</label>
                                <textarea
                                    name="reason"
                                    id="reason"
                                    class="asset-form-control"
                                    rows="3"
                                    placeholder="Enter the reason for moving this quantity..."
                                >{{ old('reason') }}</textarea>
                                @error('reason')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="asset-form-actions">
                            <button type="submit" class="asset-btn asset-btn-primary">
                                Record Location Movement
                            </button>
                        </div>
                    </form>
                @elseif ($locationsWithStock->isEmpty())
                    <div class="asset-empty">
                        This asset does not currently have a recorded location balance.
                        Assign an initial location before recording a movement.
                    </div>
                @else
                    <div class="asset-empty">
                        No company locations are available for the movement destination.
                    </div>
                @endif
            </div>
        </div>

        {{-- Maintenance initiation --}}
        <div class="asset-card">
            <div class="asset-card-header">Send Asset for Maintenance</div>

            <div class="asset-card-body">
                <div class="asset-notice">
                    Record repairs, servicing or inspection. The quantity sent for maintenance will be
                    removed from available stock until the maintenance record is completed.
                </div>

                @if ((int) $asset->available_quantity > 0)
                    <form method="POST" action="{{ route('assets.maintenance.start', $asset) }}">
                        @csrf

                        <div class="asset-form-grid">
                            <div class="asset-form-group">
                                <label for="maintenance_quantity">Quantity</label>
                                <input
                                    type="number"
                                    name="quantity"
                                    id="maintenance_quantity"
                                    class="asset-form-control"
                                    min="1"
                                    max="{{ $asset->available_quantity }}"
                                    step="1"
                                    value="{{ old('quantity', 1) }}"
                                    required
                                >
                                <div class="asset-help">
                                    Available quantity: {{ number_format($asset->available_quantity) }}
                                </div>
                                @error('quantity')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group">
                                <label for="maintenance_type">Maintenance Type</label>
                                <select name="maintenance_type" id="maintenance_type" class="asset-form-control" required>
                                    <option value="repair" {{ old('maintenance_type', 'repair') === 'repair' ? 'selected' : '' }}>Repair</option>
                                    <option value="servicing" {{ old('maintenance_type') === 'servicing' ? 'selected' : '' }}>Servicing</option>
                                    <option value="inspection" {{ old('maintenance_type') === 'inspection' ? 'selected' : '' }}>Inspection</option>
                                    <option value="replacement" {{ old('maintenance_type') === 'replacement' ? 'selected' : '' }}>Replacement</option>
                                    <option value="other" {{ old('maintenance_type') === 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('maintenance_type')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group full">
                                <label for="issue_description">Issue / Work Required</label>
                                <textarea
                                    name="issue_description"
                                    id="issue_description"
                                    class="asset-form-control"
                                    rows="3"
                                    required
                                    placeholder="Describe the problem or maintenance work required..."
                                >{{ old('issue_description') }}</textarea>
                                @error('issue_description')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group">
                                <label for="service_provider">Service Provider</label>
                                <input
                                    type="text"
                                    name="service_provider"
                                    id="service_provider"
                                    class="asset-form-control"
                                    value="{{ old('service_provider') }}"
                                    placeholder="Company or technician"
                                >
                                @error('service_provider')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group">
                                <label for="start_date">Start Date</label>
                                <input
                                    type="date"
                                    name="start_date"
                                    id="start_date"
                                    class="asset-form-control"
                                    value="{{ old('start_date', $today) }}"
                                    required
                                >
                                @error('start_date')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group">
                                <label for="expected_completion_date">Expected Completion Date</label>
                                <input
                                    type="date"
                                    name="expected_completion_date"
                                    id="expected_completion_date"
                                    class="asset-form-control"
                                    value="{{ old('expected_completion_date') }}"
                                >
                                @error('expected_completion_date')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group">
                                <label for="condition_before">Condition Before Maintenance</label>
                                <select name="condition_before" id="condition_before" class="asset-form-control">
                                    <option value="">Select condition</option>
                                    <option value="good" {{ old('condition_before') === 'good' ? 'selected' : '' }}>Good</option>
                                    <option value="fair" {{ old('condition_before') === 'fair' ? 'selected' : '' }}>Fair</option>
                                    <option value="poor" {{ old('condition_before') === 'poor' ? 'selected' : '' }}>Poor</option>
                                    <option value="damaged" {{ old('condition_before') === 'damaged' ? 'selected' : '' }}>Damaged</option>
                                </select>
                                @error('condition_before')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group">
                                <label for="maintenance_cost">Estimated Maintenance Cost (KES)</label>
                                <input
                                    type="number"
                                    name="maintenance_cost"
                                    id="maintenance_cost"
                                    class="asset-form-control"
                                    min="0"
                                    step="0.01"
                                    value="{{ old('maintenance_cost', 0) }}"
                                >
                                @error('maintenance_cost')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="asset-form-group full">
                                <label for="maintenance_notes">Notes</label>
                                <textarea
                                    name="notes"
                                    id="maintenance_notes"
                                    class="asset-form-control"
                                    rows="3"
                                    placeholder="Additional maintenance notes..."
                                >{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="asset-form-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="asset-form-actions">
                            <button type="submit" class="asset-btn asset-btn-primary">
                                Record Maintenance
                            </button>
                        </div>
                    </form>
                @else
                    <div class="asset-empty">
                        There is no available quantity to send for maintenance.
                    </div>
                @endif
            </div>
        </div>

        {{-- Description and notes --}}
        @if ($asset->description || $asset->notes)
            <div class="asset-card">
                <div class="asset-card-header">Description and Internal Notes</div>

                <div class="asset-card-body">
                    @if ($asset->description)
                        <div style="margin-bottom:16px;">
                            <div class="asset-detail-label">Description</div>
                            <div>{{ $asset->description }}</div>
                        </div>
                    @endif

                    @if ($asset->notes)
                        <div>
                            <div class="asset-detail-label">Internal Notes</div>
                            <div>{{ $asset->notes }}</div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Assignment history and actions --}}
        <div class="asset-card">
            <div class="asset-card-header">Asset Assignment History and Returns</div>

            <div class="asset-card-body">
                <p class="asset-section-note">
                    View who currently holds the asset. Use the action controls to record returns or transfer custody.
                </p>

                <div class="asset-table-wrap">
                    <table class="asset-table">
                        <thead>
                            <tr>
                                <th>Issued Date</th>
                                <th>Assigned To</th>
                                <th>Department</th>
                                <th>Issued</th>
                                <th>Returned</th>
                                <th>Outstanding</th>
                                <th>Expected Return</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($asset->assignments as $assignment)
                                @php
                                    $outstanding = max(
                                        0,
                                        (int) $assignment->quantity - (int) $assignment->quantity_returned
                                    );
                                @endphp

                                <tr>
                                    <td>{{ $date($assignment->issued_at) }}</td>
                                    <td>{{ $assignment->employee->name ?? '—' }}</td>
                                    <td>{{ $assignment->department->name ?? '—' }}</td>
                                    <td>{{ number_format($assignment->quantity) }}</td>
                                    <td>{{ number_format($assignment->quantity_returned) }}</td>
                                    <td><strong>{{ number_format($outstanding) }}</strong></td>
                                    <td>{{ $date($assignment->expected_return_at) }}</td>
                                    <td>
                                        <span class="asset-badge {{ $assignment->status }}">
                                            {{ $badge($assignment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($outstanding > 0)
                                            <div class="asset-inline-actions">
                                                <details class="asset-action-details">
                                                    <summary>Return asset</summary>

                                                    <div class="asset-action-panel">
                                                        <form method="POST" action="{{ route('assets.assignments.return', $assignment) }}">
                                                            @csrf

                                                            <div class="asset-form-group">
                                                                <label>Quantity to Return</label>
                                                                <input
                                                                    type="number"
                                                                    name="quantity"
                                                                    class="asset-form-control"
                                                                    min="1"
                                                                    max="{{ $outstanding }}"
                                                                    value="{{ $outstanding }}"
                                                                    required
                                                                >
                                                            </div>

                                                            <div class="asset-form-group">
                                                                <label>Condition on Return</label>
                                                                <select name="condition_on_return" class="asset-form-control" required>
                                                                    <option value="good">Good</option>
                                                                    <option value="fair">Fair</option>
                                                                    <option value="poor">Poor</option>
                                                                    <option value="damaged">Damaged</option>
                                                                </select>
                                                            </div>

                                                            <div class="asset-form-group">
                                                                <label>Return Date</label>
                                                                <input
                                                                    type="date"
                                                                    name="returned_at"
                                                                    class="asset-form-control"
                                                                    value="{{ $today }}"
                                                                    required
                                                                >
                                                            </div>

                                                            <div class="asset-form-group">
                                                                <label>Notes</label>
                                                                <textarea
                                                                    name="notes"
                                                                    class="asset-form-control"
                                                                    rows="2"
                                                                ></textarea>
                                                            </div>

                                                            <button type="submit" class="asset-btn asset-btn-primary">
                                                                Confirm Return
                                                            </button>
                                                        </form>
                                                    </div>
                                                </details>

                                                <details class="asset-action-details">
                                                    <summary>Transfer custody</summary>

                                                    <div class="asset-action-panel">
                                                        <form method="POST" action="{{ route('assets.assignments.transfer', $assignment) }}">
                                                            @csrf

                                                            <div class="asset-form-group">
                                                                <label>Destination Employee</label>
                                                                <select name="to_employee_id" class="asset-form-control">
                                                                    <option value="">Select employee (optional)</option>
                                                                    @foreach ($employees as $employee)
                                                                        <option value="{{ $employee->id }}">
                                                                            {{ $employee->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div class="asset-form-group">
                                                                <label>Destination Department</label>
                                                                <select name="to_department_id" class="asset-form-control">
                                                                    <option value="">Select department (optional)</option>
                                                                    @foreach ($departments as $department)
                                                                        <option value="{{ $department->id }}">
                                                                            {{ $department->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <div class="asset-help">
                                                                    Choose an employee OR a department.
                                                                </div>
                                                            </div>

                                                            <div class="asset-form-group">
                                                                <label>Quantity to Transfer</label>
                                                                <input
                                                                    type="number"
                                                                    name="quantity"
                                                                    class="asset-form-control"
                                                                    min="1"
                                                                    max="{{ $outstanding }}"
                                                                    value="{{ $outstanding }}"
                                                                    required
                                                                >
                                                            </div>

                                                            <div class="asset-form-group">
                                                                <label>Transfer Date</label>
                                                                <input
                                                                    type="date"
                                                                    name="transfer_date"
                                                                    class="asset-form-control"
                                                                    value="{{ $today }}"
                                                                    required
                                                                >
                                                            </div>

                                                            <div class="asset-form-group">
                                                                <label>Reason</label>
                                                                <input
                                                                    type="text"
                                                                    name="reason"
                                                                    class="asset-form-control"
                                                                    required
                                                                    placeholder="Reason for transfer"
                                                                >
                                                            </div>

                                                            <div class="asset-form-group">
                                                                <label>Notes</label>
                                                                <textarea
                                                                    name="notes"
                                                                    class="asset-form-control"
                                                                    rows="2"
                                                                ></textarea>
                                                            </div>

                                                            <button type="submit" class="asset-btn asset-btn-primary">
                                                                Confirm Transfer
                                                            </button>
                                                        </form>
                                                    </div>
                                                </details>
                                            </div>
                                        @else
                                            <span class="asset-help">No outstanding quantity</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="asset-empty">No assignment records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Transfer history --}}
        <div class="asset-card">
            <div class="asset-card-header">Transfer History</div>

            <div class="asset-table-wrap">
                <table class="asset-table">
                    <thead>
                        <tr>
                            <th>Transfer Date</th>
                            <th>From Employee</th>
                            <th>To Employee</th>
                            <th>From Location</th>
                            <th>To Location</th>
                            <th>Quantity</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($asset->transfers as $transfer)
                            <tr>
                                <td>{{ $date($transfer->transfer_date) }}</td>
                                <td>{{ $transfer->fromEmployee->name ?? '—' }}</td>
                                <td>{{ $transfer->toEmployee->name ?? '—' }}</td>
                                <td>{{ $transfer->fromLocation->name ?? '—' }}</td>
                                <td>{{ $transfer->toLocation->name ?? '—' }}</td>
                                <td>{{ number_format($transfer->quantity) }}</td>
                                <td>
                                    <span class="asset-badge {{ $transfer->status }}">
                                        {{ $badge($transfer->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="asset-empty">No transfer records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Maintenance history and completion --}}
        <div class="asset-card">
            <div class="asset-card-header">Maintenance History and Completion</div>

            <div class="asset-card-body">
                <div class="asset-table-wrap">
                    <table class="asset-table">
                        <thead>
                            <tr>
                                <th>Start Date</th>
                                <th>Maintenance Type</th>
                                <th>Issue</th>
                                <th>Service Provider</th>
                                <th>Quantity</th>
                                <th>Cost</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($asset->maintenanceRecords as $maintenance)
                                <tr>
                                    <td>{{ $date($maintenance->start_date) }}</td>
                                    <td>{{ $badge($maintenance->maintenance_type) }}</td>
                                    <td>{{ $maintenance->issue_description ?: '—' }}</td>
                                    <td>{{ $maintenance->service_provider ?: '—' }}</td>
                                    <td>{{ number_format($maintenance->quantity) }}</td>
                                    <td>{{ $money($maintenance->maintenance_cost) }}</td>
                                    <td>
                                        <span class="asset-badge {{ $maintenance->status }}">
                                            {{ $badge($maintenance->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if (!in_array($maintenance->status, ['completed', 'cancelled'], true))
                                            <details class="asset-action-details">
                                                <summary>Complete maintenance</summary>

                                                <div class="asset-action-panel">
                                                    <form method="POST" action="{{ route('assets.maintenance.complete', $maintenance) }}">
                                                        @csrf

                                                        <div class="asset-form-group">
                                                            <label>Condition After Maintenance</label>
                                                            <select name="condition_after" class="asset-form-control" required>
                                                                <option value="good">Good</option>
                                                                <option value="fair">Fair</option>
                                                                <option value="poor">Poor</option>
                                                                <option value="damaged">Damaged</option>
                                                            </select>
                                                        </div>

                                                        <div class="asset-form-group">
                                                            <label>Completion Date</label>
                                                            <input
                                                                type="date"
                                                                name="completed_at"
                                                                class="asset-form-control"
                                                                value="{{ $today }}"
                                                                required
                                                            >
                                                        </div>

                                                        <div class="asset-form-group">
                                                            <label>Final Maintenance Cost (KES)</label>
                                                            <input
                                                                type="number"
                                                                name="maintenance_cost"
                                                                class="asset-form-control"
                                                                min="0"
                                                                step="0.01"
                                                                value="{{ $maintenance->maintenance_cost ?? 0 }}"
                                                            >
                                                        </div>

                                                        <div class="asset-form-group">
                                                            <label>Completion Notes</label>
                                                            <textarea
                                                                name="notes"
                                                                class="asset-form-control"
                                                                rows="2"
                                                            ></textarea>
                                                        </div>

                                                        <button type="submit" class="asset-btn asset-btn-primary">
                                                            Complete Maintenance
                                                        </button>
                                                    </form>
                                                </div>
                                            </details>
                                        @else
                                            <span class="asset-help">No action required</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="asset-empty">No maintenance records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Disposal history --}}
        <div class="asset-card">
            <div class="asset-card-header">Disposal History</div>

            <div class="asset-table-wrap">
                <table class="asset-table">
                    <thead>
                        <tr>
                            <th>Disposal Date</th>
                            <th>Method</th>
                            <th>Reason</th>
                            <th>Quantity</th>
                            <th>Disposal Value</th>
                            <th>Proceeds</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($asset->disposals as $disposal)
                            <tr>
                                <td>{{ $date($disposal->disposal_date) }}</td>
                                <td>{{ $badge($disposal->disposal_method) }}</td>
                                <td>{{ $disposal->reason ?: '—' }}</td>
                                <td>{{ number_format($disposal->quantity) }}</td>
                                <td>{{ $money($disposal->total_value_at_disposal) }}</td>
                                <td>{{ $money($disposal->proceeds) }}</td>
                                <td>
                                    <span class="asset-badge {{ $disposal->status }}">
                                        {{ $badge($disposal->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="asset-empty">No disposal records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Movement ledger --}}
        <div class="asset-card">
            <div class="asset-card-header">Asset Movement Ledger</div>

            <div class="asset-table-wrap">
                <table class="asset-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Movement</th>
                            <th>Quantity</th>
                            <th>From Location</th>
                            <th>To Location</th>
                            <th>Reason</th>
                            <th>From Status</th>
                            <th>To Status</th>
                            <th>Value</th>
                            <th>Performed By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($asset->movements as $movement)
                            <tr>
                                <td>{{ $date($movement->movement_date) }}</td>
                                <td>{{ $badge($movement->movement_type) }}</td>
                                <td>{{ number_format($movement->quantity) }}</td>
                                <td>{{ $movement->fromLocation->name ?? '—' }}</td>
                                <td>{{ $movement->toLocation->name ?? '—' }}</td>
                                <td>{{ data_get($movement->metadata, 'reason') ?: '—' }}</td>
                                <td>
                                    {{ $movement->from_status ? $badge($movement->from_status) : '—' }}
                                </td>
                                <td>
                                    {{ $movement->to_status ? $badge($movement->to_status) : '—' }}
                                </td>
                                <td>{{ $money($movement->total_value) }}</td>
                                <td>{{ $movement->performedBy->name ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="asset-empty">
                                    No movement records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Location movement quantity limit.
            const source = document.getElementById('source_location_id');
            const destination = document.getElementById('destination_location_id');
            const quantity = document.getElementById('quantity');
            const help = document.getElementById('source-quantity-help');

            if (source && quantity && help) {
                function updateSourceQuantity() {
                    const selected = source.options[source.selectedIndex];
                    const available = selected
                        ? parseInt(selected.dataset.quantity || '0', 10)
                        : 0;

                    if (available > 0) {
                        quantity.max = available;
                        help.textContent = 'Maximum quantity you can move from this location: ' + available + '.';

                        if (parseInt(quantity.value || '0', 10) > available) {
                            quantity.value = available;
                        }
                    } else {
                        quantity.removeAttribute('max');
                        help.textContent = 'Choose a source location to see its available quantity.';
                    }

                    if (destination && source.value) {
                        Array.from(destination.options).forEach(function (option) {
                            option.disabled = option.value !== '' && option.value === source.value;
                        });

                        if (destination.value === source.value) {
                            destination.value = '';
                        }
                    }
                }

                source.addEventListener('change', updateSourceQuantity);
                updateSourceQuantity();
            }

            // Prevent selecting both an employee and department when issuing.
            const issueEmployee = document.getElementById('issue_employee_id');
            const issueDepartment = document.getElementById('issue_department_id');

            if (issueEmployee && issueDepartment) {
                issueEmployee.addEventListener('change', function () {
                    if (this.value) {
                        issueDepartment.value = '';
                    }
                });

                issueDepartment.addEventListener('change', function () {
                    if (this.value) {
                        issueEmployee.value = '';
                    }
                });
            }

            // Prevent selecting both destinations in each custody transfer form.
            document.querySelectorAll('.asset-action-panel form').forEach(function (form) {
                const employee = form.querySelector('[name="to_employee_id"]');
                const department = form.querySelector('[name="to_department_id"]');

                if (employee && department) {
                    employee.addEventListener('change', function () {
                        if (this.value) {
                            department.value = '';
                        }
                    });

                    department.addEventListener('change', function () {
                        if (this.value) {
                            employee.value = '';
                        }
                    });
                }
            });
        });
    </script>
</x-app-layout>