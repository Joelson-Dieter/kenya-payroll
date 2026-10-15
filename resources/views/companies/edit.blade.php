<x-app-layout title="Edit Company">

    <div class="kp-company-edit">

        {{-- PAGE HEADER --}}
        <div class="page-header">
            <div class="page-header-left">
                <div class="breadcrumb">
                    <a href="{{ route('companies.index') }}">Administration</a>
                    <span>/</span>
                    <a href="{{ route('companies.index') }}">Companies</a>
                    <span>/</span>
                    <strong>Edit Company</strong>
                </div>

                <div class="title-row">
                    <div class="title-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                        </svg>
                    </div>

                    <div>
                        <h1>Edit Company</h1>
                        <p>Update employer details, statutory settings, payroll and company branding.</p>
                    </div>
                </div>
            </div>

            <div class="page-actions">
                <a href="{{ route('companies.show', $company) }}" class="btn btn-light">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5"/>
                        <path d="M12 19l-7-7 7-7"/>
                    </svg>
                    View Company
                </a>

                <a href="{{ route('companies.index') }}" class="btn btn-light">
                    Companies
                </a>
            </div>
        </div>

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <div class="alert-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v5"/>
                        <path d="M12 16h.01"/>
                    </svg>
                </div>

                <div>
                    <strong>Please correct the following errors:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- COMPANY FORM --}}
        <form
            method="POST"
            action="{{ route('companies.update', $company) }}"
            class="company-form"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            {{-- COMPANY IDENTITY --}}
            <div class="form-card">
                <div class="form-card-heading">
                    <div class="form-heading-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 21h18"/>
                            <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                            <path d="M9 7h1M14 7h1M9 11h1M14 11h1"/>
                        </svg>
                    </div>
                    <div>
                        <h2>Company Identity</h2>
                        <p>Basic legal and business information.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field field-span-2">
                        <label for="name">Legal Company Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name"
                               value="{{ old('name', $company->name) }}"
                               required autocomplete="organization"
                               placeholder="e.g. ABC Enterprises Limited">
                        @error('name') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field field-span-2">
                        <label for="trading_name">Trading Name</label>
                        <input type="text" id="trading_name" name="trading_name"
                               value="{{ old('trading_name', $company->trading_name) }}"
                               placeholder="e.g. ABC Hardware">
                        @error('trading_name') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="registration_number">Registration Number</label>
                        <input type="text" id="registration_number" name="registration_number"
                               value="{{ old('registration_number', $company->registration_number) }}"
                               placeholder="Company registration number">
                        @error('registration_number') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="business_type">Business Type</label>
                        <select id="business_type" name="business_type">
                            <option value="">Select business type</option>
                            @foreach([
                                'Sole Proprietorship',
                                'Partnership',
                                'Limited Company',
                                'Public Limited Company',
                                'Non-Profit Organization',
                                'Cooperative',
                                'Other'
                            ] as $type)
                                <option value="{{ $type }}"
                                    @selected(old('business_type', $company->business_type) === $type)>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                        @error('business_type') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- STATUTORY REGISTRATION --}}
            <div class="form-card">
                <div class="form-card-heading">
                    <div class="form-heading-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4Z"/>
                            <path d="M9 12l2 2 4-4"/>
                        </svg>
                    </div>
                    <div>
                        <h2>Kenyan Statutory Registration</h2>
                        <p>Employer identifiers used for payroll and statutory processing.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="kra_pin">KRA PIN</label>
                        <input type="text" id="kra_pin" name="kra_pin"
                               value="{{ old('kra_pin', $company->kra_pin) }}"
                               maxlength="30" placeholder="e.g. P051234567A">
                        @error('kra_pin') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="nssf_employer_number">NSSF Employer Number</label>
                        <input type="text" id="nssf_employer_number" name="nssf_employer_number"
                               value="{{ old('nssf_employer_number', $company->nssf_employer_number) }}"
                               maxlength="50" placeholder="NSSF employer number">
                        @error('nssf_employer_number') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="sha_employer_number">SHA Employer Number</label>
                        <input type="text" id="sha_employer_number" name="sha_employer_number"
                               value="{{ old('sha_employer_number', $company->sha_employer_number) }}"
                               maxlength="50" placeholder="SHA employer number">
                        @error('sha_employer_number') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="nita_employer_number">NITA Employer Number</label>
                        <input type="text" id="nita_employer_number" name="nita_employer_number"
                               value="{{ old('nita_employer_number', $company->nita_employer_number) }}"
                               maxlength="50" placeholder="NITA employer number">
                        @error('nita_employer_number') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- CONTACT AND ADDRESS --}}
            <div class="form-card">
                <div class="form-card-heading">
                    <div class="form-heading-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M21 10c0 7-9 12-9 12S3 17 3 10a9 9 0 1 1 18 0Z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </div>
                    <div>
                        <h2>Contact & Address</h2>
                        <p>Company contact and physical location details.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email', $company->email) }}"
                               autocomplete="email" placeholder="company@example.com">
                        @error('email') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone"
                               value="{{ old('phone', $company->phone) }}"
                               autocomplete="tel" placeholder="+254 7XX XXX XXX">
                        @error('phone') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="alternative_phone">Alternative Phone</label>
                        <input type="text" id="alternative_phone" name="alternative_phone"
                               value="{{ old('alternative_phone', $company->alternative_phone) }}"
                               placeholder="+254 7XX XXX XXX">
                        @error('alternative_phone') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="website">Website</label>
                        <input type="url" id="website" name="website"
                               value="{{ old('website', $company->website) }}"
                               placeholder="https://example.com">
                        @error('website') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field field-span-2">
                        <label for="physical_address">Physical Address</label>
                        <textarea id="physical_address" name="physical_address" rows="3"
                                  placeholder="Building, street, estate or location">{{ old('physical_address', $company->physical_address) }}</textarea>
                        @error('physical_address') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="postal_address">Postal Address</label>
                        <input type="text" id="postal_address" name="postal_address"
                               value="{{ old('postal_address', $company->postal_address) }}"
                               placeholder="P.O. Box 12345">
                        @error('postal_address') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="city">City / Town</label>
                        <input type="text" id="city" name="city"
                               value="{{ old('city', $company->city) }}"
                               placeholder="e.g. Nairobi">
                        @error('city') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="county">County</label>
                        <select id="county" name="county">
                            <option value="">Select county</option>
                            @foreach([
                                'Baringo','Bomet','Bungoma','Busia','Elgeyo-Marakwet',
                                'Embu','Garissa','Homa Bay','Isiolo','Kajiado',
                                'Kakamega','Kericho','Kiambu','Kilifi','Kirinyaga',
                                'Kisii','Kisumu','Kitui','Kwale','Laikipia','Lamu',
                                'Machakos','Makueni','Mandera','Marsabit','Meru',
                                'Migori','Mombasa','Murang’a','Nairobi','Nakuru',
                                'Nandi','Narok','Nyamira','Nyandarua','Nyeri',
                                'Samburu','Siaya','Taita-Taveta','Tana River',
                                'Tharaka-Nithi','Trans Nzoia','Turkana','Uasin Gishu',
                                'Vihiga','Wajir','West Pokot'
                            ] as $county)
                                <option value="{{ $county }}"
                                    @selected(old('county', $company->county) === $county)>
                                    {{ $county }}
                                </option>
                            @endforeach
                        </select>
                        @error('county') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="country">Country <span class="required">*</span></label>
                        <input type="text" id="country" name="country"
                               value="{{ old('country', $company->country ?: 'Kenya') }}" required>
                        @error('country') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- PAYROLL CONFIGURATION --}}
            <div class="form-card">
                <div class="form-card-heading">
                    <div class="form-heading-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 2v20"/>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </div>
                    <div>
                        <h2>Payroll Configuration</h2>
                        <p>Define how payroll periods are configured for this employer.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="payroll_frequency">Payroll Frequency <span class="required">*</span></label>
                        <select id="payroll_frequency" name="payroll_frequency" required>
                            @foreach([
                                'monthly' => 'Monthly',
                                'weekly' => 'Weekly',
                                'biweekly' => 'Biweekly',
                                'semimonthly' => 'Semi-monthly'
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('payroll_frequency', $company->payroll_frequency) === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('payroll_frequency') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="currency">Currency <span class="required">*</span></label>
                        <select id="currency" name="currency" required>
                            @foreach([
                                'KES' => 'Kenyan Shilling (KES)',
                                'USD' => 'US Dollar (USD)',
                                'EUR' => 'Euro (EUR)',
                                'GBP' => 'British Pound (GBP)'
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('currency', $company->currency) === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('currency') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="payroll_start_day">Payroll Start Day <span class="required">*</span></label>
                        <input type="number" id="payroll_start_day" name="payroll_start_day"
                               min="1" max="31"
                               value="{{ old('payroll_start_day', $company->payroll_start_day) }}" required>
                        <small class="field-help">Day of the month on which the payroll period begins.</small>
                        @error('payroll_start_day') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="financial_year_start">Financial Year Start <span class="required">*</span></label>
                        <input type="text" id="financial_year_start" name="financial_year_start"
                               value="{{ old('financial_year_start', $company->financial_year_start ?: '01-01') }}"
                               placeholder="01-01" required>
                        <small class="field-help">Format: MM-DD</small>
                        @error('financial_year_start') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- PAYSLIP CONFIGURATION --}}
            <div class="form-card">
                <div class="form-card-heading">
                    <div class="form-heading-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M6 2h9l5 5v15H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Z"/>
                            <path d="M14 2v6h6M8 13h8M8 17h6"/>
                        </svg>
                    </div>
                    <div>
                        <h2>Payslip Configuration</h2>
                        <p>Configure numbering and the footer displayed on employee payslips.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="payslip_prefix">Payslip Prefix <span class="required">*</span></label>
                        <input type="text" id="payslip_prefix" name="payslip_prefix"
                               value="{{ old('payslip_prefix', $company->payslip_prefix ?: 'PS') }}"
                               maxlength="20" required placeholder="PS">
                        @error('payslip_prefix') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field field-span-3">
                        <label for="payslip_footer">Payslip Footer</label>
                        <textarea id="payslip_footer" name="payslip_footer" rows="3"
                                  placeholder="Optional message displayed at the bottom of payslips.">{{ old('payslip_footer', $company->payslip_footer) }}</textarea>
                        @error('payslip_footer') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- BANKING INFORMATION --}}
            <div class="form-card">
                <div class="form-card-heading">
                    <div class="form-heading-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 10h18M5 10v8M9 10v8M15 10v8M19 10v8M2 21h20M12 3l10 5H2l10-5Z"/>
                        </svg>
                    </div>
                    <div>
                        <h2>Banking Information</h2>
                        <p>Employer bank details for payroll payment configuration.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="bank_name">Bank Name</label>
                        <input type="text" id="bank_name" name="bank_name"
                               value="{{ old('bank_name', $company->bank_name) }}" placeholder="e.g. KCB Bank">
                        @error('bank_name') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="bank_branch">Bank Branch</label>
                        <input type="text" id="bank_branch" name="bank_branch"
                               value="{{ old('bank_branch', $company->bank_branch) }}" placeholder="e.g. Nairobi CBD">
                        @error('bank_branch') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="bank_account_name">Account Name</label>
                        <input type="text" id="bank_account_name" name="bank_account_name"
                               value="{{ old('bank_account_name', $company->bank_account_name) }}"
                               placeholder="Account holder name">
                        @error('bank_account_name') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="bank_account_number">Account Number</label>
                        <input type="text" id="bank_account_number" name="bank_account_number"
                               value="{{ old('bank_account_number', $company->bank_account_number) }}"
                               placeholder="Bank account number">
                        @error('bank_account_number') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="bank_code">Bank Code</label>
                        <input type="text" id="bank_code" name="bank_code"
                               value="{{ old('bank_code', $company->bank_code) }}" placeholder="Bank code">
                        @error('bank_code') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="branch_code">Branch Code</label>
                        <input type="text" id="branch_code" name="branch_code"
                               value="{{ old('branch_code', $company->branch_code) }}" placeholder="Branch code">
                        @error('branch_code') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- M-PESA --}}
            <div class="form-card">
                <div class="form-card-heading">
                    <div class="form-heading-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="5" y="2" width="14" height="20" rx="2"/>
                            <path d="M9 18h6M8 6h8"/>
                        </svg>
                    </div>
                    <div>
                        <h2>M-Pesa Payment Details</h2>
                        <p>Optional M-Pesa information for payroll payment configuration.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="mpesa_paybill">M-Pesa Paybill</label>
                        <input type="text" id="mpesa_paybill" name="mpesa_paybill"
                               value="{{ old('mpesa_paybill', $company->mpesa_paybill) }}"
                               placeholder="Paybill number">
                        @error('mpesa_paybill') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="mpesa_till">M-Pesa Till</label>
                        <input type="text" id="mpesa_till" name="mpesa_till"
                               value="{{ old('mpesa_till', $company->mpesa_till) }}"
                               placeholder="Till number">
                        @error('mpesa_till') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- BRANDING AND STATUS --}}
            <div class="form-card">
                <div class="form-card-heading">
                    <div class="form-heading-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7l7-4Z"/>
                        </svg>
                    </div>
                    <div>
                        <h2>Branding & Status</h2>
                        <p>Upload your company logo, set the theme colour and manage company status.</p>
                    </div>
                </div>

                <div class="form-grid">
                    {{-- LOGO UPLOAD --}}
                    <div class="field field-span-2">
                        <label for="logo">Company Logo</label>

                        <div class="logo-upload-panel">
                            <div class="logo-preview-box">
                                <img
                                    id="logo-preview"
                                    src="{{ $company->logo_path ? asset('storage/' . $company->logo_path) : '' }}"
                                    alt="Company logo preview"
                                    @if (!$company->logo_path) hidden @endif
                                >

                                <div id="logo-placeholder" class="logo-placeholder"
                                     @if ($company->logo_path) hidden @endif>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <path d="m21 15-5-5L5 21"/>
                                    </svg>
                                    <span>No logo selected</span>
                                </div>
                            </div>

                            <div class="logo-upload-details">
                                <input
                                    type="file"
                                    id="logo"
                                    name="logo"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    class="logo-file-input"
                                >

                                <label for="logo" class="btn btn-upload">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M12 16V4M7 9l5-5 5 5"/>
                                        <path d="M4 16v4h16v-4"/>
                                    </svg>
                                    Choose Logo
                                </label>

                                <p class="logo-file-name" id="logo-file-name">
                                    {{ $company->logo_path ? 'Current company logo' : 'No file selected' }}
                                </p>

                                <small class="field-help">
                                    JPG, JPEG, PNG or WEBP. Maximum file size: 2 MB.
                                    Leave this empty to keep the current logo.
                                </small>

                                @error('logo')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- PRIMARY COLOUR --}}
                    <div class="field">
                        <label for="primary_color">Primary Colour <span class="required">*</span></label>

                        <div class="colour-input">
                            <input
                                type="color"
                                id="primary_color_picker"
                                value="{{ old('primary_color', $company->primary_color ?: '#0d4154') }}"
                                aria-label="Choose primary colour"
                            >

                            <input
                                type="text"
                                id="primary_color"
                                name="primary_color"
                                value="{{ old('primary_color', $company->primary_color ?: '#0d4154') }}"
                                maxlength="20"
                                placeholder="#0d4154"
                                required
                            >
                        </div>

                        @error('primary_color')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- COMPANY STATUS --}}
                    <div class="field field-status">
                        <label>Company Status</label>

                        <label class="toggle-row">
                            <input type="checkbox" name="is_active" value="1"
                                @checked(old('is_active', $company->is_active))>
                            <span class="toggle-switch"></span>
                            <span class="toggle-copy">
                                <strong>Active company</strong>
                                <small>Allow this company to participate in payroll operations.</small>
                            </span>
                        </label>

                        @error('is_active')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- FORM ACTIONS --}}
            <div class="form-actions">
                <a href="{{ route('companies.show', $company) }}" class="btn btn-light">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                        <path d="M17 21v-8H7v8M7 3v5h8"/>
                    </svg>
                    Update Company
                </button>
            </div>
        </form>
    </div>

    <style>
        .kp-company-edit {
            width: 100%;
            max-width: none;
            padding: 18px 20px 40px;
            font-size: 16px;
            color: #24343b;
        }

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 18px;
        }

        .page-header-left { min-width: 0; }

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

        .breadcrumb a:hover { text-decoration: underline; }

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

        .title-icon svg { width: 23px; height: 23px; }

        .title-row h1 {
            margin: 0;
            color: #163944;
            font-size: 25px;
            line-height: 1.2;
            font-weight: 750;
            letter-spacing: -.3px;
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

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 15px;
            padding: 13px 15px;
            border-radius: 9px;
            font-size: 14px;
        }

        .alert-danger {
            color: #8d3333;
            background: #fff1f1;
            border: 1px solid #f0cccc;
        }

        .alert-icon {
            width: 20px;
            height: 20px;
            flex: 0 0 20px;
            margin-top: 1px;
        }

        .alert-icon svg { width: 20px; height: 20px; }

        .alert strong { display: block; margin-bottom: 4px; }

        .alert ul { margin: 0; padding-left: 18px; }

        .alert li { margin: 2px 0; }

        .form-card {
            position: relative;
            margin-bottom: 15px;
            background: #fff;
            border: 1px solid #dbe5e8;
            border-radius: 11px;
            box-shadow: 0 2px 4px rgba(22,57,68,.035),
                        0 8px 22px rgba(22,57,68,.045);
            overflow: hidden;
        }

        .form-card-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 18px;
            border-bottom: 1px solid #e4ecee;
            background: linear-gradient(90deg, #f8fbfc 0%, #fff 100%);
        }

        .form-heading-icon {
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

        .form-heading-icon svg { width: 19px; height: 19px; }

        .form-card-heading h2 {
            margin: 0;
            color: #183d49;
            font-size: 17px;
            line-height: 1.25;
            font-weight: 750;
        }

        .form-card-heading p {
            margin: 3px 0 0;
            color: #7b8b91;
            font-size: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .field {
            min-width: 0;
            padding: 14px 18px;
            border-right: 1px solid #edf1f2;
            border-bottom: 1px solid #edf1f2;
        }

        .field:nth-child(4n) { border-right: 0; }

        .field-span-2 { grid-column: span 2; }
        .field-span-3 { grid-column: span 3; }

        .field label {
            display: block;
            margin-bottom: 6px;
            color: #40565e;
            font-size: 14px;
            font-weight: 700;
        }

        .required { color: #c04b4b; margin-left: 2px; }

        .field input:not([type="checkbox"]):not([type="color"]):not([type="file"]),
        .field select,
        .field textarea {
            width: 100%;
            display: block;
            box-sizing: border-box;
            color: #243b43;
            background: #fff;
            border: 1px solid #ccd9dd;
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            font-size: 15px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .field input:not([type="checkbox"]):not([type="color"]):not([type="file"]),
        .field select {
            height: 42px;
            padding: 8px 11px;
        }

        .field textarea {
            min-height: 84px;
            padding: 9px 11px;
            resize: vertical;
            line-height: 1.5;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: #0d607b;
            box-shadow: 0 0 0 3px rgba(13,65,84,.09);
        }

        .field input::placeholder,
        .field textarea::placeholder { color: #a0adb1; }

        .field-help {
            display: block;
            margin-top: 5px;
            color: #819096;
            font-size: 12px;
            line-height: 1.5;
        }

        .field-error {
            display: block;
            margin-top: 5px;
            color: #b33d3d;
            font-size: 12px;
            font-weight: 600;
        }

        /* Company logo upload */
        .logo-upload-panel {
            display: flex;
            align-items: center;
            gap: 16px;
            min-width: 0;
            padding: 14px;
            background: #f8fbfc;
            border: 1px solid #e1eaed;
            border-radius: 10px;
        }

        .logo-preview-box {
            width: 112px;
            height: 100px;
            flex: 0 0 112px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #fff;
            border: 1px dashed #b8cbd1;
            border-radius: 9px;
        }

        .logo-preview-box img {
            width: 100%;
            height: 100%;
            padding: 8px;
            object-fit: contain;
        }

        .logo-preview-box img[hidden],
        .logo-placeholder[hidden] { display: none; }

        .logo-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px;
            color: #8a9ba1;
            text-align: center;
            font-size: 11px;
        }

        .logo-placeholder svg {
            width: 30px;
            height: 30px;
        }

        .logo-upload-details { min-width: 0; }

        .logo-file-input {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }

        .btn-upload {
            min-height: 38px;
            color: #0d4154;
            background: #fff;
            border: 1px solid #cbdde2;
            cursor: pointer;
        }

        .btn-upload:hover { background: #eef6f8; }

        .btn-upload svg { width: 17px; height: 17px; }

        .logo-file-name {
            margin: 7px 0 0;
            color: #52676f;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .colour-input {
            display: grid;
            grid-template-columns: 48px minmax(0, 1fr);
            gap: 8px;
        }

        .colour-input input[type="color"] {
            width: 48px;
            height: 42px;
            padding: 3px;
            cursor: pointer;
            border: 1px solid #ccd9dd;
            border-radius: 7px;
            background: #fff;
        }

        .field-status { min-height: 96px; }

        .toggle-row {
            display: flex !important;
            align-items: center;
            gap: 10px;
            margin: 0 !important;
            cursor: pointer;
        }

        .toggle-row input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .toggle-switch {
            position: relative;
            width: 44px;
            height: 24px;
            flex: 0 0 44px;
            border-radius: 999px;
            background: #b9c6ca;
            transition: background .18s ease;
        }

        .toggle-switch::after {
            content: "";
            position: absolute;
            top: 3px;
            left: 3px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 1px 4px rgba(0,0,0,.2);
            transition: transform .18s ease;
        }

        .toggle-row input:checked + .toggle-switch { background: #0d4154; }

        .toggle-row input:checked + .toggle-switch::after {
            transform: translateX(20px);
        }

        .toggle-copy { min-width: 0; }

        .toggle-copy strong {
            display: block;
            margin: 0;
            color: #344c54;
            font-size: 14px;
            font-weight: 700;
        }

        .toggle-copy small {
            display: block;
            margin-top: 2px;
            color: #829197;
            font-size: 12px;
            line-height: 1.4;
            font-weight: 400;
        }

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
            transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
        }

        .btn svg { width: 17px; height: 17px; }

        .btn:hover { transform: translateY(-1px); }

        .btn-primary {
            color: #fff;
            background: #0d4154;
            border-color: #0d4154;
            box-shadow: 0 3px 8px rgba(13,65,84,.16);
        }

        .btn-primary:hover {
            background: #0a3545;
            box-shadow: 0 5px 12px rgba(13,65,84,.20);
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

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            padding-top: 2px;
        }

        @media (max-width: 1200px) {
            .form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }

            .field:nth-child(4n) { border-right: 1px solid #edf1f2; }
            .field:nth-child(2n) { border-right: 0; }

            .field-span-3 { grid-column: span 2; }
        }

        @media (max-width: 800px) {
            .kp-company-edit { padding: 14px 12px 30px; }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-actions {
                width: 100%;
                justify-content: flex-end;
            }

            .title-row h1 { font-size: 22px; }

            .form-grid { grid-template-columns: 1fr; }

            .field,
            .field:nth-child(2n),
            .field:nth-child(4n) {
                border-right: 0;
            }

            .field-span-2,
            .field-span-3 { grid-column: auto; }

            .form-card-heading { padding: 14px; }
            .field { padding: 13px 14px; }
        }

        @media (max-width: 520px) {
            .page-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .page-actions .btn,
            .form-actions .btn { width: 100%; }

            .form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .title-icon {
                width: 40px;
                height: 40px;
                flex-basis: 40px;
            }

            .title-row { align-items: flex-start; }

            .logo-upload-panel {
                align-items: flex-start;
                flex-direction: column;
            }

            .logo-preview-box {
                width: 112px;
                height: 100px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const picker = document.getElementById('primary_color_picker');
            const hexInput = document.getElementById('primary_color');

            if (picker && hexInput) {
                picker.addEventListener('input', function () {
                    hexInput.value = picker.value;
                });

                hexInput.addEventListener('input', function () {
                    const value = hexInput.value.trim();

                    if (/^#[0-9A-Fa-f]{6}$/.test(value)) {
                        picker.value = value;
                    }
                });
            }

            const logoInput = document.getElementById('logo');
            const logoPreview = document.getElementById('logo-preview');
            const logoPlaceholder = document.getElementById('logo-placeholder');
            const logoFileName = document.getElementById('logo-file-name');

            if (!logoInput || !logoPreview || !logoPlaceholder || !logoFileName) {
                return;
            }

            let previewUrl = null;

            logoInput.addEventListener('change', function () {
                const file = logoInput.files && logoInput.files[0];

                if (!file) {
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                const extension = file.name.split('.').pop().toLowerCase();
                const allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

                if (!allowedTypes.includes(file.type) || !allowedExtensions.includes(extension)) {
                    alert('Please select a JPG, JPEG, PNG or WEBP image.');

                    logoInput.value = '';
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('The company logo must not exceed 2 MB.');

                    logoInput.value = '';
                    return;
                }

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                }

                previewUrl = URL.createObjectURL(file);
                logoPreview.src = previewUrl;
                logoPreview.hidden = false;
                logoPlaceholder.hidden = true;
                logoFileName.textContent = file.name;
            });
        });
    </script>

</x-app-layout>