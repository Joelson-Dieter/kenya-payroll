<x-app-layout title="Generate Statutory Return" pageTitle="Generate Statutory Return">

    @php
        /*
        |--------------------------------------------------------------------------
        | Supported statutory return types
        |--------------------------------------------------------------------------
        | These are intentionally defined locally because the
        | StatutoryReturn model does not expose a RETURN_TYPES constant.
        */
        $supportedReturnTypes = $returnTypes ?? [
            'paye',
            'nssf',
            'shif',
            'housing_levy',
            'nita',
            'pension',
            'helb',
        ];

        $returnLabels = [
            'paye' => 'PAYE',
            'nssf' => 'NSSF',
            'shif' => 'SHIF',
            'housing_levy' => 'Housing Levy',
            'nita' => 'NITA',
            'pension' => 'Pension',
            'helb' => 'HELB',
        ];

        $returnAuthorities = [
            'paye' => 'KRA',
            'nssf' => 'NSSF',
            'shif' => 'SHA',
            'housing_levy' => 'KRA',
            'nita' => 'NITA',
            'pension' => 'Pension Scheme',
            'helb' => 'HELB',
        ];
    @endphp

    <div class="kp-statutory-create-page">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">

            <div class="kp-page-heading">

                <div class="kp-eyebrow">
                    PAYROLL COMPLIANCE
                </div>

                <h1>
                    Generate Statutory Return
                </h1>

                <p>
                    Generate a statutory return directly from a processed
                    payroll run and prepare it for review, submission and
                    payment.
                </p>

            </div>

            <div class="kp-page-actions">

                <a
                    href="{{ route('statutory-returns.index') }}"
                    class="kp-btn kp-btn-light"
                >
                    <svg
                        width="17"
                        height="17"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M19 12H5"/>
                        <path d="M12 19l-7-7 7-7"/>
                    </svg>

                    <span>Back to Returns</span>
                </a>

            </div>

        </div>

        {{-- ================================================================
             VALIDATION ERRORS
        ================================================================= --}}
        @if ($errors->any())

            <div class="kp-alert">

                <div class="kp-alert-icon">
                    !
                </div>

                <div>

                    <div class="kp-alert-title">
                        Please correct the following:
                    </div>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            </div>

        @endif

        {{-- ================================================================
             MAIN LAYOUT
        ================================================================= --}}
        <div class="kp-create-grid">

            {{-- ============================================================
                 MAIN FORM
            ============================================================= --}}
            <div>

                <div class="kp-card">

                    <div class="kp-card-header">

                        <div>

                            <h2 class="kp-card-title">
                                Return Details
                            </h2>

                            <p class="kp-card-description">
                                Select the payroll run and statutory obligation
                                to generate.
                            </p>

                        </div>

                        <div class="kp-card-badge">
                            Required fields marked *
                        </div>

                    </div>

                    <div class="kp-card-body">

                        <form
                            method="POST"
                            action="{{ route('statutory-returns.store') }}"
                        >
                            @csrf

                            {{-- ====================================================
                                 PAYROLL RUN
                            ===================================================== --}}
                            <div class="kp-field">

                                <label
                                    for="payroll_run_id"
                                    class="kp-label"
                                >
                                    Payroll Run
                                    <span class="kp-required">*</span>
                                </label>

                                <select
                                    id="payroll_run_id"
                                    name="payroll_run_id"
                                    class="kp-select @error('payroll_run_id') kp-input-error @enderror"
                                    required
                                >

                                    <option value="">
                                        Select a processed payroll run
                                    </option>

                                    @foreach (($payrollRuns ?? collect()) as $run)

                                        @php
                                            $period = $run->payrollPeriod;

                                            if ($period) {
                                                if (!empty($period->name)) {
                                                    $periodLabel = $period->name;
                                                } elseif (!empty($period->period_name)) {
                                                    $periodLabel = $period->period_name;
                                                } elseif ($period->start_date) {
                                                    $periodLabel = \Illuminate\Support\Carbon::parse(
                                                        $period->start_date
                                                    )->format('M Y');
                                                } else {
                                                    $periodLabel = 'Payroll Period';
                                                }
                                            } else {
                                                $periodLabel = 'Payroll Period';
                                            }

                                            $runStatus = ucfirst(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $run->status ?? 'unknown'
                                                )
                                            );

                                            $runDate = $run->created_at
                                                ? $run->created_at->format('d M Y')
                                                : null;
                                        @endphp

                                        <option
                                            value="{{ $run->id }}"
                                            @selected((string) old('payroll_run_id') === (string) $run->id)
                                        >
                                            {{ $periodLabel }}
                                            — Run #{{ $run->id }}
                                            — {{ $runStatus }}
                                            @if ($runDate)
                                                — {{ $runDate }}
                                            @endif
                                        </option>

                                    @endforeach

                                </select>

                                <div class="kp-help">
                                    Select a payroll run whose calculations
                                    have already been completed.
                                </div>

                                @error('payroll_run_id')
                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- ====================================================
                                 RETURN TYPE
                            ===================================================== --}}
                            <div class="kp-field">

                                <label
                                    for="return_type"
                                    class="kp-label"
                                >
                                    Statutory Return Type
                                    <span class="kp-required">*</span>
                                </label>

                                <select
                                    id="return_type"
                                    name="return_type"
                                    class="kp-select @error('return_type') kp-input-error @enderror"
                                    required
                                >

                                    <option value="">
                                        Select statutory return
                                    </option>

                                    @foreach ($supportedReturnTypes as $type)

                                        <option
                                            value="{{ $type }}"
                                            @selected(old('return_type') === $type)
                                        >
                                            {{ $returnLabels[$type] ?? ucwords(str_replace('_', ' ', $type)) }}
                                            — {{ $returnAuthorities[$type] ?? 'Statutory Authority' }}
                                        </option>

                                    @endforeach

                                </select>

                                <div class="kp-help">
                                    The system will calculate the return
                                    using statutory amounts captured in the
                                    selected payroll run.
                                </div>

                                @error('return_type')
                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- ====================================================
                                 DATES / NUMBER
                            ===================================================== --}}
                            <div class="kp-form-grid">

                                <div class="kp-field">

                                    <label
                                        for="due_date"
                                        class="kp-label"
                                    >
                                        Due Date
                                    </label>

                                    <input
                                        type="date"
                                        id="due_date"
                                        name="due_date"
                                        class="kp-input @error('due_date') kp-input-error @enderror"
                                        value="{{ old('due_date') }}"
                                    >

                                    <div class="kp-help">
                                        Optional. Leave blank to use the
                                        system-generated statutory due date.
                                    </div>

                                    @error('due_date')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <div class="kp-field">

                                    <label
                                        for="return_number"
                                        class="kp-label"
                                    >
                                        Return Number
                                    </label>

                                    <input
                                        type="text"
                                        id="return_number"
                                        name="return_number"
                                        class="kp-input @error('return_number') kp-input-error @enderror"
                                        value="{{ old('return_number') }}"
                                        maxlength="100"
                                        placeholder="Optional return/reference number"
                                    >

                                    <div class="kp-help">
                                        Enter an authority reference if one
                                        is already available.
                                    </div>

                                    @error('return_number')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                            {{-- ====================================================
                                 NOTES
                            ===================================================== --}}
                            <div class="kp-field">

                                <label
                                    for="notes"
                                    class="kp-label"
                                >
                                    Notes
                                </label>

                                <textarea
                                    id="notes"
                                    name="notes"
                                    class="kp-textarea @error('notes') kp-input-error @enderror"
                                    maxlength="5000"
                                    placeholder="Add any relevant notes about this return..."
                                >{{ old('notes') }}</textarea>

                                <div class="kp-help">
                                    Use notes for internal payroll or compliance
                                    information that should remain attached to
                                    the return.
                                </div>

                                @error('notes')
                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- ====================================================
                                 FORM ACTIONS
                            ===================================================== --}}
                            <div class="kp-form-actions">

                                <a
                                    href="{{ route('statutory-returns.index') }}"
                                    class="kp-btn kp-btn-light"
                                >
                                    Cancel
                                </a>

                                <button
                                    type="submit"
                                    class="kp-btn kp-btn-primary"
                                >
                                    <svg
                                        width="17"
                                        height="17"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M12 5v14"/>
                                        <path d="M5 12h14"/>
                                    </svg>

                                    <span>Generate Return</span>
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

            {{-- ============================================================
                 RIGHT INFORMATION PANEL
            ============================================================= --}}
            <div>

                {{-- ========================================================
                     GENERATION PROCESS
                ========================================================= --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div>

                            <h2 class="kp-card-title">
                                Generation Process
                            </h2>

                            <p class="kp-card-description">
                                How the return moves through compliance.
                            </p>

                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-workflow">

                            <div class="kp-workflow-item">

                                <div class="kp-workflow-number">
                                    1
                                </div>

                                <div>
                                    <div class="kp-workflow-title">
                                        Select payroll run
                                    </div>

                                    <div class="kp-workflow-text">
                                        Use a completed payroll calculation.
                                    </div>
                                </div>

                            </div>

                            <div class="kp-workflow-line"></div>

                            <div class="kp-workflow-item">

                                <div class="kp-workflow-number">
                                    2
                                </div>

                                <div>
                                    <div class="kp-workflow-title">
                                        Select return type
                                    </div>

                                    <div class="kp-workflow-text">
                                        Choose the statutory obligation.
                                    </div>
                                </div>

                            </div>

                            <div class="kp-workflow-line"></div>

                            <div class="kp-workflow-item">

                                <div class="kp-workflow-number">
                                    3
                                </div>

                                <div>
                                    <div class="kp-workflow-title">
                                        Calculate
                                    </div>

                                    <div class="kp-workflow-text">
                                        Payroll statutory amounts are used
                                        automatically.
                                    </div>
                                </div>

                            </div>

                            <div class="kp-workflow-line"></div>

                            <div class="kp-workflow-item">

                                <div class="kp-workflow-number">
                                    4
                                </div>

                                <div>
                                    <div class="kp-workflow-title">
                                        Review
                                    </div>

                                    <div class="kp-workflow-text">
                                        Verify liabilities before submission.
                                    </div>
                                </div>

                            </div>

                            <div class="kp-workflow-line"></div>

                            <div class="kp-workflow-item">

                                <div class="kp-workflow-number">
                                    5
                                </div>

                                <div>
                                    <div class="kp-workflow-title">
                                        Submit and pay
                                    </div>

                                    <div class="kp-workflow-text">
                                        Record authority and payment
                                        references.
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- ========================================================
                     IMPORTANT INFORMATION
                ========================================================= --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div>

                            <h2 class="kp-card-title">
                                Important
                            </h2>

                            <p class="kp-card-description">
                                Before generating a return.
                            </p>

                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-guide">

                            <div class="kp-guide-heading">

                                <div class="kp-guide-icon">
                                    ✓
                                </div>

                                <div>
                                    <div class="kp-guide-title">
                                        Compliance Checklist
                                    </div>

                                    <div class="kp-guide-subtitle">
                                        Review these items before proceeding.
                                    </div>
                                </div>

                            </div>

                            <ul>

                                <li>
                                    Generate returns from completed payroll
                                    calculations.
                                </li>

                                <li>
                                    Confirm employee and employer liabilities
                                    before submission.
                                </li>

                                <li>
                                    Keep authority and payment references for
                                    audit purposes.
                                </li>

                                <li>
                                    Avoid regenerating finalized returns unless
                                    a correction is required.
                                </li>

                            </ul>

                        </div>

                    </div>

                </div>

                {{-- ========================================================
                     SUPPORTED RETURNS
                ========================================================= --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div>

                            <h2 class="kp-card-title">
                                Supported Returns
                            </h2>

                            <p class="kp-card-description">
                                Available statutory obligations.
                            </p>

                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-return-types">

                            @foreach ($supportedReturnTypes as $type)

                                @php
                                    $label = $returnLabels[$type]
                                        ?? ucwords(str_replace('_', ' ', $type));

                                    $authority = $returnAuthorities[$type]
                                        ?? 'Statutory Authority';
                                @endphp

                                <div class="kp-return-type">

                                    <div class="kp-return-type-icon">
                                        {{ strtoupper(substr($label, 0, 2)) }}
                                    </div>

                                    <div class="kp-return-type-content">

                                        <div class="kp-return-type-name">
                                            {{ $label }}
                                        </div>

                                        <div class="kp-return-type-authority">
                                            {{ $authority }}
                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;

            --kp-border: #dbe5e8;
            --kp-border-light: #edf2f4;

            --kp-text: #17252d;
            --kp-muted: #6b7d84;

            --kp-success: #16794c;
            --kp-success-soft: #eaf7f0;

            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;

            --kp-white: #ffffff;

            --kp-shadow: 0 8px 24px rgba(13, 65, 84, .07);
            --kp-shadow-hover: 0 12px 30px rgba(13, 65, 84, .11);

            --kp-radius: 10px;
        }

        /* ================================================================
           PAGE
        ================================================================ */

        .kp-statutory-create-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 14px 36px;
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-statutory-create-page *,
        .kp-statutory-create-page *::before,
        .kp-statutory-create-page *::after {
            box-sizing: border-box;
        }

        /* ================================================================
           PAGE HEADER
        ================================================================ */

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 16px;
        }

        .kp-page-heading {
            min-width: 0;
        }

        .kp-eyebrow {
            margin-bottom: 3px;
            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .08em;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .kp-page-heading h1 {
            margin: 0;
            color: #102f3a;
            font-size: 30px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -.02em;
        }

        .kp-page-heading p {
            max-width: 760px;
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-page-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-shrink: 0;
        }

        /* ================================================================
           BUTTONS
        ================================================================ */

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 42px;
            padding: 8px 14px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition:
                background .18s ease,
                border-color .18s ease,
                color .18s ease,
                box-shadow .18s ease,
                transform .18s ease;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 4px 10px rgba(13, 65, 84, .15);
        }

        .kp-btn-primary:hover {
            color: #fff;
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
            box-shadow: 0 7px 15px rgba(13, 65, 84, .18);
        }

        .kp-btn-light {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-light:hover {
            color: var(--kp-primary-dark);
            background: var(--kp-primary-soft);
            border-color: #bdd2d9;
        }

        /* ================================================================
           ALERT
        ================================================================ */

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 14px;
            padding: 12px 14px;
            border: 1px solid #efc6c2;
            border-radius: 9px;
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            font-size: 15px;
        }

        .kp-alert-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            flex: 0 0 28px;
            border-radius: 50%;
            color: #fff;
            background: var(--kp-danger);
            font-size: 14px;
            font-weight: 800;
        }

        .kp-alert-title {
            font-weight: 800;
        }

        .kp-alert ul {
            margin: 5px 0 0;
            padding-left: 18px;
        }

        .kp-alert li + li {
            margin-top: 2px;
        }

        /* ================================================================
           MAIN GRID
        ================================================================ */

        .kp-create-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(300px, .75fr);
            gap: 14px;
            align-items: start;
        }

        /* ================================================================
           CARDS
        ================================================================ */

        .kp-card {
            position: relative;
            overflow: hidden;
            margin-bottom: 14px;
            border: 1px solid var(--kp-border);
            border-radius: var(--kp-radius);
            background: var(--kp-white);
            box-shadow: var(--kp-shadow);
            transition:
                box-shadow .2s ease,
                transform .2s ease;
        }

        .kp-card:last-child {
            margin-bottom: 0;
        }

        .kp-card:hover {
            box-shadow: var(--kp-shadow-hover);
        }

        .kp-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 64px;
            height: 3px;
            background: var(--kp-primary);
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 15px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(
                180deg,
                #ffffff,
                #fbfdfe
            );
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.3;
        }

        .kp-card-description {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-card-badge {
            flex-shrink: 0;
            padding: 5px 8px;
            border: 1px solid var(--kp-border);
            border-radius: 999px;
            color: var(--kp-muted);
            background: #f7fafb;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .kp-card-body {
            padding: 16px;
        }

        /* ================================================================
           FORM
        ================================================================ */

        .kp-field {
            margin-bottom: 16px;
        }

        .kp-field:last-child {
            margin-bottom: 0;
        }

        .kp-label {
            display: block;
            margin-bottom: 6px;
            color: var(--kp-text);
            font-size: 16px;
            font-weight: 750;
            line-height: 1.3;
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-input,
        .kp-select,
        .kp-textarea {
            display: block;
            width: 100%;
            border: 1px solid #ccdce1;
            border-radius: 8px;
            outline: none;
            color: var(--kp-text);
            background: #fff;
            font-family: inherit;
            font-size: 16px;
            transition:
                border-color .18s ease,
                box-shadow .18s ease,
                background .18s ease;
        }

        .kp-input,
        .kp-select {
            height: 42px;
            padding: 8px 11px;
        }

        .kp-textarea {
            min-height: 120px;
            padding: 10px 11px;
            resize: vertical;
            line-height: 1.5;
        }

        .kp-input:hover,
        .kp-select:hover,
        .kp-textarea:hover {
            border-color: #b7ccd3;
        }

        .kp-input:focus,
        .kp-select:focus,
        .kp-textarea:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .08);
        }

        .kp-input-error {
            border-color: #d96b61 !important;
        }

        .kp-help {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-error {
            margin-top: 5px;
            color: var(--kp-danger);
            font-size: 13px;
            font-weight: 600;
        }

        .kp-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        /* ================================================================
           FORM ACTIONS
        ================================================================ */

        .kp-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            padding-top: 15px;
            margin-top: 17px;
            border-top: 1px solid var(--kp-border);
        }

        /* ================================================================
           WORKFLOW
        ================================================================ */

        .kp-workflow {
            position: relative;
        }

        .kp-workflow-item {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .kp-workflow-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            flex: 0 0 30px;
            border-radius: 9px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            font-size: 13px;
            font-weight: 800;
        }

        .kp-workflow-title {
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 800;
            line-height: 1.3;
        }

        .kp-workflow-text {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.4;
        }

        .kp-workflow-line {
            width: 1px;
            height: 15px;
            margin: 0 0 0 14px;
            background: #d6e3e7;
        }

        /* ================================================================
           GUIDE
        ================================================================ */

        .kp-guide {
            padding: 13px;
            border: 1px solid #cbdde3;
            border-radius: 9px;
            background:
                linear-gradient(
                    135deg,
                    var(--kp-primary-soft),
                    #f8fbfc
                );
        }

        .kp-guide-heading {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-bottom: 9px;
        }

        .kp-guide-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            flex: 0 0 30px;
            border-radius: 8px;
            color: var(--kp-success);
            background: var(--kp-success-soft);
            font-size: 15px;
            font-weight: 800;
        }

        .kp-guide-title {
            color: var(--kp-primary);
            font-size: 14px;
            font-weight: 800;
            line-height: 1.3;
        }

        .kp-guide-subtitle {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-guide ul {
            margin: 0;
            padding-left: 18px;
            color: var(--kp-text);
            font-size: 13px;
            line-height: 1.6;
        }

        .kp-guide li + li {
            margin-top: 3px;
        }

        /* ================================================================
           RETURN TYPES
        ================================================================ */

        .kp-return-types {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .kp-return-type {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
            padding: 10px;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            background: #fbfdfe;
            transition:
                background .18s ease,
                border-color .18s ease,
                transform .18s ease;
        }

        .kp-return-type:hover {
            transform: translateY(-1px);
            border-color: #bfd2d9;
            background: #fff;
        }

        .kp-return-type-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            border-radius: 8px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            font-size: 11px;
            font-weight: 800;
        }

        .kp-return-type-content {
            min-width: 0;
        }

        .kp-return-type-name {
            overflow: hidden;
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 800;
            line-height: 1.3;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-return-type-authority {
            margin-top: 2px;
            overflow: hidden;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.3;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* ================================================================
           RESPONSIVE
        ================================================================ */

        @media (max-width: 1180px) {
            .kp-create-grid {
                grid-template-columns: minmax(0, 1.45fr) minmax(280px, .8fr);
            }
        }

        @media (max-width: 950px) {
            .kp-create-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 760px) {
            .kp-statutory-create-page {
                padding: 8px 8px 30px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

            .kp-page-actions {
                width: 100%;
            }

            .kp-page-actions .kp-btn {
                width: 100%;
            }

            .kp-form-grid {
                grid-template-columns: 1fr;
            }

            .kp-card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-card-badge {
                align-self: flex-start;
            }

            .kp-form-actions {
                flex-direction: column-reverse;
            }

            .kp-form-actions .kp-btn {
                width: 100%;
            }
        }

        @media (max-width: 500px) {
            .kp-page-heading h1 {
                font-size: 25px;
            }

            .kp-page-heading p {
                font-size: 15px;
            }

            .kp-card-body {
                padding: 13px;
            }

            .kp-return-types {
                grid-template-columns: 1fr;
            }
        }
    </style>

</x-app-layout>