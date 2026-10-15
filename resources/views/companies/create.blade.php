
<x-app-layout title="Add Company">
    <div class="kp-company-form-page">
        <div class="kp-page-header">
            <div>
                <div class="kp-breadcrumb">
                    <a href="{{ route('companies.index') }}">Administration</a>
                    <span>/</span><span>Companies</span><span>/</span>
                    <strong>Add Company</strong>
                </div>
                <div class="kp-heading-row">
                    <div class="kp-heading-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                            <path d="M9 7h2M9 11h2M14 7h2M14 11h2"/>
                        </svg>
                    </div>
                    <div>
                        <h1>Add Company</h1>
                        <p>Set up an employer profile and configure its payroll information.</p>
                    </div>
                </div>
            </div>
            <a href="{{ route('companies.index') }}" class="kp-secondary-button">← Back to Companies</a>
        </div>

        @if($errors->any())
            <div class="kp-alert">
                <strong>Please correct the following errors</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('companies.store') }}"
              enctype="multipart/form-data"
              class="kp-company-form">
            @csrf

            {{-- COMPANY IDENTITY --}}
            <section class="kp-form-card">
                <div class="kp-card-accent"></div>
                <div class="kp-section-header">
                    <span class="kp-section-icon">🏢</span>
                    <div>
                        <h2>Company Identity</h2>
                        <p>Basic information used throughout the payroll system.</p>
                    </div>
                </div>

                <div class="kp-form-grid">
                    <div class="kp-field">
                        <label for="name">Legal Company Name <span>*</span></label>
                        <input id="name" name="name" value="{{ old('name') }}"
                               placeholder="ABC Enterprises Limited" required autofocus>
                        @error('name')<div class="kp-field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="kp-field">
                        <label for="trading_name">Trading Name</label>
                        <input id="trading_name" name="trading_name" value="{{ old('trading_name') }}"
                               placeholder="ABC Hardware">
                        @error('trading_name')<div class="kp-field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="kp-field">
                        <label for="registration_number">Registration Number</label>
                        <input id="registration_number" name="registration_number"
                               value="{{ old('registration_number') }}" placeholder="Company registration number">
                        @error('registration_number')<div class="kp-field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="kp-field">
                        <label for="business_type">Business Type</label>
                        <select id="business_type" name="business_type">
                            <option value="">Select business type</option>
                            @foreach(['Sole Proprietorship','Partnership','Limited Company','Public Limited Company','NGO','Co-operative','Other'] as $type)
                                <option value="{{ $type }}" @selected(old('business_type') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('business_type')<div class="kp-field-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </section>

            {{-- COMPANY LOGO --}}
            <section class="kp-form-card">
                <div class="kp-card-accent"></div>
                <div class="kp-section-header">
                    <span class="kp-section-icon">🎨</span>
                    <div>
                        <h2>Company Logo & Branding</h2>
                        <p>Upload the logo that identifies this employer in the directory and payroll documents.</p>
                    </div>
                </div>

                <div class="kp-form-grid">
                    <div class="kp-field kp-field-wide">
                        <label for="logo">Company Logo</label>

                        <div class="kp-logo-upload">
                            <div class="kp-logo-preview" id="logoPreviewBox">
                                <img id="logoPreview" src="" alt="Company logo preview" hidden>
                                <div id="logoPlaceholder">
                                    <span class="kp-upload-symbol">↑</span>
                                    <strong>Logo preview</strong>
                                    <small>Your selected logo will appear here</small>
                                </div>
                            </div>

                            <div class="kp-logo-controls">
                                <label for="logo" class="kp-upload-button">Choose Logo</label>
                                <input type="file" id="logo" name="logo"
                                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                                <strong id="logoFileName">No file selected</strong>
                                <small>Accepted formats: JPG, PNG or WEBP. Maximum size: 2 MB.</small>
                                <small>For best results, use a clear square or horizontal logo.</small>
                                @error('logo')<div class="kp-field-error">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="kp-field">
                        <label for="primary_color">Primary Brand Color <span>*</span></label>
                        <div class="kp-color-input">
                            <input type="color" id="primary_color_picker"
                                   value="{{ old('primary_color', '#0d4154') }}">
                            <input type="text" id="primary_color" name="primary_color"
                                   value="{{ old('primary_color', '#0d4154') }}"
                                   maxlength="7" pattern="#[0-9A-Fa-f]{6}" required>
                        </div>
                        <small>Default Kenya Payroll theme: #0d4154.</small>
                        @error('primary_color')<div class="kp-field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="kp-field kp-status-field">
                        <label>Company Status</label>
                        <label class="kp-toggle">
                            <input type="checkbox" name="is_active" value="1"
                                   @checked(old('is_active', true))>
                            <span class="kp-toggle-track"><span></span></span>
                            <span>
                                <strong>Active company</strong>
                                <small>Allow this company to be used for payroll operations.</small>
                            </span>
                        </label>
                    </div>
                </div>
            </section>

            {{-- KENYAN STATUTORY REGISTRATION --}}
            <section class="kp-form-card">
                <div class="kp-card-accent"></div>
                <div class="kp-section-header">
                    <span class="kp-section-icon">🛡️</span>
                    <div>
                        <h2>Kenyan Statutory Registration</h2>
                        <p>Employer registration details for statutory payroll processing.</p>
                    </div>
                </div>
                <div class="kp-form-grid">
                    @foreach([
                        'kra_pin' => ['KRA PIN','e.g. P051234567A'],
                        'nssf_employer_number' => ['NSSF Employer Number','NSSF employer number'],
                        'sha_employer_number' => ['SHA Employer Number','SHA employer number'],
                        'nita_employer_number' => ['NITA Employer Number','NITA employer number'],
                    ] as $field => $details)
                        <div class="kp-field">
                            <label for="{{ $field }}">{{ $details[0] }}</label>
                            <input id="{{ $field }}" name="{{ $field }}"
                                   value="{{ old($field) }}" placeholder="{{ $details[1] }}">
                            @error($field)<div class="kp-field-error">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- CONTACT & ADDRESS --}}
            <section class="kp-form-card">
                <div class="kp-card-accent"></div>
                <div class="kp-section-header">
                    <span class="kp-section-icon">📍</span>
                    <div>
                        <h2>Contact & Address</h2>
                        <p>Company contact details and physical location.</p>
                    </div>
                </div>
                <div class="kp-form-grid">
                    @foreach([
                        'email' => ['Company Email','email','payroll@example.co.ke'],
                        'phone' => ['Primary Phone','text','+254 7XX XXX XXX'],
                        'alternative_phone' => ['Alternative Phone','text','+254 7XX XXX XXX'],
                        'website' => ['Website','url','https://example.co.ke'],
                        'postal_address' => ['Postal Address','text','P.O. Box 12345-00100'],
                        'city' => ['City / Town','text','Nairobi'],
                    ] as $field => $details)
                        <div class="kp-field">
                            <label for="{{ $field }}">{{ $details[0] }}</label>
                            <input type="{{ $details[1] }}" id="{{ $field }}" name="{{ $field }}"
                                   value="{{ old($field) }}" placeholder="{{ $details[2] }}">
                            @error($field)<div class="kp-field-error">{{ $message }}</div>@enderror
                        </div>
                    @endforeach

                    <div class="kp-field">
                        <label for="physical_address">Physical Address</label>
                        <textarea id="physical_address" name="physical_address" rows="3"
                                  placeholder="Street, building or estate">{{ old('physical_address') }}</textarea>
                        @error('physical_address')<div class="kp-field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="kp-field">
                        <label for="county">County</label>
                        <select id="county" name="county">
                            <option value="">Select county</option>
                            @foreach([
                                'Baringo','Bomet','Bungoma','Busia','Elgeyo-Marakwet','Embu','Garissa','Homa Bay',
                                'Isiolo','Kajiado','Kakamega','Kericho','Kiambu','Kilifi','Kirinyaga','Kisii',
                                'Kisumu','Kitui','Kwale','Laikipia','Lamu','Machakos','Makueni','Mandera',
                                'Marsabit','Meru','Migori','Mombasa','Murang\'a','Nairobi','Nakuru','Nandi',
                                'Narok','Nyamira','Nyandarua','Nyeri','Samburu','Siaya','Taita-Taveta',
                                'Tana River','Tharaka-Nithi','Trans Nzoia','Turkana','Uasin Gishu','Vihiga',
                                'Wajir','West Pokot'
                            ] as $county)
                                <option value="{{ $county }}" @selected(old('county') === $county)>{{ $county }}</option>
                            @endforeach
                        </select>
                        @error('county')<div class="kp-field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="kp-field">
                        <label for="country">Country <span>*</span></label>
                        <input id="country" name="country" value="{{ old('country', 'Kenya') }}" required>
                        @error('country')<div class="kp-field-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </section>

            {{-- PAYROLL CONFIGURATION --}}
            <section class="kp-form-card">
                <div class="kp-card-accent"></div>
                <div class="kp-section-header">
                    <span class="kp-section-icon">📅</span>
                    <div>
                        <h2>Payroll Configuration</h2>
                        <p>Configure payroll periods and currency.</p>
                    </div>
                </div>
                <div class="kp-form-grid">
                    <div class="kp-field">
                        <label for="payroll_frequency">Payroll Frequency <span>*</span></label>
                        <select id="payroll_frequency" name="payroll_frequency" required>
                            @foreach(['monthly'=>'Monthly','semimonthly'=>'Semi-Monthly','biweekly'=>'Bi-Weekly','weekly'=>'Weekly'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('payroll_frequency','monthly') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('payroll_frequency')<div class="kp-field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="kp-field">
                        <label for="currency">Payroll Currency <span>*</span></label>
                        <select id="currency" name="currency" required>
                            @foreach(['KES'=>'KES — Kenyan Shilling','USD'=>'USD — US Dollar','EUR'=>'EUR — Euro','GBP'=>'GBP — Pound Sterling'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('currency','KES') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('currency')<div class="kp-field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="kp-field">
                        <label for="payroll_start_day">Payroll Start Day <span>*</span></label>
                        <input type="number" id="payroll_start_day" name="payroll_start_day"
                               value="{{ old('payroll_start_day', 1) }}" min="1" max="31" required>
                        @error('payroll_start_day')<div class="kp-field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="kp-field">
                        <label for="financial_year_start">Financial Year Start <span>*</span></label>
                        <input id="financial_year_start" name="financial_year_start"
                               value="{{ old('financial_year_start', '01-01') }}"
                               placeholder="01-01" maxlength="5" required>
                        <small>Use MM-DD format, for example 01-01.</small>
                        @error('financial_year_start')<div class="kp-field-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </section>

            {{-- PAYSLIP CONFIGURATION --}}
            <section class="kp-form-card">
                <div class="kp-card-accent"></div>
                <div class="kp-section-header">
                    <span class="kp-section-icon">🧾</span>
                    <div>
                        <h2>Payslip Configuration</h2>
                        <p>Configure payslip numbering and footer information.</p>
                    </div>
                </div>
                <div class="kp-form-grid">
                    <div class="kp-field">
                        <label for="payslip_prefix">Payslip Prefix <span>*</span></label>
                        <input id="payslip_prefix" name="payslip_prefix"
                               value="{{ old('payslip_prefix', 'PS') }}" maxlength="20" required>
                        <small>Example: PS-000001.</small>
                        @error('payslip_prefix')<div class="kp-field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="kp-field">
                        <label for="payslip_footer">Payslip Footer</label>
                        <textarea id="payslip_footer" name="payslip_footer" rows="3"
                                  placeholder="This payslip is computer generated.">{{ old('payslip_footer') }}</textarea>
                        @error('payslip_footer')<div class="kp-field-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </section>

            {{-- BANKING INFORMATION --}}
            <section class="kp-form-card">
                <div class="kp-card-accent"></div>
                <div class="kp-section-header">
                    <span class="kp-section-icon">🏦</span>
                    <div>
                        <h2>Banking Information</h2>
                        <p>Employer banking details for payroll payment workflows.</p>
                    </div>
                </div>
                <div class="kp-form-grid">
                    @foreach([
                        'bank_name' => ['Bank Name','e.g. KCB Bank Kenya'],
                        'bank_branch' => ['Bank Branch','Nairobi CBD'],
                        'bank_account_name' => ['Account Name','Payroll account name'],
                        'bank_account_number' => ['Account Number','Bank account number'],
                        'bank_code' => ['Bank Code','Bank code'],
                        'branch_code' => ['Branch Code','Branch code'],
                    ] as $field => $details)
                        <div class="kp-field">
                            <label for="{{ $field }}">{{ $details[0] }}</label>
                            <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}"
                                   placeholder="{{ $details[1] }}">
                            @error($field)<div class="kp-field-error">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- M-PESA PAYMENT --}}
            <section class="kp-form-card">
                <div class="kp-card-accent"></div>
                <div class="kp-section-header">
                    <span class="kp-section-icon">📱</span>
                    <div>
                        <h2>M-Pesa Payment</h2>
                        <p>Store employer M-Pesa payment details.</p>
                    </div>
                </div>
                <div class="kp-form-grid">
                    @foreach(['mpesa_paybill'=>'M-Pesa PayBill','mpesa_till'=>'M-Pesa Till'] as $field => $label)
                        <div class="kp-field">
                            <label for="{{ $field }}">{{ $label }}</label>
                            <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}"
                                   placeholder="{{ $label }} number">
                            @error($field)<div class="kp-field-error">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                </div>
            </section>

            <div class="kp-form-actions">
                <a href="{{ route('companies.index') }}" class="kp-secondary-button">Cancel</a>
                <button type="submit" class="kp-primary-button">✓ Save Company</button>
            </div>
        </form>
    </div>

    <style>
        .kp-company-form-page {
            --primary:#0d4154; --primary-dark:#092f3d; --soft:#eaf3f6;
            --border:#dce6ea; --text:#18323b; --muted:#6b7d84;
            width:100%; max-width:none; padding:18px 20px 36px;
            color:var(--text); font-size:16px; box-sizing:border-box;
        }
        .kp-company-form-page * { box-sizing:border-box; }
        .kp-page-header {display:flex;align-items:flex-end;justify-content:space-between;gap:18px;margin-bottom:20px}
        .kp-breadcrumb {display:flex;flex-wrap:wrap;gap:8px;margin-bottom:9px;color:var(--muted);font-size:13px}
        .kp-breadcrumb a {color:var(--primary);text-decoration:none}
        .kp-heading-row {display:flex;align-items:center;gap:13px}
        .kp-heading-icon,.kp-section-icon {display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--primary);background:var(--soft);border:1px solid #d5e7ed;border-radius:10px}
        .kp-heading-icon {width:46px;height:46px}
        .kp-heading-icon svg {width:23px;height:23px}
        .kp-heading-row h1 {margin:0;font-size:26px;line-height:1.2;font-weight:750;color:#102c35}
        .kp-heading-row p {margin:5px 0 0;color:var(--muted);font-size:15px}
        .kp-primary-button,.kp-secondary-button {display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;padding:0 16px;border-radius:8px;font:700 15px inherit;text-decoration:none;cursor:pointer}
        .kp-primary-button {color:white;background:var(--primary);border:1px solid var(--primary)}
        .kp-primary-button:hover {background:var(--primary-dark)}
        .kp-secondary-button {color:#435b64;background:white;border:1px solid #cddcdf}
        .kp-secondary-button:hover {color:var(--primary);background:#f8fbfc}
        .kp-alert {margin-bottom:18px;padding:14px 16px;color:#8e2119;background:#fff0ee;border:1px solid #efc9c5;border-radius:9px}
        .kp-alert ul {margin:7px 0 0;padding-left:20px}
        .kp-company-form {display:flex;flex-direction:column;gap:17px}
        .kp-form-card {overflow:hidden;background:white;border:1px solid var(--border);border-radius:11px;box-shadow:0 3px 8px #1128300b}
        .kp-card-accent {height:4px;background:linear-gradient(90deg,#0d4154,#17647e,#0d4154)}
        .kp-section-header {display:flex;align-items:center;gap:13px;padding:18px 21px;border-bottom:1px solid #e6edef}
        .kp-section-icon {width:40px;height:40px;font-size:20px}
        .kp-section-header h2 {margin:0;color:#17313a;font-size:18px;font-weight:750}
        .kp-section-header p {margin:4px 0 0;color:var(--muted);font-size:14px}
        .kp-form-grid {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:17px 20px;padding:20px 21px 22px}
        .kp-field {min-width:0}
        .kp-field-wide {grid-column:1/-1}
        .kp-field>label:not(.kp-toggle) {display:block;margin-bottom:7px;color:#3d565f;font-size:14px;font-weight:700}
        .kp-field label span {color:#b42318}
        .kp-field input:not([type=checkbox]):not([type=color]):not([type=file]),.kp-field select,.kp-field textarea {display:block;width:100%;color:#243b43;background:white;border:1px solid #cbdbe0;border-radius:7px;outline:none;font:15px inherit}
        .kp-field input:not([type=checkbox]):not([type=color]):not([type=file]),.kp-field select {height:43px;padding:0 12px}
        .kp-field textarea {min-height:88px;padding:10px 12px;resize:vertical}
        .kp-field input:focus,.kp-field select:focus,.kp-field textarea:focus {border-color:#5f8d9d;box-shadow:0 0 0 3px #0d415414}
        .kp-field small,.kp-logo-controls small {display:block;margin-top:5px;color:#7b8d93;font-size:12px;line-height:1.45}
        .kp-field-error {margin-top:5px;color:#b42318;font-size:12px;font-weight:600}
        .kp-logo-upload {display:flex;align-items:center;gap:22px;padding:17px;border:1px dashed #b9cdd4;border-radius:10px;background:#f8fbfc}
        .kp-logo-preview {display:flex;align-items:center;justify-content:center;flex:0 0 170px;width:170px;height:140px;overflow:hidden;background:white;border:1px solid #dce6ea;border-radius:9px;text-align:center}
        .kp-logo-preview img {width:100%;height:100%;object-fit:contain;padding:10px}
        #logoPlaceholder {padding:10px}
        #logoPlaceholder strong,#logoPlaceholder small {display:block}
        #logoPlaceholder strong {margin-top:5px;color:#3d565f;font-size:13px}
        #logoPlaceholder small {margin-top:4px;color:#7b8d93;font-size:11px}
        .kp-upload-symbol {display:block;color:var(--primary);font-size:28px;font-weight:700}
        .kp-logo-controls {display:flex;align-items:flex-start;flex-direction:column;gap:6px;min-width:0}
        .kp-logo-controls input[type=file] {position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap}
        .kp-upload-button {display:inline-flex!important;align-items:center;min-height:39px;padding:0 14px;margin:0!important;color:white!important;background:var(--primary);border-radius:7px;cursor:pointer;font-size:13px!important}
        .kp-upload-button:hover {background:var(--primary-dark)}
        #logoFileName {max-width:100%;overflow-wrap:anywhere;color:#435b64;font-size:13px}
        .kp-color-input {display:grid;grid-template-columns:50px minmax(0,1fr);gap:8px}
        .kp-color-input input[type=color] {width:50px;height:43px;padding:4px;background:white;border:1px solid #cbdbe0;border-radius:7px;cursor:pointer}
        .kp-toggle {display:flex;align-items:center;gap:11px;min-height:43px;cursor:pointer}
        .kp-toggle input {position:absolute;width:1px;height:1px;opacity:0}
        .kp-toggle-track {width:44px;height:24px;flex:0 0 44px;position:relative;background:#bdc9cd;border-radius:99px}
        .kp-toggle-track span {position:absolute;top:3px;left:3px;width:18px;height:18px;background:white;border-radius:50%;transition:transform .2s}
        .kp-toggle input:checked+.kp-toggle-track {background:var(--primary)}
        .kp-toggle input:checked+.kp-toggle-track span {transform:translateX(20px)}
        .kp-toggle strong {display:block;color:#405860;font-size:14px}
        .kp-form-actions {display:flex;justify-content:flex-end;gap:10px;padding-top:3px}
        @media(max-width:800px) {
            .kp-page-header {align-items:flex-start;flex-direction:column}
            .kp-form-grid {grid-template-columns:1fr}
            .kp-field-wide {grid-column:auto}
        }
        @media(max-width:560px) {
            .kp-company-form-page {padding:14px 10px 25px}
            .kp-heading-row h1 {font-size:22px}
            .kp-section-header,.kp-form-grid {padding:15px}
            .kp-logo-upload {align-items:stretch;flex-direction:column}
            .kp-logo-preview {width:100%;flex-basis:140px}
            .kp-form-actions {flex-direction:column-reverse}
            .kp-form-actions a,.kp-form-actions button {width:100%}
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.getElementById('logo');
            const preview = document.getElementById('logoPreview');
            const placeholder = document.getElementById('logoPlaceholder');
            const fileName = document.getElementById('logoFileName');
            const colorPicker = document.getElementById('primary_color_picker');
            const colorInput = document.getElementById('primary_color');

            if (fileInput) {
                fileInput.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (!file) {
                        preview.src = '';
                        preview.hidden = true;
                        placeholder.hidden = false;
                        fileName.textContent = 'No file selected';
                        return;
                    }

                    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                    if (!allowedTypes.includes(file.type)) {
                        alert('Please select a JPG, PNG or WEBP image.');
                        this.value = '';
                        return;
                    }

                    if (file.size > 2 * 1024 * 1024) {
                        alert('The logo must not exceed 2 MB.');
                        this.value = '';
                        return;
                    }

                    preview.src = URL.createObjectURL(file);
                    preview.hidden = false;
                    placeholder.hidden = true;
                    fileName.textContent = file.name;
                });
            }

            if (colorPicker && colorInput) {
                colorPicker.addEventListener('input', function () {
                    colorInput.value = this.value;
                });
                colorInput.addEventListener('input', function () {
                    if (/^#[0-9A-Fa-f]{6}$/.test(this.value.trim())) {
                        colorPicker.value = this.value.trim();
                    }
                });
            }
        });
    </script>
</x-app-layout>