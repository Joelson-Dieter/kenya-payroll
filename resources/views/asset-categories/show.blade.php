<x-app-layout title="Asset Category Details" pageTitle="Asset Category Details">

    <div class="kp-category-show">

        <div class="kp-page-header">
            <div>
                <div class="kp-breadcrumb">
                    <a href="{{ route('asset-categories.index') }}">Asset Categories</a>
                    <span>/</span>
                    <span>Category Details</span>
                </div>

                <h1>Category Details</h1>
                <p>View and manage this asset category.</p>
            </div>

            <div class="kp-header-actions">
                <a href="{{ route('asset-categories.index') }}" class="kp-btn kp-btn-outline">
                    ← Back to Categories
                </a>

                <a href="{{ route('asset-categories.edit', $category) }}" class="kp-btn kp-btn-primary">
                    Edit Category
                </a>
            </div>
        </div>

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

        {{-- Category Banner --}}
        <div class="kp-category-banner">
            <div class="kp-category-avatar">
                {{ strtoupper(substr($category->name, 0, 1)) }}
            </div>

            <div class="kp-banner-details">
                <span class="kp-banner-label">ASSET CATEGORY</span>
                <h2>{{ $category->name }}</h2>

                <div class="kp-banner-meta">
                    <span>
                        Category Code:
                        <strong>{{ $category->code ?: 'Not assigned' }}</strong>
                    </span>

                    <span class="kp-meta-divider">•</span>

                    <span>ID: #{{ $category->id }}</span>
                </div>
            </div>

            <div class="kp-banner-status">
                @if($category->is_active)
                    <span class="kp-status kp-status-active">
                        <span></span> Active
                    </span>
                @else
                    <span class="kp-status kp-status-inactive">
                        <span></span> Inactive
                    </span>
                @endif
            </div>
        </div>

        {{-- Main Information --}}
        <div class="kp-information-grid">

            <section class="kp-card">
                <div class="kp-card-heading">
                    <div>
                        <h3>Category Information</h3>
                        <p>Basic information registered for this category.</p>
                    </div>
                </div>

                <div class="kp-details-grid">

                    <div class="kp-detail-item">
                        <span class="kp-detail-label">Category Name</span>
                        <strong>{{ $category->name }}</strong>
                    </div>

                    <div class="kp-detail-item">
                        <span class="kp-detail-label">Category Code</span>
                        <strong>{{ $category->code ?: 'Not assigned' }}</strong>
                    </div>

                    <div class="kp-detail-item">
                        <span class="kp-detail-label">Company</span>
                        <strong>
                            {{ $category->company?->display_name ?? $category->company?->name ?? '—' }}
                        </strong>
                    </div>

                    <div class="kp-detail-item">
                        <span class="kp-detail-label">Status</span>
                        <strong>
                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                        </strong>
                    </div>

                    <div class="kp-detail-item kp-detail-full">
                        <span class="kp-detail-label">Description</span>

                        <div class="kp-description">
                            @if($category->description)
                                {{ $category->description }}
                            @else
                                <span class="kp-muted">No description has been provided.</span>
                            @endif
                        </div>
                    </div>

                </div>
            </section>

            <section class="kp-card">
                <div class="kp-card-heading">
                    <div>
                        <h3>Record Information</h3>
                        <p>Creation and last update details.</p>
                    </div>
                </div>

                <div class="kp-timeline">

                    <div class="kp-timeline-item">
                        <div class="kp-timeline-marker"></div>
                        <div>
                            <strong>Category Created</strong>
                            <p>
                                {{ $category->created_at?->format('d M Y, h:i A') ?? '—' }}
                            </p>
                        </div>
                    </div>

                    <div class="kp-timeline-item">
                        <div class="kp-timeline-marker kp-marker-update"></div>
                        <div>
                            <strong>Last Updated</strong>
                            <p>
                                {{ $category->updated_at?->format('d M Y, h:i A') ?? '—' }}
                            </p>
                        </div>
                    </div>

                </div>
            </section>

        </div>

        {{-- Category Actions --}}
        <section class="kp-card kp-actions-card">

            <div class="kp-section-heading">
                <div>
                    <h3>Category Actions</h3>
                    <p>Manage this category and its records.</p>
                </div>
            </div>

            <div class="kp-actions-grid">

                <a href="{{ route('asset-categories.edit', $category) }}" class="kp-action-link">
                    <span class="kp-action-icon">✎</span>
                    <span class="kp-action-text">
                        <strong>Edit Category</strong>
                        <small>Update category information</small>
                    </span>
                    <span class="kp-action-arrow">›</span>
                </a>

                <a href="{{ route('asset-categories.index') }}" class="kp-action-link">
                    <span class="kp-action-icon">▤</span>
                    <span class="kp-action-text">
                        <strong>All Categories</strong>
                        <small>Return to the category list</small>
                    </span>
                    <span class="kp-action-arrow">›</span>
                </a>

                <form
                    action="{{ route('asset-categories.destroy', $category) }}"
                    method="POST"
                    class="kp-delete-form"
                    onsubmit="return confirm('Are you sure you want to delete this category? This action cannot be undone if the category has no associated assets.');"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="kp-delete-button">
                        <span>⌫</span>
                        <span>
                            <strong>Delete Category</strong>
                            <small>Remove this category</small>
                        </span>
                    </button>
                </form>

            </div>
        </section>

        {{-- Guidance and Security --}}
        <div class="kp-bottom-grid">

            <section class="kp-card kp-guidance-card">
                <div class="kp-guidance-icon">ℹ</div>

                <h3>Category Management</h3>

                <p>
                    Categories help organise company assets into meaningful
                    groups for easier tracking, reporting and administration.
                </p>

                <div class="kp-guidance-examples">
                    <div>Computers and IT equipment</div>
                    <div>Office furniture</div>
                    <div>Vehicles</div>
                    <div>Machinery and tools</div>
                </div>
            </section>

            <section class="kp-card kp-security-card">
                <div class="kp-security-icon">✓</div>

                <div>
                    <strong>Company Data Protection</strong>
                    <p>
                        This category belongs to its registered company.
                        Category access is restricted according to company
                        permissions.
                    </p>
                </div>
            </section>

        </div>

    </div>

    <style>
        .kp-category-show {
            width: 100%;
            max-width: none;
            color: #263b43;
            font-size: 16px;
        }

        .kp-category-show *,
        .kp-category-show *::before,
        .kp-category-show *::after {
            box-sizing: border-box;
        }

        .kp-page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 23px;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 9px;
            color: #87949a;
            font-size: 14px;
        }

        .kp-breadcrumb a {
            color: #0d4154;
            font-weight: 650;
            text-decoration: none;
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
            justify-content: center;
            align-items: center;
            min-height: 43px;
            padding: 10px 16px;
            border-radius: 7px;
            border: 1px solid transparent;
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

        .kp-btn-primary:hover {
            background: #092f3d;
        }

        .kp-btn-outline {
            color: #0d4154;
            background: #fff;
            border-color: #d9e2e5;
        }

        .kp-btn-outline:hover {
            background: #f2f6f7;
        }

        .kp-alert {
            padding: 14px 17px;
            border-radius: 8px;
            margin-bottom: 17px;
            font-size: 15px;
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

        /* Category banner */
        .kp-category-banner {
            display: flex;
            align-items: center;
            gap: 19px;
            padding: 24px;
            margin-bottom: 22px;
            background: linear-gradient(110deg, #0d4154, #174f62);
            border-radius: 11px;
            color: #fff;
            box-shadow: 0 4px 13px rgba(13, 65, 84, .12);
        }

        .kp-category-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 65px;
            width: 65px;
            height: 65px;
            border-radius: 12px;
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .2);
            color: #fff;
            font-size: 30px;
            font-weight: 750;
        }

        .kp-banner-details {
            min-width: 0;
            flex: 1;
        }

        .kp-banner-label {
            display: block;
            margin-bottom: 5px;
            color: #c5d8de;
            font-size: 11px;
            font-weight: 750;
            letter-spacing: 1.1px;
        }

        .kp-banner-details h2 {
            margin: 0;
            color: #fff;
            font-size: 24px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .kp-banner-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 9px;
            color: #d5e3e7;
            font-size: 14px;
        }

        .kp-banner-meta strong {
            color: #fff;
        }

        .kp-meta-divider {
            opacity: .65;
        }

        .kp-banner-status {
            align-self: flex-start;
        }

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .kp-status > span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .kp-status-active {
            color: #d9f8e4;
            background: rgba(39, 148, 90, .24);
        }

        .kp-status-active > span {
            background: #7ce4a3;
        }

        .kp-status-inactive {
            color: #f1e6e6;
            background: rgba(255, 255, 255, .15);
        }

        .kp-status-inactive > span {
            background: #c8cdd0;
        }

        /* Full-width information layout */
        .kp-information-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(280px, 1fr);
            gap: 20px;
            align-items: stretch;
            margin-bottom: 20px;
        }

        .kp-card {
            min-width: 0;
            padding: 22px;
            background: #fff;
            border: 1px solid #e1e8ea;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(15, 45, 55, .035);
        }

        .kp-card-heading,
        .kp-section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 17px;
            margin-bottom: 19px;
            border-bottom: 1px solid #edf0f1;
        }

        .kp-card-heading h3,
        .kp-section-heading h3,
        .kp-guidance-card h3 {
            margin: 0;
            color: #0d4154;
            font-size: 18px;
            font-weight: 750;
        }

        .kp-card-heading p,
        .kp-section-heading p {
            margin: 5px 0 0;
            color: #859197;
            font-size: 14px;
        }

        .kp-details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 23px 25px;
        }

        .kp-detail-item {
            min-width: 0;
        }

        .kp-detail-label {
            display: block;
            margin-bottom: 8px;
            color: #859197;
            font-size: 14px;
        }

        .kp-detail-item > strong {
            display: block;
            color: #30464e;
            font-size: 16px;
            font-weight: 650;
            overflow-wrap: anywhere;
        }

        .kp-detail-full {
            grid-column: 1 / -1;
        }

        .kp-description {
            padding: 14px;
            min-height: 65px;
            border: 1px solid #edf0f1;
            border-radius: 7px;
            background: #fafcfc;
            color: #465b63;
            font-size: 15px;
            line-height: 1.7;
            white-space: pre-line;
        }

        .kp-muted {
            color: #9aa5aa;
            font-style: italic;
        }

        /* Record timeline */
        .kp-timeline {
            display: flex;
            flex-direction: column;
            gap: 25px;
            padding: 4px 0;
        }

        .kp-timeline-item {
            display: flex;
            align-items: flex-start;
            gap: 13px;
        }

        .kp-timeline-marker {
            flex: 0 0 11px;
            width: 11px;
            height: 11px;
            margin-top: 5px;
            border-radius: 50%;
            background: #0d4154;
            box-shadow: 0 0 0 4px #eaf1f3;
        }

        .kp-marker-update {
            background: #26915b;
            box-shadow: 0 0 0 4px #eaf6ef;
        }

        .kp-timeline-item strong {
            display: block;
            color: #344a52;
            font-size: 15px;
        }

        .kp-timeline-item p {
            margin: 5px 0 0;
            color: #829097;
            font-size: 14px;
        }

        /* Actions section */
        .kp-actions-card {
            margin-bottom: 20px;
        }

        .kp-section-heading {
            margin-bottom: 15px;
        }

        .kp-actions-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .kp-action-link {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
            min-height: 72px;
            padding: 13px;
            border: 1px solid #e7edef;
            border-radius: 8px;
            background: #fff;
            text-decoration: none;
            transition: .2s ease;
        }

        .kp-action-link:hover {
            border-color: #b8cbd1;
            background: #f7fafb;
        }

        .kp-action-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 38px;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: #edf3f5;
            color: #0d4154;
            font-size: 19px;
        }

        .kp-action-text {
            flex: 1;
            min-width: 0;
        }

        .kp-action-link strong,
        .kp-action-link small {
            display: block;
        }

        .kp-action-link strong {
            color: #344a52;
            font-size: 14px;
        }

        .kp-action-link small {
            margin-top: 4px;
            color: #89969b;
            font-size: 12px;
        }

        .kp-action-arrow {
            color: #91a0a5;
            font-size: 22px;
        }

        .kp-delete-form {
            min-width: 0;
        }

        .kp-delete-button {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
            height: 100%;
            min-height: 72px;
            padding: 13px;
            border: 1px solid #f0d3d0;
            border-radius: 8px;
            background: #fff6f5;
            color: #b33b33;
            text-align: left;
            cursor: pointer;
            transition: .2s ease;
        }

        .kp-delete-button:hover {
            background: #ffebe9;
        }

        .kp-delete-button > span:first-child {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 38px;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: #fbe7e5;
            font-size: 19px;
        }

        .kp-delete-button strong,
        .kp-delete-button small {
            display: block;
        }

        .kp-delete-button strong {
            font-size: 14px;
        }

        .kp-delete-button small {
            margin-top: 4px;
            color: #a76d68;
            font-size: 12px;
        }

        /* Bottom information */
        .kp-bottom-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 20px;
        }

        .kp-guidance-icon,
        .kp-security-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            margin-bottom: 12px;
            border-radius: 8px;
            background: #eaf1f3;
            color: #0d4154;
            font-weight: 750;
            font-size: 19px;
        }

        .kp-guidance-card p,
        .kp-security-card p {
            margin: 9px 0 0;
            color: #78878d;
            font-size: 14px;
            line-height: 1.65;
        }

        .kp-guidance-examples {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px 20px;
            margin-top: 16px;
        }

        .kp-guidance-examples div {
            position: relative;
            padding-left: 17px;
            color: #52656c;
            font-size: 14px;
        }

        .kp-guidance-examples div::before {
            content: "";
            position: absolute;
            top: 7px;
            left: 0;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #0d4154;
        }

        .kp-security-card {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            background: #f4f8f9;
        }

        .kp-security-icon {
            flex: 0 0 35px;
            margin: 0;
            background: #e0f1e7;
            color: #26834e;
        }

        .kp-security-card strong {
            display: block;
            color: #34505a;
            font-size: 15px;
        }

        .kp-security-card p {
            margin-top: 6px;
            font-size: 14px;
        }

        /* Responsive layout */
        @media (max-width: 900px) {
            .kp-information-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .kp-actions-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .kp-page-header {
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
                flex-wrap: wrap;
            }

            .kp-header-actions .kp-btn {
                flex: 1;
            }

            .kp-category-banner {
                align-items: flex-start;
                flex-wrap: wrap;
                padding: 18px;
            }

            .kp-category-avatar {
                flex-basis: 52px;
                width: 52px;
                height: 52px;
                font-size: 24px;
            }

            .kp-banner-details h2 {
                font-size: 20px;
            }

            .kp-banner-status {
                width: 100%;
            }

            .kp-details-grid,
            .kp-actions-grid,
            .kp-bottom-grid,
            .kp-guidance-examples {
                grid-template-columns: 1fr;
            }

            .kp-detail-full {
                grid-column: auto;
            }

            .kp-card {
                padding: 17px;
            }
        }
    </style>

</x-app-layout>
