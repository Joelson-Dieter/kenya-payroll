<x-app-layout title="Asset Categories" pageTitle="Asset Categories">

    <div class="kp-assets-page">

        {{-- PAGE HEADER --}}
        <div class="kp-page-header">
            <div class="kp-page-heading">
                <div class="kp-eyebrow">ASSET MANAGEMENT</div>
                <h1>Asset Categories</h1>
                <p>
                    Organize company assets into clearly defined categories
                    for easier tracking, valuation, assignment and reporting.
                </p>
            </div>

            <div class="kp-page-actions">
                <a href="{{ route('asset-categories.create') }}" class="kp-btn kp-btn-primary">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    <span>Add Category</span>
                </a>
            </div>
        </div>

        {{-- FLASH MESSAGES --}}
        @if (session('success'))
            <div class="kp-alert kp-alert-success">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="m5 12 4 4L19 6"/>
                    </svg>
                </div>
                <div>
                    <strong>Success</strong>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="kp-alert kp-alert-error">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 8v4M12 16h.01"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>
                </div>
                <div>
                    <strong>Action not completed</strong>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="kp-alert kp-alert-error">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 8v4M12 16h.01"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>
                </div>
                <div>
                    <strong>Please review the following:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- SUMMARY CARDS --}}
        <div class="kp-stat-grid">

            <div class="kp-stat-card">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/>
                        <path d="m4 7.5 8 4.5 8-4.5M12 12v9M8 5.2l8 4.6"/>
                    </svg>
                </div>
                <div class="kp-stat-content">
                    <span class="kp-stat-label">Total Categories</span>
                    <strong>{{ number_format($totalCategories) }}</strong>
                    <small>Registered categories</small>
                </div>
            </div>

            <div class="kp-stat-card kp-stat-active">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 2.5 2.5L16 9"/>
                    </svg>
                </div>
                <div class="kp-stat-content">
                    <span class="kp-stat-label">Active Categories</span>
                    <strong>{{ number_format($activeCategories) }}</strong>
                    <small>Available for asset registration</small>
                </div>
            </div>

            <div class="kp-stat-card kp-stat-inactive">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M8 8l8 8M16 8l-8 8"/>
                    </svg>
                </div>
                <div class="kp-stat-content">
                    <span class="kp-stat-label">Inactive Categories</span>
                    <strong>{{ number_format($inactiveCategories) }}</strong>
                    <small>Unavailable for new registration</small>
                </div>
            </div>

        </div>

        {{-- FILTER PANEL --}}
        <div class="kp-panel">

            <div class="kp-panel-header">
                <div>
                    <div class="kp-panel-title">Category Directory</div>
                    <div class="kp-panel-subtitle">
                        Find and manage your asset categories.
                    </div>
                </div>

                @if (request()->filled('search') || request()->filled('status'))
                    <a href="{{ route('asset-categories.index') }}" class="kp-clear-filter">
                        Clear filters
                    </a>
                @endif
            </div>

            <form method="GET"
                  action="{{ route('asset-categories.index') }}"
                  class="kp-filter-form">

                <div class="kp-field kp-field-search">
                    <label for="search">Search categories</label>
                    <div class="kp-input-wrap">
                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-4-4"/>
                        </svg>
                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search by name, code or description..."
                        >
                    </div>
                </div>

                <div class="kp-field">
                    <label for="status">Category status</label>
                    <select id="status" name="status">
                        <option value="">All statuses</option>
                        <option value="active" @selected(request('status') === 'active')>
                            Active
                        </option>
                        <option value="inactive" @selected(request('status') === 'inactive')>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="kp-filter-actions">
                    <button type="submit" class="kp-btn kp-btn-primary">
                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-4-4"/>
                        </svg>
                        <span>Search</span>
                    </button>
                </div>

            </form>
        </div>

        {{-- CATEGORY TABLE --}}
        <div class="kp-panel kp-table-panel">

            <div class="kp-panel-header kp-table-header">
                <div>
                    <div class="kp-panel-title">Registered Categories</div>
                    <div class="kp-panel-subtitle">
                        {{ number_format($categories->total()) }}
                        {{ \Illuminate\Support\Str::plural('category', $categories->total()) }}
                        found
                    </div>
                </div>

                <div class="kp-table-meta">
                    Showing
                    <strong>{{ $categories->firstItem() ?? 0 }}</strong>
                    –
                    <strong>{{ $categories->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $categories->total() }}</strong>
                </div>
            </div>

            @if ($categories->count())

                <div class="kp-table-wrap">
                    <table class="kp-data-table">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Category Code</th>
                                <th>Company</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th class="kp-actions-column">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($categories as $category)
                                <tr>

                                    <td>
                                        <div class="kp-category-cell">
                                            <div class="kp-category-icon">
                                                <svg viewBox="0 0 24 24">
                                                    <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/>
                                                    <path d="m4 7.5 8 4.5 8-4.5M12 12v9"/>
                                                </svg>
                                            </div>
                                            <div class="kp-category-info">
                                                <a href="{{ route('asset-categories.show', $category) }}"
                                                   class="kp-primary-link">
                                                    {{ $category->name }}
                                                </a>
                                                <span>
                                                    Created {{ $category->created_at?->format('d M Y') ?? 'Date unavailable' }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        @if ($category->code)
                                            <span class="kp-code-badge">
                                                {{ $category->code }}
                                            </span>
                                        @else
                                            <span class="kp-muted">Not assigned</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($category->company)
                                            <div class="kp-company-cell">
                                                <div class="kp-company-avatar">
                                                    {{ strtoupper(substr($category->company->display_name ?? $category->company->name ?? 'C', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <strong>
                                                        {{ $category->company->display_name ?? $category->company->name }}
                                                    </strong>
                                                    @if ($category->company->trading_name && $category->company->name !== $category->company->trading_name)
                                                        <span>{{ $category->company->name }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <span class="kp-muted">Company unavailable</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="kp-description">
                                            {{ $category->description
                                                ? \Illuminate\Support\Str::limit($category->description, 75)
                                                : 'No description provided' }}
                                        </div>
                                    </td>

                                    <td>
                                        @if ($category->is_active)
                                            <span class="kp-status kp-status-active">
                                                <span class="kp-status-dot"></span>
                                                Active
                                            </span>
                                        @else
                                            <span class="kp-status kp-status-inactive">
                                                <span class="kp-status-dot"></span>
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="kp-row-actions">

                                            <a href="{{ route('asset-categories.show', $category) }}"
                                               class="kp-action-btn kp-action-view"
                                               title="View category"
                                               aria-label="View category">
                                                <svg viewBox="0 0 24 24">
                                                    <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
                                                    <circle cx="12" cy="12" r="2.5"/>
                                                </svg>
                                            </a>

                                            <a href="{{ route('asset-categories.edit', $category) }}"
                                               class="kp-action-btn kp-action-edit"
                                               title="Edit category"
                                               aria-label="Edit category">
                                                <svg viewBox="0 0 24 24">
                                                    <path d="M12 20h9"/>
                                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                                </svg>
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('asset-categories.destroy', $category) }}"
                                                  class="kp-inline-form"
                                                  onsubmit="return confirm('Are you sure you want to delete this category? Categories containing registered assets cannot be deleted.');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="kp-action-btn kp-action-delete"
                                                        title="Delete category"
                                                        aria-label="Delete category">
                                                    <svg viewBox="0 0 24 24">
                                                        <path d="M4 7h16"/>
                                                        <path d="M10 11v6M14 11v6"/>
                                                        <path d="M6 7l1 13h10l1-13"/>
                                                        <path d="M9 7V4h6v3"/>
                                                    </svg>
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($categories->hasPages())
                    <div class="kp-pagination">
                        {{ $categories->links() }}
                    </div>
                @endif

            @else

                <div class="kp-empty-state">
                    <div class="kp-empty-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/>
                            <path d="m4 7.5 8 4.5 8-4.5M12 12v9"/>
                        </svg>
                    </div>

                    @if (request()->filled('search') || request()->filled('status'))
                        <h3>No categories match your search</h3>
                        <p>
                            Try another search term or change the selected
                            status filter.
                        </p>
                        <a href="{{ route('asset-categories.index') }}"
                           class="kp-btn kp-btn-secondary">
                            Clear Filters
                        </a>
                    @else
                        <h3>No asset categories created yet</h3>
                        <p>
                            Create your first category to begin organizing
                            and tracking company assets.
                        </p>
                        <a href="{{ route('asset-categories.create') }}"
                           class="kp-btn kp-btn-primary">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 5v14M5 12h14"/>
                            </svg>
                            Add First Category
                        </a>
                    @endif
                </div>

            @endif
        </div>

        {{-- INFORMATION PANEL --}}
        <div class="kp-info-panel">
            <div class="kp-info-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 10v6M12 7h.01"/>
                </svg>
            </div>
            <div>
                <strong>About asset categories</strong>
                <p>
                    Categories help classify assets such as computers,
                    furniture, vehicles, machinery and office equipment.
                    Each category belongs to a specific company. Category
                    records are kept separate between companies, and a
                    category containing registered assets cannot be deleted.
                </p>
            </div>
        </div>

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
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
            padding: 13px 15px;
            border: 1px solid;
            border-radius: 9px;
        }

        .kp-alert-success {
            color: #145c3b;
            background: #f0faf5;
            border-color: #b9e5cf;
        }

        .kp-alert-error {
            color: #8b2d2d;
            background: #fff5f5;
            border-color: #efc1c1;
        }

        .kp-alert-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-alert strong,
        .kp-alert span {
            display: block;
            font-size: 16px;
        }

        .kp-alert strong {
            margin-bottom: 3px;
        }

        .kp-alert ul {
            margin: 5px 0 0;
            padding-left: 18px;
        }

        .kp-stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .kp-stat-card {
            position: relative;
            min-height: 116px;
            display: flex;
            align-items: center;
            gap: 13px;
            overflow: hidden;
            padding: 17px 18px;
            background: #fff;
            border: 1px solid #dbe5e8;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(19,42,52,.05);
        }

        .kp-stat-card::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: 4px;
            background: #0d4154;
        }

        .kp-stat-active::before {
            background: #23835a;
        }

        .kp-stat-inactive::before {
            background: #9b6870;
        }

        .kp-stat-icon {
            flex: 0 0 auto;
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d6e7eb;
            border-radius: 9px;
        }

        .kp-stat-active .kp-stat-icon {
            color: #23744f;
            background: #eff9f4;
        }

        .kp-stat-inactive .kp-stat-icon {
            color: #8d5961;
            background: #fbf3f4;
        }

        .kp-stat-icon svg {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-stat-label,
        .kp-stat-content small {
            display: block;
            color: #71838a;
            font-size: 16px;
        }

        .kp-stat-content strong {
            display: block;
            margin: 3px 0;
            color: #153b49;
            font-size: 25px;
            line-height: 1.1;
            font-weight: 800;
        }

        .kp-stat-content small {
            color: #829197;
        }

        .kp-panel {
            position: relative;
            margin-bottom: 18px;
            background: #fff;
            border: 1px solid #dbe5e8;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(19,42,52,.045);
        }

        .kp-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 17px 19px;
            border-bottom: 1px solid #e8eef0;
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

        .kp-clear-filter {
            color: #0d4154;
            font-size: 16px;
            font-weight: 750;
            text-decoration: none;
        }

        .kp-filter-form {
            display: grid;
            grid-template-columns: minmax(250px, 1.8fr) minmax(190px, 1fr) auto;
            align-items: end;
            gap: 13px;
            padding: 17px 19px 19px;
        }

        .kp-field label {
            display: block;
            margin-bottom: 6px;
            color: #425961;
            font-size: 16px;
            font-weight: 750;
        }

        .kp-input-wrap {
            position: relative;
        }

        .kp-input-wrap svg {
            position: absolute;
            left: 12px;
            top: 50%;
            width: 17px;
            height: 17px;
            transform: translateY(-50%);
            color: #82949b;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            pointer-events: none;
        }

        .kp-field input,
        .kp-field select {
            width: 100%;
            min-height: 42px;
            padding: 9px 12px;
            border: 1px solid #ccd9dd;
            border-radius: 7px;
            outline: none;
            color: #263f48;
            background: #fff;
            font: inherit;
            font-size: 16px;
        }

        .kp-field input {
            padding-left: 39px;
        }

        .kp-field input:focus,
        .kp-field select:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13,65,84,.09);
        }

        .kp-table-panel {
            overflow: hidden;
        }

        .kp-table-meta {
            color: #7b8b91;
            font-size: 16px;
            white-space: nowrap;
        }

        .kp-table-meta strong {
            color: #38515b;
        }

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .kp-data-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        .kp-data-table th {
            padding: 12px 16px;
            color: #60757d;
            background: #f7fafb;
            border-bottom: 1px solid #dfe8eb;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: .045em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .kp-data-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #edf1f2;
            vertical-align: middle;
            font-size: 16px;
        }

        .kp-data-table tbody tr:hover {
            background: #fbfdfe;
        }

        .kp-data-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-category-cell,
        .kp-company-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 180px;
        }

        .kp-category-icon,
        .kp-company-avatar {
            flex: 0 0 auto;
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 8px;
        }

        .kp-category-icon {
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d6e6ea;
        }

        .kp-category-icon svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-category-info,
        .kp-company-cell > div:last-child {
            min-width: 0;
        }

        .kp-primary-link {
            display: block;
            overflow: hidden;
            color: #123e4d;
            font-weight: 800;
            text-decoration: none;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-primary-link:hover {
            text-decoration: underline;
        }

        .kp-category-info span,
        .kp-company-cell span {
            display: block;
            margin-top: 3px;
            overflow: hidden;
            color: #819097;
            font-size: 16px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-code-badge {
            display: inline-flex;
            align-items: center;
            min-height: 27px;
            padding: 4px 8px;
            color: #0d4154;
            background: #f0f6f8;
            border: 1px solid #d7e5e9;
            border-radius: 6px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 16px;
            font-weight: 800;
        }

        .kp-company-avatar {
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d8e7ea;
            font-weight: 800;
        }

        .kp-company-cell strong {
            display: block;
            max-width: 220px;
            overflow: hidden;
            color: #29464f;
            font-size: 16px;
            font-weight: 750;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-description {
            max-width: 260px;
            color: #60747c;
            font-size: 16px;
            line-height: 1.45;
        }

        .kp-muted {
            color: #8a989d;
            font-size: 16px;
        }

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 27px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 16px;
            font-weight: 750;
            white-space: nowrap;
        }

        .kp-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .kp-status-active {
            color: #23744f;
            background: #eff9f4;
            border: 1px solid #d2ecdd;
        }

        .kp-status-active .kp-status-dot {
            background: #2c9865;
        }

        .kp-status-inactive {
            color: #8b5960;
            background: #fbf3f4;
            border: 1px solid #ecdadd;
        }

        .kp-status-inactive .kp-status-dot {
            background: #a66a73;
        }

        .kp-actions-column {
            width: 125px;
            text-align: right !important;
        }

        .kp-row-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 5px;
        }

        .kp-inline-form {
            display: inline-flex;
            margin: 0;
        }

        .kp-action-btn {
            width: 32px;
            height: 32px;
            display: inline-grid;
            place-items: center;
            border: 1px solid #dce5e8;
            border-radius: 6px;
            color: #61767e;
            background: #fff;
            text-decoration: none;
            cursor: pointer;
            transition: .15s ease;
        }

        .kp-action-btn:hover {
            transform: translateY(-1px);
        }

        .kp-action-btn svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-action-view:hover {
            color: #0d4154;
            background: #edf5f7;
        }

        .kp-action-edit:hover {
            color: #315f70;
            background: #f0f6f8;
        }

        .kp-action-delete:hover {
            color: #a03e48;
            background: #fff4f5;
            border-color: #ebcdd1;
        }

        .kp-pagination {
            padding: 15px 18px;
            border-top: 1px solid #e8eef0;
        }

        .kp-pagination nav {
            display: flex;
            justify-content: flex-end;
        }

        .kp-empty-state {
            min-height: 300px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 42px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            width: 64px;
            height: 64px;
            display: grid;
            place-items: center;
            margin-bottom: 15px;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d5e6ea;
            border-radius: 12px;
        }

        .kp-empty-icon svg {
            width: 30px;
            height: 30px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.5;
        }

        .kp-empty-state h3 {
            margin: 0;
            color: #294651;
            font-size: 18px;
            font-weight: 800;
        }

        .kp-empty-state p {
            max-width: 540px;
            margin: 7px 0 17px;
            color: #788990;
            font-size: 16px;
            line-height: 1.55;
        }

        .kp-info-panel {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px 17px;
            color: #506770;
            background: #f5f9fa;
            border: 1px solid #dce8eb;
            border-left: 4px solid #0d4154;
            border-radius: 9px;
        }

        .kp-info-icon {
            flex: 0 0 auto;
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            color: #0d4154;
            background: #e9f2f4;
            border-radius: 7px;
        }

        .kp-info-icon svg {
            width: 17px;
            height: 17px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
        }

        .kp-info-panel strong {
            display: block;
            margin-bottom: 3px;
            color: #294c58;
            font-size: 16px;
            font-weight: 800;
        }

        .kp-info-panel p {
            margin: 0;
            font-size: 16px;
            line-height: 1.55;
        }

        @media (max-width: 1000px) {
            .kp-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-form {
                grid-template-columns: 1fr 1fr;
            }

            .kp-field-search {
                grid-column: 1 / -1;
            }

            .kp-filter-actions {
                justify-content: flex-start;
            }
        }

        @media (max-width: 700px) {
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

            .kp-page-actions,
            .kp-page-actions .kp-btn {
                width: 100%;
            }

            .kp-stat-grid,
            .kp-filter-form {
                grid-template-columns: 1fr;
            }

            .kp-field-search {
                grid-column: auto;
            }

            .kp-filter-actions,
            .kp-filter-actions .kp-btn {
                width: 100%;
            }

            .kp-panel-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-table-meta {
                white-space: normal;
            }
        }
    </style>

</x-app-layout>
