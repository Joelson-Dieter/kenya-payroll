{{-- resources/views/companies/show.blade.php --}}

<x-app-layout title="Company Details">

    <div class="kp-company-show">

        {{-- ================================================================
            PAGE HEADER
        ================================================================= --}}
        <div class="page-header">

            <div class="page-header-left">

                <div class="breadcrumb">
                    <a href="{{ route('companies.index') }}">Administration</a>
                    <span>/</span>
                    <a href="{{ route('companies.index') }}">Companies</a>
                    <span>/</span>
                    <strong>Company Details</strong>
                </div>

                <div class="title-row">

                    <div class="title-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <path d="M3 21h18"/>
                            <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                            <path d="M9 7h1"/>
                            <path d="M14 7h1"/>
                            <path d="M9 11h1"/>
                            <path d="M14 11h1"/>
                            <path d="M9 15h1"/>
                            <path d="M14 15h1"/>
                        </svg>
                    </div>

                    <div>
                        <h1>{{ $company->display_name }}</h1>
                        <p>View and manage employer information, payroll configuration and statutory details.</p>
                    </div>

                </div>

            </div>

            <div class="page-actions">
                <a href="{{ route('companies.index') }}" class="btn btn-light">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5"/>
                        <path d="M12 19l-7-7 7-7"/>
                    </svg>
                    Back
                </a>

                <a href="{{ route('companies.edit', $company) }}" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="M12 20h9"/>
                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                    </svg>
                    Edit Company
                </a>
            </div>

        </div>


        {{-- ================================================================
            STATUS / SUMMARY
        ================================================================= --}}
        <div class="summary-grid">

            <div class="summary-card">
                <div class="summary-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M3 21h18"/>
                        <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                        <path d="M9 7h1"/>
                        <path d="M14 7h1"/>
                        <path d="M9 11h1"/>
                        <path d="M14 11h1"/>
                    </svg>
                </div>

                <div>
                    <span class="summary-label">Company</span>
                    <strong>{{ $company->display_name }}</strong>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M12 2v20"/>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </div>

                <div>
                    <span class="summary-label">Payroll</span>
                    <strong>{{ ucfirst($company->payroll_frequency) }}</strong>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M8 12l2.5 2.5L16 9"/>
                    </svg>
                </div>

                <div>
                    <span class="summary-label">Status</span>

                    @if($company->is_active)
                        <strong class="status-text active">Active</strong>
                    @else
                        <strong class="status-text inactive">Inactive</strong>
                    @endif
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="M3 10h18"/>
                    </svg>
                </div>

                <div>
                    <span class="summary-label">Currency</span>
                    <strong>{{ $company->currency_label }}</strong>
                </div>
            </div>

        </div>


        {{-- ================================================================
            COMPANY IDENTITY
        ================================================================= --}}
        <div class="section-card">

            <div class="section-heading">
                <div class="section-heading-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M3 21h18"/>
                        <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                        <path d="M9 7h1"/>
                        <path d="M14 7h1"/>
                        <path d="M9 11h1"/>
                        <path d="M14 11h1"/>
                    </svg>
                </div>

                <div>
                    <h2>Company Identity</h2>
                    <p>Basic employer and business information.</p>
                </div>
            </div>

            <div class="details-grid">

                <div class="detail-item">
                    <span>Legal Name</span>
                    <strong>{{ $company->name ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Trading Name</span>
                    <strong>{{ $company->trading_name ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Registration Number</span>
                    <strong>{{ $company->registration_number ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Business Type</span>
                    <strong>{{ $company->business_type ?: '—' }}</strong>
                </div>

            </div>

        </div>


        {{-- ================================================================
            KENYAN STATUTORY REGISTRATION
        ================================================================= --}}
        <div class="section-card">

            <div class="section-heading">

                <div class="section-heading-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4Z"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                </div>

                <div>
                    <h2>Kenyan Statutory Registration</h2>
                    <p>Employer identifiers used for statutory payroll processing.</p>
                </div>

            </div>

            <div class="details-grid">

                <div class="detail-item">
                    <span>KRA PIN</span>
                    <strong>{{ $company->kra_pin ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>NSSF Employer Number</span>
                    <strong>{{ $company->nssf_employer_number ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>SHA Employer Number</span>
                    <strong>{{ $company->sha_employer_number ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>NITA Employer Number</span>
                    <strong>{{ $company->nita_employer_number ?: '—' }}</strong>
                </div>

            </div>

        </div>


        {{-- ================================================================
            CONTACT & ADDRESS
        ================================================================= --}}
        <div class="section-card">

            <div class="section-heading">

                <div class="section-heading-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M21 10c0 7-9 12-9 12S3 17 3 10a9 9 0 1 1 18 0Z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                </div>

                <div>
                    <h2>Contact & Address</h2>
                    <p>Employer contact and physical location information.</p>
                </div>

            </div>

            <div class="details-grid">

                <div class="detail-item">
                    <span>Email Address</span>
                    @if($company->email)
                        <a href="mailto:{{ $company->email }}">
                            {{ $company->email }}
                        </a>
                    @else
                        <strong>—</strong>
                    @endif
                </div>

                <div class="detail-item">
                    <span>Phone</span>
                    @if($company->phone)
                        <a href="tel:{{ $company->phone }}">
                            {{ $company->phone }}
                        </a>
                    @else
                        <strong>—</strong>
                    @endif
                </div>

                <div class="detail-item">
                    <span>Alternative Phone</span>
                    <strong>{{ $company->alternative_phone ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Website</span>

                    @if($company->website)
                        <a href="{{ $company->website }}"
                           target="_blank"
                           rel="noopener noreferrer">
                            {{ $company->website }}
                        </a>
                    @else
                        <strong>—</strong>
                    @endif
                </div>

                <div class="detail-item full">
                    <span>Physical Address</span>
                    <strong class="multiline">
                        {{ $company->physical_address ?: '—' }}
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Postal Address</span>
                    <strong>{{ $company->postal_address ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>City / Town</span>
                    <strong>{{ $company->city ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>County</span>
                    <strong>{{ $company->county ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Country</span>
                    <strong>{{ $company->country ?: 'Kenya' }}</strong>
                </div>

            </div>

        </div>


        {{-- ================================================================
            PAYROLL CONFIGURATION
        ================================================================= --}}
        <div class="section-card">

            <div class="section-heading">

                <div class="section-heading-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M12 2v20"/>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </div>

                <div>
                    <h2>Payroll Configuration</h2>
                    <p>Settings used when generating payroll periods and calculations.</p>
                </div>

            </div>

            <div class="details-grid">

                <div class="detail-item">
                    <span>Payroll Frequency</span>
                    <strong>{{ ucfirst($company->payroll_frequency) }}</strong>
                </div>

                <div class="detail-item">
                    <span>Currency</span>
                    <strong>
                        {{ $company->currency_label }}
                        <small>({{ $company->currency }})</small>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Payroll Start Day</span>
                    <strong>
                        {{ $company->payroll_start_day }}
                        {{ $company->payroll_start_day == 1 ? 'day' : 'day' }}
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Financial Year Start</span>
                    <strong>{{ $company->financial_year_start ?: '01-01' }}</strong>
                </div>

            </div>

        </div>


        {{-- ================================================================
            PAYSLIP CONFIGURATION
        ================================================================= --}}
        <div class="section-card">

            <div class="section-heading">

                <div class="section-heading-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M6 2h9l5 5v15H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Z"/>
                        <path d="M14 2v6h6"/>
                        <path d="M8 13h8"/>
                        <path d="M8 17h6"/>
                    </svg>
                </div>

                <div>
                    <h2>Payslip Configuration</h2>
                    <p>Settings used for employee payslips and payroll documents.</p>
                </div>

            </div>

            <div class="details-grid">

                <div class="detail-item">
                    <span>Payslip Prefix</span>
                    <strong>{{ $company->payslip_prefix }}</strong>
                </div>

                <div class="detail-item full">
                    <span>Payslip Footer</span>
                    <strong class="multiline">
                        {{ $company->payslip_footer ?: '—' }}
                    </strong>
                </div>

            </div>

        </div>


        {{-- ================================================================
            BANKING INFORMATION
        ================================================================= --}}
        <div class="section-card">

            <div class="section-heading">

                <div class="section-heading-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M3 10h18"/>
                        <path d="M5 10v8"/>
                        <path d="M9 10v8"/>
                        <path d="M15 10v8"/>
                        <path d="M19 10v8"/>
                        <path d="M2 21h20"/>
                        <path d="M12 3l10 5H2l10-5Z"/>
                    </svg>
                </div>

                <div>
                    <h2>Banking Information</h2>
                    <p>Employer banking details used for payroll and payment configuration.</p>
                </div>

            </div>

            <div class="details-grid">

                <div class="detail-item">
                    <span>Bank Name</span>
                    <strong>{{ $company->bank_name ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Bank Branch</span>
                    <strong>{{ $company->bank_branch ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Account Name</span>
                    <strong>{{ $company->bank_account_name ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Account Number</span>
                    <strong>{{ $company->bank_account_number ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Bank Code</span>
                    <strong>{{ $company->bank_code ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Branch Code</span>
                    <strong>{{ $company->branch_code ?: '—' }}</strong>
                </div>

            </div>

        </div>


        {{-- ================================================================
            M-PESA
        ================================================================= --}}
        <div class="section-card">

            <div class="section-heading">

                <div class="section-heading-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <rect x="5" y="2" width="14" height="20" rx="2"/>
                        <path d="M9 18h6"/>
                        <path d="M8 6h8"/>
                    </svg>
                </div>

                <div>
                    <h2>M-Pesa Payment Details</h2>
                    <p>Employer M-Pesa information for payroll-related payment configuration.</p>
                </div>

            </div>

            <div class="details-grid">

                <div class="detail-item">
                    <span>M-Pesa Paybill</span>
                    <strong>{{ $company->mpesa_paybill ?: '—' }}</strong>
                </div>

                <div class="detail-item">
                    <span>M-Pesa Till</span>
                    <strong>{{ $company->mpesa_till ?: '—' }}</strong>
                </div>

            </div>

        </div>


        {{-- ================================================================
            BRANDING & STATUS
        ================================================================= --}}
        <div class="section-card">

            <div class="section-heading">

                <div class="section-heading-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7l7-4Z"/>
                    </svg>
                </div>

                <div>
                    <h2>Branding & Status</h2>
                    <p>Company branding and system availability settings.</p>
                </div>

            </div>

            <div class="details-grid">

                <div class="detail-item">
                    <span>Primary Colour</span>

                    <div class="colour-value">
                        <span
                            class="colour-swatch"
                            style="background: {{ $company->theme_color }};"
                        ></span>

                        <strong>{{ $company->theme_color }}</strong>
                    </div>
                </div>

                <div class="detail-item">
                    <span>Logo</span>

                    @if($company->logo_path)
                        <span class="logo-status">
                            Logo configured
                        </span>
                    @else
                        <strong>Not configured</strong>
                    @endif
                </div>

                <div class="detail-item">
                    <span>Company Status</span>

                    @if($company->is_active)
                        <span class="status-badge active">
                            <span></span>
                            Active
                        </span>
                    @else
                        <span class="status-badge inactive">
                            <span></span>
                            Inactive
                        </span>
                    @endif
                </div>

                <div class="detail-item">
                    <span>Created</span>
                    <strong>
                        {{ $company->created_at?->format('d M Y, H:i') ?: '—' }}
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Last Updated</span>
                    <strong>
                        {{ $company->updated_at?->format('d M Y, H:i') ?: '—' }}
                    </strong>
                </div>

            </div>

        </div>


        {{-- ================================================================
            BOTTOM ACTIONS
        ================================================================= --}}
        <div class="bottom-actions">

            <a href="{{ route('companies.index') }}" class="btn btn-light">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5"/>
                    <path d="M12 19l-7-7 7-7"/>
                </svg>
                Back to Companies
            </a>

            <a href="{{ route('companies.edit', $company) }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <path d="M12 20h9"/>
                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                </svg>
                Edit Company
            </a>

        </div>

    </div>


    {{-- ================================================================
        PAGE STYLES
    ================================================================= --}}
    <style>

        .kp-company-show {
            width: 100%;
            max-width: none;
            padding: 18px 20px 40px;
            font-size: 16px;
            color: #24343b;
        }

        /* ------------------------------------------------------------
           HEADER
        ------------------------------------------------------------ */

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 18px;
        }

        .page-header-left {
            min-width: 0;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 10px;
            color: #7a8b92;
            font-size: 14px;
        }

        .breadcrumb a {
            color: #0d4154;
            text-decoration: none;
            font-weight: 600;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb strong {
            color: #55666d;
            font-weight: 600;
        }

        .title-row {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .title-icon {
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0d4154;
            background: #e9f2f5;
            border: 1px solid #cddfe5;
            border-radius: 12px;
        }

        .title-icon svg {
            width: 23px;
            height: 23px;
        }

        .title-row h1 {
            margin: 0;
            color: #163944;
            font-size: 25px;
            line-height: 1.2;
            font-weight: 750;
            letter-spacing: -0.3px;
        }

        .title-row p {
            margin: 4px 0 0;
            color: #72838a;
            font-size: 15px;
        }

        .page-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            flex-shrink: 0;
        }

        /* ------------------------------------------------------------
           BUTTONS
        ------------------------------------------------------------ */

        .btn {
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 15px;
            border-radius: 8px;
            border: 1px solid transparent;
            text-decoration: none;
            font-size: 15px;
            font-weight: 650;
            cursor: pointer;
            transition:
                transform .15s ease,
                box-shadow .15s ease,
                background .15s ease;
        }

        .btn svg {
            width: 17px;
            height: 17px;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            color: #fff;
            background: #0d4154;
            border-color: #0d4154;
            box-shadow: 0 3px 8px rgba(13, 65, 84, .16);
        }

        .btn-primary:hover {
            background: #0a3545;
            box-shadow: 0 5px 12px rgba(13, 65, 84, .20);
        }

        .btn-light {
            color: #334950;
            background: #fff;
            border-color: #d7e1e4;
        }

        .btn-light:hover {
            background: #f6f9fa;
            border-color: #bfcfd4;
        }

        /* ------------------------------------------------------------
           SUMMARY
        ------------------------------------------------------------ */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .summary-card {
            position: relative;
            min-height: 84px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            background: #fff;
            border: 1px solid #dbe5e8;
            border-radius: 10px;
            box-shadow:
                0 2px 4px rgba(22, 57, 68, .04),
                0 7px 18px rgba(22, 57, 68, .045);
            overflow: hidden;
        }

        .summary-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #0d4154;
        }

        .summary-icon {
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0d4154;
            background: #edf5f7;
            border-radius: 9px;
        }

        .summary-icon svg {
            width: 20px;
            height: 20px;
        }

        .summary-label {
            display: block;
            margin-bottom: 3px;
            color: #7a8b92;
            font-size: 13px;
            font-weight: 600;
        }

        .summary-card strong {
            display: block;
            color: #1b3b45;
            font-size: 15px;
            line-height: 1.3;
            font-weight: 750;
            word-break: break-word;
        }

        .summary-card .status-text.active {
            color: #16805b;
        }

        .summary-card .status-text.inactive {
            color: #a84848;
        }

        /* ------------------------------------------------------------
           SECTION CARDS
        ------------------------------------------------------------ */

        .section-card {
            position: relative;
            margin-bottom: 15px;
            padding: 0;
            background: #fff;
            border: 1px solid #dbe5e8;
            border-radius: 11px;
            box-shadow:
                0 2px 4px rgba(22, 57, 68, .035),
                0 8px 22px rgba(22, 57, 68, .045);
            overflow: hidden;
        }

        .section-card::after {
            content: "";
            position: absolute;
            left: 8px;
            right: 8px;
            bottom: -4px;
            height: 4px;
            border-radius: 0 0 8px 8px;
            background: #e8f0f2;
            z-index: -1;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 18px;
            border-bottom: 1px solid #e4ecee;
            background: linear-gradient(
                90deg,
                #f8fbfc 0%,
                #ffffff 100%
            );
        }

        .section-heading-icon {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0d4154;
            background: #e9f3f5;
            border: 1px solid #d1e2e6;
            border-radius: 9px;
        }

        .section-heading-icon svg {
            width: 19px;
            height: 19px;
        }

        .section-heading h2 {
            margin: 0;
            color: #183d49;
            font-size: 17px;
            line-height: 1.25;
            font-weight: 750;
        }

        .section-heading p {
            margin: 3px 0 0;
            color: #7b8b91;
            font-size: 14px;
        }

        /* ------------------------------------------------------------
           DETAILS
        ------------------------------------------------------------ */

        .details-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0;
        }

        .detail-item {
            min-width: 0;
            padding: 14px 18px;
            border-right: 1px solid #edf1f2;
            border-bottom: 1px solid #edf1f2;
        }

        .detail-item:nth-child(4n) {
            border-right: 0;
        }

        .detail-item:nth-last-child(-n + 4) {
            border-bottom: 0;
        }

        .detail-item.full {
            grid-column: 1 / -1;
            border-right: 0;
        }

        .detail-item span:first-child {
            display: block;
            margin-bottom: 5px;
            color: #829198;
            font-size: 13px;
            font-weight: 600;
        }

        .detail-item strong {
            display: block;
            color: #243f48;
            font-size: 15px;
            line-height: 1.45;
            font-weight: 650;
            overflow-wrap: anywhere;
        }

        .detail-item strong small {
            color: #7b8a90;
            font-size: 13px;
            font-weight: 500;
        }

        .detail-item a {
            display: inline-block;
            color: #0d607b;
            font-size: 15px;
            line-height: 1.45;
            font-weight: 650;
            text-decoration: none;
            overflow-wrap: anywhere;
        }

        .detail-item a:hover {
            color: #092f3d;
            text-decoration: underline;
        }

        .detail-item .multiline {
            white-space: pre-line;
        }

        /* ------------------------------------------------------------
           STATUS / BRANDING
        ------------------------------------------------------------ */

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            width: fit-content;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
        }

        .status-badge > span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .status-badge.active {
            color: #167252;
            background: #e8f7f0;
        }

        .status-badge.active > span {
            background: #1d9b6c;
        }

        .status-badge.inactive {
            color: #9a4141;
            background: #faecec;
        }

        .status-badge.inactive > span {
            background: #c45555;
        }

        .colour-value {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .colour-value strong {
            display: inline;
        }

        .colour-swatch {
            width: 25px;
            height: 25px;
            display: inline-block;
            border-radius: 6px;
            border: 1px solid rgba(0, 0, 0, .12);
            box-shadow: inset 0 0 0 1px rgba(255,255,255,.25);
        }

        .logo-status {
            display: inline-flex !important;
            width: fit-content;
            margin: 0 !important;
            padding: 5px 9px;
            color: #176e56 !important;
            background: #e9f7f1;
            border-radius: 999px;
            font-size: 13px !important;
            font-weight: 700 !important;
        }

        /* ------------------------------------------------------------
           BOTTOM ACTIONS
        ------------------------------------------------------------ */

        .bottom-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            padding-top: 3px;
        }

        /* ------------------------------------------------------------
           RESPONSIVE
        ------------------------------------------------------------ */

        @media (max-width: 1200px) {

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .details-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .detail-item:nth-child(4n) {
                border-right: 1px solid #edf1f2;
            }

            .detail-item:nth-child(2n) {
                border-right: 0;
            }

            .detail-item:nth-last-child(-n + 4) {
                border-bottom: 1px solid #edf1f2;
            }

            .detail-item:nth-last-child(-n + 2) {
                border-bottom: 0;
            }
        }

        @media (max-width: 800px) {

            .kp-company-show {
                padding: 14px 12px 30px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-actions {
                width: 100%;
                justify-content: flex-end;
            }

            .title-row h1 {
                font-size: 22px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .detail-item,
            .detail-item:nth-child(2n),
            .detail-item:nth-child(4n) {
                border-right: 0;
                border-bottom: 1px solid #edf1f2;
            }

            .detail-item:last-child {
                border-bottom: 0;
            }

            .detail-item.full {
                grid-column: auto;
            }

            .section-heading {
                padding: 14px;
            }

            .detail-item {
                padding: 13px 14px;
            }
        }

        @media (max-width: 520px) {

            .page-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .page-actions .btn,
            .bottom-actions .btn {
                width: 100%;
            }

            .bottom-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .title-icon {
                width: 40px;
                height: 40px;
                flex-basis: 40px;
            }

            .title-row {
                align-items: flex-start;
            }
        }

    </style>

</x-app-layout>