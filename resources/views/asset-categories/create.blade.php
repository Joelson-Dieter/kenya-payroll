<x-app-layout title="Add Asset Category" pageTitle="Add Asset Category">

    <div class="kp-assets-page">

        {{-- PAGE HEADER --}}
        <div class="kp-page-header">
            <div class="kp-page-heading">
                <div class="kp-eyebrow">ASSET MANAGEMENT / CATEGORIES</div>
                <h1>Create Asset Category</h1>
                <p>
                    Define a category to organize, identify and manage
                    your company's assets.
                </p>
            </div>

            <div class="kp-page-actions">
                <a href="{{ route('asset-categories.index') }}" class="kp-btn kp-btn-secondary">
                    <svg viewBox="0 0 24 24">
                        <path d="m15 18-6-6 6-6"/>
                        <path d="M9 12h12"/>
                    </svg>
                    Back to Categories
                </a>
            </div>
        </div>

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="kp-alert kp-alert-error">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 8v4M12 16h.01"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>
                </div>
                <div>
                    <strong>Please correct the following information:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('asset-categories.store') }}">
            @csrf

            <div class="kp-form-layout">

                {{-- MAIN FORM --}}
                <div class="kp-main-column">

                    <div class="kp-panel">

                        <div class="kp-panel-header">
                            <div class="kp-section-heading">
                                <div class="kp-section-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/>
                                        <path d="m4 7.5 8 4.5 8-4.5M12 12v9"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="kp-panel-title">Category Information</div>
                                    <div class="kp-panel-subtitle">
                                        Enter the main details for this category.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="kp-form-body">

                            {{-- COMPANY --}}
                            @if (auth()->user()->isSuperAdmin())
                                <div class="kp-field kp-field-full">
                                    <label for="company_id">
                                        Company <span class="kp-required">*</span>
                                    </label>

                                    <select
                                        id="company_id"
                                        name="company_id"
                                        required
                                        class="@error('company_id') kp-invalid @enderror"
                                    >
                                        <option value="">Select company</option>

                                        @foreach ($companies as $company)
                                            <option
                                                value="{{ $company->id }}"
                                                @selected((string) old('company_id', $companyId) === (string) $company->id)
                                            >
                                                {{ $company->trading_name ?: $company->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('company_id')
                                        <span class="kp-field-error">{{ $message }}</span>
                                    @enderror

                                    <small class="kp-field-help">
                                        Select the company that owns this category.
                                    </small>
                                </div>
                            @else
                                <div class="kp-field kp-field-full">
                                    <label>Company</label>

                                    <div class="kp-company-assigned">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M4 20V7l8-4 8 4v13"/>
                                            <path d="M8 20v-5h8v5"/>
                                        </svg>

                                        <div>
                                            <strong>
                                                {{ $companies->first()?->trading_name ?: $companies->first()?->name ?? 'Your company' }}
                                            </strong>
                                            <span>Category will belong to your company.</span>
                                        </div>

                                        <span class="kp-assigned-badge">
                                            <svg viewBox="0 0 24 24">
                                                <path d="m5 12 4 4L19 6"/>
                                            </svg>
                                            Assigned
                                        </span>
                                    </div>
                                </div>
                            @endif

                            {{-- CATEGORY NAME --}}
                            <div class="kp-field kp-field-full">
                                <label for="name">
                                    Category Name <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    maxlength="255"
                                    placeholder="e.g. Computers and IT Equipment"
                                    required
                                    autofocus
                                    class="@error('name') kp-invalid @enderror"
                                >

                                @error('name')
                                    <span class="kp-field-error">{{ $message }}</span>
                                @enderror

                                <small class="kp-field-help">
                                    Use a clear name that identifies the type of assets.
                                </small>
                            </div>

                            {{-- CODE --}}
                            <div class="kp-field kp-field-full">
                                <label for="code">Category Code</label>

                                <input
                                    type="text"
                                    id="code"
                                    name="code"
                                    value="{{ old('code') }}"
                                    maxlength="100"
                                    placeholder="e.g. IT-EQUIP"
                                    class="@error('code') kp-invalid @enderror"
                                >

                                @error('code')
                                    <span class="kp-field-error">{{ $message }}</span>
                                @enderror

                                <small class="kp-field-help">
                                    Optional. Use a short reference code for easier
                                    identification. It must be unique within the company.
                                </small>
                            </div>

                            {{-- DESCRIPTION --}}
                            <div class="kp-field kp-field-full">
                                <label for="description">Description</label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="5"
                                    maxlength="2000"
                                    placeholder="Describe the assets that should be registered under this category..."
                                    class="@error('description') kp-invalid @enderror"
                                >{{ old('description') }}</textarea>

                                @error('description')
                                    <span class="kp-field-error">{{ $message }}</span>
                                @enderror

                                <small class="kp-field-help">
                                    Provide additional information about the purpose
                                    and scope of this category.
                                </small>
                            </div>

                        </div>
                    </div>

                    {{-- STATUS --}}
                    <div class="kp-panel">

                        <div class="kp-panel-header">
                            <div class="kp-section-heading">
                                <div class="kp-section-icon kp-section-icon-status">
                                    <svg viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="m8 12 2.5 2.5L16 9"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="kp-panel-title">Category Status</div>
                                    <div class="kp-panel-subtitle">
                                        Control whether this category can be used.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="kp-status-option">

                            <div class="kp-status-option-text">
                                <strong>Activate category</strong>
                                <span>
                                    Active categories can be selected when registering
                                    new assets.
                                </span>
                            </div>

                            <label class="kp-switch" for="is_active">
                                <input
                                    type="checkbox"
                                    id="is_active"
                                    name="is_active"
                                    value="1"
                                    @checked(old('is_active', '1') == '1')
                                >
                                <span class="kp-switch-slider"></span>
                            </label>

                        </div>

                    </div>

                    {{-- FORM ACTIONS --}}
                    <div class="kp-form-actions">
                        <a href="{{ route('asset-categories.index') }}"
                           class="kp-btn kp-btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="kp-btn kp-btn-primary">
                            <svg viewBox="0 0 24 24">
                                <path d="m5 12 4 4L19 6"/>
                            </svg>
                            Create Category
                        </button>
                    </div>

                </div>

                {{-- SIDE INFORMATION --}}
                <aside class="kp-side-column">

                    <div class="kp-panel kp-guide-panel">
                        <div class="kp-guide-heading">
                            <div class="kp-guide-icon">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 10v6M12 7h.01"/>
                                </svg>
                            </div>
                            <div>
                                <strong>Category Guidelines</strong>
                                <span>Before creating a category</span>
                            </div>
                        </div>

                        <div class="kp-guide-list">

                            <div class="kp-guide-item">
                                <span class="kp-guide-number">01</span>
                                <div>
                                    <strong>Use meaningful names</strong>
                                    <p>
                                        Choose names that clearly identify the
                                        type of assets being grouped.
                                    </p>
                                </div>
                            </div>

                            <div class="kp-guide-item">
                                <span class="kp-guide-number">02</span>
                                <div>
                                    <strong>Use unique codes</strong>
                                    <p>
                                        Assign short codes to make categories
                                        easier to identify in reports.
                                    </p>
                                </div>
                            </div>

                            <div class="kp-guide-item">
                                <span class="kp-guide-number">03</span>
                                <div>
                                    <strong>Keep categories organized</strong>
                                    <p>
                                        Avoid creating multiple categories
                                        for the same type of asset.
                                    </p>
                                </div>
                            </div>

                            <div class="kp-guide-item">
                                <span class="kp-guide-number">04</span>
                                <div>
                                    <strong>Deactivate instead of deleting</strong>
                                    <p>
                                        Categories already used by assets
                                        cannot be deleted.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="kp-panel kp-examples-panel">
                        <div class="kp-panel-title">Suggested Categories</div>
                        <div class="kp-panel-subtitle">
                            Examples for a typical organization.
                        </div>

                        <div class="kp-example-list">
                            <div>
                                <span class="kp-example-icon">IT</span>
                                <span>Computers and IT Equipment</span>
                            </div>
                            <div>
                                <span class="kp-example-icon">OF</span>
                                <span>Office Furniture</span>
                            </div>
                            <div>
                                <span class="kp-example-icon">VH</span>
                                <span>Vehicles and Transport</span>
                            </div>
                            <div>
                                <span class="kp-example-icon">MC</span>
                                <span>Machinery and Equipment</span>
                            </div>
                            <div>
                                <span class="kp-example-icon">EL</span>
                                <span>Electrical Equipment</span>
                            </div>
                        </div>
                    </div>

                </aside>

            </div>
        </form>

    </div>

    <style>
        .kp-assets-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 14px 36px;
            color: #17252d;
            font-size: 16px;
        }

        .kp-assets-page *,
        .kp-assets-page *::before,
        .kp-assets-page *::after {
            box-sizing: border-box;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 22px;
        }

        .kp-eyebrow {
            margin-bottom: 5px;
            color: #0d4154;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: .13em;
        }

        .kp-page-heading h1 {
            margin: 0;
            color: #102f3a;
            font-size: 30px;
            line-height: 1.15;
            font-weight: 800;
        }

        .kp-page-heading p {
            max-width: 780px;
            margin: 7px 0 0;
            color: #657780;
            font-size: 16px;
            line-height: 1.55;
        }

        .kp-btn {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 750;
            text-decoration: none;
            cursor: pointer;
            transition: .15s ease;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn svg {
            width: 17px;
            height: 17px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-btn-primary {
            color: #fff;
            background: #0d4154;
            box-shadow: 0 5px 14px rgba(13,65,84,.17);
        }

        .kp-btn-primary:hover {
            background: #0a3444;
        }

        .kp-btn-secondary {
            color: #0d4154;
            background: #fff;
            border-color: #cfdde2;
        }

        .kp-alert {
            display: flex;
            gap: 12px;
            margin-bottom: 18px;
            padding: 13px 15px;
            color: #8b2d2d;
            background: #fff5f5;
            border: 1px solid #efc1c1;
            border-radius: 9px;
        }

        .kp-alert-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
        }

        .kp-alert strong {
            display: block;
            margin-bottom: 4px;
        }

        .kp-alert ul {
            margin: 5px 0 0;
            padding-left: 18px;
        }

        .kp-form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            align-items: start;
            gap: 18px;
        }

        .kp-main-column,
        .kp-side-column {
            min-width: 0;
        }

        .kp-panel {
            margin-bottom: 18px;
            background: #fff;
            border: 1px solid #dbe5e8;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(19,42,52,.045);
        }

        .kp-panel-header {
            padding: 17px 19px;
            border-bottom: 1px solid #e8eef0;
        }

        .kp-section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .kp-section-icon {
            flex: 0 0 auto;
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d6e7eb;
            border-radius: 9px;
        }

        .kp-section-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-section-icon-status {
            color: #23744f;
            background: #eff9f4;
            border-color: #d2ecdd;
        }

        .kp-panel-title {
            color: #173c49;
            font-size: 16px;
            font-weight: 800;
        }

        .kp-panel-subtitle {
            margin-top: 3px;
            color: #7a8a91;
            font-size: 16px;
        }

        .kp-form-body {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 18px;
            padding: 20px;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field-full {
            grid-column: 1 / -1;
        }

        .kp-field label {
            display: block;
            margin-bottom: 7px;
            color: #425961;
            font-size: 16px;
            font-weight: 750;
        }

        .kp-required {
            color: #c14444;
        }

        .kp-field input,
        .kp-field select,
        .kp-field textarea {
            width: 100%;
            border: 1px solid #ccd9dd;
            border-radius: 7px;
            outline: none;
            color: #263f48;
            background: #fff;
            font-family: inherit;
            font-size: 16px;
            transition: .15s ease;
        }

        .kp-field input,
        .kp-field select {
            min-height: 44px;
            padding: 10px 12px;
        }

        .kp-field textarea {
            min-height: 125px;
            padding: 12px;
            line-height: 1.55;
            resize: vertical;
        }

        .kp-field input:focus,
        .kp-field select:focus,
        .kp-field textarea:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13,65,84,.09);
        }

        .kp-field input::placeholder,
        .kp-field textarea::placeholder {
            color: #9aa8ad;
        }

        .kp-field .kp-invalid {
            border-color: #c74c4c;
            background: #fffafa;
        }

        .kp-field-error {
            display: block;
            margin-top: 5px;
            color: #b43d3d;
            font-size: 16px;
        }

        .kp-field-help {
            display: block;
            margin-top: 6px;
            color: #839197;
            font-size: 16px;
            line-height: 1.45;
        }

        .kp-company-assigned {
            min-height: 66px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: #f5f9fa;
            border: 1px solid #dce8eb;
            border-radius: 8px;
        }

        .kp-company-assigned > svg {
            flex: 0 0 auto;
            width: 22px;
            height: 22px;
            fill: none;
            stroke: #0d4154;
            stroke-width: 1.7;
        }

        .kp-company-assigned > div {
            flex: 1;
            min-width: 0;
        }

        .kp-company-assigned strong,
        .kp-company-assigned span {
            display: block;
        }

        .kp-company-assigned strong {
            color: #294651;
            font-weight: 800;
        }

        .kp-company-assigned div span {
            margin-top: 3px;
            color: #829197;
            font-size: 16px;
        }

        .kp-assigned-badge {
            display: inline-flex !important;
            align-items: center;
            gap: 4px;
            padding: 5px 8px;
            color: #23744f;
            background: #eff9f4;
            border: 1px solid #d2ecdd;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 700;
            white-space: nowrap;
        }

        .kp-assigned-badge svg {
            width: 14px;
            height: 14px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
        }

        .kp-status-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 18px 20px;
        }

        .kp-status-option-text strong {
            display: block;
            color: #294651;
            font-size: 16px;
            font-weight: 800;
        }

        .kp-status-option-text span {
            display: block;
            margin-top: 4px;
            color: #829197;
            font-size: 16px;
            line-height: 1.45;
        }

        .kp-switch {
            position: relative;
            flex: 0 0 auto;
            width: 48px;
            height: 27px;
        }

        .kp-switch input {
            width: 0;
            height: 0;
            opacity: 0;
        }

        .kp-switch-slider {
            position: absolute;
            inset: 0;
            background: #c8d2d6;
            border-radius: 30px;
            cursor: pointer;
            transition: .2s ease;
        }

        .kp-switch-slider::before {
            content: "";
            position: absolute;
            width: 19px;
            height: 19px;
            left: 4px;
            top: 4px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 1px 3px rgba(0,0,0,.2);
            transition: .2s ease;
        }

        .kp-switch input:checked + .kp-switch-slider {
            background: #0d4154;
        }

        .kp-switch input:checked + .kp-switch-slider::before {
            transform: translateX(21px);
        }

        .kp-switch input:focus-visible + .kp-switch-slider {
            outline: 3px solid rgba(13,65,84,.2);
            outline-offset: 2px;
        }

        .kp-form-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            padding: 15px 0 0;
        }

        .kp-guide-panel,
        .kp-examples-panel {
            padding: 18px;
        }

        .kp-guide-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e8eef0;
        }

        .kp-guide-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            color: #0d4154;
            background: #edf5f7;
            border-radius: 8px;
        }

        .kp-guide-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
        }

        .kp-guide-heading strong,
        .kp-guide-heading span {
            display: block;
        }

        .kp-guide-heading strong {
            color: #173c49;
            font-size: 16px;
            font-weight: 800;
        }

        .kp-guide-heading span {
            margin-top: 3px;
            color: #829197;
            font-size: 16px;
        }

        .kp-guide-list {
            padding-top: 5px;
        }

        .kp-guide-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 13px 0;
            border-bottom: 1px solid #edf1f2;
        }

        .kp-guide-item:last-child {
            border-bottom: 0;
        }

        .kp-guide-number {
            flex: 0 0 auto;
            width: 29px;
            height: 29px;
            display: grid;
            place-items: center;
            color: #0d4154;
            background: #edf5f7;
            border-radius: 7px;
            font-size: 16px;
            font-weight: 800;
        }

        .kp-guide-item strong {
            display: block;
            color: #35515b;
            font-size: 16px;
            font-weight: 800;
        }

        .kp-guide-item p {
            margin: 4px 0 0;
            color: #7b8b91;
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-example-list {
            margin-top: 13px;
        }

        .kp-example-list > div {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 0;
            border-bottom: 1px solid #edf1f2;
            color: #506770;
            font-size: 16px;
        }

        .kp-example-list > div:last-child {
            border-bottom: 0;
        }

        .kp-example-icon {
            flex: 0 0 auto;
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            color: #0d4154;
            background: #edf5f7;
            border-radius: 7px;
            font-size: 16px;
            font-weight: 800;
        }

        @media (max-width: 1050px) {
            .kp-form-layout {
                grid-template-columns: minmax(0, 1fr) 290px;
            }
        }

        @media (max-width: 850px) {
            .kp-form-layout {
                grid-template-columns: 1fr;
            }

            .kp-side-column {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 14px;
            }
        }

        @media (max-width: 650px) {
            .kp-assets-page {
                padding: 6px 10px 28px;
            }

            .kp-page-header {
                align-items: stretch;
                flex-direction: column;
                gap: 14px;
            }

            .kp-page-heading h1 {
                font-size: 25px;
            }

            .kp-page-actions .kp-btn {
                width: 100%;
            }

            .kp-form-body {
                grid-template-columns: 1fr;
                padding: 16px;
            }

            .kp-field-full {
                grid-column: auto;
            }

            .kp-side-column {
                grid-template-columns: 1fr;
            }

            .kp-form-actions {
                flex-direction: column-reverse;
            }

            .kp-form-actions .kp-btn {
                width: 100%;
            }

            .kp-status-option {
                align-items: flex-start;
            }
        }
    </style>

</x-app-layout>
