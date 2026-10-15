<x-app-layout title="Settings" pageTitle="Settings">
@php
    /*
    |--------------------------------------------------------------------------
    | Safe View Defaults
    |--------------------------------------------------------------------------
    | The controller normally supplies $settings, $definitions and $company.
    | These fallbacks prevent the page from crashing if one of them is
    | temporarily unavailable.
    */

    $settings = $settings ?? collect();
    $definitions = $definitions ?? [];
    $company = $company ?? null;

    /*
    |--------------------------------------------------------------------------
    | Setting Value Helpers
    |--------------------------------------------------------------------------
    */

    $settingValue = function (string $key, mixed $default = null) use ($settings, $definitions): mixed {
        $stored = $settings->get($key);

        if ($stored !== null) {
            return old(
                $key,
                $stored->typed_value
            );
        }

        return old(
            $key,
            $definitions[$key]['default'] ?? $default
        );
    };

    $settingEnabled = function (string $key, bool $default = false) use ($settings, $definitions): bool {
        $stored = $settings->get($key);

        if ($stored !== null) {
            return (bool) old(
                $key,
                $stored->typed_value
            );
        }

        return (bool) old(
            $key,
            $definitions[$key]['default'] ?? $default
        );
    };

    $companyName = $company?->display_name
        ?? $company?->trading_name
        ?? $company?->name
        ?? 'No company selected';
@endphp

