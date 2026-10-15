<x-app-layout>
    <div class="kp-companies-page">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">
            <div>
                <div class="kp-breadcrumb">
                    <span>Administration</span>
                    <span class="kp-breadcrumb-separator">/</span>
                    <span>Companies</span>
                </div>

                <div class="kp-heading-row">
                    <div class="kp-heading-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M3 21h18"/>
                            <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                            <path d="M9 7h2"/>
                            <path d="M9 11h2"/>
                            <path d="M9 15h2"/>
                            <path d="M14 7h2"/>
                            <path d="M14 11h2"/>
                            <path d="M14 15h2"/>
                        </svg>
                    </div>

                    <div>
                        <h1>Companies</h1>
                        <p>
                            Manage employer profiles, payroll settings, statutory
                            registrations and company information.
                        </p>
                    </div>
                </div>
            </div>

            <a href="{{ route('companies.create') }}" class="kp-primary-button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M12 5v14"/>
                    <path d="M5 12h14"/>
                </svg>
                <span>Add Company</span>
            </a>
        </div>


        {{-- ================================================================
             FLASH MESSAGES
        ================================================================= --}}
        @if(session('success'))
            <div class="kp-alert kp-alert-success">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="m5 12 4 4L19 6"/>
                    </svg>
                </div>

                <div>
                    <strong>Success</strong>
                    <span>{{ session('success') }}</span>
                </div>

                <button type="button" class="kp-alert-close" onclick="this.parentElement.remove()">
                    &times;
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="kp-alert kp-alert-error">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M12 9v4"/>
                        <path d="M12 17h.01"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>
                </div>

                <div>
                    <strong>Action blocked</strong>
                    <span>{{ session('error') }}</span>
                </div>

                <button type="button" class="kp-alert-close" onclick="this.parentElement.remove()">
                    &times;
                </button>
            </div>
        @endif


        {{-- ================================================================
             STATISTICS
        ================================================================= --}}
        <div class="kp-stats-grid">

            <div class="kp-stat-card">
                <div class="kp-stat-accent"></div>

                <div class="kp-stat-content">
                    <div>
                        <span class="kp-stat-label">Total Companies</span>
                        <strong>{{ number_format($stats['total']) }}</strong>
                    </div>

                    <div class="kp-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M3 21h18"/>
                            <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                            <path d="M9 7h2"/>
                            <path d="M9 11h2"/>
                            <path d="M14 7h2"/>
                            <path d="M14 11h2"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="kp-stat-card kp-stat-active">
                <div class="kp-stat-accent"></div>

                <div class="kp-stat-content">
                    <div>
                        <span class="kp-stat-label">Active Companies</span>
                        <strong>{{ number_format($stats['active']) }}</strong>
                    </div>

                    <div class="kp-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="m5 12 4 4L19 6"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="kp-stat-card kp-stat-inactive">
                <div class="kp-stat-accent"></div>

                <div class="kp-stat-content">
                    <div>
                        <span class="kp-stat-label">Inactive Companies</span>
                        <strong>{{ number_format($stats['inactive']) }}</strong>
                    </div>

                    <div class="kp-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M6 6l12 12"/>
                            <path d="M18 6 6 18"/>
                        </svg>
                    </div>
                </div>
            </div>

        </div>


        {{-- ================================================================
             DIRECTORY CARD
        ================================================================= --}}
        <div class="kp-directory-card">

            <div class="kp-card-top-line"></div>

            {{-- ------------------------------------------------------------
                 Directory Header
            ------------------------------------------------------------- --}}
            <div class="kp-directory-header">
                <div>
                    <h2>Company Directory</h2>
                    <p>
                        View and manage registered payroll employers.
                    </p>
                </div>

                <div class="kp-result-count">
                    {{ $companies->total() }}
                    {{ $companies->total() === 1 ? 'company' : 'companies' }}
                </div>
            </div>


            {{-- ------------------------------------------------------------
                 Filters
            ------------------------------------------------------------- --}}
            <form
                method="GET"
                action="{{ route('companies.index') }}"
                class="kp-filter-panel"
            >
                <div class="kp-filter-group kp-filter-search">
                    <label for="search">Search</label>

                    <div class="kp-input-with-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-4-4"/>
                        </svg>

                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Company, KRA PIN, email, phone..."
                        >
                    </div>
                </div>

                <div class="kp-filter-group">
                    <label for="business_type">Business Type</label>

                    <select id="business_type" name="business_type">
                        <option value="">All business types</option>

                        @foreach($businessTypes as $businessType)
                            <option
                                value="{{ $businessType }}"
                                @selected(request('business_type') === $businessType)
                            >
                                {{ $businessType }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="kp-filter-group">
                    <label for="status">Status</label>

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
                    <button type="submit" class="kp-filter-button">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M3 5h18"/>
                            <path d="M6 12h12"/>
                            <path d="M10 19h4"/>
                        </svg>
                        Filter
                    </button>

                    @if(request()->hasAny(['search', 'business_type', 'status']))
                        <a
                            href="{{ route('companies.index') }}"
                            class="kp-clear-button"
                        >
                            Clear
                        </a>
                    @endif
                </div>
            </form>


            {{-- ------------------------------------------------------------
                 Table
            ------------------------------------------------------------- --}}
            <div class="kp-table-wrapper">

                @if($companies->count())
                    <table class="kp-table">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Business Type</th>
                                <th>Registration / Tax</th>
                                <th>Contact</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th class="kp-actions-column">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($companies as $company)
                                <tr>

                                    {{-- Company --}}
                                    <td>
                                        <div class="kp-company-cell">
                                            <div class="kp-company-avatar">
                                                @if($company->logo_path)
                                                    <img
                                                        src="{{ asset('storage/' . $company->logo_path) }}"
                                                        alt="{{ $company->display_name }}"
                                                    >
                                                @else
                                                    {{ strtoupper(substr($company->display_name, 0, 1)) }}
                                                @endif
                                            </div>

                                            <div class="kp-company-details">
                                                <a
                                                    href="{{ route('companies.show', $company) }}"
                                                    class="kp-company-name"
                                                >
                                                    {{ $company->display_name }}
                                                </a>

                                                @if($company->trading_name && $company->trading_name !== $company->name)
                                                    <span>
                                                        Legal name:
                                                        {{ $company->name }}
                                                    </span>
                                                @elseif($company->registration_number)
                                                    <span>
                                                        Reg:
                                                        {{ $company->registration_number }}
                                                    </span>
                                                @else
                                                    <span>
                                                        Payroll employer
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>


                                    {{-- Business Type --}}
                                    <td>
                                        @if($company->business_type)
                                            <span class="kp-type-badge">
                                                {{ $company->business_type }}
                                            </span>
                                        @else
                                            <span class="kp-muted">Not specified</span>
                                        @endif
                                    </td>


                                    {{-- Registration / Tax --}}
                                    <td>
                                        <div class="kp-info-stack">
                                            @if($company->registration_number)
                                                <span>
                                                    <small>Registration</small>
                                                    {{ $company->registration_number }}
                                                </span>
                                            @endif

                                            @if($company->kra_pin)
                                                <span>
                                                    <small>KRA PIN</small>
                                                    {{ strtoupper($company->kra_pin) }}
                                                </span>
                                            @endif

                                            @if(!$company->registration_number && !$company->kra_pin)
                                                <span class="kp-muted">
                                                    Not provided
                                                </span>
                                            @endif
                                        </div>
                                    </td>


                                    {{-- Contact --}}
                                    <td>
                                        <div class="kp-info-stack">
                                            @if($company->email)
                                                <a href="mailto:{{ $company->email }}">
                                                    {{ $company->email }}
                                                </a>
                                            @endif

                                            @if($company->phone)
                                                <span>{{ $company->phone }}</span>
                                            @endif

                                            @if(!$company->email && !$company->phone)
                                                <span class="kp-muted">
                                                    Not provided
                                                </span>
                                            @endif
                                        </div>
                                    </td>


                                    {{-- Location --}}
                                    <td>
                                        <div class="kp-location">
                                            @if($company->city)
                                                <strong>{{ $company->city }}</strong>
                                            @endif

                                            @if($company->county)
                                                <span>{{ $company->county }} County</span>
                                            @elseif($company->country)
                                                <span>{{ $company->country }}</span>
                                            @endif

                                            @if(!$company->city && !$company->county)
                                                <span class="kp-muted">
                                                    Not provided
                                                </span>
                                            @endif
                                        </div>
                                    </td>


                                    {{-- Status --}}
                                    <td>
                                        @if($company->is_active)
                                            <span class="kp-status kp-status-active">
                                                <span></span>
                                                Active
                                            </span>
                                        @else
                                            <span class="kp-status kp-status-inactive">
                                                <span></span>
                                                Inactive
                                            </span>
                                        @endif
                                    </td>


                                    {{-- Actions --}}
                                    <td>
                                        <div class="kp-actions">

                                            <a
                                                href="{{ route('companies.show', $company) }}"
                                                class="kp-action-button kp-action-view"
                                                title="View company"
                                            >
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                                    <circle cx="12" cy="12" r="3"/>
                                                </svg>
                                            </a>

                                            <a
                                                href="{{ route('companies.edit', $company) }}"
                                                class="kp-action-button kp-action-edit"
                                                title="Edit company"
                                            >
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path d="M12 20h9"/>
                                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                                </svg>
                                            </a>

                                            @if($company->is_active)
                                                <form
                                                    method="POST"
                                                    action="{{ route('companies.deactivate', $company) }}"
                                                    onsubmit="return confirm('Deactivate {{ addslashes($company->display_name) }}?');"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="kp-action-button kp-action-warning"
                                                        title="Deactivate company"
                                                    >
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                            <rect x="4" y="4" width="16" height="16" rx="2"/>
                                                            <path d="M9 9l6 6"/>
                                                            <path d="M15 9l-6 6"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @else
                                                <form
                                                    method="POST"
                                                    action="{{ route('companies.activate', $company) }}"
                                                    onsubmit="return confirm('Activate {{ addslashes($company->display_name) }}?');"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="kp-action-button kp-action-success"
                                                        title="Activate company"
                                                    >
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                            <path d="m5 12 4 4L19 6"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif

                                            <form
                                                method="POST"
                                                action="{{ route('companies.destroy', $company) }}"
                                                onsubmit="return confirm('Delete {{ addslashes($company->display_name) }}? This should only be used if the company has no payroll data.');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="kp-action-button kp-action-delete"
                                                    title="Delete company"
                                                >
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                        <path d="M4 7h16"/>
                                                        <path d="M10 11v6"/>
                                                        <path d="M14 11v6"/>
                                                        <path d="m9 7 .8-2h4.4l.8 2"/>
                                                        <path d="M6 7l1 14h10l1-14"/>
                                                    </svg>
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                @else

                    {{-- Empty State --}}
                    <div class="kp-empty-state">
                        <div class="kp-empty-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M3 21h18"/>
                                <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                                <path d="M9 8h6"/>
                                <path d="M9 12h6"/>
                                <path d="M9 16h4"/>
                            </svg>
                        </div>

                        <h3>
                            @if(request()->hasAny(['search', 'business_type', 'status']))
                                No companies found
                            @else
                                No companies registered
                            @endif
                        </h3>

                        <p>
                            @if(request()->hasAny(['search', 'business_type', 'status']))
                                Try adjusting your filters or search terms.
                            @else
                                Add your first employer company to begin configuring payroll.
                            @endif
                        </p>

                        @if(request()->hasAny(['search', 'business_type', 'status']))
                            <a
                                href="{{ route('companies.index') }}"
                                class="kp-secondary-button"
                            >
                                Clear Filters
                            </a>
                        @else
                            <a
                                href="{{ route('companies.create') }}"
                                class="kp-primary-button"
                            >
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M12 5v14"/>
                                    <path d="M5 12h14"/>
                                </svg>
                                Add Company
                            </a>
                        @endif
                    </div>

                @endif

            </div>


            {{-- ------------------------------------------------------------
                 Pagination
            ------------------------------------------------------------- --}}
            @if($companies->hasPages())
                <div class="kp-pagination">
                    {{ $companies->links() }}
                </div>
            @endif

        </div>

    </div>


    {{-- ================================================================
         PAGE STYLES
    ================================================================= --}}
    <style>
        .kp-companies-page {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #dce6ea;
            --kp-text: #18323b;
            --kp-muted: #6b7d84;
            --kp-success: #18794e;
            --kp-success-soft: #eaf7f0;
            --kp-warning: #9a6700;
            --kp-warning-soft: #fff7df;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;
            --kp-white: #ffffff;
            --kp-background: #f5f8f9;

            width: 100%;
            max-width: none;
            padding: 18px 20px 32px;
            color: var(--kp-text);
            font-size: 16px;
            box-sizing: border-box;
        }

        .kp-companies-page *,
        .kp-companies-page *::before,
        .kp-companies-page *::after {
            box-sizing: border-box;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 9px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 600;
        }

        .kp-breadcrumb-separator {
            color: #a8b6bb;
        }

        .kp-heading-row {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .kp-heading-icon {
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e7ed;
            border-radius: 11px;
        }

        .kp-heading-icon svg {
            width: 23px;
            height: 23px;
            stroke-width: 1.7;
        }

        .kp-heading-row h1 {
            margin: 0;
            color: #102c35;
            font-size: 26px;
            line-height: 1.2;
            font-weight: 750;
            letter-spacing: -0.02em;
        }

        .kp-heading-row p {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.45;
        }

        .kp-primary-button,
        .kp-secondary-button,
        .kp-filter-button,
        .kp-clear-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 16px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition:
                background-color .18s ease,
                border-color .18s ease,
                color .18s ease,
                transform .18s ease,
                box-shadow .18s ease;
        }

        .kp-primary-button {
            color: #fff;
            background: var(--kp-primary);
            border: 1px solid var(--kp-primary);
            box-shadow: 0 5px 12px rgba(13, 65, 84, .14);
        }

        .kp-primary-button:hover {
            color: #fff;
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
            transform: translateY(-1px);
        }

        .kp-primary-button svg,
        .kp-secondary-button svg,
        .kp-filter-button svg {
            width: 17px;
            height: 17px;
            stroke-width: 2;
        }

        .kp-alert {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
            padding: 13px 44px 13px 14px;
            border: 1px solid;
            border-radius: 9px;
        }

        .kp-alert-icon {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        .kp-alert-icon svg {
            width: 19px;
            height: 19px;
            stroke-width: 2;
        }

        .kp-alert strong,
        .kp-alert span {
            display: block;
        }

        .kp-alert strong {
            margin-bottom: 2px;
            font-size: 14px;
        }

        .kp-alert span {
            font-size: 14px;
        }

        .kp-alert-success {
            color: #155b3b;
            background: var(--kp-success-soft);
            border-color: #c9ead9;
        }

        .kp-alert-success .kp-alert-icon {
            background: #d7f1e3;
        }

        .kp-alert-error {
            color: #8e2119;
            background: var(--kp-danger-soft);
            border-color: #f0c9c5;
        }

        .kp-alert-error .kp-alert-icon {
            background: #f9dcd8;
        }

        .kp-alert-close {
            position: absolute;
            top: 50%;
            right: 13px;
            width: 28px;
            height: 28px;
            border: 0;
            background: transparent;
            color: inherit;
            font-size: 23px;
            line-height: 1;
            cursor: pointer;
            transform: translateY(-50%);
        }

        .kp-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .kp-stat-card {
            position: relative;
            min-height: 112px;
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow:
                0 2px 4px rgba(17, 40, 48, .04),
                4px 4px 0 rgba(13, 65, 84, .045);
        }

        .kp-stat-accent {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--kp-primary);
        }

        .kp-stat-active .kp-stat-accent {
            background: #25845b;
        }

        .kp-stat-inactive .kp-stat-accent {
            background: #8b9aa0;
        }

        .kp-stat-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 112px;
            padding: 22px;
        }

        .kp-stat-label {
            display: block;
            margin-bottom: 7px;
            color: var(--kp-muted);
            font-size: 14px;
            font-weight: 650;
        }

        .kp-stat-content strong {
            display: block;
            color: #102d36;
            font-size: 28px;
            line-height: 1;
            font-weight: 760;
        }

        .kp-stat-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 10px;
        }

        .kp-stat-icon svg {
            width: 23px;
            height: 23px;
            stroke-width: 1.7;
        }

        .kp-directory-card {
            position: relative;
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow:
                0 3px 7px rgba(17, 40, 48, .05),
                5px 5px 0 rgba(13, 65, 84, .035);
        }

        .kp-card-top-line {
            width: 100%;
            height: 4px;
            background: linear-gradient(
                90deg,
                var(--kp-primary),
                #17647e,
                var(--kp-primary)
            );
        }

        .kp-directory-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 19px 21px 16px;
        }

        .kp-directory-header h2 {
            margin: 0;
            color: #17313a;
            font-size: 19px;
            line-height: 1.3;
            font-weight: 750;
        }

        .kp-directory-header p {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .kp-result-count {
            padding: 7px 11px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d6e7ec;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .kp-filter-panel {
            display: grid;
            grid-template-columns: minmax(280px, 1.7fr) minmax(170px, 1fr) minmax(160px, .9fr) auto;
            align-items: end;
            gap: 12px;
            margin: 0 20px 18px;
            padding: 15px;
            background: #f7fafb;
            border: 1px solid #e1eaed;
            border-radius: 9px;
        }

        .kp-filter-group label {
            display: block;
            margin-bottom: 6px;
            color: #405861;
            font-size: 13px;
            font-weight: 700;
        }

        .kp-input-with-icon {
            position: relative;
        }

        .kp-input-with-icon svg {
            position: absolute;
            top: 50%;
            left: 12px;
            width: 17px;
            height: 17px;
            color: #809198;
            stroke-width: 1.8;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .kp-filter-panel input,
        .kp-filter-panel select {
            width: 100%;
            height: 41px;
            padding: 0 11px;
            color: #243b43;
            background: #fff;
            border: 1px solid #cedde2;
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            font-size: 14px;
            transition:
                border-color .18s ease,
                box-shadow .18s ease;
        }

        .kp-input-with-icon input {
            padding-left: 38px;
        }

        .kp-filter-panel input:focus,
        .kp-filter-panel select:focus {
            border-color: #5f8d9d;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .08);
        }

        .kp-filter-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .kp-filter-button {
            color: #fff;
            background: var(--kp-primary);
            border: 1px solid var(--kp-primary);
        }

        .kp-filter-button:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-clear-button {
            color: #526970;
            background: #fff;
            border: 1px solid #ccdadd;
        }

        .kp-clear-button:hover {
            color: var(--kp-primary);
            border-color: #9eb8c1;
            background: #f9fbfc;
        }

        .kp-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-top: 1px solid #e6edef;
        }

        .kp-table {
            width: 100%;
            min-width: 1060px;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 12px 15px;
            color: #60737b;
            background: #f8fafb;
            border-bottom: 1px solid #dfe8eb;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .045em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 14px 15px;
            border-bottom: 1px solid #e8eef0;
            color: #344c55;
            font-size: 14px;
            vertical-align: middle;
        }

        .kp-table tbody tr {
            transition: background-color .16s ease;
        }

        .kp-table tbody tr:hover {
            background: #fbfcfd;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-company-cell {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 215px;
        }

        .kp-company-avatar {
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e6eb;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 800;
        }

        .kp-company-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .kp-company-details {
            min-width: 0;
        }

        .kp-company-name {
            display: block;
            overflow: hidden;
            color: #173942;
            font-size: 15px;
            font-weight: 750;
            line-height: 1.3;
            text-decoration: none;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-company-name:hover {
            color: var(--kp-primary);
        }

        .kp-company-details span {
            display: block;
            margin-top: 3px;
            overflow: hidden;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.3;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-type-badge {
            display: inline-flex;
            align-items: center;
            max-width: 170px;
            padding: 5px 8px;
            overflow: hidden;
            color: #365966;
            background: #f0f6f8;
            border: 1px solid #d8e6ea;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-info-stack {
            display: flex;
            flex-direction: column;
            gap: 4px;
            line-height: 1.3;
        }

        .kp-info-stack span,
        .kp-info-stack a {
            color: #405760;
            font-size: 13px;
            text-decoration: none;
        }

        .kp-info-stack a:hover {
            color: var(--kp-primary);
        }

        .kp-info-stack small {
            display: block;
            margin-bottom: 1px;
            color: #84959b;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .03em;
            text-transform: uppercase;
        }

        .kp-muted {
            color: #8a999e !important;
            font-style: italic;
        }

        .kp-location {
            display: flex;
            flex-direction: column;
            gap: 3px;
            line-height: 1.3;
        }

        .kp-location strong {
            color: #3b535b;
            font-size: 13px;
            font-weight: 700;
        }

        .kp-location span {
            color: #71838a;
            font-size: 12px;
        }

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 750;
            white-space: nowrap;
        }

        .kp-status > span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .kp-status-active {
            color: var(--kp-success);
            background: var(--kp-success-soft);
            border: 1px solid #cce8d9;
        }

        .kp-status-active > span {
            background: #238355;
        }

        .kp-status-inactive {
            color: #65747a;
            background: #f1f4f5;
            border: 1px solid #dce4e6;
        }

        .kp-status-inactive > span {
            background: #8a999e;
        }

        .kp-actions-column {
            text-align: right !important;
        }

        .kp-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 5px;
            white-space: nowrap;
        }

        .kp-actions form {
            display: inline-flex;
            margin: 0;
        }

        .kp-action-button {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            transition:
                background-color .16s ease,
                border-color .16s ease,
                color .16s ease,
                transform .16s ease;
        }

        .kp-action-button:hover {
            transform: translateY(-1px);
        }

        .kp-action-button svg {
            width: 15px;
            height: 15px;
            stroke-width: 1.8;
        }

        .kp-action-view {
            color: #496873;
            background: #f4f8f9;
            border-color: #d8e5e9;
        }

        .kp-action-view:hover {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-color: #bdd7df;
        }

        .kp-action-edit {
            color: #315f70;
            background: #edf5f7;
            border-color: #d0e1e6;
        }

        .kp-action-edit:hover {
            color: #17495d;
            background: #e0eef2;
            border-color: #b7d1d9;
        }

        .kp-action-warning {
            color: var(--kp-warning);
            background: var(--kp-warning-soft);
            border-color: #efdfad;
        }

        .kp-action-warning:hover {
            background: #ffefbf;
            border-color: #e2ca87;
        }

        .kp-action-success {
            color: var(--kp-success);
            background: var(--kp-success-soft);
            border-color: #c8e7d6;
        }

        .kp-action-success:hover {
            background: #dcf2e5;
            border-color: #a9d7bd;
        }

        .kp-action-delete {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            border-color: #efd0cc;
        }

        .kp-action-delete:hover {
            background: #ffe3df;
            border-color: #e6b5af;
        }

        .kp-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 330px;
            padding: 35px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e6eb;
            border-radius: 14px;
        }

        .kp-empty-icon svg {
            width: 29px;
            height: 29px;
            stroke-width: 1.5;
        }

        .kp-empty-state h3 {
            margin: 0;
            color: #263f47;
            font-size: 18px;
            font-weight: 750;
        }

        .kp-empty-state p {
            max-width: 480px;
            margin: 7px auto 18px;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-pagination {
            display: flex;
            justify-content: flex-end;
            padding: 15px 20px;
            border-top: 1px solid #e5ecee;
        }

        .kp-pagination nav {
            display: flex;
            align-items: center;
        }

        .kp-pagination svg {
            width: 16px;
            height: 16px;
        }

        @media (max-width: 1100px) {
            .kp-filter-panel {
                grid-template-columns: 1fr 1fr;
            }

            .kp-filter-search {
                grid-column: span 2;
            }

            .kp-filter-actions {
                justify-content: flex-start;
            }
        }

        @media (max-width: 800px) {
            .kp-companies-page {
                padding: 15px 14px 28px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-primary-button {
                width: 100%;
            }

            .kp-stats-grid {
                grid-template-columns: 1fr;
            }

            .kp-directory-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-filter-panel {
                grid-template-columns: 1fr;
            }

            .kp-filter-search {
                grid-column: auto;
            }

            .kp-filter-actions {
                width: 100%;
            }

            .kp-filter-button,
            .kp-clear-button {
                flex: 1;
            }
        }

        @media (max-width: 520px) {
            .kp-heading-row {
                align-items: flex-start;
            }

            .kp-heading-icon {
                width: 40px;
                height: 40px;
                flex-basis: 40px;
            }

            .kp-heading-row h1 {
                font-size: 22px;
            }

            .kp-heading-row p {
                font-size: 14px;
            }

            .kp-directory-header {
                padding: 17px 15px 14px;
            }

            .kp-filter-panel {
                margin: 0 12px 15px;
                padding: 12px;
            }
        }
    </style>
</x-app-layout>