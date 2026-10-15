
<x-app-layout title="Payslip Email Details">
    @php
        $status = strtolower((string) ($delivery->status ?? 'unknown'));

        $statusClasses = [
            'sent' => 'kp-status-sent',
            'queued' => 'kp-status-queued',
            'sending' => 'kp-status-sending',
            'failed' => 'kp-status-failed',
            'skipped' => 'kp-status-skipped',
        ];

        $statusClass = $statusClasses[$status] ?? 'kp-status-unknown';

        $payslip = $delivery->payslip ?? null;
        $employee = $payslip?->employee;
        $period = $payslip?->payrollPeriod;

        $employeeName = $employee?->full_name
            ?? $employee?->name
            ?? trim(($employee?->first_name ?? '') . ' ' . ($employee?->last_name ?? ''));

        $employeeName = trim((string) $employeeName);

        if ($employeeName === '') {
            $employeeName = 'Employee #' . ($payslip?->employee_id ?? 'N/A');
        }

        $employeeNumber = $employee?->employee_number
            ?? $employee?->employee_code
            ?? '—';

        $payslipNumber = $payslip?->payslip_number
            ?? $payslip?->reference
            ?? ($payslip ? 'Payslip #' . $payslip->id : '—');

        $periodName = $period?->name
            ?? $period?->code
            ?? '—';

        $formatDate = static function ($value, string $format = 'd M Y, H:i') {
            if (!$value) {
                return '—';
            }

            try {
                return \Illuminate\Support\Carbon::parse($value)->format($format);
            } catch (\Throwable $e) {
                return (string) $value;
            }
        };

        $timeline = [
            [
                'title' => 'Delivery Created',
                'date' => $delivery->created_at ?? null,
                'key' => 'created',
            ],
            [
                'title' => 'Queued for Delivery',
                'date' => $delivery->queued_at ?? null,
                'key' => 'queued',
            ],
            [
                'title' => 'Last Delivery Attempt',
                'date' => $delivery->last_attempt_at ?? null,
                'key' => 'attempt',
            ],
            [
                'title' => 'Email Sent',
                'date' => $delivery->sent_at ?? null,
                'key' => 'sent',
            ],
            [
                'title' => 'Delivery Failed',
                'date' => $delivery->failed_at ?? null,
                'key' => 'failed',
            ],
        ];

        $timelineEvents = collect($timeline)
            ->filter(fn ($event) => !empty($event['date']))
            ->values();

        $isValidEmail = filter_var(
            $delivery->recipient_email ?? null,
            FILTER_VALIDATE_EMAIL
        ) !== false;
    @endphp

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1b718e;
            --kp-border: #d8e4e8;
            --kp-muted: #647780;
            --kp-text: #20343c;
            --kp-success: #16794b;
            --kp-danger: #b42318;
            --kp-warning: #946200;
        }

        .kp-email-page,
        .kp-email-page * {
            box-sizing: border-box;
        }

        .kp-email-page {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 18px 22px 30px;
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-email-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 22px;
        }

        .kp-email-heading {
            min-width: 0;
        }

        .kp-email-eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 5px;
            color: var(--kp-accent);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .kp-email-eyebrow::before {
            width: 22px;
            height: 3px;
            border-radius: 3px;
            background: var(--kp-accent);
            content: "";
        }

        .kp-email-title {
            margin: 0;
            color: var(--kp-primary);
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.65px;
            line-height: 1.25;
        }

        .kp-email-subtitle {
            margin: 7px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
        }

        .kp-email-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            flex-wrap: wrap;
        }

        .kp-email-btn {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 14px;
            border: 1px solid var(--kp-border);
            border-radius: 8px;
            background: #fff;
            color: var(--kp-primary);
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            text-decoration: none;
            cursor: pointer;
            transition: background .18s ease, border-color .18s ease;
        }

        .kp-email-btn:hover {
            border-color: #a8c6d0;
            background: var(--kp-primary-soft);
        }

        .kp-email-btn-primary {
            border-color: var(--kp-primary);
            background: var(--kp-primary);
            color: #fff;
        }

        .kp-email-btn-primary:hover {
            border-color: var(--kp-primary-dark);
            background: var(--kp-primary-dark);
            color: #fff;
        }

        .kp-email-btn svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .kp-email-flash {
            margin-bottom: 18px;
            padding: 12px 15px;
            border: 1px solid #bbf7d0;
            border-radius: 9px;
            background: #f0fdf4;
            color: #166534;
            font-size: 15px;
        }

        .kp-email-hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            overflow: hidden;
            margin-bottom: 20px;
            padding: 21px 24px;
            border: 1px solid #1b596d;
            border-radius: 12px;
            background: linear-gradient(115deg, #0d4154 0%, #12576d 66%, #1b718e 100%);
            color: #fff;
            box-shadow: 0 5px 16px rgba(13, 65, 84, .12);
        }

        .kp-email-hero::after {
            position: absolute;
            top: -65px;
            right: 9%;
            width: 210px;
            height: 210px;
            border: 1px solid rgba(255, 255, 255, .11);
            border-radius: 50%;
            box-shadow: 0 0 0 25px rgba(255,255,255,.035),
                        0 0 0 50px rgba(255,255,255,.025);
            content: "";
            pointer-events: none;
        }

        .kp-email-hero-main,
        .kp-email-hero-status {
            position: relative;
            z-index: 1;
        }

        .kp-email-hero-label {
            margin-bottom: 5px;
            color: rgba(255,255,255,.74);
            font-size: 12px;
            font-weight: 750;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .kp-email-hero-reference {
            overflow-wrap: anywhere;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.35px;
        }

        .kp-email-hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 20px;
            margin-top: 8px;
            color: rgba(255,255,255,.84);
            font-size: 14px;
        }

        .kp-email-hero-meta span {
            overflow-wrap: anywhere;
        }

        .kp-email-hero-status {
            flex-shrink: 0;
            text-align: right;
        }

        .kp-email-hero-status-label {
            margin-bottom: 8px;
            color: rgba(255,255,255,.75);
            font-size: 12px;
            font-weight: 750;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .kp-email-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 7px 12px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.3;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .kp-email-status::before {
            width: 7px;
            height: 7px;
            flex-shrink: 0;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .kp-status-sent {
            border-color: #bbf7d0;
            background: #dcfce7;
            color: #166534;
        }

        .kp-status-queued,
        .kp-status-sending {
            border-color: #fde68a;
            background: #fef9c3;
            color: #854d0e;
        }

        .kp-status-failed {
            border-color: #fecaca;
            background: #fee2e2;
            color: #991b1b;
        }

        .kp-status-skipped,
        .kp-status-unknown {
            border-color: #e2e8f0;
            background: #f1f5f9;
            color: #475569;
        }

        .kp-email-hero .kp-email-status {
            border-color: rgba(255,255,255,.25);
        }

        .kp-email-hero .kp-status-sent {
            background: #dcfce7;
            color: #166534;
        }

        .kp-email-hero .kp-status-queued,
        .kp-email-hero .kp-status-sending {
            background: #fef9c3;
            color: #854d0e;
        }

        .kp-email-hero .kp-status-failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .kp-email-hero .kp-status-skipped,
        .kp-email-hero .kp-status-unknown {
            background: #f1f5f9;
            color: #475569;
        }

        .kp-email-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(290px, .85fr);
            align-items: start;
            gap: 18px;
        }

        .kp-email-column {
            min-width: 0;
        }

        .kp-email-card {
            overflow: hidden;
            margin-bottom: 18px;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            background: #fff;
            box-shadow: 0 3px 12px rgba(13, 65, 84, .045);
            break-inside: avoid;
        }

        .kp-email-card:last-child {
            margin-bottom: 0;
        }

        .kp-email-card-header {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 14px 17px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(110deg, #f2f8fa, #fff);
        }

        .kp-email-card-icon {
            display: inline-flex;
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border: 1px solid #d9e9ee;
            border-radius: 8px;
            background: #e8f3f6;
            color: var(--kp-primary);
        }

        .kp-email-card-icon svg {
            width: 18px;
            height: 18px;
        }

        .kp-email-card-heading {
            min-width: 0;
        }

        .kp-email-card-title {
            margin: 0;
            color: var(--kp-primary);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-email-card-description {
            margin: 2px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-email-card-body {
            padding: 19px 18px;
        }

        .kp-email-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px 22px;
        }

        .kp-email-detail {
            min-width: 0;
        }

        .kp-email-detail-full {
            grid-column: 1 / -1;
        }

        .kp-email-label {
            display: block;
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 750;
            letter-spacing: .55px;
            text-transform: uppercase;
        }

        .kp-email-value {
            overflow-wrap: anywhere;
            color: var(--kp-text);
            font-size: 15px;
            font-weight: 650;
        }

        .kp-email-value a {
            color: var(--kp-accent);
            text-decoration: none;
        }

        .kp-email-value a:hover {
            text-decoration: underline;
        }

        .kp-email-value-muted {
            color: var(--kp-muted);
            font-weight: 450;
        }

        .kp-email-divider {
            height: 1px;
            margin: 18px 0;
            border: 0;
            background: #e8eef0;
        }

        .kp-email-timeline {
            position: relative;
            display: grid;
            gap: 0;
        }

        .kp-email-timeline-item {
            position: relative;
            display: grid;
            grid-template-columns: 19px minmax(0, 1fr);
            gap: 11px;
            padding-bottom: 21px;
        }

        .kp-email-timeline-item:last-child {
            padding-bottom: 0;
        }

        .kp-email-timeline-marker {
            position: relative;
            display: flex;
            justify-content: center;
        }

        .kp-email-timeline-marker::after {
            position: absolute;
            top: 12px;
            bottom: -21px;
            left: 8px;
            width: 2px;
            background: #dbe9ed;
            content: "";
        }

        .kp-email-timeline-item:last-child .kp-email-timeline-marker::after {
            display: none;
        }

        .kp-email-timeline-dot {
            position: relative;
            z-index: 1;
            width: 17px;
            height: 17px;
            border: 4px solid #e7f2f5;
            border-radius: 50%;
            background: var(--kp-accent);
        }

        .kp-email-timeline-dot-sent {
            border-color: #dcfce7;
            background: #16834b;
        }

        .kp-email-timeline-dot-failed {
            border-color: #fee2e2;
            background: #b42318;
        }

        .kp-email-timeline-title {
            color: var(--kp-primary);
            font-size: 14px;
            font-weight: 800;
        }

        .kp-email-timeline-date {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .kp-email-timeline-empty {
            padding: 15px;
            border: 1px dashed var(--kp-border);
            border-radius: 8px;
            color: var(--kp-muted);
            font-size: 14px;
            text-align: center;
        }

        .kp-email-error {
            padding: 14px 15px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fff5f5;
            color: #991b1b;
            font-size: 14px;
            line-height: 1.65;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .kp-email-summary {
            display: grid;
            gap: 15px;
        }

        .kp-email-summary-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .kp-email-summary-row .kp-email-label {
            margin-bottom: 0;
        }

        .kp-email-summary-value {
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 650;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .kp-email-footer {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 20px;
            padding-top: 14px;
            border-top: 1px solid var(--kp-border);
            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-email-footer strong {
            color: var(--kp-primary);
        }

        @media (min-width: 1200px) {
            .kp-email-page {
                padding-right: 26px;
                padding-left: 26px;
            }
        }

        @media (max-width: 950px) {
            .kp-email-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .kp-email-hero-reference {
                font-size: 22px;
            }
        }

        @media (max-width: 600px) {
            .kp-email-page {
                padding: 14px 12px 24px;
            }

            .kp-email-header {
                align-items: flex-start;
            }

            .kp-email-title {
                font-size: 23px;
            }

            .kp-email-actions {
                width: 100%;
                justify-content: stretch;
            }

            .kp-email-actions .kp-email-btn {
                flex: 1;
            }

            .kp-email-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 18px;
            }

            .kp-email-hero-status {
                text-align: left;
            }

            .kp-email-hero-reference {
                font-size: 21px;
            }

            .kp-email-card-body {
                padding: 16px;
            }

            .kp-email-details {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }

            .kp-email-detail-full {
                grid-column: auto;
            }

            .kp-email-footer {
                flex-direction: column;
                gap: 5px;
            }
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 12mm;
            }

            html,
            body {
                background: #fff !important;
                color: #20343c !important;
                font-size: 11pt !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            body * {
                visibility: hidden;
            }

            .kp-email-page,
            .kp-email-page * {
                visibility: visible;
            }

            .kp-email-page {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                max-width: none;
                margin: 0;
                padding: 0;
                font-size: 10pt;
            }

            .kp-no-print {
                display: none !important;
            }

            .kp-email-header {
                margin-bottom: 12px;
            }

            .kp-email-title {
                font-size: 21pt;
            }

            .kp-email-subtitle {
                font-size: 10pt;
            }

            .kp-email-hero {
                margin-bottom: 12px;
                padding: 15px 17px;
                border-radius: 5px;
                box-shadow: none;
            }

            .kp-email-hero-reference {
                font-size: 19pt;
            }

            .kp-email-grid {
                grid-template-columns: minmax(0, 1.45fr) minmax(0, .85fr);
                gap: 10px;
            }

            .kp-email-card {
                margin-bottom: 10px;
                border-color: #cbd8dc;
                border-radius: 5px;
                box-shadow: none;
                break-inside: avoid;
            }

            .kp-email-card-header {
                padding: 9px 11px;
            }

            .kp-email-card-icon {
                display: none;
            }

            .kp-email-card-title {
                font-size: 11pt;
            }

            .kp-email-card-description {
                font-size: 8pt;
            }

            .kp-email-card-body {
                padding: 12px;
            }

            .kp-email-details {
                gap: 12px 14px;
            }

            .kp-email-label {
                margin-bottom: 3px;
                font-size: 8pt;
            }

            .kp-email-value {
                font-size: 9.5pt;
            }

            .kp-email-status {
                padding: 4px 8px;
                font-size: 8.5pt;
            }

            .kp-email-timeline-item {
                gap: 7px;
                padding-bottom: 13px;
            }

            .kp-email-timeline-marker::after {
                bottom: -13px;
            }

            .kp-email-timeline-title {
                font-size: 9pt;
            }

            .kp-email-timeline-date {
                font-size: 8pt;
            }

            .kp-email-error {
                padding: 9px;
                font-size: 9pt;
            }

            .kp-email-footer {
                margin-top: 12px;
                padding-top: 8px;
                font-size: 8pt;
            }

            a {
                color: inherit !important;
                text-decoration: none !important;
            }
        }
    </style>

    <div class="kp-email-page">
        <header class="kp-email-header">
            <div class="kp-email-heading">
                <div class="kp-email-eyebrow">Dieterai Payroll</div>
                <h1 class="kp-email-title">Payslip Email Details</h1>
                <p class="kp-email-subtitle">
                    Delivery record, recipient information and email activity.
                </p>
            </div>

            <div class="kp-email-actions kp-no-print">
                <a href="{{ route('payslips.payslip-emails.index') }}"
                   class="kp-email-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="m15 18-6-6 6-6"/>
                        <path d="M9 12h12"/>
                    </svg>
                    Back to Emails
                </a>

                @if ($payslip)
                    <a href="{{ route('payslips.show', $payslip->id) }}"
                       class="kp-email-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <path d="M14 2v6h6"/>
                            <path d="M8 13h8M8 17h8"/>
                        </svg>
                        View Payslip
                    </a>
                @endif

                <button type="button" class="kp-email-btn kp-email-btn-primary"
                        onclick="window.print()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M6 9V2h12v7"/>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                        <path d="M6 14h12v8H6z"/>
                    </svg>
                    Print Details
                </button>
            </div>
        </header>

        @if (session('success'))
            <div class="kp-email-flash kp-no-print" role="status">
                {{ session('success') }}
            </div>
        @endif

        <section class="kp-email-hero">
            <div class="kp-email-hero-main">
                <div class="kp-email-hero-label">Delivery Reference</div>
                <div class="kp-email-hero-reference">
                    EMAIL-{{ str_pad((string) $delivery->id, 6, '0', STR_PAD_LEFT) }}
                </div>

                <div class="kp-email-hero-meta">
                    <span>
                        <strong>Recipient:</strong>
                        {{ $delivery->recipient_email ?: 'Not specified' }}
                    </span>
                    <span>
                        <strong>Created:</strong>
                        {{ $formatDate($delivery->created_at) }}
                    </span>
                </div>
            </div>

            <div class="kp-email-hero-status">
                <div class="kp-email-hero-status-label">Delivery Status</div>
                <span class="kp-email-status {{ $statusClass }}">
                    {{ str_replace('_', ' ', $status) }}
                </span>
            </div>
        </section>

        <div class="kp-email-grid">
            <main class="kp-email-column">
                <section class="kp-email-card">
                    <div class="kp-email-card-header">
                        <span class="kp-email-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round"
                                 stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="m3 7 9 6 9-6"/>
                            </svg>
                        </span>
                        <div class="kp-email-card-heading">
                            <h2 class="kp-email-card-title">Delivery Information</h2>
                            <p class="kp-email-card-description">
                                Recipient and processing details
                            </p>
                        </div>
                    </div>

                    <div class="kp-email-card-body">
                        <div class="kp-email-details">
                            <div class="kp-email-detail">
                                <span class="kp-email-label">Delivery ID</span>
                                <div class="kp-email-value">
                                    #{{ $delivery->id }}
                                </div>
                            </div>

                            <div class="kp-email-detail">
                                <span class="kp-email-label">Status</span>
                                <div class="kp-email-value">
                                    <span class="kp-email-status {{ $statusClass }}">
                                        {{ str_replace('_', ' ', $status) }}
                                    </span>
                                </div>
                            </div>

                            <div class="kp-email-detail kp-email-detail-full">
                                <span class="kp-email-label">Recipient Email</span>
                                <div class="kp-email-value">
                                    @if ($isValidEmail)
                                        <a href="mailto:{{ $delivery->recipient_email }}">
                                            {{ $delivery->recipient_email }}
                                        </a>
                                    @else
                                        {{ $delivery->recipient_email ?: '—' }}
                                    @endif
                                </div>
                            </div>

                            <div class="kp-email-detail kp-email-detail-full">
                                <span class="kp-email-label">Batch Reference</span>
                                <div class="kp-email-value">
                                    {{ $delivery->batch_id ?: '—' }}
                                </div>
                            </div>

                            <div class="kp-email-detail">
                                <span class="kp-email-label">Delivery Attempts</span>
                                <div class="kp-email-value">
                                    {{ $delivery->attempts ?? 0 }}
                                </div>
                            </div>

                            <div class="kp-email-detail">
                                <span class="kp-email-label">Requested By</span>
                                <div class="kp-email-value">
                                    {{ $delivery->requestedBy?->name ?? 'System / Unknown' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="kp-email-card">
                    <div class="kp-email-card-header">
                        <span class="kp-email-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round"
                                 stroke-linejoin="round">
                                <circle cx="9" cy="8" r="4"/>
                                <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                                <path d="M16 4.5a4 4 0 0 1 0 7.5"/>
                                <path d="M18 15a5 5 0 0 1 3 4.5V21"/>
                            </svg>
                        </span>
                        <div class="kp-email-card-heading">
                            <h2 class="kp-email-card-title">Employee and Payslip</h2>
                            <p class="kp-email-card-description">
                                Associated payroll record
                            </p>
                        </div>
                    </div>

                    <div class="kp-email-card-body">
                        @if ($payslip)
                            <div class="kp-email-details">
                                <div class="kp-email-detail kp-email-detail-full">
                                    <span class="kp-email-label">Employee Name</span>
                                    <div class="kp-email-value">{{ $employeeName }}</div>
                                </div>

                                <div class="kp-email-detail">
                                    <span class="kp-email-label">Employee Number</span>
                                    <div class="kp-email-value">{{ $employeeNumber }}</div>
                                </div>

                                <div class="kp-email-detail">
                                    <span class="kp-email-label">Payslip Number</span>
                                    <div class="kp-email-value">{{ $payslipNumber }}</div>
                                </div>

                                <div class="kp-email-detail">
                                    <span class="kp-email-label">Payroll Period</span>
                                    <div class="kp-email-value">{{ $periodName }}</div>
                                </div>

                                <div class="kp-email-detail">
                                    <span class="kp-email-label">Pay Date</span>
                                    <div class="kp-email-value">
                                        {{ $formatDate($payslip->pay_date ?? $period?->pay_date, 'd M Y') }}
                                    </div>
                                </div>

                                <div class="kp-email-detail">
                                    <span class="kp-email-label">Payslip Status</span>
                                    <div class="kp-email-value">
                                        {{ ucfirst((string) ($payslip->status ?? 'unknown')) }}
                                    </div>
                                </div>

                                <div class="kp-email-detail">
                                    <span class="kp-email-label">Payslip Record ID</span>
                                    <div class="kp-email-value">#{{ $payslip->id }}</div>
                                </div>
                            </div>
                        @else
                            <div class="kp-email-timeline-empty">
                                The associated payslip could not be loaded.
                            </div>
                        @endif
                    </div>
                </section>

                @if (!empty($delivery->last_error))
                    <section class="kp-email-card">
                        <div class="kp-email-card-header">
                            <span class="kp-email-card-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M12 3 2.8 20h18.4L12 3z"/>
                                    <path d="M12 9v5M12 17h.01"/>
                                </svg>
                            </span>
                            <div class="kp-email-card-heading">
                                <h2 class="kp-email-card-title">Delivery Error</h2>
                                <p class="kp-email-card-description">
                                    Error recorded during email processing
                                </p>
                            </div>
                        </div>

                        <div class="kp-email-card-body">
                            <div class="kp-email-error">{{ $delivery->last_error }}</div>
                        </div>
                    </section>
                @endif
            </main>

            <aside class="kp-email-column">
                <section class="kp-email-card">
                    <div class="kp-email-card-header">
                        <span class="kp-email-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round"
                                 stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 2"/>
                            </svg>
                        </span>
                        <div class="kp-email-card-heading">
                            <h2 class="kp-email-card-title">Delivery Timeline</h2>
                            <p class="kp-email-card-description">
                                Recorded delivery activity
                            </p>
                        </div>
                    </div>

                    <div class="kp-email-card-body">
                        @if ($timelineEvents->isNotEmpty())
                            <div class="kp-email-timeline">
                                @foreach ($timelineEvents as $event)
                                    <div class="kp-email-timeline-item">
                                        <div class="kp-email-timeline-marker">
                                            <span class="kp-email-timeline-dot
                                                {{ $event['key'] === 'sent' ? 'kp-email-timeline-dot-sent' : '' }}
                                                {{ $event['key'] === 'failed' ? 'kp-email-timeline-dot-failed' : '' }}">
                                            </span>
                                        </div>

                                        <div>
                                            <div class="kp-email-timeline-title">
                                                {{ $event['title'] }}
                                            </div>
                                            <div class="kp-email-timeline-date">
                                                {{ $formatDate($event['date']) }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="kp-email-timeline-empty">
                                No delivery activity timestamps have been recorded yet.
                            </div>
                        @endif
                    </div>
                </section>

                <section class="kp-email-card">
                    <div class="kp-email-card-header">
                        <span class="kp-email-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M4 4h16v16H4z"/>
                                <path d="M8 8h8M8 12h8M8 16h5"/>
                            </svg>
                        </span>
                        <div class="kp-email-card-heading">
                            <h2 class="kp-email-card-title">Record Summary</h2>
                            <p class="kp-email-card-description">
                                Audit information
                            </p>
                        </div>
                    </div>

                    <div class="kp-email-card-body">
                        <div class="kp-email-summary">
                            <div class="kp-email-summary-row">
                                <span class="kp-email-label">Created At</span>
                                <span class="kp-email-summary-value">
                                    {{ $formatDate($delivery->created_at ?? null) }}
                                </span>
                            </div>

                            <hr class="kp-email-divider">

                            <div class="kp-email-summary-row">
                                <span class="kp-email-label">Last Updated</span>
                                <span class="kp-email-summary-value">
                                    {{ $formatDate($delivery->updated_at ?? null) }}
                                </span>
                            </div>

                            <hr class="kp-email-divider">

                            <div class="kp-email-summary-row">
                                <span class="kp-email-label">Attempts</span>
                                <span class="kp-email-summary-value">
                                    {{ $delivery->attempts ?? 0 }}
                                </span>
                            </div>

                            <hr class="kp-email-divider">

                            <div class="kp-email-summary-row">
                                <span class="kp-email-label">Batch</span>
                                <span class="kp-email-summary-value">
                                    {{ $delivery->batch_id ? '#' . $delivery->batch_id : '—' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </section>
            </aside>
        </div>

        <footer class="kp-email-footer">
            <div><strong>Dieterai Payroll</strong> · Payroll Management</div>
            <div>Printed on {{ $formatDate(now()) }}</div>
        </footer>
    </div>
</x-app-layout>
