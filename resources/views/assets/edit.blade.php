<x-app-layout>
    <style>
        :root {
            --asset-primary: #0d4154;
            --asset-dark: #092f3d;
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
            flex-wrap: wrap;
            margin-bottom: 20px;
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
            color: #34495e;
            font-size: 15px;
            font-weight: 600;
        }

        .asset-control {
            box-sizing: border-box;
            width: 100%;
            min-height: 43px;
            padding: 9px 12px;
            border: 1px solid #cbd5df;
            border-radius: 6px;
            background: #fff;
            color: #243746;
            font-size: 16px;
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
            margin-top: 5px;
            color: #dc3545;
            font-size: 13px;
        }

        .asset-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 18px 20px;
            border-top: 1px solid var(--asset-border);
        }

        .asset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 9px 17px;
            border: 1px solid transparent;
            border-radius: 6px;
            font-size: 15px;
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
            border-color: var(--asset-border);
            color: #34495e;
        }

        .asset-alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border: 1px solid #f1caca;
            border-radius: 7px;
            background: #fff3f3;
            color: #9b2525;
        }

        .asset-info {
            padding: 13px 16px;
            margin-bottom: 18px;
            border: 1px solid #d8e6ec;
            border-radius: 7px;
            background: #f3f8fa;
            color: var(--asset-primary);
        }

        .asset-location-info {
            padding: 15px 17px;
            margin-bottom: 18px;
            border: 1px solid #dce4e8;
            border-radius: 7px;
            background: #f8fafc;
        }

        .asset-location-info strong {
            color: var(--asset-primary);
        }

        .asset-location-info p {
            margin: 5px 0 0;
            color: var(--asset-muted);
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
                <h2>Edit Asset</h2>
                <p>Update the registered asset's identification and financial information.</p>
            </div>

            <a href="{{ route('assets.show', $asset) }}"
               class="asset-btn asset-btn-secondary">
                Back to Asset Details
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
            <strong>Asset:</strong> {{ $asset->asset_name }}
            &nbsp; | &nbsp;
            <strong>Tag:</strong> {{ $asset->asset_tag }}
            &nbsp; | &nbsp;
            <strong>Tracking:</strong> {{ ucfirst($asset->tracking_type) }}
        </div>

        <div class="asset-location-info">
            <strong>Location management</strong>
            <p>
                Asset locations can no longer be changed from this editing form.
                Use the dedicated location movement process to move all or part
                of the asset quantity. This ensures every movement is recorded
                and location balances remain accurate.
            </p>
        </div>

        <form action="{{ route('assets.update', $asset) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="asset-card">
                <div class="asset-card-header">
                    1. Company and Asset Classification
                </div>

                <div class="asset-card-body">
                    <div class="asset-grid">

                        <div class="asset-field">
                            <label>Company</label>
                            <input type="text"
                                   class="asset-control"
                                   value="{{ $asset->company->name ?? 'N/A' }}"
                                   readonly>
                            <small class="asset-help">
                                Company ownership cannot be changed here.
                            </small>
                        </div>

                        <div class="asset-field">
                            <label for="asset_category_id">
                                Asset Category <span style="color:#dc3545">*</span>
                            </label>

                            <select name="asset_category_id"
                                    id="asset_category_id"
                                    class="asset-control"
                                    required>
                                <option value="">Select category</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ (string) old('asset_category_id', $asset->asset_category_id) === (string) $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                        @if (!$category->is_active)
                                            (Inactive)
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            @error('asset_category_id')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="asset-field">
                            <label>Current Location Reference</label>
                            <input type="text"
                                   class="asset-control"
                                   value="{{ $asset->location->name ?? 'Multiple locations / Not assigned' }}"
                                   readonly>

                            <small class="asset-help">
                                This is a reference only. Actual quantities at each
                                location are maintained in the location stock records.
                            </small>
                        </div>

                        <div class="asset-field">
                            <label>Tracking Method</label>
                            <input type="text"
                                   class="asset-control"
                                   value="{{ $asset->tracking_type === 'individual' ? 'Individual Asset' : 'Quantity Based' }}"
                                   readonly>

                            <small class="asset-help">
                                Tracking method is fixed after registration.
                            </small>
                        </div>

                    </div>
                </div>
            </div>

            <div class="asset-card">
                <div class="asset-card-header">
                    2. Asset Identification
                </div>

                <div class="asset-card-body">
                    <div class="asset-grid">

                        <div class="asset-field">
                            <label for="asset_tag">
                                Asset Tag / Reference <span style="color:#dc3545">*</span>
                            </label>

                            <input type="text"
                                   name="asset_tag"
                                   id="asset_tag"
                                   class="asset-control"
                                   value="{{ old('asset_tag', $asset->asset_tag) }}"
                                   required>

                            @error('asset_tag')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="asset-field">
                            <label for="asset_name">
                                Asset Name <span style="color:#dc3545">*</span>
                            </label>

                            <input type="text"
                                   name="asset_name"
                                   id="asset_name"
                                   class="asset-control"
                                   value="{{ old('asset_name', $asset->asset_name) }}"
                                   required>

                            @error('asset_name')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="asset-field">
                            <label for="manufacturer">Manufacturer</label>
                            <input type="text"
                                   name="manufacturer"
                                   id="manufacturer"
                                   class="asset-control"
                                   value="{{ old('manufacturer', $asset->manufacturer) }}">

                            @error('manufacturer')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="asset-field">
                            <label for="model">Model</label>
                            <input type="text"
                                   name="model"
                                   id="model"
                                   class="asset-control"
                                   value="{{ old('model', $asset->model) }}">

                            @error('model')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="asset-field">
                            <label for="serial_number">Serial Number</label>
                            <input type="text"
                                   name="serial_number"
                                   id="serial_number"
                                   class="asset-control"
                                   value="{{ old('serial_number', $asset->serial_number) }}">

                            @error('serial_number')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="asset-field">
                            <label for="condition">
                                Asset Condition <span style="color:#dc3545">*</span>
                            </label>

                            <select name="condition"
                                    id="condition"
                                    class="asset-control"
                                    required>
                                @foreach ([
                                    'good' => 'Good',
                                    'fair' => 'Fair',
                                    'poor' => 'Poor',
                                    'damaged' => 'Damaged'
                                ] as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ old('condition', $asset->condition) === $value ? 'selected' : '' }}>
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
                <div class="asset-card-header">
                    3. Purchase and Financial Information
                </div>

                <div class="asset-card-body">
                    <div class="asset-grid">

                        <div class="asset-field">
                            <label for="purchase_date">Purchase Date</label>
                            <input type="date"
                                   name="purchase_date"
                                   id="purchase_date"
                                   class="asset-control"
                                   value="{{ old('purchase_date', $asset->purchase_date?->format('Y-m-d')) }}">

                            @error('purchase_date')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="asset-field">
                            <label for="purchase_cost">Purchase Cost (KES)</label>
                            <input type="number"
                                   name="purchase_cost"
                                   id="purchase_cost"
                                   class="asset-control"
                                   value="{{ old('purchase_cost', $asset->purchase_cost) }}"
                                   min="0"
                                   step="0.01">

                            @error('purchase_cost')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="asset-field">
                            <label for="current_value">Current Value (KES)</label>
                            <input type="number"
                                   name="current_value"
                                   id="current_value"
                                   class="asset-control"
                                   value="{{ old('current_value', $asset->current_value) }}"
                                   min="0"
                                   step="0.01">

                            @error('current_value')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="asset-field">
                            <label for="valuation_date">Valuation Date</label>
                            <input type="date"
                                   name="valuation_date"
                                   id="valuation_date"
                                   class="asset-control"
                                   value="{{ old('valuation_date', $asset->valuation_date?->format('Y-m-d')) }}">

                            @error('valuation_date')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="asset-field">
                            <label for="supplier">Supplier</label>
                            <input type="text"
                                   name="supplier"
                                   id="supplier"
                                   class="asset-control"
                                   value="{{ old('supplier', $asset->supplier) }}">

                            @error('supplier')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="asset-field">
                            <label for="invoice_number">Invoice Number</label>
                            <input type="text"
                                   name="invoice_number"
                                   id="invoice_number"
                                   class="asset-control"
                                   value="{{ old('invoice_number', $asset->invoice_number) }}">

                            @error('invoice_number')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="asset-field">
                            <label for="warranty_expiry">Warranty Expiry</label>
                            <input type="date"
                                   name="warranty_expiry"
                                   id="warranty_expiry"
                                   class="asset-control"
                                   value="{{ old('warranty_expiry', $asset->warranty_expiry?->format('Y-m-d')) }}">

                            @error('warranty_expiry')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            <div class="asset-card">
                <div class="asset-card-header">
                    4. Registered Quantity and Description
                </div>

                <div class="asset-card-body">
                    <div class="asset-grid">

                        <div class="asset-field">
                            <label>Registered Quantity</label>
                            <input type="number"
                                   class="asset-control"
                                   value="{{ $asset->total_quantity }}"
                                   readonly>

                            <small class="asset-help">
                                Stock quantities are managed through asset transactions.
                            </small>
                        </div>

                        <div class="asset-field">
                            <label>Available Quantity</label>
                            <input type="number"
                                   class="asset-control"
                                   value="{{ $asset->available_quantity }}"
                                   readonly>
                        </div>

                        <div class="asset-field full">
                            <label for="description">Asset Description</label>

                            <textarea name="description"
                                      id="description"
                                      class="asset-control"
                                      placeholder="Additional asset details">{{ old('description', $asset->description) }}</textarea>

                            @error('description')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="asset-field full">
                            <label for="notes">Internal Notes</label>

                            <textarea name="notes"
                                      id="notes"
                                      class="asset-control"
                                      placeholder="Internal notes">{{ old('notes', $asset->notes) }}</textarea>

                            @error('notes')
                                <span class="asset-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            <div class="asset-card">
                <div class="asset-actions">
                    <a href="{{ route('assets.show', $asset) }}"
                       class="asset-btn asset-btn-secondary">
                        Cancel
                    </a>

                    <button type="submit"
                            class="asset-btn asset-btn-primary">
                        Update Asset
                    </button>
                </div>
            </div>

        </form>
    </div>
</x-app-layout>
