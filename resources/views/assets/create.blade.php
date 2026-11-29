<x-app-layout>

@section('content')
@php
    $isSuperAdmin = auth()->user()->isSuperAdmin();
@endphp

<style>
    :root {
        --asset-primary: #0d4154;
        --asset-primary-dark: #092f3d;
        --asset-border: #dce4e8;
        --asset-muted: #64748b;
        --asset-bg: #f5f8fa;
    }

    .asset-page {
        width: 100%;
        padding: 18px;
        font-size: 16px;
        color: #243746;
    }

    .asset-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .asset-header h2 {
        margin: 0;
        color: var(--asset-primary);
        font-size: 23px;
        font-weight: 700;
    }

    .asset-header p {
        margin: 5px 0 0;
        color: var(--asset-muted);
        font-size: 15px;
    }

    .asset-card {
        background: #fff;
        border: 1px solid var(--asset-border);
        border-radius: 10px;
        margin-bottom: 18px;
        overflow: hidden;
    }

    .asset-card-header {
        padding: 15px 18px;
        background: var(--asset-bg);
        border-bottom: 1px solid var(--asset-border);
        color: var(--asset-primary);
        font-weight: 700;
    }

    .asset-card-body {
        padding: 20px;
    }

    .asset-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .asset-field {
        min-width: 0;
    }

    .asset-field.full {
        grid-column: 1 / -1;
    }

    .asset-field label {
        display: block;
        margin-bottom: 7px;
        font-weight: 600;
        color: #34495e;
        font-size: 15px;
    }

    .asset-field label span {
        color: #dc3545;
    }

    .asset-control {
        width: 100%;
        min-height: 43px;
        padding: 9px 12px;
        border: 1px solid #cbd5df;
        border-radius: 6px;
        background: #fff;
        color: #243746;
        font-size: 16px;
        box-sizing: border-box;
    }

    .asset-control:focus {
        outline: none;
        border-color: var(--asset-primary);
        box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
    }

    .asset-control[readonly] {
        background: #f1f5f9;
        color: #64748b;
    }

    textarea.asset-control {
        min-height: 95px;
        resize: vertical;
    }

    .asset-help {
        display: block;
        margin-top: 5px;
        color: var(--asset-muted);
        font-size: 13px;
        line-height: 1.5;
    }

    .asset-error {
        display: block;
        color: #dc3545;
        margin-top: 5px;
        font-size: 13px;
    }

    .asset-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 18px 20px;
        border-top: 1px solid var(--asset-border);
        background: #fff;
    }

    .asset-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 9px 17px;
        border-radius: 6px;
        text-decoration: none;
        border: 1px solid transparent;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
    }

    .asset-btn-primary {
        background: var(--asset-primary);
        color: #fff;
    }

    .asset-btn-primary:hover {
        background: var(--asset-primary-dark);
        color: #fff;
    }

    .asset-btn-secondary {
        background: #fff;
        border-color: var(--asset-border);
        color: #34495e;
    }

    .asset-alert {
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 7px;
        background: #fff3f3;
        border: 1px solid #f1caca;
        color: #9b2525;
    }

    .asset-info {
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 7px;
        background: #f0f6f8;
        border: 1px solid #d5e4e9;
        color: #32515c;
        font-size: 14px;
        line-height: 1.6;
    }

    @media (max-width: 700px) {
        .asset-page {
            padding: 10px;
        }

        .asset-grid {
            grid-template-columns: 1fr;
        }

        .asset-field.full {
            grid-column: auto;
        }

        .asset-card-body {
            padding: 14px;
        }
    }
</style>

