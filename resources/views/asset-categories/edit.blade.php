<x-app-layout title="Edit Asset Category" pageTitle="Edit Asset Category">

    <div class="kp-category-page">

        {{-- Page Header --}}
        <div class="kp-page-header">
            <div>
                <div class="kp-breadcrumb">
                    <a href="{{ route('asset-categories.index') }}">Asset Categories</a>
                    <span>/</span>
                    <span>Edit Category</span>
                </div>

                <h1>Edit Asset Category</h1>
                <p>Update the category details and keep your asset records organised.</p>
            </div>

            <a href="{{ route('asset-categories.index') }}" class="kp-btn kp-btn-outline">
                <span class="kp-btn-icon">←</span>
                Back to Categories
            </a>
        </div>

        {{-- Alerts --}}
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
                <strong>Please correct the following errors:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Category Form --}}
        <section class="kp-main-card">

            <div class="kp-card-heading">
                <div class="kp-heading-icon">▤</div>

                <div>
                    <h2>Category Information</h2>
                    <p>Enter the details for this asset category.</p>
                </div>
            </div>

            <form
                action="{{ route('asset-categories.update', $category) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="kp-form-grid">

                    <div class="kp-form-group">
                        <label for="name">
                            Category Name <span class="kp-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $category->name) }}"
                            placeholder="e.g. Computers and IT Equipment"
                            maxlength="255"
                            required
                            class="@error('name') kp-input-error @enderror"
                        >

                        @error('name')
                            <small class="kp-error-text">{{ $message }}</small>
                        @enderror

                        <small class="kp-help-text">
                            Use a clear name that identifies the type of assets.
                        </small>
                    </div>

                    <div class="kp-form-group">
                        <label for="code">Category Code</label>

                        <input
                            type="text"
                            id="code"
                            name="code"
                            value="{{ old('code', $category->code) }}"
                            placeholder="e.g. IT-EQUIP"
                            maxlength="100"
                            class="@error('code') kp-input-error @enderror"
                        >

                        @error('code')
                            <small class="kp-error-text">{{ $message }}</small>
                        @enderror

                        <small class="kp-help-text">
                            Optional unique code used for identification.
                        </small>
                    </div>

                    <div class="kp-form-group kp-full-width">
                        <label for="description">Description</label>

                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            maxlength="2000"
                            placeholder="Describe the assets that belong to this category..."
                            class="@error('description') kp-input-error @enderror"
                        >{{ old('description', $category->description) }}</textarea>

                        @error('description')
                            <small class="kp-error-text">{{ $message }}</small>
                        @enderror

                        <small class="kp-help-text">
                            Provide additional information to help users classify assets correctly.
                        </small>
                    </div>

                    <div class="kp-form-group kp-full-width">
                        <label>Category Status</label>

                        <div class="kp-status-options">

                            <label class="kp-status-option">
                                <input
                                    type="radio"
                                    name="is_active"
                                    value="1"
                                    {{ (string) old('is_active', (int) $category->is_active) === '1' ? 'checked' : '' }}
                                >

                                <span class="kp-status-content">
                                    <span class="kp-status-dot kp-dot-active"></span>

                                    <span>
                                        <strong>Active</strong>
                                        <small>Available for classifying new assets.</small>
                                    </span>
                                </span>
                            </label>

                            <label class="kp-status-option">
                                <input
                                    type="radio"
                                    name="is_active"
                                    value="0"
                                    {{ (string) old('is_active', (int) $category->is_active) === '0' ? 'checked' : '' }}
                                >

                                <span class="kp-status-content">
                                    <span class="kp-status-dot kp-dot-inactive"></span>

                                    <span>
                                        <strong>Inactive</strong>
                                        <small>Unavailable for new asset classification.</small>
                                    </span>
                                </span>
                            </label>

                        </div>

                        @error('is_active')
                            <small class="kp-error-text">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="kp-form-footer">
                    <a
                        href="{{ route('asset-categories.index') }}"
                        class="kp-btn kp-btn-light"
                    >
                        Cancel
                    </a>

                    <button type="submit" class="kp-btn kp-btn-primary">
                        Save Changes
                    </button>
                </div>

            </form>
        </section>

        {{-- Supporting Information --}}
        <div class="kp-support-grid">

            {{-- About Category --}}
            <section class="kp-info-card">
                <div class="kp-info-heading">
                    <div class="kp-side-card-icon">ℹ</div>

                    <div>
                        <h3>About This Category</h3>
                        <p>How asset categories help your organisation.</p>
                    </div>
                </div>

                <p class="kp-info-description">
                    Asset categories help your organisation group and manage
                    similar assets in one place. This makes tracking, reporting
                    and administration easier.
                </p>

                <div class="kp-example-list">
                    <div>
                        <span class="kp-example-dot"></span>
                        Computers and IT equipment
                    </div>

                    <div>
                        <span class="kp-example-dot"></span>
                        Office furniture
                    </div>

                    <div>
                        <span class="kp-example-dot"></span>
                        Vehicles
                    </div>

                    <div>
                        <span class="kp-example-dot"></span>
                        Machinery and tools
                    </div>
                </div>
            </section>

            {{-- Category Record --}}
            <section class="kp-info-card">
                <div class="kp-info-heading">
                    <div class="kp-side-card-icon">▤</div>

                    <div>
                        <h3>Category Record</h3>
                        <p>Current saved category information.</p>
                    </div>
                </div>

                <div class="kp-record-grid">

                    <div class="kp-record-item">
                        <span>Category ID</span>
                        <strong>#{{ $category->id }}</strong>
                    </div>

                    <div class="kp-record-item">
                        <span>Current Name</span>
                        <strong>{{ $category->name }}</strong>
                    </div>

                    <div class="kp-record-item">
                        <span>Current Code</span>
                        <strong>{{ $category->code ?: 'Not assigned' }}</strong>
                    </div>

                    <div class="kp-record-item">
                        <span>Current Status</span>
                        <strong>
                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                        </strong>
                    </div>

                    <div class="kp-record-item">
                        <span>Created</span>
                        <strong>{{ $category->created_at?->format('d M Y') ?? '—' }}</strong>
                    </div>

                </div>
            </section>

        </div>

        {{-- Important Notice --}}
        <div class="kp-warning-card">
            <div class="kp-warning-icon">!</div>

            <div>
                <strong>Important Information</strong>

                <p>
                    Changing a category's name or code does not automatically
                    change the assets assigned to it. Existing asset records
                    will remain linked to this category.
                </p>
            </div>
        </div>

    </div>

    <style>
        .kp-category-page {
            width: 100%;
            max-width: none;
            color: #263b43;
            font-size: 16px;
        }

        .kp-category-page *,
        .kp-category-page *::before,
        .kp-category-page *::after {
            box-sizing: border-box;
        }

        /* Header */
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
            color: #829198;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .kp-breadcrumb a {
            color: #0d4154;
            text-decoration: none;
            font-weight: 600;
        }

        .kp-page-header h1 {
            margin: 0;
            color: #0d4154;
            font-size: 28px;
            font-weight: 750;
            line-height: 1.3;
        }

        .kp-page-header p {
            margin: 7px 0 0;
            color: #718087;
            font-size: 16px;
        }

        /* Buttons */
        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 10px 17px;
            border-radius: 7px;
            border: 1px solid transparent;
            font-size: 15px;
            font-weight: 650;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
            white-space: nowrap;
        }

        .kp-btn-primary {
            background: #0d4154;
            color: #fff;
        }

        .kp-btn-primary:hover {
            background: #092f3d;
        }

        .kp-btn-outline {
            background: #fff;
            border-color: #d7e0e3;
            color: #0d4154;
        }

        .kp-btn-outline:hover,
        .kp-btn-light:hover {
            background: #f1f6f7;
        }

        .kp-btn-light {
            background: #fff;
            border-color: #dce4e7;
            color: #52636b;
        }

        .kp-btn-icon {
            font-size: 19px;
            line-height: 1;
        }

        /* Alerts */
        .kp-alert {
            padding: 14px 17px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 15px;
        }

        .kp-alert ul {
            margin: 8px 0 0;
            padding-left: 22px;
        }

        .kp-alert-success {
            background: #edf8f1;
            border: 1px solid #c9e8d3;
            color: #216b3a;
        }

        .kp-alert-error {
            background: #fff1f0;
            border: 1px solid #f2cfcc;
            color: #a52e27;
        }

        /* Main form card */
        .kp-main-card {
            width: 100%;
            padding: 25px;
            margin-bottom: 22px;
            background: #fff;
            border: 1px solid #e1e8ea;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(15, 45, 55, .035);
        }

        .kp-card-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            padding-bottom: 21px;
            margin-bottom: 23px;
            border-bottom: 1px solid #edf0f1;
        }

        .kp-heading-icon {
            flex: 0 0 43px;
            width: 43px;
            height: 43px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf1f3;
            color: #0d4154;
            font-size: 23px;
        }

        .kp-card-heading h2 {
            margin: 0;
            color: #0d4154;
            font-size: 19px;
            font-weight: 750;
        }

        .kp-card-heading p {
            margin: 5px 0 0;
            color: #78878d;
            font-size: 14px;
        }

        /* Form fields */
        .kp-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 23px 20px;
        }

        .kp-form-group {
            min-width: 0;
        }

        .kp-full-width {
            grid-column: 1 / -1;
        }

        .kp-form-group > label {
            display: block;
            color: #30454d;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .kp-required {
            color: #c33c32;
        }

        .kp-form-group input[type="text"],
        .kp-form-group textarea {
            display: block;
            width: 100%;
            min-height: 45px;
            padding: 11px 13px;
            border: 1px solid #d6e0e3;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: #263b43;
            font-size: 16px;
            font-family: inherit;
            transition: border-color .2s, box-shadow .2s;
        }

        .kp-form-group textarea {
            min-height: 125px;
            resize: vertical;
        }

        .kp-form-group input:focus,
        .kp-form-group textarea:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-form-group input::placeholder,
        .kp-form-group textarea::placeholder {
            color: #a0abb0;
        }

        .kp-input-error {
            border-color: #c33c32 !important;
        }

        .kp-help-text {
            display: block;
            margin-top: 7px;
            color: #87949a;
            font-size: 13px;
            line-height: 1.5;
        }

        .kp-error-text {
            display: block;
            margin-top: 6px;
            color: #b52d27;
            font-size: 13px;
        }

        /* Status selection */
        .kp-status-options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .kp-status-option {
            display: block;
            cursor: pointer;
        }

        .kp-status-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .kp-status-content {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 75px;
            padding: 13px;
            border: 1px solid #dce5e7;
            border-radius: 8px;
            background: #fff;
            transition: .2s ease;
        }

        .kp-status-option input:checked + .kp-status-content {
            border-color: #0d4154;
            background: #f1f6f7;
            box-shadow: 0 0 0 2px rgba(13, 65, 84, .07);
        }

        .kp-status-content strong,
        .kp-status-content small {
            display: block;
        }

        .kp-status-content strong {
            color: #30454d;
            font-size: 15px;
        }

        .kp-status-content small {
            margin-top: 4px;
            color: #819096;
            font-size: 12px;
            line-height: 1.4;
        }

        .kp-status-dot {
            flex: 0 0 10px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .kp-dot-active {
            background: #27945a;
        }

        .kp-dot-inactive {
            background: #929da2;
        }

        /* Form footer */
        .kp-form-footer {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 11px;
            padding-top: 23px;
            margin-top: 27px;
            border-top: 1px solid #edf0f1;
        }

        /* Supporting information */
        .kp-support-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .kp-info-card {
            min-width: 0;
            padding: 21px;
            background: #fff;
            border: 1px solid #e1e8ea;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(15, 45, 55, .035);
        }

        .kp-info-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .kp-side-card-icon {
            flex: 0 0 38px;
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf1f3;
            color: #0d4154;
            border-radius: 8px;
            font-size: 20px;
            font-weight: 700;
        }

        .kp-info-heading h3 {
            margin: 0;
            color: #0d4154;
            font-size: 17px;
            font-weight: 750;
        }

        .kp-info-heading p {
            margin: 4px 0 0;
            color: #87949a;
            font-size: 13px;
        }

        .kp-info-description {
            margin: 0;
            color: #75848a;
            font-size: 14px;
            line-height: 1.65;
        }

        .kp-example-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 18px;
        }

        .kp-example-list > div {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #455960;
            font-size: 14px;
        }

        .kp-example-dot {
            flex: 0 0 7px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #0d4154;
        }

        /* Record information */
        .kp-record-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 20px;
        }

        .kp-record-item {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 0;
            border-bottom: 1px solid #edf0f1;
            font-size: 14px;
        }

        .kp-record-item span {
            color: #849197;
        }

        .kp-record-item strong {
            color: #344951;
            text-align: right;
            font-weight: 650;
            overflow-wrap: anywhere;
        }

        /* Warning notice */
        .kp-warning-card {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 17px 20px;
            border: 1px solid #f0dfb9;
            border-radius: 9px;
            background: #fffaf0;
        }

        .kp-warning-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 30px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #f6e8c7;
            color: #8a641d;
            font-weight: 800;
        }

        .kp-warning-card strong {
            display: block;
            margin-bottom: 5px;
            color: #8a641d;
            font-size: 15px;
        }

        .kp-warning-card p {
            margin: 0;
            color: #806f4d;
            font-size: 14px;
            line-height: 1.6;
        }

        /* Responsive */
        @media (max-width: 700px) {
            .kp-page-header {
                flex-direction: column;
            }

            .kp-page-header h1 {
                font-size: 24px;
            }

            .kp-main-card {
                padding: 18px;
            }

            .kp-support-grid {
                grid-template-columns: 1fr;
            }

            .kp-form-grid,
            .kp-status-options {
                grid-template-columns: 1fr;
            }

            .kp-full-width {
                grid-column: auto;
            }

            .kp-form-footer {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .kp-form-footer .kp-btn {
                width: 100%;
            }

            .kp-example-list,
            .kp-record-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

</x-app-layout>
