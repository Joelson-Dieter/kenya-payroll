 <x-app-layout title="Payslip Email Management">

    @php

        $queuedCount = (int) ($statistics['queued'] ?? 0);

        $sendingCount = (int) ($statistics['sending'] ?? 0);

        $sentCount = (int) ($statistics['sent'] ?? 0);

        $failedCount = (int) ($statistics['failed'] ?? 0);

        $skippedCount = (int) ($statistics['skipped'] ?? 0);

        $eligibleCount = $eligiblePayslips->count();

    @endphp



    <style>

        :root {

            --kp-primary: #0d4154;

            --kp-primary-dark: #092f3d;

            --kp-primary-soft: #eaf3f6;

            --kp-accent: #1b718e;

            --kp-border: #d8e4e8;

            --kp-muted: #667985;

            --kp-surface: #ffffff;

            --kp-page: #f5f8fa;

            --kp-success: #147d53;

            --kp-success-bg: #e9f7ef;

            --kp-warning: #966000;

            --kp-warning-bg: #fff5df;

            --kp-danger: #b42318;

            --kp-danger-bg: #fff0ee;

        }



        .pe-page {

            width: 100%;

            max-width: 1600px;

            margin: 0 auto;

            padding: 12px 16px 28px;

            color: #243746;

            font-size: 16px;

        }



        .pe-page * {

            box-sizing: border-box;

        }



        .pe-page button,

        .pe-page input,

        .pe-page select {

            font: inherit;

        }



        .pe-hero {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 18px;

            padding: 22px 24px;

            margin-bottom: 18px;

            background: linear-gradient(120deg, #ffffff, #f0f7f9);

            border: 1px solid var(--kp-border);

            border-radius: 14px;

            box-shadow: 0 3px 12px rgba(13, 65, 84, .05);

        }



        .pe-eyebrow {

            margin: 0 0 5px;

            color: var(--kp-accent);

            font-size: 13px;

            font-weight: 800;

            letter-spacing: .08em;

            text-transform: uppercase;

        }



        .pe-title {

            margin: 0;

            color: var(--kp-primary-dark);

            font-size: 25px;

            line-height: 1.3;

            font-weight: 800;

        }



        .pe-subtitle {

            margin: 7px 0 0;

            color: var(--kp-muted);

            font-size: 15px;

            line-height: 1.6;

        }



        .pe-hero-icon {

            display: grid;

            flex: 0 0 54px;

            width: 54px;

            height: 54px;

            place-items: center;

            color: var(--kp-primary);

            background: #e4f0f4;

            border-radius: 14px;

        }



        .pe-hero-icon svg {

            width: 27px;

            height: 27px;

        }



        .pe-notice {

            padding: 13px 16px;

            margin-bottom: 16px;

            border: 1px solid var(--kp-border);

            border-radius: 10px;

            line-height: 1.6;

            overflow-wrap: anywhere;

        }



        .pe-notice-success {

            color: #145c3b;

            background: var(--kp-success-bg);

            border-color: #b8e5ca;

        }



        .pe-notice-error {

            color: #8f2119;

            background: var(--kp-danger-bg);

            border-color: #f3c5bf;

        }



        .pe-notice-info {

            color: var(--kp-primary-dark);

            background: var(--kp-primary-soft);

        }



        .pe-stats {

            display: grid;

            grid-template-columns: repeat(5, minmax(0, 1fr));

            gap: 13px;

            margin-bottom: 20px;

        }



        .pe-stat {

            min-width: 0;

            padding: 17px 18px;

            background: var(--kp-surface);

            border: 1px solid var(--kp-border);

            border-radius: 12px;

            box-shadow: 0 3px 10px rgba(13, 65, 84, .035);

        }



        .pe-stat-top {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 8px;

        }



        .pe-stat-label {

            color: var(--kp-muted);

            font-size: 14px;

            font-weight: 650;

        }



        .pe-stat-icon {

            display: grid;

            flex: 0 0 34px;

            width: 34px;

            height: 34px;

            place-items: center;

            color: var(--kp-primary);

            background: var(--kp-primary-soft);

            border-radius: 9px;

        }



        .pe-stat-icon svg {

            width: 18px;

            height: 18px;

        }



        .pe-stat-value {

            display: block;

            margin-top: 10px;

            color: var(--kp-primary-dark);

            font-size: 27px;

            line-height: 1.2;

            font-weight: 800;

            overflow-wrap: anywhere;

        }



        .pe-stat-note {

            margin-top: 5px;

            color: var(--kp-muted);

            font-size: 13px;

        }



        .pe-card {

            margin-bottom: 20px;

            overflow: hidden;

            background: var(--kp-surface);

            border: 1px solid var(--kp-border);

            border-radius: 14px;

            box-shadow: 0 3px 12px rgba(13, 65, 84, .045);

        }



        .pe-card-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            flex-wrap: wrap;

            gap: 12px;

            padding: 18px 21px;

            background: linear-gradient(120deg, #ffffff, #f7fafb);

            border-bottom: 1px solid var(--kp-border);

        }



        .pe-card-heading {

            margin: 0;

            color: var(--kp-primary-dark);

            font-size: 18px;

            font-weight: 800;

        }



        .pe-card-description {

            margin: 5px 0 0;

            color: var(--kp-muted);

            font-size: 14px;

            line-height: 1.5;

        }



        .pe-card-body {

            padding: 20px 21px;

        }



        .pe-toolbar {

            display: flex;

            align-items: center;

            justify-content: space-between;

            flex-wrap: wrap;

            gap: 12px;

            margin-bottom: 15px;

        }



        .pe-toolbar-left,

        .pe-toolbar-right {

            display: flex;

            align-items: center;

            flex-wrap: wrap;

            gap: 9px;

        }



        .pe-search {

            width: min(100%, 360px);

            min-height: 42px;

            padding: 9px 12px;

            color: #243746;

            background: #fff;

            border: 1px solid #cbd9df;

            border-radius: 9px;

            outline: none;

        }



        .pe-search:focus {

            border-color: var(--kp-accent);

            box-shadow: 0 0 0 3px rgba(27, 113, 142, .12);

        }



        .pe-btn {

            display: inline-flex;

            min-height: 41px;

            align-items: center;

            justify-content: center;

            gap: 8px;

            padding: 9px 15px;

            border: 1px solid transparent;

            border-radius: 9px;

            font-size: 14px;

            font-weight: 750;

            text-decoration: none;

            cursor: pointer;

            transition: background .15s ease, border-color .15s ease;

        }



        .pe-btn:disabled {

            opacity: .55;

            cursor: not-allowed;

        }



        .pe-btn-primary {

            color: #fff;

            background: var(--kp-primary);

            border-color: var(--kp-primary);

        }



        .pe-btn-primary:hover:not(:disabled) {

            background: var(--kp-primary-dark);

        }



        .pe-btn-secondary {

            color: var(--kp-primary);

            background: #fff;

            border-color: #cbd9df;

        }



        .pe-btn-secondary:hover:not(:disabled) {

            background: var(--kp-primary-soft);

        }



        .pe-btn svg {

            width: 17px;

            height: 17px;

        }



        .pe-selection-summary {

            padding: 10px 13px;

            margin-bottom: 13px;

            color: var(--kp-primary-dark);

            background: var(--kp-primary-soft);

            border: 1px solid #d3e6ed;

            border-radius: 9px;

            font-size: 14px;

        }



        .pe-table-wrap {

            width: 100%;

            overflow-x: auto;

            border: 1px solid var(--kp-border);

            border-radius: 10px;

        }



        .pe-table {

            width: 100%;

            border-collapse: separate;

            border-spacing: 0;

            font-size: 14px;

            text-align: left;

        }



        .pe-table th {

            padding: 13px 14px;

            color: #455d6a;

            background: #f1f6f8;

            border-bottom: 1px solid var(--kp-border);

            font-size: 12px;

            font-weight: 800;

            letter-spacing: .035em;

            text-transform: uppercase;

            white-space: nowrap;

        }



        .pe-table td {

            padding: 13px 14px;

            color: #344957;

            border-bottom: 1px solid #eaf0f3;

            vertical-align: middle;

        }



        .pe-table tbody tr:last-child td {

            border-bottom: 0;

        }



        .pe-table tbody tr:hover td {

            background: #fafcfd;

        }



        .pe-employee-name {

            display: block;

            color: #243746;

            font-weight: 750;

        }



        .pe-secondary-text {

            display: block;

            margin-top: 4px;

            color: var(--kp-muted);

            font-size: 12px;

            overflow-wrap: anywhere;

        }



        .pe-checkbox {

            width: 17px;

            height: 17px;

            accent-color: var(--kp-primary);

            cursor: pointer;

        }



        .pe-status {

            display: inline-flex;

            align-items: center;

            padding: 5px 9px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: 800;

            white-space: nowrap;

        }



        .pe-status-queued {

            color: #825500;

            background: #fff4d9;

        }



        .pe-status-sending {

            color: #155e91;

            background: #e7f3ff;

        }



        .pe-status-sent {

            color: #126b43;

            background: #e7f7ed;

        }



        .pe-status-failed {

            color: #a3261c;

            background: #fff0ee;

        }



        .pe-status-skipped {

            color: #5d6570;

            background: #edf0f2;

        }



        .pe-empty {

            padding: 36px 18px !important;

            color: var(--kp-muted) !important;

            text-align: center;

            line-height: 1.7;

        }



        .pe-empty strong {

            display: block;

            margin-bottom: 5px;

            color: var(--kp-primary-dark);

            font-size: 16px;

        }



        .pe-card-footer {

            display: flex;

            align-items: center;

            justify-content: space-between;

            flex-wrap: wrap;

            gap: 12px;

            padding: 15px 21px;

            background: #fbfcfd;

            border-top: 1px solid var(--kp-border);

        }



        .pe-muted {

            color: var(--kp-muted);

            font-size: 13px;

            line-height: 1.6;

        }



        .pe-error-text {

            display: block;

            max-width: 330px;

            color: var(--kp-danger);

            font-size: 12px;

            line-height: 1.5;

            overflow-wrap: anywhere;

        }



        .pe-pagination {

            padding: 16px 20px;

            border-top: 1px solid var(--kp-border);

        }



        .pe-pagination nav {

            display: flex;

            justify-content: flex-end;

        }



        .pe-pagination svg {

            width: 18px;

            height: 18px;

        }



        .pe-security-note {

            display: flex;

            align-items: flex-start;

            gap: 11px;

            padding: 15px 17px;

            margin-bottom: 20px;

            color: #435b68;

            background: #f5f9fa;

            border: 1px solid var(--kp-border);

            border-radius: 11px;

            font-size: 14px;

            line-height: 1.7;

        }



        .pe-security-note svg {

            flex: 0 0 20px;

            width: 20px;

            height: 20px;

            margin-top: 2px;

            color: var(--kp-primary);

        }



        .pe-hidden {

            display: none !important;

        }



        @media (max-width: 1100px) {

            .pe-stats {

                grid-template-columns: repeat(3, minmax(0, 1fr));

            }

        }



        @media (max-width: 700px) {

            .pe-page {

                padding: 8px 8px 22px;

            }



            .pe-hero {

                padding: 17px;

            }



            .pe-title {

                font-size: 21px;

            }



            .pe-stats {

                grid-template-columns: repeat(2, minmax(0, 1fr));

                gap: 9px;

            }



            .pe-stat {

                padding: 13px;

            }



            .pe-stat-value {

                font-size: 23px;

            }



            .pe-card-header,

            .pe-card-body,

            .pe-card-footer {

                padding-right: 13px;

                padding-left: 13px;

            }



            .pe-toolbar,

            .pe-toolbar-left,

            .pe-toolbar-right {

                width: 100%;

            }



            .pe-toolbar-left,

            .pe-toolbar-right {

                align-items: stretch;

            }



            .pe-search {

                width: 100%;

            }



            .pe-btn {

                flex: 1 1 auto;

            }

        }

    </style>



    <div class="pe-page">

        <header class="pe-hero">

            <div>

                <p class="pe-eyebrow">Dieterai Payroll / Communications</p>

                <h1 class="pe-title">Payslip Email Management</h1>

                <p class="pe-subtitle">

                    Queue issued payslips for secure PDF email delivery and monitor the delivery history.

                </p>

            </div>



            <div class="pe-hero-icon" aria-hidden="true">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">

                    <rect x="3" y="5" width="18" height="14" rx="2"></rect>

                    <path d="m4 7 8 6 8-6"></path>

                </svg>

            </div>

        </header>



        @if (session('success'))

            <div class="pe-notice pe-notice-success" role="status">

                {{ session('success') }}

            </div>

        @endif



        @if (session('error'))

            <div class="pe-notice pe-notice-error" role="alert">

                {{ session('error') }}

            </div>

        @endif



        @if ($errors->any())

            <div class="pe-notice pe-notice-error" role="alert">

                <strong>Please correct the following:</strong>

                <ul style="margin: 7px 0 0; padding-left: 20px;">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif



        <div class="pe-notice pe-notice-info">

            <strong>Email sending is controlled by company settings.</strong>

            Only issued payslips belonging to your company can be selected. Email delivery does not change a payslip's payroll status.

        </div>



        <section class="pe-stats" aria-label="Email delivery statistics">

            <article class="pe-stat">

                <div class="pe-stat-top">

                    <span class="pe-stat-label">Eligible payslips</span>

                    <span class="pe-stat-icon">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">

                            <path d="M7 3h8l5 5v13H7a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3Z"></path>

                            <path d="M15 3v6h5M8 13h8M8 17h6"></path>

                        </svg>

                    </span>

                </div>

                <strong class="pe-stat-value">{{ number_format($eligibleCount) }}</strong>

                <div class="pe-stat-note">Available to queue</div>

            </article>



            <article class="pe-stat">

                <div class="pe-stat-top">

                    <span class="pe-stat-label">Queued</span>

                    <span class="pe-stat-icon">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">

                            <circle cx="12" cy="12" r="9"></circle>

                            <path d="M12 7v5l3 2"></path>

                        </svg>

                    </span>

                </div>

                <strong class="pe-stat-value">{{ number_format($queuedCount) }}</strong>

                <div class="pe-stat-note">Awaiting processing</div>

            </article>



            <article class="pe-stat">

                <div class="pe-stat-top">

                    <span class="pe-stat-label">Sending</span>

                    <span class="pe-stat-icon">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">

                            <path d="M5 12h14M13 6l6 6-6 6"></path>

                        </svg>

                    </span>

                </div>

                <strong class="pe-stat-value">{{ number_format($sendingCount) }}</strong>

                <div class="pe-stat-note">Currently processing</div>

            </article>



            <article class="pe-stat">

                <div class="pe-stat-top">

                    <span class="pe-stat-label">Sent</span>

                    <span class="pe-stat-icon">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">

                            <path d="m5 12 4 4L19 6"></path>

                            <circle cx="12" cy="12" r="10"></circle>

                        </svg>

                    </span>

                </div>

                <strong class="pe-stat-value">{{ number_format($sentCount) }}</strong>

                <div class="pe-stat-note">Accepted by configured mail transport</div>

            </article>



            <article class="pe-stat">

                <div class="pe-stat-top">

                    <span class="pe-stat-label">Failed / skipped</span>

                    <span class="pe-stat-icon">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">

                            <circle cx="12" cy="12" r="10"></circle>

                            <path d="m9 9 6 6m0-6-6 6"></path>

                        </svg>

                    </span>

                </div>

                <strong class="pe-stat-value">{{ number_format($failedCount + $skippedCount) }}</strong>

                <div class="pe-stat-note">

                    {{ number_format($failedCount) }} failed · {{ number_format($skippedCount) }} skipped

                </div>

            </article>

        </section>



        <section class="pe-card">

            <div class="pe-card-header">

                <div>

                    <h2 class="pe-card-heading">Queue Payslips for Email</h2>

                    <p class="pe-card-description">

                        Select issued payslips to send as PDF attachments to employee email addresses.

                    </p>

                </div>

                <span class="pe-status pe-status-queued">

                    Maximum 5,000 per batch

                </span>

            </div>



            <form

                id="pe-queue-form"

                method="POST"

                action="{{ route('payslips.payslip-emails.store') }}"

                data-max-selection="5000"

            >

                @csrf



                <div class="pe-card-body">

                    <div class="pe-toolbar">

                        <div class="pe-toolbar-left">

                            <input

                                id="pe-search"

                                class="pe-search"

                                type="search"

                                placeholder="Search employee, number or email..."

                                aria-label="Search eligible payslips"

                                autocomplete="off"

                            >

                        </div>



                        <div class="pe-toolbar-right">

                            <button class="pe-btn pe-btn-secondary" type="button" id="pe-select-visible">

                                Select visible

                            </button>



                            <button class="pe-btn pe-btn-secondary" type="button" id="pe-clear-selection">

                                Clear selection

                            </button>

                        </div>

                    </div>



                    <div class="pe-selection-summary" role="status" aria-live="polite">

                        Selected: <strong id="pe-selected-count">0</strong>

                        of {{ number_format($eligibleCount) }} eligible payslips.

                    </div>



                    <div class="pe-table-wrap">

                        <table class="pe-table" id="pe-eligible-table">

                            <thead>

                                <tr>

                                    <th style="width: 45px;">

                                        <input

                                            id="pe-select-all-visible"

                                            class="pe-checkbox"

                                            type="checkbox"

                                            aria-label="Select all visible payslips"

                                        >

                                    </th>

                                    <th>Employee</th>

                                    <th>Payslip number</th>

                                    <th>Pay period</th>

                                    <th>Pay date</th>

                                    <th>Recipient email</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse ($eligiblePayslips as $payslip)

                                    @php

                                        $employee = $payslip->employee;

                                        $employeeName = $payslip->employee_name

                                            ?: ($employee?->full_name ?? $employee?->name ?? 'Employee');

                                        $employeeNumber = $payslip->employee_number

                                            ?: ($employee?->employee_number ?? '—');

                                        $recipientEmail = trim((string) ($employee?->email ?? ''));

                                        $periodStart = $payslip->period_start

                                            ?: $payslip->pay_period_start;

                                        $periodEnd = $payslip->period_end

                                            ?: $payslip->pay_period_end;

                                        $periodLabel = ($periodStart || $periodEnd)

                                            ? trim(($periodStart ? \Illuminate\Support\Carbon::parse($periodStart)->format('d M Y') : '—')

                                                . ' – '

                                                . ($periodEnd ? \Illuminate\Support\Carbon::parse($periodEnd)->format('d M Y') : '—'))

                                            : ($payslip->payrollPeriod?->name ?? $payslip->payroll_period_name ?? '—');

                                        $payDate = $payslip->pay_date;

                                        $validEmail = filter_var($recipientEmail, FILTER_VALIDATE_EMAIL);

                                    @endphp



                                    <tr

                                        class="pe-eligible-row"

                                        data-search="{{ \Illuminate\Support\Str::lower($employeeName . ' ' . $employeeNumber . ' ' . $payslip->payslip_number . ' ' . $recipientEmail) }}"

                                    >

                                        <td>

                                            @if ($validEmail)

                                                <input

                                                    class="pe-checkbox pe-payslip-checkbox"

                                                    type="checkbox"

                                                    name="payslip_ids[]"

                                                    value="{{ $payslip->id }}"

                                                    aria-label="Select payslip {{ $payslip->payslip_number }}"

                                                >

                                            @else

                                                <input

                                                    class="pe-checkbox"

                                                    type="checkbox"

                                                    disabled

                                                    aria-label="Cannot select payslip because the employee email is missing or invalid"

                                                >

                                            @endif

                                        </td>

                                        <td>

                                            <span class="pe-employee-name">{{ $employeeName }}</span>

                                            <span class="pe-secondary-text">{{ $employeeNumber }}</span>

                                        </td>

                                        <td>{{ $payslip->payslip_number ?: 'PS-' . $payslip->id }}</td>

                                        <td>{{ $periodLabel }}</td>

                                        <td>

                                            {{ $payDate ? \Illuminate\Support\Carbon::parse($payDate)->format('d M Y') : '—' }}

                                        </td>

                                        <td>

                                            @if ($validEmail)

                                                <span>{{ $recipientEmail }}</span>

                                            @else

                                                <span class="pe-status pe-status-skipped">Invalid or missing</span>

                                                <span class="pe-secondary-text">Update the employee email first.</span>

                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="6" class="pe-empty">

                                            <strong>No eligible payslips found</strong>

                                            Issued payslips with a valid employee email will appear here when available.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>



                    <p class="pe-muted" id="pe-no-search-results" style="display: none; margin-top: 14px;">

                        No payslips match your search.

                    </p>

                </div>



                <div class="pe-card-footer">

                    <div class="pe-muted">

                        Selected payslips are queued for background processing. This page does not send email directly.

                    </div>



                    <button

                        class="pe-btn pe-btn-primary"

                        type="submit"

                        id="pe-queue-button"

                        {{ $eligibleCount === 0 ? 'disabled' : '' }}

                    >

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">

                            <path d="M22 2 11 13"></path>

                            <path d="m22 2-7 20-4-9-9-4Z"></path>

                        </svg>

                        Queue Selected Payslips

                    </button>

                </div>

            </form>

        </section>



        <div class="pe-security-note">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">

                <rect x="4" y="10" width="16" height="11" rx="2"></rect>

                <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>

                <path d="M12 14v3"></path>

            </svg>

            <div>

                <strong>Privacy and delivery note.</strong>

                Payslips are attached as PDF files rather than exposed through public links. Verify employee email addresses and configure the company's mail settings before sending real payslips. A sent status means the configured mail transport accepted the message; it does not prove that the recipient opened it or that it reached the inbox.

            </div>

        </div>



        <section class="pe-card">

            <div class="pe-card-header">

                <div>

                    <h2 class="pe-card-heading">Email Delivery History</h2>

                    <p class="pe-card-description">

                        Review recipients, delivery status, attempts, timestamps and reported errors.

                    </p>

                </div>

                <span class="pe-muted">

                    {{ number_format($deliveries->total()) }} total records

                </span>

            </div>



            <div class="pe-card-body">

                <div class="pe-toolbar">

                    <div class="pe-toolbar-left">

                        <input

                            id="pe-history-search"

                            class="pe-search"

                            type="search"

                            placeholder="Search delivery history..."

                            aria-label="Search delivery history"

                            autocomplete="off"

                        >

                    </div>

                    <div class="pe-toolbar-right">

                        <button class="pe-btn pe-btn-secondary" type="button" id="pe-clear-history-search">

                            Clear search

                        </button>

                    </div>

                </div>



                <div class="pe-table-wrap">

                    <table class="pe-table" id="pe-history-table">

                        <thead>

                            <tr>

                                <th>Employee / Payslip</th>

                                <th>Recipient</th>

                                <th>Delivery status</th>

                                <th>Attempts</th>

                                <th>Queued</th>

                                <th>Last activity / Error</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($deliveries as $delivery)

                                @php

                                    $historyPayslip = $delivery->payslip;

                                    $historyEmployee = $historyPayslip?->employee;

                                    $historyName = $historyPayslip?->employee_name

                                        ?: ($historyEmployee?->full_name ?? $historyEmployee?->name ?? 'Employee');

                                    $deliveryStatus = strtolower((string) $delivery->status);

                                    $statusClass = in_array($deliveryStatus, ['queued', 'sending', 'sent', 'failed', 'skipped'], true)

                                        ? $deliveryStatus

                                        : 'skipped';

                                    $lastActivity = $delivery->sent_at

                                        ?: $delivery->failed_at

                                        ?: $delivery->started_at

                                        ?: $delivery->queued_at;

                                @endphp



                                <tr

                                    class="pe-history-row"

                                    data-search="{{ \Illuminate\Support\Str::lower($historyName . ' ' . ($historyPayslip?->payslip_number ?? '') . ' ' . $delivery->recipient_email . ' ' . $delivery->status . ' ' . ($delivery->last_error ?? '')) }}"

                                >

                                    <td>

                                        <span class="pe-employee-name">{{ $historyName }}</span>

                                        <span class="pe-secondary-text">

                                            {{ $historyPayslip?->payslip_number ?? 'Payslip unavailable' }}

                                        </span>

                                        <span class="pe-secondary-text">

                                            Batch: {{ \Illuminate\Support\Str::limit((string) $delivery->batch_id, 18) }}

                                        </span>

                                    </td>

                                    <td>{{ $delivery->recipient_email }}</td>

                                    <td>

                                        <span class="pe-status pe-status-{{ $statusClass }}">

                                            {{ ucfirst($deliveryStatus) }}

                                        </span>

                                    </td>

                                    <td>{{ number_format((int) $delivery->attempts) }}</td>

                                    <td>

                                        {{ $delivery->queued_at ? $delivery->queued_at->format('d M Y, H:i') : '—' }}

                                    </td>

                                    <td>

                                        @if ($lastActivity)

                                            <span>{{ $lastActivity->format('d M Y, H:i') }}</span>

                                        @else

                                            <span>—</span>

                                        @endif



                                        @if ($delivery->last_error)

                                            <span class="pe-error-text" title="{{ $delivery->last_error }}">

                                                {{ \Illuminate\Support\Str::limit($delivery->last_error, 180) }}

                                            </span>

                                        @elseif ($delivery->sent_at)

                                            <span class="pe-secondary-text">Mail transport accepted the message.</span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="pe-empty">

                                        <strong>No delivery history yet</strong>

                                        Queued and processed emails will appear here.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>



                <p class="pe-muted" id="pe-no-history-results" style="display: none; margin-top: 14px;">

                    No delivery records match your search.

                </p>

            </div>



            @if ($deliveries->hasPages())

                <div class="pe-pagination">

                    {{ $deliveries->links() }}

                </div>

            @endif

        </section>

    </div>



    <script>

        (() => {

            const form = document.getElementById('pe-queue-form');



            if (!form) {

                return;

            }



            const checkboxes = Array.from(

                form.querySelectorAll('.pe-payslip-checkbox')

            );

            const countDisplay = document.getElementById('pe-selected-count');

            const queueButton = document.getElementById('pe-queue-button');

            const selectAllVisible = document.getElementById('pe-select-all-visible');

            const selectVisibleButton = document.getElementById('pe-select-visible');

            const clearSelectionButton = document.getElementById('pe-clear-selection');

            const searchInput = document.getElementById('pe-search');

            const eligibleRows = Array.from(

                document.querySelectorAll('.pe-eligible-row')

            );

            const noSearchResults = document.getElementById('pe-no-search-results');

            const maxSelection = Number(form.dataset.maxSelection || 5000);



            function visibleCheckboxes() {

                return checkboxes.filter((checkbox) => {

                    const row = checkbox.closest('tr');

                    return row && !row.classList.contains('pe-hidden');

                });

            }



            function updateSelection() {

                const selected = checkboxes.filter((checkbox) => checkbox.checked);

                const visible = visibleCheckboxes();

                const visibleSelected = visible.filter((checkbox) => checkbox.checked);



                countDisplay.textContent = selected.length.toLocaleString();



                queueButton.disabled = selected.length === 0 || selected.length > maxSelection;



                selectAllVisible.checked =

                    visible.length > 0 && visibleSelected.length === visible.length;



                selectAllVisible.indeterminate =

                    visibleSelected.length > 0 && visibleSelected.length < visible.length;



                selectVisibleButton.disabled = visible.length === 0;

                clearSelectionButton.disabled = selected.length === 0;

            }



            function applySearch() {

                const term = (searchInput.value || '').trim().toLocaleLowerCase();

                let visibleCount = 0;



                eligibleRows.forEach((row) => {

                    const match = !term || (row.dataset.search || '').includes(term);

                    row.classList.toggle('pe-hidden', !match);



                    if (match) {

                        visibleCount++;

                    }

                });



                noSearchResults.style.display =

                    eligibleRows.length > 0 && visibleCount === 0 ? 'block' : 'none';



                updateSelection();

            }



            checkboxes.forEach((checkbox) => {

                checkbox.addEventListener('change', updateSelection);

            });



            selectAllVisible.addEventListener('change', () => {

                visibleCheckboxes().forEach((checkbox) => {

                    checkbox.checked = selectAllVisible.checked;

                });



                updateSelection();

            });



            selectVisibleButton.addEventListener('click', () => {

                const visible = visibleCheckboxes();

                const alreadySelected = checkboxes.filter((checkbox) => checkbox.checked).length;

                const additional = visible.filter((checkbox) => !checkbox.checked).length;



                if (alreadySelected + additional > maxSelection) {

                    window.alert('A maximum of ' + maxSelection.toLocaleString() + ' payslips can be selected per batch.');

                    return;

                }



                visible.forEach((checkbox) => {

                    checkbox.checked = true;

                });



                updateSelection();

            });



            clearSelectionButton.addEventListener('click', () => {

                checkboxes.forEach((checkbox) => {

                    checkbox.checked = false;

                });



                updateSelection();

            });



            searchInput.addEventListener('input', applySearch);



            form.addEventListener('submit', (event) => {

                const selected = checkboxes.filter((checkbox) => checkbox.checked);



                if (selected.length === 0) {

                    event.preventDefault();

                    window.alert('Select at least one payslip before queueing.');

                    return;

                }



                if (selected.length > maxSelection) {

                    event.preventDefault();

                    window.alert('A maximum of ' + maxSelection.toLocaleString() + ' payslips can be selected per batch.');

                    return;

                }



                const confirmed = window.confirm(

                    'Queue ' + selected.length.toLocaleString() +

                    ' payslip email(s) for background processing?'

                );



                if (!confirmed) {

                    event.preventDefault();

                    return;

                }



                queueButton.disabled = true;

                queueButton.textContent = 'Queueing selected payslips...';

            });



            const historySearch = document.getElementById('pe-history-search');

            const historyRows = Array.from(

                document.querySelectorAll('.pe-history-row')

            );

            const noHistoryResults = document.getElementById('pe-no-history-results');

            const clearHistoryButton = document.getElementById('pe-clear-history-search');



            function applyHistorySearch() {

                const term = (historySearch.value || '').trim().toLocaleLowerCase();

                let visibleCount = 0;



                historyRows.forEach((row) => {

                    const match = !term || (row.dataset.search || '').includes(term);

                    row.classList.toggle('pe-hidden', !match);



                    if (match) {

                        visibleCount++;

                    }

                });



                noHistoryResults.style.display =

                    historyRows.length > 0 && visibleCount === 0 ? 'block' : 'none';

            }



            historySearch.addEventListener('input', applyHistorySearch);



            clearHistoryButton.addEventListener('click', () => {

                historySearch.value = '';

                applyHistorySearch();

                historySearch.focus();

            });



            updateSelection();

        })();

    </script>

</x-app-layout>