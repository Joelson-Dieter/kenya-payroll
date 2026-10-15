{{-- resources/views/positions/show.blade.php --}}

<x-app-layout title="Position Details" pageTitle="Position Details">

    <div class="kp-position-page">

        {{-- ================================================================
            PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">

            <div class="kp-header-copy">
                <div class="kp-eyebrow">HUMAN RESOURCES</div>

                <h1>{{ $position->title }}</h1>

                <p>
                    View position details, employment classification,
                    salary range and organizational assignment.
                </p>
            </div>

            <div class="kp-header-actions">

                <a href="{{ route('positions.index') }}" class="kp-btn kp-btn-light">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5"></path>
                        <path d="M12 19l-7-7 7-7"></path>
                    </svg>
                    Positions
                </a>

                <a href="{{ route('positions.edit', $position) }}" class="kp-btn kp-btn-primary">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 20h9"></path>
                        <path d="M16.5 3.5a2.12 2.12 0 013 3L8 18l-4 1 1-4Z"></path>
                    </svg>
                    Edit Position
                </a>

            </div>

        </div>


        {{-- ================================================================
            FLASH MESSAGES
        ================================================================= --}}
        @if(session('success'))
            <div class="kp-alert kp-alert-success">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20 6L9 17l-5-5"></path>
                    </svg>
                </div>

                <div>
                    <strong>Success</strong>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="kp-alert kp-alert-error">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 9v4"></path>
                        <path d="M12 17h.01"></path>
                        <circle cx="12" cy="12" r="9"></circle>
                    </svg>
                </div>

                <div>
                    <strong>Action blocked</strong>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif


        {{-- ================================================================
            SUMMARY CARDS
        ================================================================= --}}
        <div class="kp-summary-grid">

            <div class="kp-summary-card">
                <div class="kp-summary-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20 7h-4V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2H4a2 2 0 00-2 2v9a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2Z"></path>
                        <path d="M8 7V5h8v2"></path>
                    </svg>
                </div>

                <div class="kp-summary-content">
                    <span>Position Code</span>
                    <strong>{{ $position->formatted_code }}</strong>
                </div>
            </div>


            <div class="kp-summary-card">
                <div class="kp-summary-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 21h18"></path>
                        <path d="M5 21V5a2 2 0 012-2h10a2 2 0 012 2v16"></path>
                        <path d="M9 7h2"></path>
                        <path d="M13 7h2"></path>
                        <path d="M9 11h2"></path>
                        <path d="M13 11h2"></path>
                        <path d="M9 15h2"></path>
                        <path d="M13 15h2"></path>
                    </svg>
                </div>

                <div class="kp-summary-content">
                    <span>Company</span>
                    <strong>{{ $position->company_name }}</strong>
                </div>
            </div>


            <div class="kp-summary-card">
                <div class="kp-summary-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                        <path d="M8 9h8"></path>
                        <path d="M8 13h5"></path>
                        <path d="M8 17h3"></path>
                    </svg>
                </div>

                <div class="kp-summary-content">
                    <span>Employment Category</span>
                    <strong>{{ $position->employment_category_label }}</strong>
                </div>
            </div>


            <div class="kp-summary-card">
                <div class="kp-summary-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 2v20"></path>
                        <path d="M17 5H9.5a3.5 3.5 0 000 7H14.5a3.5 3.5 0 010 7H7"></path>
                    </svg>
                </div>

                <div class="kp-summary-content">
                    <span>Salary Range</span>
                    <strong>{{ $position->salary_range }}</strong>
                </div>
            </div>

        </div>


        {{-- ================================================================
            MAIN CONTENT
        ================================================================= --}}
        <div class="kp-content-grid">

            {{-- ============================================================
                POSITION INFORMATION
            ============================================================= --}}
            <section class="kp-card">

                <div class="kp-card-header">

                    <div>
                        <div class="kp-section-label">POSITION INFORMATION</div>

                        <h2>Position Details</h2>

                        <p>
                            Core information and organizational classification
                            for this position.
                        </p>
                    </div>

                    <span class="kp-status {{ $position->isActive() ? 'kp-status-active' : 'kp-status-inactive' }}">
                        <span class="kp-status-dot"></span>
                        {{ $position->isActive() ? 'Active' : 'Inactive' }}
                    </span>

                </div>


                <div class="kp-details-grid">

                    <div class="kp-detail-item">
                        <span>Position Title</span>
                        <strong>{{ $position->title }}</strong>
                    </div>

                    <div class="kp-detail-item">
                        <span>Position Code</span>
                        <strong>{{ $position->formatted_code }}</strong>
                    </div>

                    <div class="kp-detail-item">
                        <span>Job Level</span>
                        <strong>
                            {{ $position->job_level ?: 'Not specified' }}
                        </strong>
                    </div>

                    <div class="kp-detail-item">
                        <span>Employment Category</span>
                        <strong>
                            {{ $position->employment_category_label }}
                        </strong>
                    </div>

                    <div class="kp-detail-item">
                        <span>Company</span>
                        <strong>
                            {{ $position->company_name }}
                        </strong>
                    </div>

                    <div class="kp-detail-item">
                        <span>Department</span>
                        <strong>
                            {{ $position->department_name }}
                        </strong>
                    </div>

                </div>


                <div class="kp-description-block">

                    <div class="kp-description-title">
                        Description
                    </div>

                    @if($position->description)
                        <p>{{ $position->description }}</p>
                    @else
                        <div class="kp-empty-description">
                            No position description has been provided.
                        </div>
                    @endif

                </div>

            </section>


            {{-- ============================================================
                SALARY INFORMATION
            ============================================================= --}}
            <section class="kp-card">

                <div class="kp-card-header">

                    <div>
                        <div class="kp-section-label">COMPENSATION</div>

                        <h2>Salary Range</h2>

                        <p>
                            Salary guidance attached to this position.
                        </p>
                    </div>

                    <div class="kp-card-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2v20"></path>
                            <path d="M17 5H9.5a3.5 3.5 0 000 7H14.5a3.5 3.5 0 010 7H7"></path>
                        </svg>
                    </div>

                </div>


                <div class="kp-salary-grid">

                    <div class="kp-salary-box">
                        <span>Minimum Salary</span>

                        <strong>
                            @if($position->minimum_salary !== null)
                                KSh {{ number_format((float) $position->minimum_salary, 2) }}
                            @else
                                Not specified
                            @endif
                        </strong>
                    </div>


                    <div class="kp-salary-box">
                        <span>Maximum Salary</span>

                        <strong>
                            @if($position->maximum_salary !== null)
                                KSh {{ number_format((float) $position->maximum_salary, 2) }}
                            @else
                                Not specified
                            @endif
                        </strong>
                    </div>

                </div>


                @if($position->hasSalaryRange())
                    <div class="kp-salary-note">

                        @if($position->hasValidSalaryRange())
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M20 6L9 17l-5-5"></path>
                            </svg>

                            <span>
                                This position has a valid salary range configured.
                            </span>
                        @else
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 9v4"></path>
                                <path d="M12 17h.01"></path>
                                <circle cx="12" cy="12" r="9"></circle>
                            </svg>

                            <span>
                                The configured salary range requires review.
                            </span>
                        @endif

                    </div>
                @else
                    <div class="kp-salary-note kp-salary-note-neutral">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 8v4"></path>
                            <path d="M12 16h.01"></path>
                        </svg>

                        <span>
                            No salary range has been configured for this position.
                        </span>

                    </div>
                @endif

            </section>


            {{-- ============================================================
                ORGANIZATIONAL ASSIGNMENT
            ============================================================= --}}
            <section class="kp-card">

                <div class="kp-card-header">

                    <div>
                        <div class="kp-section-label">ORGANIZATION</div>

                        <h2>Organizational Assignment</h2>

                        <p>
                            Where this position sits within the company structure.
                        </p>
                    </div>

                    <div class="kp-card-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="5" r="3"></circle>
                            <circle cx="5" cy="19" r="3"></circle>
                            <circle cx="19" cy="19" r="3"></circle>
                            <path d="M12 8v4"></path>
                            <path d="M12 12H5v4"></path>
                            <path d="M12 12h7v4"></path>
                        </svg>
                    </div>

                </div>


                <div class="kp-org-list">

                    <div class="kp-org-item">

                        <div class="kp-org-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M3 21h18"></path>
                                <path d="M5 21V5a2 2 0 012-2h10a2 2 0 012 2v16"></path>
                                <path d="M9 7h2"></path>
                                <path d="M13 7h2"></path>
                                <path d="M9 11h2"></path>
                                <path d="M13 11h2"></path>
                            </svg>
                        </div>

                        <div>
                            <span>Company</span>
                            <strong>{{ $position->company_name }}</strong>

                            @if($position->company?->trading_name)
                                <small>
                                    {{ $position->company->trading_name }}
                                </small>
                            @endif
                        </div>

                    </div>


                    <div class="kp-org-item">

                        <div class="kp-org-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                                <path d="M8 9h8"></path>
                                <path d="M8 13h8"></path>
                                <path d="M8 17h5"></path>
                            </svg>
                        </div>

                        <div>
                            <span>Department</span>

                            <strong>
                                {{ $position->department_name }}
                            </strong>

                            @if($position->department)
                                <small>
                                    {{ $position->department->code
                                        ? strtoupper($position->department->code)
                                        : 'No department code' }}
                                </small>
                            @endif
                        </div>

                    </div>


                    <div class="kp-org-item">

                        <div class="kp-org-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="8" r="4"></circle>
                                <path d="M4 21a8 8 0 0116 0"></path>
                            </svg>
                        </div>

                        <div>
                            <span>Employee Assignment</span>

                            <strong>
                                Employee assignments will be managed from
                                the Employees module.
                            </strong>

                            <small>
                                Employee records can be linked to this position
                                once the Employees module is active.
                            </small>
                        </div>

                    </div>

                </div>

            </section>


            {{-- ============================================================
                POSITION NOTES
            ============================================================= --}}
            <section class="kp-card">

                <div class="kp-card-header">

                    <div>
                        <div class="kp-section-label">ADMINISTRATION</div>

                        <h2>Notes</h2>

                        <p>
                            Additional internal information for this position.
                        </p>
                    </div>

                    <div class="kp-card-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 4h16v16H4z"></path>
                            <path d="M8 9h8"></path>
                            <path d="M8 13h8"></path>
                            <path d="M8 17h5"></path>
                        </svg>
                    </div>

                </div>


                @if($position->notes)
                    <div class="kp-notes-box">
                        {{ $position->notes }}
                    </div>
                @else
                    <div class="kp-empty-description">
                        No internal notes have been added to this position.
                    </div>
                @endif

            </section>

        </div>


        {{-- ================================================================
            RECORD INFORMATION
        ================================================================= --}}
        <section class="kp-card kp-record-card">

            <div class="kp-card-header">

                <div>
                    <div class="kp-section-label">RECORD INFORMATION</div>

                    <h2>Position Record</h2>

                    <p>
                        System information and record timestamps.
                    </p>
                </div>

            </div>


            <div class="kp-record-grid">

                <div class="kp-record-item">
                    <span>Position ID</span>
                    <strong>#{{ $position->id }}</strong>
                </div>

                <div class="kp-record-item">
                    <span>Status</span>

                    <strong class="{{ $position->isActive() ? 'kp-text-active' : 'kp-text-inactive' }}">
                        {{ $position->isActive() ? 'Active' : 'Inactive' }}
                    </strong>
                </div>

                <div class="kp-record-item">
                    <span>Created</span>

                    <strong>
                        {{ $position->created_at?->format('d M Y, H:i') ?? '—' }}
                    </strong>
                </div>

                <div class="kp-record-item">
                    <span>Last Updated</span>

                    <strong>
                        {{ $position->updated_at?->format('d M Y, H:i') ?? '—' }}
                    </strong>
                </div>

            </div>

        </section>


        {{-- ================================================================
            ACTIONS
        ================================================================= --}}
        <div class="kp-bottom-actions">

            <a href="{{ route('positions.index') }}" class="kp-btn kp-btn-light">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M19 12H5"></path>
                    <path d="M12 19l-7-7 7-7"></path>
                </svg>
                Back to Positions
            </a>

            <div class="kp-bottom-right">

                <a href="{{ route('positions.edit', $position) }}" class="kp-btn kp-btn-primary">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 20h9"></path>
                        <path d="M16.5 3.5a2.12 2.12 0 013 3L8 18l-4 1 1-4Z"></path>
                    </svg>
                    Edit Position
                </a>

                @if($position->isInactive())
                    <form
                        method="POST"
                        action="{{ route('positions.destroy', $position) }}"
                        onsubmit="return confirm('Are you sure you want to remove this position? This action cannot be undone from the normal interface.');"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="kp-btn kp-btn-danger">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M3 6h18"></path>
                                <path d="M8 6V4h8v2"></path>
                                <path d="M19 6l-1 15H6L5 6"></path>
                                <path d="M10 11v6"></path>
                                <path d="M14 11v6"></path>
                            </svg>
                            Remove Position
                        </button>
                    </form>
                @endif

            </div>

        </div>

    </div>


    {{-- ====================================================================
        STYLES
    ===================================================================== --}}
    <style>

        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #083344;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d8e2e6;
            --kp-border-light: #e8eef1;
            --kp-text: #18323d;
            --kp-muted: #61737b;
            --kp-success: #176b48;
            --kp-success-bg: #eaf7f0;
            --kp-danger: #a33a3a;
            --kp-danger-bg: #fff0f0;
            --kp-warning: #8a6518;
            --kp-warning-bg: #fff8e7;
            --kp-white: #ffffff;
            --kp-bg: #f5f8f9;
        }


        * {
            box-sizing: border-box;
        }


        .kp-position-page {
            width: 100%;
            max-width: none;
            padding: 8px 14px 40px;
            color: var(--kp-text);
            font-size: 16px;
        }


        /* ================================================================
           HEADER
        ================================================================ */

        .kp-page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 18px;
        }

        .kp-header-copy {
            min-width: 0;
        }

        .kp-eyebrow,
        .kp-section-label {
            color: var(--kp-primary);
            font-size: 16px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .kp-header-copy h1 {
            margin: 4px 0 5px;
            color: var(--kp-primary-dark);
            font-size: 28px;
            line-height: 1.2;
            font-weight: 800;
        }

        .kp-header-copy p {
            margin: 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.55;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }


        /* ================================================================
           BUTTONS
        ================================================================ */

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 10px 16px;
            border-radius: 9px;
            border: 1px solid transparent;
            text-decoration: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
            transition: .18s ease;
            white-space: nowrap;
        }

        .kp-btn svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex: 0 0 auto;
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 5px 12px rgba(13, 65, 84, .16);
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-btn-light {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-light:hover {
            background: var(--kp-primary-soft);
            border-color: #b9ccd3;
        }

        .kp-btn-danger {
            color: var(--kp-danger);
            background: #fff;
            border-color: #e5baba;
        }

        .kp-btn-danger:hover {
            background: var(--kp-danger-bg);
            border-color: #d99d9d;
        }


        /* ================================================================
           ALERTS
        ================================================================ */

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            margin-bottom: 18px;
            border: 1px solid;
            border-radius: 10px;
            font-size: 16px;
        }

        .kp-alert-icon {
            width: 24px;
            height: 24px;
            flex: 0 0 24px;
        }

        .kp-alert-icon svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-alert strong {
            display: block;
            margin-bottom: 2px;
            font-size: 16px;
        }

        .kp-alert span {
            display: block;
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-alert-success {
            color: var(--kp-success);
            background: var(--kp-success-bg);
            border-color: #c5e5d5;
        }

        .kp-alert-error {
            color: var(--kp-danger);
            background: var(--kp-danger-bg);
            border-color: #eccaca;
        }


        /* ================================================================
           SUMMARY
        ================================================================ */

        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .kp-summary-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
            padding: 17px;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow:
                0 3px 0 rgba(13, 65, 84, .04),
                0 8px 20px rgba(20, 50, 60, .05);
            overflow: hidden;
        }

        .kp-summary-card::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: 4px;
            background: var(--kp-primary);
        }

        .kp-summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            flex: 0 0 43px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 9px;
        }

        .kp-summary-icon svg {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-summary-content {
            min-width: 0;
        }

        .kp-summary-content span {
            display: block;
            margin-bottom: 4px;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.35;
        }

        .kp-summary-content strong {
            display: block;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }


        /* ================================================================
           CONTENT GRID
        ================================================================ */

        .kp-content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr);
            gap: 18px;
            margin-bottom: 18px;
        }

        .kp-card {
            min-width: 0;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow:
                0 3px 0 rgba(13, 65, 84, .04),
                0 9px 24px rgba(20, 50, 60, .05);
            overflow: hidden;
        }

        .kp-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding: 20px 21px;
            border-bottom: 1px solid var(--kp-border-light);
        }

        .kp-card-header h2 {
            margin: 4px 0 5px;
            color: var(--kp-primary-dark);
            font-size: 20px;
            line-height: 1.3;
            font-weight: 800;
        }

        .kp-card-header p {
            margin: 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 9px;
        }

        .kp-card-icon svg {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }


        /* ================================================================
           STATUS
        ================================================================ */

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border-radius: 999px;
            font-size: 16px;
            font-weight: 700;
            white-space: nowrap;
        }

        .kp-status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
        }

        .kp-status-active {
            color: var(--kp-success);
            background: var(--kp-success-bg);
        }

        .kp-status-inactive {
            color: var(--kp-danger);
            background: var(--kp-danger-bg);
        }


        /* ================================================================
           DETAILS
        ================================================================ */

        .kp-details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0;
            padding: 5px 21px;
        }

        .kp-detail-item {
            min-width: 0;
            padding: 16px 12px;
            border-bottom: 1px solid var(--kp-border-light);
        }

        .kp-detail-item:nth-child(odd) {
            padding-left: 0;
        }

        .kp-detail-item:nth-child(even) {
            padding-right: 0;
        }

        .kp-detail-item span {
            display: block;
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.4;
        }

        .kp-detail-item strong {
            display: block;
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }


        /* ================================================================
           DESCRIPTION
        ================================================================ */

        .kp-description-block {
            padding: 18px 21px 21px;
        }

        .kp-description-title {
            margin-bottom: 8px;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-description-block p {
            margin: 0;
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.65;
            white-space: pre-line;
        }

        .kp-empty-description {
            padding: 15px;
            color: var(--kp-muted);
            background: var(--kp-bg);
            border: 1px dashed var(--kp-border);
            border-radius: 8px;
            font-size: 16px;
            line-height: 1.5;
        }


        /* ================================================================
           SALARY
        ================================================================ */

        .kp-salary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
            padding: 20px 21px;
        }

        .kp-salary-box {
            padding: 17px;
            background: var(--kp-bg);
            border: 1px solid var(--kp-border);
            border-radius: 9px;
        }

        .kp-salary-box span {
            display: block;
            margin-bottom: 8px;
            color: var(--kp-muted);
            font-size: 16px;
        }

        .kp-salary-box strong {
            display: block;
            color: var(--kp-primary-dark);
            font-size: 18px;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .kp-salary-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin: 0 21px 21px;
            padding: 13px 14px;
            color: var(--kp-success);
            background: var(--kp-success-bg);
            border: 1px solid #c5e5d5;
            border-radius: 8px;
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-salary-note svg {
            width: 19px;
            height: 19px;
            flex: 0 0 19px;
            margin-top: 1px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-salary-note-neutral {
            color: var(--kp-muted);
            background: var(--kp-bg);
            border-color: var(--kp-border);
        }


        /* ================================================================
           ORGANIZATION
        ================================================================ */

        .kp-org-list {
            padding: 5px 21px 21px;
        }

        .kp-org-item {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 17px 0;
            border-bottom: 1px solid var(--kp-border-light);
        }

        .kp-org-item:last-child {
            border-bottom: 0;
        }

        .kp-org-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 41px;
            height: 41px;
            flex: 0 0 41px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 8px;
        }

        .kp-org-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-org-item > div:last-child {
            min-width: 0;
        }

        .kp-org-item span {
            display: block;
            margin-bottom: 4px;
            color: var(--kp-muted);
            font-size: 16px;
        }

        .kp-org-item strong {
            display: block;
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.45;
        }

        .kp-org-item small {
            display: block;
            margin-top: 4px;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.45;
        }


        /* ================================================================
           NOTES
        ================================================================ */

        .kp-notes-box {
            margin: 20px 21px 21px;
            padding: 17px;
            color: var(--kp-text);
            background: var(--kp-bg);
            border: 1px solid var(--kp-border);
            border-left: 4px solid var(--kp-primary);
            border-radius: 8px;
            font-size: 16px;
            line-height: 1.65;
            white-space: pre-line;
        }


        /* ================================================================
           RECORD
        ================================================================ */

        .kp-record-card {
            margin-bottom: 18px;
        }

        .kp-record-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            padding: 5px 21px 20px;
        }

        .kp-record-item {
            min-width: 0;
            padding: 15px 17px;
            border-right: 1px solid var(--kp-border-light);
        }

        .kp-record-item:first-child {
            padding-left: 0;
        }

        .kp-record-item:last-child {
            padding-right: 0;
            border-right: 0;
        }

        .kp-record-item span {
            display: block;
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 16px;
        }

        .kp-record-item strong {
            display: block;
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .kp-text-active {
            color: var(--kp-success) !important;
        }

        .kp-text-inactive {
            color: var(--kp-danger) !important;
        }


        /* ================================================================
           BOTTOM ACTIONS
        ================================================================ */

        .kp-bottom-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 2px;
        }

        .kp-bottom-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .kp-bottom-right form {
            margin: 0;
        }


        /* ================================================================
           RESPONSIVE
        ================================================================ */

        @media (max-width: 1100px) {

            .kp-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-content-grid {
                grid-template-columns: 1fr;
            }

            .kp-record-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-record-item {
                border-bottom: 1px solid var(--kp-border-light);
            }

            .kp-record-item:nth-child(2) {
                border-right: 0;
            }

            .kp-record-item:nth-child(3) {
                padding-left: 0;
            }

            .kp-record-item:nth-child(3),
            .kp-record-item:nth-child(4) {
                border-bottom: 0;
            }
        }


        @media (max-width: 760px) {

            .kp-position-page {
                padding: 8px 10px 30px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .kp-header-copy h1 {
                font-size: 25px;
            }

            .kp-summary-grid {
                grid-template-columns: 1fr;
            }

            .kp-details-grid {
                grid-template-columns: 1fr;
                padding-left: 21px;
                padding-right: 21px;
            }

            .kp-detail-item,
            .kp-detail-item:nth-child(odd),
            .kp-detail-item:nth-child(even) {
                padding-left: 0;
                padding-right: 0;
            }

            .kp-salary-grid {
                grid-template-columns: 1fr;
            }

            .kp-record-grid {
                grid-template-columns: 1fr;
            }

            .kp-record-item,
            .kp-record-item:first-child,
            .kp-record-item:nth-child(3),
            .kp-record-item:nth-child(4) {
                padding-left: 0;
                padding-right: 0;
                border-right: 0;
                border-bottom: 1px solid var(--kp-border-light);
            }

            .kp-record-item:last-child {
                border-bottom: 0;
            }

            .kp-bottom-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .kp-bottom-right {
                width: 100%;
                justify-content: stretch;
                flex-direction: column;
            }

            .kp-bottom-actions .kp-btn,
            .kp-bottom-right .kp-btn,
            .kp-bottom-right form,
            .kp-bottom-right form .kp-btn {
                width: 100%;
            }

            .kp-btn {
                width: 100%;
            }
        }


        @media (max-width: 480px) {

            .kp-card-header {
                padding: 17px;
            }

            .kp-details-grid {
                padding-left: 17px;
                padding-right: 17px;
            }

            .kp-description-block,
            .kp-org-list {
                padding-left: 17px;
                padding-right: 17px;
            }

            .kp-salary-grid {
                padding-left: 17px;
                padding-right: 17px;
            }

            .kp-salary-note {
                margin-left: 17px;
                margin-right: 17px;
            }

            .kp-record-grid {
                padding-left: 17px;
                padding-right: 17px;
            }

            .kp-notes-box {
                margin-left: 17px;
                margin-right: 17px;
            }

            .kp-header-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .kp-header-actions .kp-btn {
                width: 100%;
            }
        }

    </style>

</x-app-layout>