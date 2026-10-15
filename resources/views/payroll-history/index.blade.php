<x-app-layout title="Payroll History">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-deep: #062630;
            --kp-primary-soft: #eaf3f6;
            --kp-primary-softer: #f4f9fa;
            --kp-accent: #1b6b84;

        --kp-border: #d8e3e7;
        --kp-border-light: #e9eff1;
        --kp-border-dark: #c2d2d8;

        --kp-text: #17313b;
        --kp-text-soft: #38545e;
        --kp-muted: #6b7f87;

        --kp-success: #18794e;
        --kp-success-soft: #eaf7f0;

        --kp-warning: #a86400;
        --kp-warning-soft: #fff5df;

        --kp-danger: #b42318;
        --kp-danger-soft: #fff0ee;

        --kp-info: #175cd3;
        --kp-info-soft: #eef4ff;

        --kp-purple: #6941c6;
        --kp-purple-soft: #f4f0ff;

        --kp-teal: #087f8c;
        --kp-teal-soft: #e8f7f8;

        --kp-white: #ffffff;
        --kp-page: #f5f8f9;

        --kp-shadow-sm: 0 4px 14px rgba(13, 65, 84, 0.06);
        --kp-shadow: 0 8px 24px rgba(13, 65, 84, 0.08);
        --kp-shadow-lg: 0 14px 34px rgba(13, 65, 84, 0.11);
    }

    * {
        box-sizing: border-box;
    }

    .kp-history-page {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 18px 20px 36px;
        color: var(--kp-text);
        font-size: 16px;
    }

    /* =========================================================
       HEADER
    ========================================================== */

    .kp-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 18px;
        padding: 16px 18px;
        border: 1px solid var(--kp-border);
        border-left: 4px solid var(--kp-primary);
        border-radius: 13px;
        background: #fff;
        color: var(--kp-text);
        box-shadow: var(--kp-shadow-sm);
    }

    .kp-header-content {
        min-width: 0;
    }

    .kp-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 8px;
        color: var(--kp-muted);
        font-size: 13px;
    }

    .kp-breadcrumb a {
        color: var(--kp-primary);
        font-weight: 700;
        text-decoration: none;
    }

    .kp-breadcrumb a:hover {
        color: var(--kp-primary-dark);
        text-decoration: underline;
    }

    .kp-breadcrumb i {
        color: #9aabb1;
        font-size: 9px;
    }

    .kp-eyebrow {
        margin-bottom: 4px;
        color: var(--kp-primary);
        font-size: 11px;
        font-weight: 850;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .kp-page-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 25px;
        line-height: 1.15;
        font-weight: 850;
        letter-spacing: -.02em;
    }

    .kp-page-description {
        max-width: 900px;
        margin: 6px 0 0;
        color: var(--kp-muted);
        font-size: 14px;
        line-height: 1.5;
    }

    .kp-header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-shrink: 0;
    }

    /* =========================================================
       BUTTONS
    ========================================================== */

    .kp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 8px 13px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 750;
        line-height: 1.2;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition:
            transform .16s ease,
            box-shadow .16s ease,
            background-color .16s ease,
            border-color .16s ease,
            color .16s ease;
    }

    .kp-btn:hover {
        transform: translateY(-1px);
    }

    .kp-btn-light {
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
        border-color: #cfe0e6;
    }

    .kp-btn-light:hover {
        color: var(--kp-primary-dark);
        background: #dfeef2;
        border-color: #b9d0d8;
    }

    .kp-btn-primary {
        color: #fff;
        background: var(--kp-primary);
        border-color: var(--kp-primary);
        box-shadow: 0 5px 13px rgba(13, 65, 84, .13);
    }

    .kp-btn-primary:hover {
        color: #fff;
        background: var(--kp-primary-dark);
        border-color: var(--kp-primary-dark);
        box-shadow: 0 8px 17px rgba(13, 65, 84, .18);
    }

    .kp-btn-outline {
        color: var(--kp-primary);
        background: #fff;
        border-color: var(--kp-border-dark);
    }

    .kp-btn-outline:hover {
        color: var(--kp-primary-dark);
        background: var(--kp-primary-soft);
        border-color: #9fbcc5;
    }

    /* =========================================================
       SUMMARY CARDS
    ========================================================== */

    .kp-summary-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 14px;
    }

    .kp-summary-card {
        position: relative;
        min-width: 0;
        overflow: hidden;
        padding: 16px 17px;
        border: 1px solid var(--kp-border);
        border-radius: 14px;
        background: var(--kp-white);
        box-shadow: var(--kp-shadow-sm);
    }

    .kp-summary-card::before {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 4px;
        background: var(--kp-primary);
    }

    .kp-summary-card.info::before {
        background: var(--kp-info);
    }

    .kp-summary-card.reviewed::before {
        background: var(--kp-purple);
    }

    .kp-summary-card.success::before {
        background: var(--kp-success);
    }

    .kp-summary-card.posted::before {
        background: #0b6b4f;
    }

    .kp-summary-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .kp-summary-label {
        color: var(--kp-muted);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .kp-summary-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 9px;
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
    }

    .kp-summary-card.info .kp-summary-icon {
        color: var(--kp-info);
        background: var(--kp-info-soft);
    }

    .kp-summary-card.reviewed .kp-summary-icon {
        color: var(--kp-purple);
        background: var(--kp-purple-soft);
    }

    .kp-summary-card.success .kp-summary-icon,
    .kp-summary-card.posted .kp-summary-icon {
        color: var(--kp-success);
        background: var(--kp-success-soft);
    }

    .kp-summary-value {
        margin-top: 9px;
        color: var(--kp-primary-dark);
        font-size: 25px;
        line-height: 1.05;
        font-weight: 850;
        font-variant-numeric: tabular-nums;
    }

    .kp-summary-card.info .kp-summary-value {
        color: var(--kp-info);
    }

    .kp-summary-card.reviewed .kp-summary-value {
        color: var(--kp-purple);
    }

    .kp-summary-card.success .kp-summary-value,
    .kp-summary-card.posted .kp-summary-value {
        color: var(--kp-success);
    }

    .kp-summary-note {
        margin-top: 6px;
        color: var(--kp-muted);
        font-size: 13px;
    }

    /* =========================================================
       FINANCIAL SUMMARY
    ========================================================== */

    .kp-financial-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 18px;
    }

    .kp-financial-card {
        position: relative;
        overflow: hidden;
        min-width: 0;
        padding: 15px 16px 16px;
        border: 1px solid var(--kp-border);
        border-left: 4px solid var(--kp-primary);
        border-radius: 13px;
        background: #fff;
        box-shadow: var(--kp-shadow-sm);
        transition:
            transform .16s ease,
            box-shadow .16s ease;
    }

    .kp-financial-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--kp-shadow);
    }

    .kp-financial-card::after {
        content: "";
        position: absolute;
        right: -35px;
        bottom: -45px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: rgba(13, 65, 84, .025);
    }

    /* Gross */
    .kp-financial-card.gross {
        border-left-color: var(--kp-info);
        background: linear-gradient(135deg, #fff 0%, #f8fbff 100%);
    }

    .kp-financial-card.gross .kp-financial-label,
    .kp-financial-card.gross .kp-financial-value {
        color: var(--kp-info);
    }

    /* Deductions */
    .kp-financial-card.deductions {
        border-left-color: var(--kp-warning);
        background: linear-gradient(135deg, #fff 0%, #fffaf0 100%);
    }

    .kp-financial-card.deductions .kp-financial-label,
    .kp-financial-card.deductions .kp-financial-value {
        color: var(--kp-warning);
    }

    /* Net */
    .kp-financial-card.net {
        border-left-color: var(--kp-success);
        background: linear-gradient(135deg, #fff 0%, #f5fcf8 100%);
    }

    .kp-financial-card.net .kp-financial-label,
    .kp-financial-card.net .kp-financial-value {
        color: var(--kp-success);
    }

    /* Employer */
    .kp-financial-card.employer {
        border-left-color: var(--kp-purple);
        background: linear-gradient(135deg, #fff 0%, #faf8ff 100%);
    }

    .kp-financial-card.employer .kp-financial-label,
    .kp-financial-card.employer .kp-financial-value {
        color: var(--kp-purple);
    }

    /* Payroll Cost */
    .kp-financial-card.cost {
        border-left-color: var(--kp-teal);
        background: linear-gradient(135deg, #fff 0%, #f5fcfd 100%);
    }

    .kp-financial-card.cost .kp-financial-label,
    .kp-financial-card.cost .kp-financial-value {
        color: var(--kp-teal);
    }

    .kp-financial-label {
        position: relative;
        z-index: 1;
        font-size: 12px;
        font-weight: 800;
    }

    .kp-financial-value {
        position: relative;
        z-index: 1;
        margin-top: 7px;
        font-size: 19px;
        line-height: 1.2;
        font-weight: 850;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    /* =========================================================
       INFO STRIP
    ========================================================== */

    .kp-info-strip {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 18px;
        padding: 12px 15px;
        border: 1px solid #cfe0e6;
        border-radius: 12px;
        background: linear-gradient(90deg, #eff7f9, #f8fbfc);
        color: #315966;
        font-size: 14px;
        line-height: 1.55;
    }

    .kp-info-strip-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        flex-shrink: 0;
        border-radius: 8px;
        color: var(--kp-primary);
        background: #dcecf1;
    }

    /* =========================================================
       FILTERS
    ========================================================== */

    .kp-filters-card {
        margin-bottom: 18px;
        padding: 17px;
        border: 1px solid var(--kp-border);
        border-radius: 15px;
        background: #fff;
        box-shadow: var(--kp-shadow);
    }

    .kp-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .kp-section-heading-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .kp-section-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        border-radius: 9px;
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
    }

    .kp-section-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 17px;
        line-height: 1.25;
        font-weight: 850;
    }

    .kp-section-subtitle {
        margin: 3px 0 0;
        color: var(--kp-muted);
        font-size: 13px;
        line-height: 1.4;
    }

    .kp-filter-grid {
        display: grid;
        grid-template-columns: minmax(220px, 1.65fr) minmax(175px, 1fr) minmax(160px, 1fr) minmax(145px, .85fr) minmax(145px, .85fr) auto;
        gap: 10px;
        align-items: end;
    }

    .kp-field {
        min-width: 0;
    }

    .kp-field label {
        display: block;
        margin-bottom: 6px;
        color: var(--kp-text-soft);
        font-size: 13px;
        font-weight: 750;
    }

    .kp-input,
    .kp-select {
        width: 100%;
        min-height: 42px;
        padding: 9px 11px;
        border: 1px solid var(--kp-border-dark);
        border-radius: 9px;
        outline: none;
        color: var(--kp-text);
        background: #fff;
        font-family: inherit;
        font-size: 15px;
        transition:
            border-color .15s ease,
            box-shadow .15s ease,
            background-color .15s ease;
    }

    .kp-input:hover,
    .kp-select:hover {
        border-color: #aebfc5;
    }

    .kp-input:focus,
    .kp-select:focus {
        border-color: var(--kp-primary);
        box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
    }

    .kp-filter-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* =========================================================
       RESULTS
    ========================================================== */

    .kp-results-card {
        overflow: hidden;
        border: 1px solid var(--kp-border);
        border-radius: 15px;
        background: #fff;
        box-shadow: var(--kp-shadow-lg);
    }

    .kp-results-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 17px;
        border-bottom: 1px solid var(--kp-border);
        background: linear-gradient(180deg, #fff, #f8fafb);
    }

    .kp-results-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 17px;
        font-weight: 850;
    }

    .kp-results-count {
        margin-top: 3px;
        color: var(--kp-muted);
        font-size: 13px;
    }

    .kp-readonly-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border: 1px solid #cfe0e6;
        border-radius: 999px;
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
        font-size: 12px;
        font-weight: 850;
        white-space: nowrap;
    }

    .kp-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .kp-table {
        width: 100%;
        min-width: 1160px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .kp-table th {
        padding: 11px 13px;
        border-bottom: 1px solid var(--kp-border);
        color: #536a73;
        background: #f5f8f9;
        font-size: 11px;
        font-weight: 850;
        letter-spacing: .055em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .kp-table td {
        padding: 13px;
        border-bottom: 1px solid var(--kp-border-light);
        color: var(--kp-text);
        font-size: 14px;
        vertical-align: middle;
    }

    .kp-table tbody tr {
        transition: background-color .14s ease;
    }

    .kp-table tbody tr:hover {
        background: #f8fbfc;
    }

    .kp-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .kp-run-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--kp-primary);
        font-weight: 850;
        text-decoration: none;
    }

    .kp-run-link:hover {
        color: var(--kp-primary-dark);
        text-decoration: underline;
    }

    .kp-run-link i {
        font-size: 11px;
        opacity: .75;
    }

    .kp-period-name {
        color: var(--kp-text);
        font-weight: 750;
    }

    .kp-period-code {
        margin-top: 3px;
        color: var(--kp-muted);
        font-size: 12px;
    }

    .kp-number,
    .kp-money {
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .kp-money {
        font-weight: 750;
    }

    .kp-table .kp-gross {
        color: var(--kp-info);
    }

    .kp-table .kp-deductions {
        color: var(--kp-warning);
    }

    .kp-table .kp-net {
        color: var(--kp-success);
        font-weight: 850;
    }

    .kp-table .kp-employer {
        color: var(--kp-purple);
    }

    .kp-table .kp-cost {
        color: var(--kp-teal);
        font-weight: 800;
    }

    .kp-date {
        color: var(--kp-text);
        font-size: 14px;
        white-space: nowrap;
    }

    .kp-date-time {
        margin-top: 3px;
        color: var(--kp-muted);
        font-size: 12px;
    }

    /* =========================================================
       STATUS
    ========================================================== */

    .kp-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 26px;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 850;
        white-space: nowrap;
    }

    .kp-status i {
        font-size: 8px;
    }

    .kp-status-processed {
        color: #175cd3;
        background: var(--kp-info-soft);
    }

    .kp-status-reviewed {
        color: var(--kp-purple);
        background: var(--kp-purple-soft);
    }

    .kp-status-approved {
        color: var(--kp-success);
        background: var(--kp-success-soft);
    }

    .kp-status-posted {
        color: #0b6b4f;
        background: #e5f7ef;
    }

    .kp-status-cancelled {
        color: var(--kp-danger);
        background: var(--kp-danger-soft);
    }

    /* =========================================================
       ACTION
    ========================================================== */

    .kp-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 34px;
        padding: 7px 10px;
        border: 1px solid var(--kp-border);
        border-radius: 8px;
        color: var(--kp-primary);
        background: #fff;
        font-size: 13px;
        font-weight: 750;
        text-decoration: none;
        white-space: nowrap;
        transition: all .16s ease;
    }

    .kp-view-btn:hover {
        color: #fff;
        background: var(--kp-primary);
        border-color: var(--kp-primary);
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(13, 65, 84, .14);
    }

    /* =========================================================
       EMPTY STATE
    ========================================================== */

    .kp-empty {
        padding: 65px 22px;
        text-align: center;
    }

    .kp-empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin-bottom: 14px;
        border-radius: 17px;
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
        font-size: 25px;
    }

    .kp-empty h3 {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 19px;
        font-weight: 850;
    }

    .kp-empty p {
        max-width: 600px;
        margin: 8px auto 0;
        color: var(--kp-muted);
        font-size: 14px;
        line-height: 1.6;
    }

    .kp-empty-actions {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 18px;
    }

    /* =========================================================
       PAGINATION
    ========================================================== */

    .kp-pagination {
        padding: 13px 16px;
        border-top: 1px solid var(--kp-border);
        background: #fbfcfd;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1350px) {
        .kp-summary-grid,
        .kp-financial-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .kp-filter-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .kp-filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 900px) {
        .kp-history-page {
            padding: 14px 13px 30px;
        }

        .kp-page-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 17px;
        }

        .kp-header-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .kp-summary-grid,
        .kp-financial-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .kp-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .kp-summary-grid,
        .kp-financial-grid,
        .kp-filter-grid {
            grid-template-columns: 1fr;
        }

        .kp-page-title {
            font-size: 23px;
        }

        .kp-header-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .kp-header-actions .kp-btn {
            width: 100%;
        }

        .kp-filter-actions {
            grid-column: auto;
        }

        .kp-filter-actions .kp-btn {
            flex: 1;
        }

        .kp-results-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .kp-empty-actions {
            flex-direction: column;
        }

        .kp-empty-actions .kp-btn {
            width: 100%;
        }
    }