<div class="kp-settings-page">

    {{-- ================================================================
         PAGE HEADER
    ================================================================= --}}
    <div class="settings-header">
        <div class="settings-header-copy">
            <div class="settings-eyebrow">
                ADMINISTRATION
            </div>

            <h1>System Settings</h1>

            <p>
                Configure payroll, payslips, statutory processing,
                HR, notifications, security and system behaviour.
            </p>
        </div>

        <div class="settings-header-meta">
            <div class="settings-company-badge">
                <span class="company-badge-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 21h18"/>
                        <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                        <path d="M9 7h2"/>
                        <path d="M13 7h2"/>
                        <path d="M9 11h2"/>
                        <path d="M13 11h2"/>
                        <path d="M9 15h2"/>
                        <path d="M13 15h2"/>
                        <path d="M10 21v-3h4v3"/>
                    </svg>
                </span>

                <span>
                    <small>Active Company</small>
                    <strong>{{ $companyName }}</strong>
                </span>
            </div>
        </div>
    </div>

    {{-- ================================================================
         FLASH MESSAGES
    ================================================================= --}}
    @if(session('success'))
        <div class="settings-alert settings-alert-success">
            <span class="alert-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m5 12 4 4L19 6"/>
                </svg>
            </span>

            <div>
                <strong>Settings updated</strong>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="settings-alert settings-alert-error">
            <span class="alert-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v5"/>
                    <path d="M12 16h.01"/>
                </svg>
            </span>

            <div>
                <strong>Unable to save settings</strong>
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="settings-alert settings-alert-error">
            <span class="alert-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v5"/>
                    <path d="M12 16h.01"/>
                </svg>
            </span>

            <div>
                <strong>Please correct the following:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- ================================================================
         COMPANY CONTEXT
    ================================================================= --}}
    @if($company)
        <div class="company-context-card">

            <div class="company-context-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M4 21V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v16"/>
                    <path d="M8 7h2"/>
                    <path d="M14 7h2"/>
                    <path d="M8 11h2"/>
                    <path d="M14 11h2"/>
                    <path d="M8 15h2"/>
                    <path d="M14 15h2"/>
                    <path d="M10 21v-4h4v4"/>
                </svg>
            </div>

            <div class="company-context-copy">
                <span>Settings are being configured for</span>

                <strong>{{ $companyName }}</strong>

                @if($company->kra_pin)
                    <small>
                        KRA PIN: {{ $company->kra_pin }}
                    </small>
                @endif
            </div>

            <div class="company-context-status">
                <span class="status-dot"></span>
                Active
            </div>
        </div>
    @else
        <div class="settings-alert settings-alert-warning">
            <span class="alert-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 9v4"/>
                    <path d="M12 17h.01"/>
                    <path d="M10.3 3.8 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.8a2 2 0 0 0-3.4 0Z"/>
                </svg>
            </span>

            <div>
                <strong>No active company found</strong>
                <p>
                    Create or activate a company before configuring company-level settings.
                </p>
            </div>
        </div>
    @endif

    {{-- ================================================================
         SETTINGS FORM
    ================================================================= --}}
    <form
        method="POST"
        action="{{ route('settings.update') }}"
        class="settings-form"
    >
        @csrf
        @method('PUT')

        {{-- ============================================================
             PAYROLL
        ============================================================= --}}
        <section class="settings-card">

            <div class="settings-card-header">
                <div class="settings-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="M7 9h10"/>
                        <path d="M7 13h4"/>
                        <path d="M15 13h2"/>
                        <path d="M7 16h3"/>
                    </svg>
                </div>

                <div>
                    <span class="settings-card-eyebrow">PAYROLL</span>
                    <h2>Payroll Configuration</h2>
                    <p>
                        Define how payroll periods are prepared, calculated,
                        approved and locked.
                    </p>
                </div>
            </div>

            <div class="settings-grid">

                <div class="setting-field">
                    <label for="payroll_frequency">Payroll Frequency</label>

                    <select
                        id="payroll_frequency"
                        name="payroll_frequency"
                    >
                        <option value="monthly" @selected($settingValue('payroll_frequency', 'monthly') === 'monthly')>
                            Monthly
                        </option>

                        <option value="weekly" @selected($settingValue('payroll_frequency') === 'weekly')>
                            Weekly
                        </option>

                        <option value="biweekly" @selected($settingValue('payroll_frequency') === 'biweekly')>
                            Bi-weekly
                        </option>

                        <option value="fortnightly" @selected($settingValue('payroll_frequency') === 'fortnightly')>
                            Fortnightly
                        </option>
                    </select>

                    <small>Default payroll processing frequency.</small>
                </div>

                <div class="setting-field">
                    <label for="payroll_processing_day">Payroll Processing Day</label>

                    <input
                        type="number"
                        id="payroll_processing_day"
                        name="payroll_processing_day"
                        min="1"
                        max="31"
                        value="{{ $settingValue('payroll_processing_day', 25) }}"
                    >

                    <small>Recommended day for preparing monthly payroll.</small>
                </div>

                <div class="setting-field">
                    <label for="default_working_days">Default Working Days</label>

                    <input
                        type="number"
                        id="default_working_days"
                        name="default_working_days"
                        min="1"
                        max="31"
                        step="0.01"
                        value="{{ $settingValue('default_working_days', 26) }}"
                    >

                    <small>Used as the default working-day basis.</small>
                </div>

                <div class="setting-field">
                    <label for="default_working_hours">Default Working Hours</label>

                    <input
                        type="number"
                        id="default_working_hours"
                        name="default_working_hours"
                        min="1"
                        max="24"
                        step="0.01"
                        value="{{ $settingValue('default_working_hours', 8) }}"
                    >

                    <small>Default working hours per day.</small>
                </div>

            </div>

            <div class="settings-toggle-grid">

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="payroll_approval_required"
                        value="1"
                        @checked($settingEnabled('payroll_approval_required', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Require Payroll Approval</strong>
                        <small>
                            Payroll must be reviewed and approved before posting.
                        </small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="payroll_locking_required"
                        value="1"
                        @checked($settingEnabled('payroll_locking_required', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Lock Posted Payroll</strong>
                        <small>
                            Prevent changes after payroll has been posted.
                        </small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="payroll_reversal_allowed"
                        value="1"
                        @checked($settingEnabled('payroll_reversal_allowed', false))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Allow Payroll Reversal</strong>
                        <small>
                            Permit authorized users to reverse posted payroll.
                        </small>
                    </span>
                </label>

            </div>
        </section>

        {{-- ============================================================
             PAYSLIPS
        ============================================================= --}}
        <section class="settings-card">

            <div class="settings-card-header">
                <div class="settings-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M6 3h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/>
                        <path d="M8 8h8"/>
                        <path d="M8 12h8"/>
                        <path d="M8 16h5"/>
                    </svg>
                </div>

                <div>
                    <span class="settings-card-eyebrow">PAYSLIPS</span>
                    <h2>Payslip Configuration</h2>
                    <p>
                        Control payslip numbering, presentation and employee delivery.
                    </p>
                </div>
            </div>

            <div class="settings-grid">

                <div class="setting-field">
                    <label for="payslip_prefix">Payslip Prefix</label>

                    <input
                        type="text"
                        id="payslip_prefix"
                        name="payslip_prefix"
                        maxlength="20"
                        value="{{ $settingValue('payslip_prefix', 'PS') }}"
                    >

                    <small>Example: PS-000001.</small>
                </div>

                <div class="setting-field">
                    <label for="payslip_numbering">Numbering Method</label>

                    <select
                        id="payslip_numbering"
                        name="payslip_numbering"
                    >
                        <option value="sequential" @selected($settingValue('payslip_numbering', 'sequential') === 'sequential')>
                            Sequential
                        </option>

                        <option value="period_based" @selected($settingValue('payslip_numbering') === 'period_based')>
                            Period Based
                        </option>
                    </select>

                    <small>Determines how payslip references are generated.</small>
                </div>

            </div>

            <div class="settings-toggle-grid">

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="payslip_show_employer_contributions"
                        value="1"
                        @checked($settingEnabled('payslip_show_employer_contributions', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Show Employer Contributions</strong>
                        <small>
                            Display employer statutory costs on payslips.
                        </small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="payslip_show_statutory_details"
                        value="1"
                        @checked($settingEnabled('payslip_show_statutory_details', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Show Statutory Details</strong>
                        <small>
                            Display statutory deduction information.
                        </small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="payslip_email_enabled"
                        value="1"
                        @checked($settingEnabled('payslip_email_enabled', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Enable Payslip Email</strong>
                        <small>
                            Allow payslips to be delivered to employees by email.
                        </small>
                    </span>
                </label>

            </div>

            <div class="setting-field full-width">
                <label for="payslip_footer">Payslip Footer</label>

                <textarea
                    id="payslip_footer"
                    name="payslip_footer"
                    rows="3"
                    maxlength="2000"
                >{{ $settingValue('payslip_footer', 'Generated by Kenya Payroll') }}</textarea>

                <small>
                    Optional message displayed at the bottom of generated payslips.
                </small>
            </div>

        </section>

        {{-- ============================================================
             STATUTORY
        ============================================================= --}}
        <section class="settings-card">

            <div class="settings-card-header">
                <div class="settings-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3 4 7v5c0 4.5 3.1 7.8 8 9 4.9-1.2 8-4.5 8-9V7l-8-4Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>

                <div>
                    <span class="settings-card-eyebrow">STATUTORY</span>
                    <h2>Statutory Processing</h2>
                    <p>
                        Enable the statutory components used by the payroll engine.
                        Rates and effective dates will be managed separately.
                    </p>
                </div>
            </div>

            <div class="statutory-grid">

                @php
                    $statutorySettings = [
                        [
                            'key' => 'paye_enabled',
                            'title' => 'PAYE',
                            'description' => 'Process Pay As You Earn deductions.',
                        ],
                        [
                            'key' => 'nssf_enabled',
                            'title' => 'NSSF',
                            'description' => 'Process employee and employer NSSF.',
                        ],
                        [
                            'key' => 'shif_enabled',
                            'title' => 'SHIF',
                            'description' => 'Process Social Health Insurance Fund deductions.',
                        ],
                        [
                            'key' => 'housing_levy_enabled',
                            'title' => 'Housing Levy',
                            'description' => 'Process employee and employer housing levy.',
                        ],
                        [
                            'key' => 'nita_enabled',
                            'title' => 'NITA',
                            'description' => 'Include employer NITA contribution.',
                        ],
                        [
                            'key' => 'pension_enabled',
                            'title' => 'Pension',
                            'description' => 'Enable pension deductions and contributions.',
                        ],
                        [
                            'key' => 'helb_enabled',
                            'title' => 'HELB',
                            'description' => 'Enable HELB loan deductions.',
                        ],
                    ];
                @endphp

                @foreach($statutorySettings as $item)
                    <label class="statutory-option">
                        <span class="statutory-option-top">
                            <span class="statutory-name">
                                {{ $item['title'] }}
                            </span>

                            <input
                                type="checkbox"
                                name="{{ $item['key'] }}"
                                value="1"
                                @checked($settingEnabled($item['key'], true))
                            >
                        </span>

                        <span class="statutory-description">
                            {{ $item['description'] }}
                        </span>
                    </label>
                @endforeach

            </div>

            <div class="settings-note">
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 10v6"/>
                        <path d="M12 7h.01"/>
                    </svg>
                </span>

                <p>
                    Statutory rates, limits, reliefs and effective dates should be
                    configured through the dedicated statutory rules engine. These
                    switches only determine whether each component participates in payroll.
                </p>
            </div>

        </section>

        {{-- ============================================================
             HR & LEAVE
        ============================================================= --}}
        <section class="settings-card">

            <div class="settings-card-header">
                <div class="settings-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/>
                        <circle cx="9.5" cy="7" r="4"/>
                        <path d="M17 11a4 4 0 1 0 0-8"/>
                        <path d="M21 21v-2a4 4 0 0 0-3-3.87"/>
                    </svg>
                </div>

                <div>
                    <span class="settings-card-eyebrow">HUMAN RESOURCES</span>
                    <h2>Employee & Leave Settings</h2>
                    <p>
                        Configure employee data requirements and company-level leave defaults.
                    </p>
                </div>
            </div>

            <div class="settings-grid">

                <div class="setting-field">
                    <label for="employee_number_prefix">Employee Number Prefix</label>

                    <input
                        type="text"
                        id="employee_number_prefix"
                        name="employee_number_prefix"
                        maxlength="20"
                        value="{{ $settingValue('employee_number_prefix', 'EMP') }}"
                    >

                    <small>Example: EMP-000001.</small>
                </div>

                <div class="setting-field">
                    <label for="annual_leave_days">Annual Leave Days</label>

                    <input
                        type="number"
                        id="annual_leave_days"
                        name="annual_leave_days"
                        min="0"
                        max="365"
                        value="{{ $settingValue('annual_leave_days', 21) }}"
                    >

                    <small>Company default annual leave allocation.</small>
                </div>

                <div class="setting-field">
                    <label for="sick_leave_days">Sick Leave Days</label>

                    <input
                        type="number"
                        id="sick_leave_days"
                        name="sick_leave_days"
                        min="0"
                        max="365"
                        value="{{ $settingValue('sick_leave_days', 14) }}"
                    >

                    <small>Company default sick leave configuration.</small>
                </div>

                <div class="setting-field">
                    <label for="maternity_leave_days">Maternity Leave Days</label>

                    <input
                        type="number"
                        id="maternity_leave_days"
                        name="maternity_leave_days"
                        min="0"
                        max="365"
                        value="{{ $settingValue('maternity_leave_days', 91) }}"
                    >

                    <small>Company default maternity leave configuration.</small>
                </div>

                <div class="setting-field">
                    <label for="paternity_leave_days">Paternity Leave Days</label>

                    <input
                        type="number"
                        id="paternity_leave_days"
                        name="paternity_leave_days"
                        min="0"
                        max="365"
                        value="{{ $settingValue('paternity_leave_days', 14) }}"
                    >

                    <small>Company default paternity leave configuration.</small>
                </div>

                <div class="setting-field">
                    <label for="maximum_carry_forward_days">Maximum Carry Forward Days</label>

                    <input
                        type="number"
                        id="maximum_carry_forward_days"
                        name="maximum_carry_forward_days"
                        min="0"
                        max="365"
                        value="{{ $settingValue('maximum_carry_forward_days', 10) }}"
                    >

                    <small>Maximum leave days carried into the next period.</small>
                </div>

                <div class="setting-field">
                    <label for="leave_accrual_method">Leave Accrual Method</label>

                    <select
                        id="leave_accrual_method"
                        name="leave_accrual_method"
                    >
                        <option value="annual" @selected($settingValue('leave_accrual_method', 'annual') === 'annual')>
                            Annual Allocation
                        </option>

                        <option value="monthly" @selected($settingValue('leave_accrual_method') === 'monthly')>
                            Monthly Accrual
                        </option>

                        <option value="daily" @selected($settingValue('leave_accrual_method') === 'daily')>
                            Daily Accrual
                        </option>
                    </select>

                    <small>How leave entitlement is accumulated.</small>
                </div>

            </div>

            <div class="settings-toggle-grid">

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="require_department"
                        value="1"
                        @checked($settingEnabled('require_department', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Require Department</strong>
                        <small>Employees should have a department assigned.</small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="require_position"
                        value="1"
                        @checked($settingEnabled('require_position', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Require Position</strong>
                        <small>Employees should have a position assigned.</small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="require_kra_pin"
                        value="1"
                        @checked($settingEnabled('require_kra_pin', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Require KRA PIN</strong>
                        <small>Require employee KRA PIN information.</small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="require_nssf_number"
                        value="1"
                        @checked($settingEnabled('require_nssf_number', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Require NSSF Number</strong>
                        <small>Require NSSF information where applicable.</small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="require_sha_number"
                        value="1"
                        @checked($settingEnabled('require_sha_number', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Require SHA Number</strong>
                        <small>Require SHA information where applicable.</small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="require_bank_details"
                        value="1"
                        @checked($settingEnabled('require_bank_details', false))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Require Bank Details</strong>
                        <small>Require employee banking information.</small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="leave_enabled"
                        value="1"
                        @checked($settingEnabled('leave_enabled', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Enable Leave Management</strong>
                        <small>Enable leave tracking and leave balances.</small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="leave_approval_required"
                        value="1"
                        @checked($settingEnabled('leave_approval_required', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Require Leave Approval</strong>
                        <small>Leave requests must be approved before taking effect.</small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="carry_forward_leave"
                        value="1"
                        @checked($settingEnabled('carry_forward_leave', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Allow Leave Carry Forward</strong>
                        <small>Allow unused leave to move into the next period.</small>
                    </span>
                </label>

            </div>

        </section>

        {{-- ============================================================
             NOTIFICATIONS
        ============================================================= --}}
        <section class="settings-card">

            <div class="settings-card-header">
                <div class="settings-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                        <path d="M10 21h4"/>
                    </svg>
                </div>

                <div>
                    <span class="settings-card-eyebrow">NOTIFICATIONS</span>
                    <h2>Notification Preferences</h2>
                    <p>
                        Control operational notifications generated by the payroll system.
                    </p>
                </div>
            </div>

            <div class="settings-toggle-grid">

                @php
                    $notificationSettings = [
                        [
                            'key' => 'notification_payroll_completed',
                            'title' => 'Payroll Completed',
                            'description' => 'Notify administrators when payroll calculation is completed.',
                        ],
                        [
                            'key' => 'notification_payroll_approval',
                            'title' => 'Payroll Approval',
                            'description' => 'Notify authorized users when payroll requires approval.',
                        ],
                        [
                            'key' => 'notification_payslip_email',
                            'title' => 'Payslip Email',
                            'description' => 'Enable notifications related to payslip delivery.',
                        ],
                        [
                            'key' => 'notification_statutory_deadlines',
                            'title' => 'Statutory Deadlines',
                            'description' => 'Notify administrators about upcoming statutory deadlines.',
                        ],
                        [
                            'key' => 'notification_leave_requests',
                            'title' => 'Leave Requests',
                            'description' => 'Notify approvers about employee leave requests.',
                        ],
                        [
                            'key' => 'notification_employee_updates',
                            'title' => 'Employee Updates',
                            'description' => 'Notify administrators about important employee changes.',
                        ],
                        [
                            'key' => 'notification_login_activity',
                            'title' => 'Login Activity',
                            'description' => 'Notify users about relevant account login activity.',
                        ],
                        [
                            'key' => 'notification_system_alerts',
                            'title' => 'System Alerts',
                            'description' => 'Enable important application and system alerts.',
                        ],
                    ];
                @endphp

                @foreach($notificationSettings as $item)
                    <label class="toggle-setting">
                        <input
                            type="checkbox"
                            name="{{ $item['key'] }}"
                            value="1"
                            @checked($settingEnabled($item['key'], true))
                        >

                        <span class="toggle-ui"></span>

                        <span class="toggle-copy">
                            <strong>{{ $item['title'] }}</strong>
                            <small>{{ $item['description'] }}</small>
                        </span>
                    </label>
                @endforeach

            </div>

        </section>

        {{-- ============================================================
             SECURITY
        ============================================================= --}}
        <section class="settings-card">

            <div class="settings-card-header">
                <div class="settings-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="5" y="10" width="14" height="11" rx="2"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                        <path d="M12 14v3"/>
                    </svg>
                </div>

                <div>
                    <span class="settings-card-eyebrow">SECURITY</span>
                    <h2>Security Configuration</h2>
                    <p>
                        Define account security and authentication preferences.
                    </p>
                </div>
            </div>

            <div class="settings-grid">

                <div class="setting-field">
                    <label for="security_session_timeout">Session Timeout (Minutes)</label>

                    <input
                        type="number"
                        id="security_session_timeout"
                        name="security_session_timeout"
                        min="5"
                        max="1440"
                        value="{{ $settingValue('security_session_timeout', 120) }}"
                    >

                    <small>Maximum inactive session duration.</small>
                </div>

                <div class="setting-field">
                    <label for="security_max_login_attempts">Maximum Login Attempts</label>

                    <input
                        type="number"
                        id="security_max_login_attempts"
                        name="security_max_login_attempts"
                        min="1"
                        max="20"
                        value="{{ $settingValue('security_max_login_attempts', 5) }}"
                    >

                    <small>Failed attempts before temporary lockout.</small>
                </div>

                <div class="setting-field">
                    <label for="security_lockout_duration">Lockout Duration (Minutes)</label>

                    <input
                        type="number"
                        id="security_lockout_duration"
                        name="security_lockout_duration"
                        min="1"
                        max="1440"
                        value="{{ $settingValue('security_lockout_duration', 15) }}"
                    >

                    <small>Duration of temporary account lockout.</small>
                </div>

                <div class="setting-field">
                    <label for="security_password_expiry_days">Password Expiry (Days)</label>

                    <input
                        type="number"
                        id="security_password_expiry_days"
                        name="security_password_expiry_days"
                        min="0"
                        max="3650"
                        value="{{ $settingValue('security_password_expiry_days', 0) }}"
                    >

                    <small>Use 0 to disable password expiry.</small>
                </div>

                <div class="setting-field">
                    <label for="security_min_password_length">Minimum Password Length</label>

                    <input
                        type="number"
                        id="security_min_password_length"
                        name="security_min_password_length"
                        min="6"
                        max="64"
                        value="{{ $settingValue('security_min_password_length', 8) }}"
                    >

                    <small>Minimum characters required for passwords.</small>
                </div>

            </div>

            <div class="settings-toggle-grid">

                @foreach([
                    'security_require_uppercase' => ['Uppercase Characters', 'Require at least one uppercase character.'],
                    'security_require_lowercase' => ['Lowercase Characters', 'Require at least one lowercase character.'],
                    'security_require_number' => ['Numbers', 'Require at least one number.'],
                    'security_require_special_character' => ['Special Characters', 'Require at least one special character.'],
                    'security_two_factor_enabled' => ['Two-Factor Authentication', 'Enable two-factor authentication support.'],
                    'security_login_notification' => ['Login Notifications', 'Notify users about account login activity.'],
                    'security_audit_logging' => ['Audit Logging', 'Record important administrative and payroll actions.'],
                    'security_force_password_change' => ['Force Password Change', 'Require selected users to change their password.'],
                ] as $key => $item)

                    <label class="toggle-setting">
                        <input
                            type="checkbox"
                            name="{{ $key }}"
                            value="1"
                            @checked($settingEnabled($key, str_starts_with($key, 'security_require_')))
                        >

                        <span class="toggle-ui"></span>

                        <span class="toggle-copy">
                            <strong>{{ $item[0] }}</strong>
                            <small>{{ $item[1] }}</small>
                        </span>
                    </label>

                @endforeach

            </div>

            <div class="settings-note warning-note">
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3 4 7v5c0 4.5 3.1 7.8 8 9 4.9-1.2 8-4.5 8-9V7l-8-4Z"/>
                        <path d="M12 8v4"/>
                        <path d="M12 15h.01"/>
                    </svg>
                </span>

                <p>
                    Security preferences are stored at company level.
                    Authentication middleware and password policies must also consume
                    these settings before they become enforcement rules.
                </p>
            </div>

        </section>

        {{-- ============================================================
             SYSTEM
        ============================================================= --}}
        <section class="settings-card">

            <div class="settings-card-header">
                <div class="settings-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v3"/>
                        <path d="M12 18v3"/>
                        <path d="m4.22 4.22 2.12 2.12"/>
                        <path d="m17.66 17.66 2.12 2.12"/>
                        <path d="M3 12h3"/>
                        <path d="M18 12h3"/>
                        <path d="m4.22 19.78 2.12-2.12"/>
                        <path d="m17.66 6.34 2.12-2.12"/>
                        <circle cx="12" cy="12" r="4"/>
                    </svg>
                </div>

                <div>
                    <span class="settings-card-eyebrow">SYSTEM</span>
                    <h2>System Preferences</h2>
                    <p>
                        Configure regional, display and system-level preferences.
                    </p>
                </div>
            </div>

            <div class="settings-grid">

                <div class="setting-field">
                    <label for="date_format">Date Format</label>

                    <select
                        id="date_format"
                        name="date_format"
                    >
                        <option value="d/m/Y" @selected($settingValue('date_format', 'd/m/Y') === 'd/m/Y')>
                            31/12/2026
                        </option>

                        <option value="Y-m-d" @selected($settingValue('date_format') === 'Y-m-d')>
                            2026-12-31
                        </option>

                        <option value="d-m-Y" @selected($settingValue('date_format') === 'd-m-Y')>
                            31-12-2026
                        </option>

                        <option value="d M Y" @selected($settingValue('date_format') === 'd M Y')>
                            31 Dec 2026
                        </option>
                    </select>
                </div>

                <div class="setting-field">
                    <label for="time_format">Time Format</label>

                    <select
                        id="time_format"
                        name="time_format"
                    >
                        <option value="H:i" @selected($settingValue('time_format', 'H:i') === 'H:i')>
                            24-hour
                        </option>

                        <option value="h:i A" @selected($settingValue('time_format') === 'h:i A')>
                            12-hour
                        </option>
                    </select>
                </div>

                <div class="setting-field">
                    <label for="timezone">Timezone</label>

                    <select
                        id="timezone"
                        name="timezone"
                    >
                        <option value="Africa/Nairobi" @selected($settingValue('timezone', 'Africa/Nairobi') === 'Africa/Nairobi')>
                            Africa/Nairobi
                        </option>

                        <option value="UTC" @selected($settingValue('timezone') === 'UTC')>
                            UTC
                        </option>

                        <option value="Africa/Kampala" @selected($settingValue('timezone') === 'Africa/Kampala')>
                            Africa/Kampala
                        </option>

                        <option value="Africa/Dar_es_Salaam" @selected($settingValue('timezone') === 'Africa/Dar_es_Salaam')>
                            Africa/Dar es Salaam
                        </option>

                        <option value="Africa/Addis_Ababa" @selected($settingValue('timezone') === 'Africa/Addis_Ababa')>
                            Africa/Addis Ababa
                        </option>
                    </select>
                </div>

                <div class="setting-field">
                    <label for="currency">Currency</label>

                    <input
                        type="text"
                        id="currency"
                        name="currency"
                        maxlength="3"
                        value="{{ $settingValue('currency', 'KES') }}"
                    >

                    <small>Default payroll currency, e.g. KES.</small>
                </div>

                <div class="setting-field">
                    <label for="system_backup_frequency">Backup Frequency</label>

                    <select
                        id="system_backup_frequency"
                        name="system_backup_frequency"
                    >
                        <option value="daily" @selected($settingValue('system_backup_frequency', 'daily') === 'daily')>
                            Daily
                        </option>

                        <option value="weekly" @selected($settingValue('system_backup_frequency') === 'weekly')>
                            Weekly
                        </option>

                        <option value="monthly" @selected($settingValue('system_backup_frequency') === 'monthly')>
                            Monthly
                        </option>
                    </select>
                </div>

                <div class="setting-field">
                    <label for="system_default_language">Default Language</label>

                    <select
                        id="system_default_language"
                        name="system_default_language"
                    >
                        <option value="en" @selected($settingValue('system_default_language', 'en') === 'en')>
                            English
                        </option>
                    </select>
                </div>

            </div>

            <div class="settings-toggle-grid">

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="system_maintenance_mode"
                        value="1"
                        @checked($settingEnabled('system_maintenance_mode', false))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Maintenance Mode</strong>
                        <small>
                            Place the application into maintenance mode when integrated.
                        </small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="system_debug_mode"
                        value="1"
                        @checked($settingEnabled('system_debug_mode', false))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Debug Mode</strong>
                        <small>
                            Enable detailed diagnostics when the feature is integrated.
                        </small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="system_activity_logging"
                        value="1"
                        @checked($settingEnabled('system_activity_logging', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Activity Logging</strong>
                        <small>
                            Record important system and administrative activity.
                        </small>
                    </span>
                </label>

                <label class="toggle-setting">
                    <input
                        type="checkbox"
                        name="system_auto_backup"
                        value="1"
                        @checked($settingEnabled('system_auto_backup', true))
                    >

                    <span class="toggle-ui"></span>

                    <span class="toggle-copy">
                        <strong>Automatic Backup</strong>
                        <small>
                            Enable automatic backup scheduling when integrated.
                        </small>
                    </span>
                </label>

            </div>

            <div class="settings-note">
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 10v6"/>
                        <path d="M12 7h.01"/>
                    </svg>
                </span>

                <p>
                    Maintenance mode, debug mode and automatic backups are stored
                    as application preferences here. Their operational services
                    will be connected when the relevant system modules are implemented.
                </p>
            </div>

        </section>

        {{-- ============================================================
             SAVE BAR
        ============================================================= --}}
        <div class="settings-save-bar">

            <div class="save-bar-copy">
                <span class="save-bar-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v18"/>
                        <path d="m5 10 7-7 7 7"/>
                    </svg>
                </span>

                <div>
                    <strong>Save your configuration</strong>
                    <small>
                        Changes apply to the selected company.
                    </small>
                </div>
            </div>

            <div class="save-bar-actions">
                <button
                    type="reset"
                    class="settings-btn settings-btn-secondary"
                >
                    Reset Form
                </button>

                <button
                    type="submit"
                    class="settings-btn settings-btn-primary"
                    @disabled(!$company)
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M5 4h11l3 3v13H5z"/>
                        <path d="M8 4v5h8V4"/>
                        <path d="M8 20v-6h8v6"/>
                    </svg>

                    Save Settings
                </button>
            </div>

        </div>

    </form>

    {{-- ================================================================
         INFORMATION PANEL
    ================================================================= --}}
    <div class="settings-information">

        <div class="information-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 10v6"/>
                <path d="M12 7h.01"/>
            </svg>
        </div>

        <div>
            <strong>About Payroll Settings</strong>

            <p>
                Company identity, statutory registration numbers and branding
                are maintained in the Company module. These settings control
                payroll behaviour and application preferences.
            </p>

            <p>
                Kenyan statutory rates, thresholds, reliefs and effective dates
                are intentionally managed separately so future legislative
                changes can be introduced without changing company settings.
            </p>
        </div>

    </div>

</div>

<style>
    .kp-settings-page {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 0 0 40px;
        font-size: 16px;
        color: #17323d;
    }

    .settings-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 20px;
    }

    .settings-header-copy {
        min-width: 0;
    }

    .settings-eyebrow,
    .settings-card-eyebrow {
        color: #0d4154;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .settings-header h1 {
        margin: 5px 0 5px;
        font-size: 30px;
        line-height: 1.15;
        font-weight: 800;
        color: #123846;
    }

    .settings-header p {
        margin: 0;
        color: #647984;
        line-height: 1.55;
    }

    .settings-header-meta {
        flex: 0 0 auto;
    }

    .settings-company-badge {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 250px;
        padding: 11px 14px;
        background: #fff;
        border: 1px solid #d9e4e8;
        border-radius: 12px;
        box-shadow: 0 4px 14px rgba(13, 65, 84, .06);
    }

    .company-badge-icon {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 38px;
        color: #0d4154;
        background: #edf5f7;
        border-radius: 9px;
    }

    .company-badge-icon svg {
        width: 20px;
        height: 20px;
    }

    .settings-company-badge small {
        display: block;
        margin-bottom: 2px;
        color: #7a8d95;
        font-size: 12px;
    }

    .settings-company-badge strong {
        display: block;
        color: #173d4b;
        font-size: 14px;
        font-weight: 800;
    }

    .settings-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 16px;
        padding: 13px 15px;
        border: 1px solid;
        border-radius: 11px;
    }

    .settings-alert .alert-icon {
        width: 21px;
        height: 21px;
        flex: 0 0 21px;
    }

    .settings-alert .alert-icon svg {
        width: 21px;
        height: 21px;
    }

    .settings-alert strong {
        display: block;
        margin-bottom: 2px;
        font-size: 14px;
    }

    .settings-alert p {
        margin: 0;
        line-height: 1.5;
    }

    .settings-alert ul {
        margin: 6px 0 0;
        padding-left: 18px;
    }

    .settings-alert-success {
        color: #185d46;
        background: #effaf5;
        border-color: #bfe6d4;
    }

    .settings-alert-error {
        color: #8b2630;
        background: #fff3f4;
        border-color: #efc5ca;
    }

    .settings-alert-warning {
        color: #73510b;
        background: #fff9e8;
        border-color: #ecdca9;
    }

    .company-context-card {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 18px;
        padding: 14px 16px;
        background: linear-gradient(135deg, #f6fafb 0%, #edf5f7 100%);
        border: 1px solid #d7e4e8;
        border-left: 4px solid #0d4154;
        border-radius: 11px;
    }

    .company-context-icon {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0d4154;
        background: #fff;
        border: 1px solid #d8e5e9;
        border-radius: 10px;
    }

    .company-context-icon svg {
        width: 21px;
        height: 21px;
    }

    .company-context-copy {
        min-width: 0;
        flex: 1;
    }

    .company-context-copy span {
        display: block;
        color: #72858d;
        font-size: 13px;
    }

    .company-context-copy strong {
        display: block;
        margin-top: 2px;
        color: #173e4c;
        font-size: 16px;
        font-weight: 800;
    }

    .company-context-copy small {
        display: block;
        margin-top: 2px;
        color: #71858d;
        font-size: 12px;
    }

    .company-context-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        color: #20634d;
        background: #edf8f3;
        border: 1px solid #cce9db;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #26815d;
    }

    .settings-form {
        display: flex;
        flex-direction: column;
        gap: 17px;
    }

    .settings-card {
        position: relative;
        overflow: hidden;
        background: #fff;
        border: 1px solid #d8e3e7;
        border-radius: 13px;
        box-shadow:
            0 5px 18px rgba(13, 65, 84, .055),
            0 1px 2px rgba(13, 65, 84, .04);
    }

    .settings-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: #0d4154;
    }

    .settings-card-header {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 20px 21px 17px;
        border-bottom: 1px solid #e7eef1;
    }

    .settings-section-icon {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0d4154;
        background: #edf5f7;
        border: 1px solid #d6e5e9;
        border-radius: 10px;
    }

    .settings-section-icon svg {
        width: 21px;
        height: 21px;
    }

    .settings-card-header h2 {
        margin: 3px 0 3px;
        color: #173c4a;
        font-size: 19px;
        line-height: 1.25;
        font-weight: 800;
    }

    .settings-card-header p {
        margin: 0;
        color: #6e828b;
        font-size: 14px;
        line-height: 1.5;
    }

    .settings-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        padding: 19px 21px;
    }

    .setting-field {
        min-width: 0;
    }

    .setting-field.full-width {
        padding: 0 21px 19px;
    }

    .setting-field label {
        display: block;
        margin-bottom: 7px;
        color: #294a56;
        font-size: 14px;
        font-weight: 750;
    }

    .setting-field input,
    .setting-field select,
    .setting-field textarea {
        width: 100%;
        box-sizing: border-box;
        color: #203e49;
        background: #fff;
        border: 1px solid #cbd9de;
        border-radius: 8px;
        outline: none;
        font: inherit;
        font-size: 15px;
        transition:
            border-color .15s ease,
            box-shadow .15s ease;
    }

    .setting-field input,
    .setting-field select {
        min-height: 43px;
        padding: 9px 11px;
    }

    .setting-field textarea {
        min-height: 90px;
        padding: 10px 11px;
        resize: vertical;
    }

    .setting-field input:focus,
    .setting-field select:focus,
    .setting-field textarea:focus {
        border-color: #0d4154;
        box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
    }

    .setting-field small {
        display: block;
        margin-top: 6px;
        color: #7b8c93;
        font-size: 12px;
        line-height: 1.45;
    }

    .settings-toggle-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        padding: 0 21px 20px;
    }

    .toggle-setting {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 11px;
        min-width: 0;
        padding: 13px;
        background: #fafcfd;
        border: 1px solid #e1eaed;
        border-radius: 9px;
        cursor: pointer;
        transition:
            border-color .15s ease,
            background .15s ease;
    }

    .toggle-setting:hover {
        background: #f6fafb;
        border-color: #cbdde2;
    }

    .toggle-setting input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .toggle-ui {
        position: relative;
        width: 39px;
        height: 22px;
        flex: 0 0 39px;
        margin-top: 1px;
        background: #c9d4d8;
        border-radius: 999px;
        transition: background .15s ease;
    }

    .toggle-ui::after {
        content: "";
        position: absolute;
        top: 3px;
        left: 3px;
        width: 16px;
        height: 16px;
        background: #fff;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0,0,0,.18);
        transition: transform .15s ease;
    }

    .toggle-setting input:checked + .toggle-ui {
        background: #0d4154;
    }

    .toggle-setting input:checked + .toggle-ui::after {
        transform: translateX(17px);
    }

    .toggle-setting input:focus-visible + .toggle-ui {
        box-shadow: 0 0 0 3px rgba(13, 65, 84, .12);
    }

    .toggle-copy {
        min-width: 0;
    }

    .toggle-copy strong {
        display: block;
        color: #294a56;
        font-size: 14px;
        font-weight: 750;
    }

    .toggle-copy small {
        display: block;
        margin-top: 3px;
        color: #7a8c94;
        font-size: 12px;
        line-height: 1.45;
    }

    .statutory-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        padding: 19px 21px 20px;
    }

    .statutory-option {
        display: block;
        padding: 14px;
        background: #fafcfd;
        border: 1px solid #e1eaed;
        border-radius: 9px;
    }

    .statutory-option-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .statutory-name {
        color: #173f4d;
        font-size: 14px;
        font-weight: 800;
    }

    .statutory-option input {
        width: 18px;
        height: 18px;
        accent-color: #0d4154;
        cursor: pointer;
    }

    .statutory-description {
        display: block;
        margin-top: 7px;
        color: #788b93;
        font-size: 12px;
        line-height: 1.45;
    }

    .settings-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin: 0 21px 20px;
        padding: 12px 13px;
        background: #f3f8fa;
        border: 1px solid #d9e7eb;
        border-radius: 9px;
    }

    .settings-note > span {
        width: 20px;
        height: 20px;
        flex: 0 0 20px;
        color: #0d4154;
    }

    .settings-note svg {
        width: 20px;
        height: 20px;
    }

    .settings-note p {
        margin: 0;
        color: #607781;
        font-size: 13px;
        line-height: 1.55;
    }

    .warning-note {
        background: #fff9ed;
        border-color: #ecdfbc;
    }

    .warning-note > span {
        color: #916c16;
    }

    .settings-save-bar {
        position: sticky;
        bottom: 12px;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 13px 15px;
        background: rgba(255,255,255,.96);
        border: 1px solid #d5e1e5;
        border-radius: 12px;
        box-shadow: 0 8px 28px rgba(13,65,84,.13);
        backdrop-filter: blur(8px);
    }

    .save-bar-copy {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .save-bar-icon {
        width: 35px;
        height: 35px;
        flex: 0 0 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0d4154;
        background: #edf5f7;
        border-radius: 8px;
    }

    .save-bar-icon svg {
        width: 18px;
        height: 18px;
    }

    .save-bar-copy strong {
        display: block;
        color: #173c4a;
        font-size: 14px;
    }

    .save-bar-copy small {
        display: block;
        margin-top: 1px;
        color: #788b93;
        font-size: 12px;
    }

    .save-bar-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        flex: 0 0 auto;
    }

    .settings-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 8px 15px;
        border-radius: 8px;
        border: 1px solid transparent;
        font: inherit;
        font-size: 14px;
        font-weight: 750;
        cursor: pointer;
        transition:
            transform .15s ease,
            box-shadow .15s ease,
            background .15s ease;
    }

    .settings-btn:hover {
        transform: translateY(-1px);
    }

    .settings-btn:disabled {
        opacity: .55;
        cursor: not-allowed;
        transform: none;
    }

    .settings-btn svg {
        width: 17px;
        height: 17px;
    }

    .settings-btn-primary {
        color: #fff;
        background: #0d4154;
        border-color: #0d4154;
        box-shadow: 0 4px 10px rgba(13,65,84,.18);
    }

    .settings-btn-primary:hover {
        background: #0a3545;
    }

    .settings-btn-secondary {
        color: #31515c;
        background: #fff;
        border-color: #cbd9de;
    }

    .settings-btn-secondary:hover {
        background: #f7fafb;
    }

    .settings-information {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-top: 17px;
        padding: 15px 17px;
        background: #f7fafb;
        border: 1px solid #dce7ea;
        border-radius: 11px;
    }

    .information-icon {
        width: 23px;
        height: 23px;
        flex: 0 0 23px;
        color: #0d4154;
    }

    .information-icon svg {
        width: 23px;
        height: 23px;
    }

    .settings-information strong {
        display: block;
        margin-bottom: 4px;
        color: #294a56;
        font-size: 14px;
        font-weight: 800;
    }

    .settings-information p {
        margin: 0 0 6px;
        color: #6c8089;
        font-size: 13px;
        line-height: 1.55;
    }

    .settings-information p:last-child {
        margin-bottom: 0;
    }

    @media (max-width: 1000px) {
        .settings-grid,
        .settings-toggle-grid {
            grid-template-columns: 1fr;
        }

        .statutory-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .settings-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .settings-header-meta {
            width: 100%;
        }

        .settings-company-badge {
            width: 100%;
            box-sizing: border-box;
        }

        .company-context-card {
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .company-context-status {
            margin-left: 55px;
        }

        .settings-card-header {
            padding: 17px 15px 15px;
        }

        .settings-grid {
            padding: 16px 15px;
        }

        .setting-field.full-width {
            padding: 0 15px 16px;
        }

        .settings-toggle-grid,
        .statutory-grid {
            padding-left: 15px;
            padding-right: 15px;
        }

        .settings-note {
            margin-left: 15px;
            margin-right: 15px;
        }

        .statutory-grid {
            grid-template-columns: 1fr;
        }

        .settings-save-bar {
            align-items: stretch;
            flex-direction: column;
        }

        .save-bar-actions {
            width: 100%;
        }

        .settings-btn {
            flex: 1;
        }
    }

    @media (max-width: 480px) {
        .settings-header h1 {
            font-size: 25px;
        }

        .settings-card-header {
            gap: 10px;
        }

        .settings-section-icon {
            width: 37px;
            height: 37px;
            flex-basis: 37px;
        }

        .settings-card-header h2 {
            font-size: 17px;
        }

        .company-context-status {
            margin-left: 0;
        }

        .save-bar-copy {
            align-items: flex-start;
        }

        .save-bar-actions {
            flex-direction: column;
        }

        .settings-btn {
            width: 100%;
        }
    }
</style>

</x-app-layout>
