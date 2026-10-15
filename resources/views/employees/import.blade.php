<x-app-layout title="Bulk Employee Import">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1b718e;
            --kp-border: #d8e4e8;
            --kp-text: #233943;
            --kp-muted: #667b84;
            --kp-success: #16794b;
            --kp-danger: #b42318;
            --kp-surface: #ffffff;
            --kp-page: #f4f7f9;
        }

        .employee-import-page {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 20px 24px 32px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .employee-import-page * {
            box-sizing: border-box;
        }

        .import-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            padding: 24px 26px;
            color: #fff;
            background: linear-gradient(
                120deg,
                var(--kp-primary-dark),
                var(--kp-primary),
                var(--kp-accent)
            );
            border-radius: 14px;
            box-shadow: 0 8px 22px rgba(13, 65, 84, .14);
        }

        .import-header h1 {
            margin: 0;
            font-size: 25px;
            font-weight: 750;
            line-height: 1.3;
        }

        .import-header p {
            margin: 7px 0 0;
            color: #e2f0f4;
            font-size: 16px;
            line-height: 1.6;
        }

        .import-header-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 13px;
            background: rgba(255,255,255,.12);
        }

        .import-header-icon svg {
            width: 28px;
            height: 28px;
        }

        .import-header-content {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .import-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(320px, .85fr);
            gap: 20px;
            margin-top: 22px;
        }

        .import-card {
            min-width: 0;
            padding: 24px;
            background: var(--kp-surface);
            border: 1px solid var(--kp-border);
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(20, 52, 64, .045);
        }

        .import-card h2 {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 19px;
            font-weight: 750;
        }

        .import-card-description {
            margin: 8px 0 20px;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.65;
        }

        .import-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 44px;
            padding: 11px 17px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background .18s ease, transform .18s ease;
        }

        .import-action:hover {
            transform: translateY(-1px);
        }

        .import-action svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        .import-action-primary {
            color: #fff;
            background: var(--kp-primary);
        }

        .import-action-primary:hover {
            background: var(--kp-primary-dark);
        }

        .import-action-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .import-action-secondary:hover {
            background: var(--kp-primary-soft);
        }

        .import-download-panel {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-top: 18px;
            padding: 17px;
            background: #f7fafb;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
        }

        .import-file-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 10px;
        }

        .import-file-icon svg {
            width: 23px;
            height: 23px;
        }

        .import-download-panel strong {
            display: block;
            margin-bottom: 5px;
            font-size: 16px;
        }

        .import-download-panel p {
            margin: 0;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.55;
        }

        .import-field {
            margin-top: 18px;
        }

        .import-field label {
            display: block;
            margin-bottom: 8px;
            color: var(--kp-text);
            font-size: 16px;
            font-weight: 700;
        }

        .import-file-input {
            display: block;
            width: 100%;
            min-height: 48px;
            padding: 10px;
            color: var(--kp-text);
            background: #fff;
            border: 1px solid #c8d8de;
            border-radius: 9px;
            font-size: 15px;
        }

        .import-file-input:focus {
            outline: 2px solid rgba(27, 113, 142, .2);
            border-color: var(--kp-accent);
        }

        .import-help {
            margin-top: 8px;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.55;
        }

        .import-notice {
            margin-top: 18px;
            padding: 14px 16px;
            border: 1px solid #d7e7ed;
            border-radius: 9px;
            background: #f0f7fa;
            color: #254e5c;
            font-size: 15px;
            line-height: 1.6;
        }

        .import-notice strong {
            display: block;
            margin-bottom: 4px;
        }

        .import-alert {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 9px;
            font-size: 15px;
            line-height: 1.6;
        }

        .import-alert-success {
            color: #155c3b;
            background: #edf9f1;
            border: 1px solid #b8e2c8;
        }

        .import-alert-error {
            color: #8f2119;
            background: #fff2f0;
            border: 1px solid #f0c4bf;
        }

        .import-alert ul {
            margin: 8px 0 0;
            padding-left: 22px;
        }

        .import-steps {
            display: grid;
            gap: 17px;
            margin-top: 22px;
        }

        .import-step {
            display: flex;
            align-items: flex-start;
            gap: 13px;
        }

        .import-step-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 9px;
            font-weight: 800;
        }

        .import-step strong {
            display: block;
            margin-bottom: 4px;
            font-size: 16px;
        }

        .import-step p {
            margin: 0;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.55;
        }

        .import-requirements {
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid var(--kp-border);
        }

        .import-requirements h3 {
            margin: 0 0 12px;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 750;
        }

        .import-requirements ul {
            display: grid;
            gap: 9px;
            margin: 0;
            padding-left: 22px;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.55;
        }

        .import-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        @media (max-width: 900px) {
            .import-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 600px) {
            .employee-import-page {
                padding: 14px 12px 24px;
            }

            .import-header,
            .import-card {
                padding: 18px;
            }

            .import-header h1 {
                font-size: 22px;
            }

            .import-footer .import-action {
                width: 100%;
            }
        }
    </style>

    <div class="employee-import-page">
        <header class="import-header">
            <div class="import-header-content">
                <div class="import-header-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                        <path d="M8 4v16M3 9h18M3 14h18"></path>
                    </svg>
                </div>

                <div>
                    <h1>Bulk Employee Import</h1>
                    <p>Register multiple employees using one Excel spreadsheet.</p>
                </div>
            </div>

            <a href="{{ route('employees.index') }}"
               class="import-action import-action-secondary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6"></path>
                </svg>
                Back to Employees
            </a>
        </header>

        @if (session('success'))
            <div class="import-alert import-alert-success" role="status" style="margin-top: 20px;">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="import-alert import-alert-error" role="alert" style="margin-top: 20px;">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="import-alert import-alert-error" role="alert" style="margin-top: 20px;">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="import-grid">
            <section class="import-card">
                <h2>1. Download the Excel template</h2>
                <p class="import-card-description">
                    Download the official Dieterai Payroll workbook, fill in employee
                    details in Excel, and save it before uploading.
                </p>

                <div class="import-download-panel">
                    <div class="import-file-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <path d="M14 2v6h6M8 13h8M8 17h8"></path>
                        </svg>
                    </div>

                    <div>
                        <strong>Employee import workbook (.xlsx)</strong>
                        <p>
                            Includes employee columns, completion instructions, and
                            a reference list of salary structures.
                        </p>
                    </div>
                </div>

                <div class="import-footer" style="justify-content: flex-start;">
                    <a href="{{ route('employees.import.template') }}"
                       class="import-action import-action-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <path d="m7 10 5 5 5-5M12 15V3"></path>
                        </svg>
                        Download Excel Template
                    </a>
                </div>

                <div class="import-notice">
                    <strong>Important</strong>
                    Keep the original column headings unchanged. Enter each employee
                    on a separate row and use the salary structure code listed in the
                    workbook's Salary Structures sheet.
                </div>

                <div class="import-requirements">
                    <h3>Required information</h3>
                    <ul>
                        <li>Employee number and full name.</li>
                        <li>Employment date and basic monthly or agreed salary.</li>
                        <li>Salary structure code and assignment effective date.</li>
                        <li>Unique employee identifiers where supplied.</li>
                    </ul>
                </div>
            </section>

            <section class="import-card">
                <h2>2. Upload your completed workbook</h2>
                <p class="import-card-description">
                    Select the completed Excel template. The importer will validate
                    employee details before saving records.
                </p>

                <form
                    method="POST"
                    action="{{ route('employees.import.process') }}"
                    enctype="multipart/form-data"
                >
                    @csrf

                    <div class="import-field">
                        <label for="employee_file">Excel workbook</label>
                        <input
                            id="employee_file"
                            name="employee_file"
                            type="file"
                            class="import-file-input"
                            accept=".xlsx,.xls,.csv"
                            required
                        >

                        <p class="import-help">
                            Choose the completed workbook from your computer.
                            The maximum file size and accepted formats will be
                            enforced by the import processor.
                        </p>
                    </div>

                    <div class="import-notice">
                        <strong>Import safety</strong>
                        Existing employee records should not be overwritten.
                        Duplicate employee numbers or identifiers must be resolved
                        before those rows can be imported.
                    </div>

                    <div class="import-footer">
                        <a href="{{ route('employees.index') }}"
                           class="import-action import-action-secondary">
                            Cancel
                        </a>

                        <button type="submit"
                                class="import-action import-action-primary">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <path d="m17 8-5-5-5 5M12 3v12"></path>
                            </svg>
                            Upload Employees
                        </button>
                    </div>
                </form>
            </section>
        </div>

        <section class="import-card" style="margin-top: 20px;">
            <h2>How the import will work</h2>

            <div class="import-steps">
                <div class="import-step">
                    <span class="import-step-number">1</span>
                    <div>
                        <strong>Complete the workbook</strong>
                        <p>Fill in the employee details and use the supplied instructions.</p>
                    </div>
                </div>

                <div class="import-step">
                    <span class="import-step-number">2</span>
                    <div>
                        <strong>Validate the employee information</strong>
                        <p>
                            The processor will check required fields, duplicate identifiers,
                            dates, salary amounts, and salary structure availability.
                        </p>
                    </div>
                </div>

                <div class="import-step">
                    <span class="import-step-number">3</span>
                    <div>
                        <strong>Create employees and salary assignments</strong>
                        <p>
                            Valid rows will create employee records with their basic salaries
                            and corresponding salary structure assignments.
                        </p>
                    </div>
                </div>

                <div class="import-step">
                    <span class="import-step-number">4</span>
                    <div>
                        <strong>Review the import results</strong>
                        <p>
                            The completed import will report successful records and any
                            rows that need correction.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>