</style>

<div class="kp-history-page">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}
    <section class="kp-page-header">
        <div class="kp-header-content">
            <div class="kp-breadcrumb">
                <a href="{{ route('dashboard') }}">
                    Dashboard
                </a>

                <i class="fa-solid fa-chevron-right"></i>

                <span>Payroll</span>

                <i class="fa-solid fa-chevron-right"></i>

                <span>Payroll History</span>
            </div>

            <div class="kp-eyebrow">
                Payroll Records &amp; Audit Trail
            </div>

            <h1 class="kp-page-title">
                Payroll History
            </h1>

            <p class="kp-page-description">
                Review completed payroll runs, historical financial results and employee
                payroll snapshots. Historical records are protected and remain read-only.
            </p>
        </div>

        <div class="kp-header-actions">
            <a
                href="{{ route('payroll-history.employee-history') }}"
                class="kp-btn kp-btn-light"
            >
                <i class="fa-solid fa-user-clock"></i>
                Employee History
            </a>

            <a
                href="{{ route('payroll-runs.index') }}"
                class="kp-btn kp-btn-light"
            >
                <i class="fa-solid fa-calculator"></i>
                Payroll Runs
            </a>
        </div>
    </section>

    {{-- =========================================================
         READ-ONLY NOTICE
    ========================================================== --}}
    <div class="kp-info-strip">
        <div class="kp-info-strip-icon">
            <i class="fa-solid fa-shield-halved"></i>
        </div>

        <div>
            <strong>Historical payroll is protected.</strong>
            The information displayed here comes from payroll run snapshots.
            Viewing a historical record does not change the current employee,
            payroll adjustments or payroll period data. Posted payroll remains locked.
        </div>
    </div>

    {{-- =========================================================
         RUN SUMMARY
    ========================================================== --}}
    <section class="kp-summary-grid">

        <div class="kp-summary-card">
            <div class="kp-summary-top">
                <div class="kp-summary-label">
                    Historical Runs
                </div>

                <div class="kp-summary-icon">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>

            <div class="kp-summary-value">
                {{ number_format((int) ($summary['total_runs'] ?? 0)) }}
            </div>

            <div class="kp-summary-note">
                Payroll records in history
            </div>
        </div>

        <div class="kp-summary-card info">
            <div class="kp-summary-top">
                <div class="kp-summary-label">
                    Processed
                </div>

                <div class="kp-summary-icon">
                    <i class="fa-solid fa-calculator"></i>
                </div>
            </div>

            <div class="kp-summary-value">
                {{ number_format((int) ($summary['processed'] ?? 0)) }}
            </div>

            <div class="kp-summary-note">
                Calculations completed
            </div>
        </div>

        <div class="kp-summary-card reviewed">
            <div class="kp-summary-top">
                <div class="kp-summary-label">
                    Reviewed
                </div>

                <div class="kp-summary-icon">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
            </div>

            <div class="kp-summary-value">
                {{ number_format((int) ($summary['reviewed'] ?? 0)) }}
            </div>

            <div class="kp-summary-note">
                Payroll reviewed
            </div>
        </div>

        <div class="kp-summary-card success">
            <div class="kp-summary-top">
                <div class="kp-summary-label">
                    Approved
                </div>

                <div class="kp-summary-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>

            <div class="kp-summary-value">
                {{ number_format((int) ($summary['approved'] ?? 0)) }}
            </div>

            <div class="kp-summary-note">
                Payroll approved
            </div>
        </div>

        <div class="kp-summary-card posted">
            <div class="kp-summary-top">
                <div class="kp-summary-label">
                    Posted
                </div>

                <div class="kp-summary-icon">
                    <i class="fa-solid fa-lock"></i>
                </div>
            </div>

            <div class="kp-summary-value">
                {{ number_format((int) ($summary['posted'] ?? 0)) }}
            </div>

            <div class="kp-summary-note">
                Finalized payroll runs
            </div>
        </div>

    </section>

    {{-- =========================================================
         FINANCIAL SUMMARY
    ========================================================== --}}
    <section class="kp-financial-grid">

        <div class="kp-financial-card gross">
            <div class="kp-financial-label">
                Total Gross Pay
            </div>

            <div class="kp-financial-value">
                KSh {{ number_format((float) ($summary['gross_pay'] ?? 0), 2) }}
            </div>
        </div>

        <div class="kp-financial-card deductions">
            <div class="kp-financial-label">
                Total Deductions
            </div>

            <div class="kp-financial-value">
                KSh {{ number_format((float) ($summary['total_deductions'] ?? 0), 2) }}
            </div>
        </div>

        <div class="kp-financial-card net">
            <div class="kp-financial-label">
                Total Net Pay
            </div>

            <div class="kp-financial-value">
                KSh {{ number_format((float) ($summary['net_pay'] ?? 0), 2) }}
            </div>
        </div>

        <div class="kp-financial-card employer">
            <div class="kp-financial-label">
                Employer Contributions
            </div>

            <div class="kp-financial-value">
                KSh {{ number_format((float) ($summary['employer_contributions'] ?? 0), 2) }}
            </div>
        </div>

        <div class="kp-financial-card cost">
            <div class="kp-financial-label">
                Total Payroll Cost
            </div>

            <div class="kp-financial-value">
                KSh {{ number_format((float) ($summary['total_payroll_cost'] ?? 0), 2) }}
            </div>
        </div>

    </section>

    {{-- =========================================================
         FILTERS
    ========================================================== --}}
    <section class="kp-filters-card">

        <div class="kp-section-heading">
            <div class="kp-section-heading-left">
                <div class="kp-section-icon">
                    <i class="fa-solid fa-filter"></i>
                </div>

                <div>
                    <h2 class="kp-section-title">
                        Find Historical Payroll
                    </h2>

                    <p class="kp-section-subtitle">
                        Search and filter completed payroll runs by period, status or date.
                    </p>
                </div>
            </div>
        </div>

        <form
            method="GET"
            action="{{ route('payroll-history.index') }}"
        >
            <div class="kp-filter-grid">

                <div class="kp-field">
                    <label for="search">
                        Search
                    </label>

                    <input
                        type="search"
                        id="search"
                        name="search"
                        value="{{ $filters['search'] ?? '' }}"
                        class="kp-input"
                        placeholder="Run number, period name or code..."
                        autocomplete="off"
                    >
                </div>

                <div class="kp-field">
                    <label for="payroll_period_id">
                        Payroll Period
                    </label>

                    <select
                        id="payroll_period_id"
                        name="payroll_period_id"
                        class="kp-select"
                    >
                        <option value="">
                            All payroll periods
                        </option>

                        @foreach ($payrollPeriods as $period)
                            <option
                                value="{{ $period->id }}"
                                @selected(
                                    (string) ($filters['payroll_period_id'] ?? '') ===
                                    (string) $period->id
                                )
                            >
                                {{ $period->name }}

                                @if ($period->code)
                                    — {{ $period->code }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="kp-field">
                    <label for="status">
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="kp-select"
                    >
                        <option value="">
                            All historical statuses
                        </option>

                        @foreach ($statuses as $historyStatus)
                            <option
                                value="{{ $historyStatus }}"
                                @selected(
                                    ($filters['status'] ?? '') === $historyStatus
                                )
                            >
                                {{ ucwords(str_replace('_', ' ', $historyStatus)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="kp-field">
                    <label for="from_date">
                        From Date
                    </label>

                    <input
                        type="date"
                        id="from_date"
                        name="from_date"
                        value="{{ $filters['from_date'] ?? '' }}"
                        class="kp-input"
                    >
                </div>

                <div class="kp-field">
                    <label for="to_date">
                        To Date
                    </label>

                    <input
                        type="date"
                        id="to_date"
                        name="to_date"
                        value="{{ $filters['to_date'] ?? '' }}"
                        class="kp-input"
                    >
                </div>

                <div class="kp-filter-actions">
                    <button
                        type="submit"
                        class="kp-btn kp-btn-primary"
                    >
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Search
                    </button>

                    <a
                        href="{{ route('payroll-history.index') }}"
                        class="kp-btn kp-btn-outline"
                        title="Clear filters"
                    >
                        <i class="fa-solid fa-rotate-left"></i>
                        Clear
                    </a>
                </div>

            </div>
        </form>

    </section>

    {{-- =========================================================
         RESULTS
    ========================================================== --}}
    <section class="kp-results-card">

        <div class="kp-results-header">
            <div>
                <h2 class="kp-results-title">
                    Historical Payroll Runs
                </h2>

                <div class="kp-results-count">
                    Showing
                    <strong>{{ $payrollRuns->firstItem() ?? 0 }}</strong>
                    –
                    <strong>{{ $payrollRuns->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $payrollRuns->total() }}</strong>
                    historical payroll runs
                </div>
            </div>

            <div class="kp-readonly-badge">
                <i class="fa-solid fa-lock"></i>
                Read Only
            </div>
        </div>

        @if ($payrollRuns->count() > 0)

            <div class="kp-table-wrap">
                <table class="kp-table">
                    <thead>
                        <tr>
                            <th>Payroll Run</th>
                            <th>Payroll Period</th>
                            <th>Employees</th>
                            <th>Gross Pay</th>
                            <th>Deductions</th>
                            <th>Net Pay</th>
                            <th>Employer Contributions</th>
                            <th>Total Payroll Cost</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th style="text-align: right;">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($payrollRuns as $payrollRun)

                            @php
                                $status = strtolower((string) $payrollRun->status);

                                $statusClass = match ($status) {
                                    'processed' => 'kp-status-processed',
                                    'reviewed' => 'kp-status-reviewed',
                                    'approved' => 'kp-status-approved',
                                    'posted' => 'kp-status-posted',
                                    'cancelled' => 'kp-status-cancelled',
                                    default => 'kp-status-processed',
                                };

                                $statusIcon = match ($status) {
                                    'processed' => 'fa-calculator',
                                    'reviewed' => 'fa-magnifying-glass',
                                    'approved' => 'fa-circle-check',
                                    'posted' => 'fa-lock',
                                    'cancelled' => 'fa-ban',
                                    default => 'fa-clock',
                                };
                            @endphp

                            <tr>

                                {{-- Run --}}
                                <td>
                                    <a
                                        href="{{ route('payroll-history.show', $payrollRun) }}"
                                        class="kp-run-link"
                                    >
                                        <i class="fa-solid fa-file-invoice-dollar"></i>
                                        {{ $payrollRun->run_number }}
                                    </a>
                                </td>

                                {{-- Period --}}
                                <td>
                                    @if ($payrollRun->payrollPeriod)
                                        <div class="kp-period-name">
                                            {{ $payrollRun->payrollPeriod->name }}
                                        </div>

                                        @if ($payrollRun->payrollPeriod->code)
                                            <div class="kp-period-code">
                                                {{ $payrollRun->payrollPeriod->code }}
                                            </div>
                                        @endif
                                    @else
                                        <span class="kp-period-code">
                                            Period unavailable
                                        </span>
                                    @endif
                                </td>

                                {{-- Employees --}}
                                <td>
                                    <span class="kp-number">
                                        {{ number_format((int) ($payrollRun->employee_count ?? 0)) }}
                                    </span>
                                </td>

                                {{-- Gross --}}
                                <td>
                                    <span class="kp-money kp-gross">
                                        KSh
                                        {{ number_format((float) ($payrollRun->gross_pay ?? 0), 2) }}
                                    </span>
                                </td>

                                {{-- Deductions --}}
                                <td>
                                    <span class="kp-money kp-deductions">
                                        KSh
                                        {{ number_format((float) ($payrollRun->total_deductions ?? 0), 2) }}
                                    </span>
                                </td>

                                {{-- Net --}}
                                <td>
                                    <span class="kp-money kp-net">
                                        KSh
                                        {{ number_format((float) ($payrollRun->net_pay ?? 0), 2) }}
                                    </span>
                                </td>

                                {{-- Employer Contributions --}}
                                <td>
                                    <span class="kp-money kp-employer">
                                        KSh
                                        {{ number_format((float) ($payrollRun->employer_contributions ?? 0), 2) }}
                                    </span>
                                </td>

                                {{-- Total Payroll Cost --}}
                                <td>
                                    <span class="kp-money kp-cost">
                                        KSh
                                        {{ number_format((float) ($payrollRun->total_payroll_cost ?? 0), 2) }}
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td>
                                    <span class="kp-status {{ $statusClass }}">
                                        <i class="fa-solid {{ $statusIcon }}"></i>

                                        {{ ucwords(str_replace('_', ' ', $status)) }}
                                    </span>
                                </td>

                                {{-- Created --}}
                                <td>
                                    @if ($payrollRun->created_at)
                                        <div class="kp-date">
                                            {{ $payrollRun->created_at->format('d M Y') }}
                                        </div>

                                        <div class="kp-date-time">
                                            {{ $payrollRun->created_at->format('H:i') }}
                                        </div>
                                    @else
                                        <span class="kp-period-code">
                                            —
                                        </span>
                                    @endif
                                </td>

                                {{-- Action --}}
                                <td style="text-align: right;">
                                    <a
                                        href="{{ route('payroll-history.show', $payrollRun) }}"
                                        class="kp-view-btn"
                                        title="View historical payroll run"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                        View
                                    </a>
                                </td>

                            </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="kp-pagination">
                {{ $payrollRuns->links() }}
            </div>

        @else

            <div class="kp-empty">

                <div class="kp-empty-icon">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>

                <h3>
                    No Payroll History Found
                </h3>

                <p>
                    There are no historical payroll runs matching your current
                    search and filter criteria. Try clearing the filters or complete
                    a payroll run before returning to this page.
                </p>

                <div class="kp-empty-actions">
                    <a
                        href="{{ route('payroll-history.index') }}"
                        class="kp-btn kp-btn-outline"
                    >
                        <i class="fa-solid fa-rotate-left"></i>
                        Clear Filters
                    </a>

                    <a
                        href="{{ route('payroll-runs.index') }}"
                        class="kp-btn kp-btn-primary"
                    >
                        <i class="fa-solid fa-calculator"></i>
                        View Payroll Runs
                    </a>
                </div>

            </div>

        @endif

    </section>

</div>

</x-app-layout>