<div class="asset-page">

    <div class="asset-header">
        <div>
            <h2>Register New Asset</h2>
            <p>Record a company asset and its initial purchase and stock details.</p>
        </div>

        <a href="{{ route('assets.index') }}" class="asset-btn asset-btn-secondary">
            Back to Asset Register
        </a>
    </div>

    @if ($errors->any())
        <div class="asset-alert">
            <strong>Please correct the following errors:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="asset-info">
        <strong>Important:</strong> Choose the correct tracking method before registering an asset.
        Individual tracking is for separately identifiable items. Quantity-based tracking is for
        identical items managed together as stock.
    </div>

    <form action="{{ route('assets.store') }}" method="POST">
        @csrf

        <div class="asset-card">
            <div class="asset-card-header">1. Company and Asset Classification</div>

            <div class="asset-card-body">
                <div class="asset-grid">

                    @if ($isSuperAdmin)
                        <div class="asset-field">
                            <label for="company_id">Company <span>*</span></label>
                            <select name="company_id" id="company_id" class="asset-control" required>
                                <option value="">Select company</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ (string) old('company_id', $companyId) === (string) $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('company_id')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>
                    @endif

                    <div class="asset-field">
                        <label for="asset_category_id">Asset Category <span>*</span></label>
                        <select name="asset_category_id" id="asset_category_id" class="asset-control" required>
                            <option value="">Select category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    data-company-id="{{ $category->company_id }}"
                                    {{ (string) old('asset_category_id') === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('asset_category_id')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field">
                        <label for="asset_location_id">Asset Location</label>
                        <select name="asset_location_id" id="asset_location_id" class="asset-control">
                            <option value="">Select location (optional)</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}"
                                    data-company-id="{{ $location->company_id }}"
                                    {{ (string) old('asset_location_id') === (string) $location->id ? 'selected' : '' }}>
                                    {{ $location->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('asset_location_id')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field">
                        <label for="tracking_type">Tracking Method <span>*</span></label>

                        <select name="tracking_type" id="tracking_type" class="asset-control" required>
                            <option value="">Choose tracking method</option>
                            <option value="individual"
                                {{ old('tracking_type') === 'individual' ? 'selected' : '' }}>
                                Individual Asset
                            </option>
                            <option value="quantity"
                                {{ old('tracking_type') === 'quantity' ? 'selected' : '' }}>
                                Quantity Based
                            </option>
                        </select>

                        <small class="asset-help" id="tracking-help">
                            Select how this asset should be tracked.
                        </small>

                        @error('tracking_type')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        <div class="asset-card">
            <div class="asset-card-header">2. Asset Identification</div>

            <div class="asset-card-body">
                <div class="asset-grid">

                    <div class="asset-field">
                        <label for="asset_tag">Asset Tag / Reference <span>*</span></label>
                        <input type="text" name="asset_tag" id="asset_tag"
                               class="asset-control" value="{{ old('asset_tag') }}"
                               placeholder="e.g. AST-0001" required>
                        @error('asset_tag')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field">
                        <label for="asset_name">Asset Name <span>*</span></label>
                        <input type="text" name="asset_name" id="asset_name"
                               class="asset-control" value="{{ old('asset_name') }}"
                               placeholder="e.g. HP Laptop" required>
                        @error('asset_name')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field">
                        <label for="manufacturer">Manufacturer</label>
                        <input type="text" name="manufacturer" id="manufacturer"
                               class="asset-control" value="{{ old('manufacturer') }}"
                               placeholder="e.g. HP, Dell, Samsung">
                        @error('manufacturer')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field">
                        <label for="model">Model</label>
                        <input type="text" name="model" id="model"
                               class="asset-control" value="{{ old('model') }}"
                               placeholder="Enter model">
                        @error('model')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field">
                        <label for="serial_number">Serial Number</label>
                        <input type="text" name="serial_number" id="serial_number"
                               class="asset-control" value="{{ old('serial_number') }}"
                               placeholder="Enter serial number">
                        <small class="asset-help">
                            For individually tracked assets, enter the item's unique serial number where available.
                            For quantity-based stock, leave blank if the units are managed together.
                        </small>
                        @error('serial_number')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field">
                        <label for="condition">Asset Condition <span>*</span></label>
                        <select name="condition" id="condition" class="asset-control" required>
                            @foreach (['good' => 'Good', 'fair' => 'Fair', 'poor' => 'Poor', 'damaged' => 'Damaged'] as $value => $label)
                                <option value="{{ $value }}"
                                    {{ old('condition', 'good') === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('condition')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        <div class="asset-card">
            <div class="asset-card-header">3. Purchase and Financial Information</div>

            <div class="asset-card-body">
                <div class="asset-grid">

                    <div class="asset-field">
                        <label for="purchase_date">Purchase Date</label>
                        <input type="date" name="purchase_date" id="purchase_date"
                               class="asset-control" value="{{ old('purchase_date') }}">
                        @error('purchase_date')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field">
                        <label for="purchase_cost">Purchase Cost (KES)</label>
                        <input type="number" name="purchase_cost" id="purchase_cost"
                               class="asset-control" value="{{ old('purchase_cost', '0.00') }}"
                               min="0" step="0.01">
                        @error('purchase_cost')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field">
                        <label for="current_value">Current Value (KES)</label>
                        <input type="number" name="current_value" id="current_value"
                               class="asset-control" value="{{ old('current_value') }}"
                               min="0" step="0.01">
                        <small class="asset-help">
                            Leave blank to use the purchase cost initially.
                        </small>
                        @error('current_value')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field">
                        <label for="valuation_date">Valuation Date</label>
                        <input type="date" name="valuation_date" id="valuation_date"
                               class="asset-control" value="{{ old('valuation_date') }}">
                        @error('valuation_date')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field">
                        <label for="supplier">Supplier</label>
                        <input type="text" name="supplier" id="supplier"
                               class="asset-control" value="{{ old('supplier') }}"
                               placeholder="Supplier name">
                        @error('supplier')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field">
                        <label for="invoice_number">Invoice Number</label>
                        <input type="text" name="invoice_number" id="invoice_number"
                               class="asset-control" value="{{ old('invoice_number') }}"
                               placeholder="Supplier invoice reference">
                        @error('invoice_number')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field">
                        <label for="warranty_expiry">Warranty Expiry</label>
                        <input type="date" name="warranty_expiry" id="warranty_expiry"
                               class="asset-control" value="{{ old('warranty_expiry') }}">
                        @error('warranty_expiry')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        <div class="asset-card">
            <div class="asset-card-header">4. Initial Quantity and Description</div>

            <div class="asset-card-body">
                <div class="asset-grid">

                    <div class="asset-field">
                        <label for="total_quantity">Initial Quantity <span>*</span></label>

                        <input type="number" name="total_quantity" id="total_quantity"
                               class="asset-control"
                               value="{{ old('total_quantity', 1) }}"
                               min="1" step="1" required readonly>

                        <small class="asset-help" id="quantity-help">
                            Choose a tracking method first.
                        </small>

                        @error('total_quantity')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field full">
                        <label for="description">Asset Description</label>
                        <textarea name="description" id="description" class="asset-control"
                                  placeholder="Provide additional details about this asset">{{ old('description') }}</textarea>
                        @error('description')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="asset-field full">
                        <label for="notes">Internal Notes</label>
                        <textarea name="notes" id="notes" class="asset-control"
                                  placeholder="Any additional internal notes">{{ old('notes') }}</textarea>
                        @error('notes')
                            <span class="asset-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        <div class="asset-card">
            <div class="asset-actions">
                <a href="{{ route('assets.index') }}" class="asset-btn asset-btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="asset-btn asset-btn-primary">
                    Save Asset
                </button>
            </div>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const companySelect = document.getElementById('company_id');
    const categorySelect = document.getElementById('asset_category_id');
    const locationSelect = document.getElementById('asset_location_id');
    const trackingSelect = document.getElementById('tracking_type');
    const quantityInput = document.getElementById('total_quantity');
    const quantityHelp = document.getElementById('quantity-help');
    const trackingHelp = document.getElementById('tracking-help');
    const form = document.querySelector('form[action="{{ route('assets.store') }}"]');

    function filterCompanyOptions(select) {
        if (!select || !companySelect) return;

        const companyId = companySelect.value;

        Array.from(select.options).forEach(option => {
            if (!option.value) return;

            const matches = !companyId || option.dataset.companyId === companyId;

            option.hidden = !matches;
            option.disabled = !matches;

            if (!matches && option.selected) {
                select.value = '';
            }
        });
    }

    function updateTrackingQuantity() {
        const trackingType = trackingSelect.value;

        if (trackingType === 'individual') {
            quantityInput.value = 1;
            quantityInput.readOnly = true;

            quantityHelp.textContent =
                'Individual assets must have an initial quantity of exactly 1.';

            trackingHelp.textContent =
                'Use this for assets that are identified and tracked separately, such as individual laptops, vehicles or equipment.';

        } else if (trackingType === 'quantity') {
            quantityInput.readOnly = false;

            if (Number(quantityInput.value) < 1) {
                quantityInput.value = 1;
            }

            quantityHelp.textContent =
                'Enter the total number of identical units being registered. For example, enter 10 for ten identical laptops.';

            trackingHelp.textContent =
                'Use this for identical items managed together as stock, such as laptops of the same model, office chairs or tools.';

        } else {
            quantityInput.value = 1;
            quantityInput.readOnly = true;

            quantityHelp.textContent =
                'Choose a tracking method before entering the quantity.';

            trackingHelp.textContent =
                'Select Individual Asset or Quantity Based.';
        }
    }

    if (companySelect) {
        companySelect.addEventListener('change', function () {
            filterCompanyOptions(categorySelect);
            filterCompanyOptions(locationSelect);
        });

        filterCompanyOptions(categorySelect);
        filterCompanyOptions(locationSelect);
    }

    trackingSelect.addEventListener('change', updateTrackingQuantity);

    if (form) {
        form.addEventListener('submit', function (event) {
            if (!trackingSelect.value) {
                event.preventDefault();
                trackingSelect.focus();
                alert('Please select an asset tracking method before saving.');
                return;
            }

            if (trackingSelect.value === 'individual') {
                quantityInput.value = 1;
            }

            if (
                trackingSelect.value === 'quantity' &&
                (!Number.isInteger(Number(quantityInput.value)) ||
                    Number(quantityInput.value) < 1)
            ) {
                event.preventDefault();
                quantityInput.focus();
                alert('Please enter a valid quantity of at least 1.');
            }
        });
    }

    updateTrackingQuantity();
});
</script>



</x-app-layout>
