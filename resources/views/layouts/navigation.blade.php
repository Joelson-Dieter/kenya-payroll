<nav
    x-data="{ open: false }"
    class="kp-sidebar"
    id="kpSidebar"
    aria-label="Main navigation"
>
    {{-- SIDEBAR HEADER --}}
    <div class="kp-sidebar-header">
        <a href="{{ route('dashboard') }}" class="kp-brand">
            <div class="kp-brand-mark">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <rect x="4" y="3" width="16" height="18" rx="2"></rect>
                    <path d="M8 7h8M8 11h8M8 15h3M14 15h2M8 18h3M14 18h2"></path>
                </svg>
            </div>

            <div class="kp-brand-text">
                <span class="kp-brand-name">Dieterai Payroll</span>
                <span class="kp-brand-subtitle">Payroll Management</span>
            </div>
        </a>

        <button
            type="button"
            class="kp-sidebar-toggle"
            id="kpSidebarToggle"
            aria-label="Toggle sidebar"
            title="Collapse or expand sidebar"
            aria-controls="kpSidebar"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path d="M15 18l-6-6 6-6"></path>
            </svg>
        </button>
    </div>

    {{-- SIDEBAR NAVIGATION --}}
    <div class="kp-sidebar-scroll">

        {{-- DASHBOARD --}}
        <div class="kp-nav-section">
            <a
                href="{{ route('dashboard') }}"
                class="kp-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                data-tooltip="Dashboard"
                aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}"
            >
                <span class="kp-nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                    </svg>
                </span>
                <span class="kp-nav-label">Dashboard</span>
            </a>
        </div>

        {{-- ADMINISTRATION --}}
        <div class="kp-nav-group">
            <div class="kp-nav-heading"><span>Administration</span></div>

            @if(Route::has('companies.index'))
                <a href="{{ route('companies.index') }}"
                   class="kp-nav-item {{ request()->routeIs('companies.*') ? 'active' : '' }}"
                   data-tooltip="Company">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16M16 9h3a1 1 0 0 1 1 1v11M8 7h4M8 11h4M8 15h4M8 19h4"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Company</span>
                </a>
            @endif

            @if(Route::has('users.index'))
                <a href="{{ route('users.index') }}"
                   class="kp-nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}"
                   data-tooltip="Users & Roles">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Users & Roles</span>
                </a>
            @endif

            @if(Route::has('departments.index'))
                <a href="{{ route('departments.index') }}"
                   class="kp-nav-item {{ request()->routeIs('departments.*') ? 'active' : '' }}"
                   data-tooltip="Departments">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M4 21V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v16M8 7h2M14 7h2M8 11h2M14 11h2M8 15h2M14 15h2"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Departments</span>
                </a>
            @endif

            @if(Route::has('positions.index'))
                <a href="{{ route('positions.index') }}"
                   class="kp-nav-item {{ request()->routeIs('positions.*') ? 'active' : '' }}"
                   data-tooltip="Positions">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                            <path d="M8 4V2M16 4V2M3 9h18M8 13h8M8 16h5"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Positions</span>
                </a>
            @endif

            {{-- ASSET MANAGEMENT --}}
            @if(Route::has('assets.index'))
                <a href="{{ route('assets.index') }}"
                   class="kp-nav-item {{ request()->routeIs('assets.*') ? 'active' : '' }}"
                   data-tooltip="Asset Management"
                   aria-current="{{ request()->routeIs('assets.*') ? 'page' : 'false' }}">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M3 7h18v13H3zM7 7V4h10v3M7 12h4M7 16h10"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Asset Management</span>
                </a>
            @endif

            {{-- ASSET CATEGORIES --}}
            @if(Route::has('asset-categories.index'))
                <a href="{{ route('asset-categories.index') }}"
                   class="kp-nav-item {{ request()->routeIs('asset-categories.*') ? 'active' : '' }}"
                   data-tooltip="Asset Categories"
                   aria-current="{{ request()->routeIs('asset-categories.*') ? 'page' : 'false' }}">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M4 4h7l9 9-7 7-9-9V4Z"></path>
                            <circle cx="8" cy="8" r="1.5"></circle>
                            <path d="M14 7h5M16.5 4.5v5"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Asset Categories</span>
                </a>
            @endif

            @if(Route::has('settings.index'))
                <a href="{{ route('settings.index') }}"
                   class="kp-nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}"
                   data-tooltip="Settings">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-1.41 1.41-.06-.06a1.7 1.7 0 0 0-1.88-.34 1.7 1.7 0 0 0-1.03 1.55V20h-2v-.09a1.7 1.7 0 0 0-1.03-1.55 1.7 1.7 0 0 0-1.88.34l-.06.06-1.41-1.41.06-.06A1.7 1.7 0 0 0 9.4 15a1.7 1.7 0 0 0-1.55-1.03H7v-2h.85A1.7 1.7 0 0 0 9.4 10.9a1.7 1.7 0 0 0-.34-1.88L9 8.96l1.41-1.41.06.06a1.7 1.7 0 0 0 1.88.34A1.7 1.7 0 0 0 13.38 6.4V6h2v.4a1.7 1.7 0 0 0 1.03 1.55 1.7 1.7 0 0 0 1.88-.34l.06-.06 1.41 1.41-.06.06A1.7 1.7 0 0 0 19.4 10.9a1.7 1.7 0 0 0 1.55 1.03H21v2h-.05A1.7 1.7 0 0 0 19.4 15Z"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Settings</span>
                </a>
            @endif
        </div>

        {{-- HR --}}
        <div class="kp-nav-group">
            <div class="kp-nav-heading"><span>HR</span></div>

            @if(Route::has('employees.index'))
                <a href="{{ route('employees.index') }}"
                   class="kp-nav-item {{ request()->routeIs('employees.*') ? 'active' : '' }}"
                   data-tooltip="Employees">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M2 21v-2a5 5 0 0 1 10 0v2"></path>
                            <circle cx="17" cy="8" r="3"></circle>
                            <path d="M14 21v-1a4 4 0 0 1 8 0v1"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Employees</span>
                </a>
            @endif

            @if(Route::has('employee-assignments.index'))
                <a href="{{ route('employee-assignments.index') }}"
                   class="kp-nav-item {{ request()->routeIs('employee-assignments.*') ? 'active' : '' }}"
                   data-tooltip="Employee Assignments"
                   aria-current="{{ request()->routeIs('employee-assignments.*') ? 'page' : 'false' }}">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                            <path d="M8 4V2M16 4V2M3 9h18M7 13h4M7 17h7"></path>
                            <circle cx="17" cy="15" r="3"></circle>
                            <path d="M17 13.5v3M15.5 15h3"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Employee Assignments</span>
                </a>
            @endif

            @if(Route::has('employee-payroll-adjustments.index'))
                <a href="{{ route('employee-payroll-adjustments.index') }}"
                   class="kp-nav-item {{ request()->routeIs('employee-payroll-adjustments.*') ? 'active' : '' }}"
                   data-tooltip="Employee Payroll Adjustments"
                   aria-current="{{ request()->routeIs('employee-payroll-adjustments.*') ? 'page' : 'false' }}">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                            <path d="M7 9h10M7 13h5M7 16h7"></path>
                            <path d="m16 14 2 2 3-4"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Employee Payroll Adjustments</span>
                </a>
            @endif

            @if(Route::has('employee-pension-enrollments.index'))
                <a href="{{ route('employee-pension-enrollments.index') }}"
                   class="kp-nav-item {{ request()->routeIs('employee-pension-enrollments.*') ? 'active' : '' }}"
                   data-tooltip="Employee Pension Enrollment"
                   aria-current="{{ request()->routeIs('employee-pension-enrollments.*') ? 'page' : 'false' }}">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M4 20h16M6 20V9M10 20V9M14 20V9M18 20V9M3 9h18L12 4 3 9Z"></path>
                            <circle cx="18" cy="5" r="3"></circle>
                            <path d="M18 3.5v3M16.5 5h3"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Employee Pension Enrollment</span>
                </a>
            @endif

            @if(Route::has('employee-salary-structures.index'))
                <a href="{{ route('employee-salary-structures.index') }}"
                   class="kp-nav-item {{ request()->routeIs('employee-salary-structures.*') ? 'active' : '' }}"
                   data-tooltip="Employee Salary Structure"
                   aria-current="{{ request()->routeIs('employee-salary-structures.*') ? 'page' : 'false' }}">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                            <path d="M7 8h10M7 12h4M15 12h2M7 16h3"></path>
                            <circle cx="18" cy="16" r="2"></circle>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Employee Salary Structure</span>
                </a>
            @endif

            @if(Route::has('leave.applications.index'))
                <a href="{{ route('leave.applications.index') }}"
                   class="kp-nav-item {{ request()->routeIs('leave.applications.*') ? 'active' : '' }}"
                   data-tooltip="Leave Applications">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2"></rect>
                            <path d="M16 3v4M8 3v4M3 10h18"></path>
                            <path d="m9 15 2 2 4-4"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Leave Applications</span>
                </a>
            @endif

            @if(Route::has('leave.types.index'))
                <a href="{{ route('leave.types.index') }}"
                   class="kp-nav-item {{ request()->routeIs('leave.types.*') ? 'active' : '' }}"
                   data-tooltip="Leave Types">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M6 3h9l4 4v14H6z"></path>
                            <path d="M14 3v5h5M9 12h6M9 16h6"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Leave Types</span>
                </a>
            @endif

            @if(Route::has('leave.entitlements.index'))
                <a href="{{ route('leave.entitlements.index') }}"
                   class="kp-nav-item {{ request()->routeIs('leave.entitlements.*') ? 'active' : '' }}"
                   data-tooltip="Leave Entitlements">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 7v5l3 2M8 3.8l-2 2M16 3.8l2 2"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Leave Entitlements</span>
                </a>
            @endif

            @if(Route::has('salary-structures.index'))
                <a href="{{ route('salary-structures.index') }}"
                   class="kp-nav-item {{ request()->routeIs('salary-structures.*') ? 'active' : '' }}"
                   data-tooltip="Salary Structures">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <path d="M7 9h10M7 13h4M15 13h3M7 16h3"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Salary Structures</span>
                </a>
            @endif

            @if(Route::has('salary-components.index'))
                <a href="{{ route('salary-components.index') }}"
                   class="kp-nav-item {{ request()->routeIs('salary-components.*') ? 'active' : '' }}"
                   data-tooltip="Allowances & Benefits">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M12 3v18M17 7.5c0-1.7-2.2-3-5-3S7 5.8 7 7.5s2.2 3 5 3 5 1.3 5 3-2.2 3-5 3-5-1.3-5-3"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Allowances & Benefits</span>
                </a>
            @endif

            @if(Route::has('payroll-adjustments.index'))
                <a href="{{ route('payroll-adjustments.index') }}"
                   class="kp-nav-item {{ request()->routeIs('payroll-adjustments.*') ? 'active' : '' }}"
                   data-tooltip="Payroll Adjustments">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                            <path d="M7 9h10M7 13h5M7 16h8"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Deductions</span>
                </a>
            @endif
        </div>

        {{-- PAYROLL --}}
        <div class="kp-nav-group">
            <div class="kp-nav-heading"><span>Payroll</span></div>

            @if(Route::has('salary-calculator.index'))
                <a href="{{ route('salary-calculator.index') }}"
                   class="kp-nav-item {{ request()->routeIs('salary-calculator.*') ? 'active' : '' }}"
                   data-tooltip="Salary Calculator"
                   aria-current="{{ request()->routeIs('salary-calculator.*') ? 'page' : 'false' }}">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="5" y="2" width="14" height="20" rx="2"></rect>
                            <path d="M8 6h8v4H8z"></path>
                            <path d="M8 14h1M12 14h1M16 14h1M8 18h1M12 18h1M16 18h1"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Salary Calculator</span>
                </a>
            @endif

            @if(Route::has('payroll-periods.index'))
                <a href="{{ route('payroll-periods.index') }}"
                   class="kp-nav-item {{ request()->routeIs('payroll-periods.*') ? 'active' : '' }}"
                   data-tooltip="Payroll Periods">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                            <path d="M16 2v4M8 2v4M3 9h18M8 13h3M8 17h5"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Payroll Periods</span>
                </a>
            @endif

            @if(Route::has('payroll-runs.index'))
                <a href="{{ route('payroll-runs.index') }}"
                   class="kp-nav-item {{ request()->routeIs('payroll-runs.*') ? 'active' : '' }}"
                   data-tooltip="Process Payroll">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M4 5h16M4 9h16M4 13h10M4 17h7"></path>
                            <path d="m17 15 4 4m0-4-4 4"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Process Payroll</span>
                </a>
            @endif

            @if(Route::has('payroll-approvals.index'))
                <a href="{{ route('payroll-approvals.index') }}"
                   class="kp-nav-item {{ request()->routeIs('payroll-approvals.*') ? 'active' : '' }}"
                   data-tooltip="Payroll Approval">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="4" y="3" width="16" height="18" rx="2"></rect>
                            <path d="M8 8h8M8 12h4M8 16l2 2 5-5"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Payroll Approval</span>
                </a>
            @endif

            @if(Route::has('payroll-history.index'))
                <a href="{{ route('payroll-history.index') }}"
                   class="kp-nav-item {{ request()->routeIs('payroll-history.*') ? 'active' : '' }}"
                   data-tooltip="Payroll History">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M3 12a9 9 0 1 0 3-6.7"></path>
                            <path d="M3 4v5h5M12 7v5l3 2"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Payroll History</span>
                </a>
            @endif

            @if(Route::has('payslips.index'))
                <a href="{{ route('payslips.index') }}"
                   class="kp-nav-item {{ request()->routeIs('payslips.*') ? 'active' : '' }}"
                   data-tooltip="Payslips">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M6 3h9l4 4v14H6z"></path>
                            <path d="M14 3v5h5M9 12h6M9 16h6"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Payslips</span>
                </a>
            @endif

            @if(Route::has('payslips.payslip-emails.index'))
                <a href="{{ route('payslips.payslip-emails.index') }}"
                   class="kp-nav-item {{ request()->routeIs('payslips.payslip-emails.*') ? 'active' : '' }}"
                   data-tooltip="Email Payslips">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <path d="m3 7 9 6 9-6"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Email Payslips</span>
                </a>
            @endif

            @if(Route::has('mpesa-payments.index'))
                <a href="{{ route('mpesa-payments.index') }}"
                   class="kp-nav-item {{ request()->routeIs('mpesa-payments.*') ? 'active' : '' }}"
                   data-tooltip="M-Pesa Payments">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <path d="M3 10h18M7 15h4"></path>
                            <circle cx="17" cy="15" r="1"></circle>
                        </svg>
                    </span>
                    <span class="kp-nav-label">M-Pesa Payments</span>
                </a>
            @endif
        </div>

        {{-- STATUTORY --}}
        <div class="kp-nav-group kp-statutory-group">
            <div class="kp-nav-heading"><span>Statutory</span></div>

            @if(Route::has('paye-tax-bands.index'))
                <a href="{{ route('paye-tax-bands.index') }}"
                   class="kp-nav-item {{ request()->routeIs('paye-tax-bands.*') ? 'active' : '' }}"
                   data-tooltip="PAYE">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M5 3h14v18H5zM8 7h8M8 11h8M8 15h5"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">PAYE</span>
                </a>
            @endif

            @if(Route::has('nssf-rates.index'))
                <a href="{{ route('nssf-rates.index') }}"
                   class="kp-nav-item {{ request()->routeIs('nssf-rates.*') ? 'active' : '' }}"
                   data-tooltip="NSSF">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M12 3l8 4v5c0 4.5-3.4 7.8-8 9-4.6-1.2-8-4.5-8-9V7z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">NSSF</span>
                </a>
            @endif

            @if(Route::has('shif.index'))
                <a href="{{ route('shif.index') }}"
                   class="kp-nav-item {{ request()->routeIs('shif.*') ? 'active' : '' }}"
                   data-tooltip="SHA / SHIF">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M12 21s8-4.4 8-10V5l-8-3-8 3v6c0 5.6 8 10 8 10Z"></path>
                            <path d="M12 7v7M9.5 9.5h5"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">SHA / SHIF</span>
                </a>
            @endif

            @if(Route::has('housing-levies.index'))
                <a href="{{ route('housing-levies.index') }}"
                   class="kp-nav-item {{ request()->routeIs('housing-levies.*') ? 'active' : '' }}"
                   data-tooltip="Housing Levy">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M3 11l9-7 9 7M5 10v10h14V10M9 20v-6h6v6"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Housing Levy</span>
                </a>
            @endif

            @if(Route::has('nita-rates.index'))
                <a href="{{ route('nita-rates.index') }}"
                   class="kp-nav-item {{ request()->routeIs('nita-rates.*') ? 'active' : '' }}"
                   data-tooltip="NITA">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M8 12h8M12 8v8"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">NITA</span>
                </a>
            @endif

            @if(Route::has('pension-schemes.index'))
                <a href="{{ route('pension-schemes.index') }}"
                   class="kp-nav-item {{ request()->routeIs('pension-schemes.*') ? 'active' : '' }}"
                   data-tooltip="Pension">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M4 20h16M6 20V9M10 20V9M14 20V9M18 20V9M3 9h18L12 4z"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Pension</span>
                </a>
            @endif

            @if(Route::has('helb-deductions.index'))
                <a href="{{ route('helb-deductions.index') }}"
                   class="kp-nav-item {{ request()->routeIs('helb-deductions.*') ? 'active' : '' }}"
                   data-tooltip="HELB">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M3 10l9-6 9 6M5 10v8M9 10v8M15 10v8M19 10v8M3 18h18"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">HELB</span>
                </a>
            @endif

            {{-- STATUTORY RETURNS --}}
            @if(Route::has('statutory-returns.index'))
                <a href="{{ route('statutory-returns.index') }}"
                   class="kp-nav-item {{ request()->routeIs('statutory-returns.index', 'statutory-returns.show', 'statutory-returns.create', 'statutory-returns.edit', 'statutory-returns.update', 'statutory-returns.store') && request('return_type') !== 'paye' ? 'active' : '' }}"
                   data-tooltip="Statutory Returns"
                   aria-current="{{ request()->routeIs('statutory-returns.index', 'statutory-returns.show', 'statutory-returns.create', 'statutory-returns.edit') && request('return_type') !== 'paye' ? 'page' : 'false' }}">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M6 3h12v18H6zM9 7h6M9 11h6M9 15h3"></path>
                            <path d="m15 15 1.5 1.5L19 14"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Statutory Returns</span>
                </a>
            @endif

            {{-- P10 REVIEW --}}
            @if(Route::has('statutory-returns.p10-review.latest'))
                <a href="{{ route('statutory-returns.p10-review.latest') }}"
                   class="kp-nav-item {{ request()->routeIs('statutory-returns.p10-review*', 'statutory-returns.p10-employee.*', 'statutory-returns.p10-export-csv') ? 'active' : '' }}"
                   data-tooltip="P10 Review"
                   aria-current="{{ request()->routeIs('statutory-returns.p10-review*', 'statutory-returns.p10-employee.*', 'statutory-returns.p10-export-csv') ? 'page' : 'false' }}">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M6 3h12v18H6z"></path>
                            <path d="M9 7h6M9 11h6M9 15h3"></path>
                            <circle cx="17" cy="17" r="3"></circle>
                            <path d="m19.2 19.2 2 2"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">P10 Review</span>
                </a>
            @endif
        </div>

        {{-- REPORTS --}}
        <div class="kp-nav-group">
            <div class="kp-nav-heading"><span>Reports</span></div>

            @if(Route::has('reports.payroll-register.index'))
                <a href="{{ route('reports.payroll-register.index') }}"
                   class="kp-nav-item {{ request()->routeIs('reports.payroll-register.*') ? 'active' : '' }}"
                   data-tooltip="Payroll Register">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M5 3h14v18H5zM8 7h8M8 11h8M8 15h5"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Payroll Register</span>
                </a>
            @endif

            @if(Route::has('reports.p9a.index'))
                <a href="{{ route('reports.p9a.index') }}"
                   class="kp-nav-item {{ request()->routeIs('reports.p9a.*') ? 'active' : '' }}"
                   data-tooltip="P9A Tax Form"
                   aria-current="{{ request()->routeIs('reports.p9a.*') ? 'page' : 'false' }}">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M6 3h9l4 4v14H6z"></path>
                            <path d="M14 3v5h5"></path>
                            <path d="M9 12h6M9 15h6M9 18h4"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">P9A Tax Form</span>
                </a>
            @endif

            @if(Route::has('reports.salary.index'))
                <a href="{{ route('reports.salary.index') }}"
                   class="kp-nav-item {{ request()->routeIs('reports.salary.*') ? 'active' : '' }}"
                   data-tooltip="Salary Report">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M4 19V5M4 19h17M8 16v-4M12 16V8M16 16v-6M20 16V4"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Salary Report</span>
                </a>
            @endif

            @if(Route::has('reports.deductions.index'))
                <a href="{{ route('reports.deductions.index') }}"
                   class="kp-nav-item {{ request()->routeIs('reports.deductions.*') ? 'active' : '' }}"
                   data-tooltip="Deduction Report">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M4 4h16v16H4zM8 8h8M8 12h8M8 16h5"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Deduction Report</span>
                </a>
            @endif

            @if(Route::has('reports.employer-cost.index'))
                <a href="{{ route('reports.employer-cost.index') }}"
                   class="kp-nav-item {{ request()->routeIs('reports.employer-cost.*') ? 'active' : '' }}"
                   data-tooltip="Employer Cost Report">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M3 20h18M5 20V9M9 20V5M13 20v-8M17 20V3"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Employer Cost Report</span>
                </a>
            @endif

            @if(Route::has('reports.employee-payroll.index'))
                <a href="{{ route('reports.employee-payroll.index') }}"
                   class="kp-nav-item {{ request()->routeIs('reports.employee-payroll.*') ? 'active' : '' }}"
                   data-tooltip="Employee Payroll Report">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M2 21v-2a7 7 0 0 1 14 0v2M16 4a4 4 0 0 1 0 7.75M19 14a5 5 0 0 1 3 4.58V21"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Employee Payroll Report</span>
                </a>
            @endif

            @if(Route::has('reports.statutory.index'))
                <a href="{{ route('reports.statutory.index') }}"
                   class="kp-nav-item {{ request()->routeIs('reports.statutory.*') ? 'active' : '' }}"
                   data-tooltip="Statutory Reports">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M5 3h14v18H5zM8 7h8M8 11h8M8 15h4"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Statutory Reports</span>
                </a>
            @endif

            @if(Route::has('reports.payroll-history.index'))
                <a href="{{ route('reports.payroll-history.index') }}"
                   class="kp-nav-item {{ request()->routeIs('reports.payroll-history.*') ? 'active' : '' }}"
                   data-tooltip="Payroll History Report">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 7v5l3 2"></path>
                        </svg>
                    </span>
                    <span class="kp-nav-label">Payroll History Report</span>
                </a>
            @endif

            @if(Route::has('reports.mpesa-payments.index'))
                <a href="{{ route('reports.mpesa-payments.index') }}"
                   class="kp-nav-item {{ request()->routeIs('reports.mpesa-payments.*') ? 'active' : '' }}"
                   data-tooltip="M-Pesa Payments Report">
                    <span class="kp-nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <path d="M3 10h18M7 15h4"></path>
                            <circle cx="17" cy="15" r="1"></circle>
                        </svg>
                    </span>
                    <span class="kp-nav-label">M-Pesa Payments Report</span>
                </a>
            @endif
        </div>
    </div>

    {{-- SIDEBAR FOOTER --}}
    <div class="kp-sidebar-footer">
        <div class="kp-sidebar-user">
            <div class="kp-user-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </div>

            <div class="kp-user-details">
                <div class="kp-user-name">{{ auth()->user()->name ?? 'User' }}</div>
                <div class="kp-user-email">{{ auth()->user()->email ?? '' }}</div>
            </div>
        </div>

        @if(Route::has('profile.edit'))
            <a href="{{ route('profile.edit') }}"
               class="kp-profile-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
               data-tooltip="Profile">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                </svg>
                <span class="kp-nav-label">My Profile</span>
            </a>
        @endif

        @if(Route::has('logout'))
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="kp-profile-link kp-logout-button"
                        data-tooltip="Logout">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M10 17l5-5-5-5M15 12H3M21 19V5a2 2 0 0 0-2-2h-6"></path>
                    </svg>
                    <span class="kp-nav-label">Logout</span>
                </button>
            </form>
        @endif
    </div>
</nav>

<style>
    :root {
        --kp-theme: #0d4154;
        --kp-theme-dark: #083544;
        --kp-theme-light: #eaf3f6;
        --kp-sidebar-width: 252px;
        --kp-sidebar-collapsed: 76px;
        --kp-border: #dbe5e9;
        --kp-text: #24353b;
        --kp-muted: #718188;
    }

    .kp-sidebar,
    .kp-sidebar * {
        box-sizing: border-box;
    }

    .kp-sidebar {
        position: fixed;
        top: 0 !important;
        left: 0 !important;
        bottom: 0 !important;
        width: var(--kp-sidebar-width);
        height: 100vh;
        min-height: 100vh;
        margin: 0 !important;
        padding: 0 !important;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #fff;
        border: 0;
        border-right: 1px solid var(--kp-border);
        z-index: 1000;
        box-shadow: 4px 0 18px rgba(13, 65, 84, 0.045);
        transition: width 0.22s ease, transform 0.22s ease;
    }

    .kp-sidebar-header {
        width: 100%;
        min-height: 70px;
        height: 70px;
        flex: 0 0 70px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 0;
        padding: 0 13px 0 16px;
        border-bottom: 1px solid var(--kp-border);
        background: #fff;
    }

    .kp-brand {
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 0;
        padding: 0;
        text-decoration: none;
        color: var(--kp-theme);
    }

    .kp-brand-mark {
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        border-radius: 10px;
        color: #fff;
        background: var(--kp-theme);
        box-shadow: 0 5px 12px rgba(13, 65, 84, 0.18);
    }

    .kp-brand-mark svg {
        width: 22px;
        height: 22px;
        stroke-width: 1.7;
    }

    .kp-brand-text {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 1px;
    }

    .kp-brand-name {
        font-size: 16px;
        font-weight: 800;
        line-height: 1.2;
        white-space: nowrap;
    }

    .kp-brand-subtitle {
        color: var(--kp-muted);
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .kp-sidebar-toggle {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        padding: 0;
        border: 1px solid var(--kp-border);
        border-radius: 8px;
        color: var(--kp-theme);
        background: #fff;
        cursor: pointer;
        transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .kp-sidebar-toggle:hover {
        color: #fff;
        background: var(--kp-theme);
        border-color: var(--kp-theme);
    }

    .kp-sidebar-toggle svg {
        width: 18px;
        height: 18px;
        stroke-width: 2;
    }

    .kp-sidebar-scroll {
        flex: 1 1 auto;
        min-height: 0;
        width: 100%;
        overflow-y: auto;
        overflow-x: hidden;
        margin: 0;
        padding: 13px 10px 18px;
        scrollbar-width: thin;
        scrollbar-color: #cbd9de transparent;
    }

    .kp-sidebar-scroll::-webkit-scrollbar {
        width: 5px;
    }

    .kp-sidebar-scroll::-webkit-scrollbar-track {
        background: transparent;
    }

    .kp-sidebar-scroll::-webkit-scrollbar-thumb {
        background: #cbd9de;
        border-radius: 20px;
    }

    .kp-sidebar-scroll::-webkit-scrollbar-thumb:hover {
        background: #aebfc5;
    }

    .kp-nav-section {
        margin: 0 0 10px;
        padding: 0;
    }

    .kp-nav-group {
        margin: 16px 0 0;
        padding: 0;
    }

    .kp-nav-heading {
        margin: 0;
        padding: 0 11px 7px;
        color: #839197;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .kp-nav-item {
        position: relative;
        width: 100%;
        min-height: 43px;
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 3px 0;
        padding: 0 11px;
        color: #4a5b61;
        border: 0;
        border-radius: 9px;
        text-decoration: none;
        font-size: 16px;
        font-weight: 600;
        transition: background 0.18s ease, color 0.18s ease;
    }

    .kp-nav-item:hover {
        color: var(--kp-theme);
        background: #f0f6f8;
    }

    .kp-nav-item.active {
        color: #fff;
        background: var(--kp-theme);
        box-shadow: 0 5px 13px rgba(13, 65, 84, 0.16);
    }

    .kp-nav-item.active::before {
        content: "";
        position: absolute;
        left: 0;
        top: 8px;
        bottom: 8px;
        width: 3px;
        border-radius: 0 4px 4px 0;
        background: #fff;
    }

    .kp-nav-icon {
        width: 22px;
        height: 22px;
        flex: 0 0 22px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .kp-nav-icon svg {
        width: 19px;
        height: 19px;
        stroke-width: 1.75;
    }

    .kp-nav-label {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .kp-sidebar-footer {
        width: 100%;
        flex: 0 0 auto;
        margin: 0;
        padding: 10px;
        border-top: 1px solid var(--kp-border);
        background: #fff;
    }

    .kp-sidebar-user {
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        padding: 8px 7px 10px;
    }

    .kp-user-avatar {
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: #fff;
        background: var(--kp-theme);
        font-size: 14px;
        font-weight: 800;
    }

    .kp-user-details {
        min-width: 0;
    }

    .kp-user-name {
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .kp-user-email {
        margin-top: 2px;
        color: var(--kp-muted);
        font-size: 11px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .kp-profile-link {
        position: relative;
        width: 100%;
        min-height: 40px;
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 0;
        padding: 0 11px;
        border: 0;
        border-radius: 8px;
        color: #52636a;
        background: transparent;
        text-decoration: none;
        font-family: inherit;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.18s ease, color 0.18s ease;
    }

    .kp-profile-link:hover {
        color: var(--kp-theme);
        background: #f0f6f8;
    }

    .kp-profile-link.active {
        color: #fff;
        background: var(--kp-theme);
    }

    .kp-profile-link svg {
        width: 19px;
        height: 19px;
        flex: 0 0 19px;
        stroke-width: 1.8;
    }

    .kp-logout-button {
        margin-top: 2px;
        text-align: left;
    }

    .kp-sidebar button {
        font-family: inherit;
    }

    /* COLLAPSED SIDEBAR */
    body.kp-sidebar-collapsed .kp-sidebar {
        width: var(--kp-sidebar-collapsed);
    }

    body.kp-sidebar-collapsed .kp-brand-text,
    body.kp-sidebar-collapsed .kp-nav-label,
    body.kp-sidebar-collapsed .kp-nav-heading,
    body.kp-sidebar-collapsed .kp-user-details {
        display: none;
    }

    body.kp-sidebar-collapsed .kp-sidebar-header {
        justify-content: center;
        padding: 0 9px;
    }

    body.kp-sidebar-collapsed .kp-brand {
        justify-content: center;
    }

    body.kp-sidebar-collapsed .kp-sidebar-toggle {
        position: absolute;
        right: -14px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 3px 10px rgba(13, 65, 84, 0.12);
    }

    body.kp-sidebar-collapsed .kp-sidebar-toggle svg {
        transform: rotate(180deg);
    }

    body.kp-sidebar-collapsed .kp-sidebar-scroll {
        padding-left: 9px;
        padding-right: 9px;
    }

    body.kp-sidebar-collapsed .kp-nav-item {
        justify-content: center;
        padding: 0;
    }

    body.kp-sidebar-collapsed .kp-nav-item.active::before {
        display: none;
    }

    body.kp-sidebar-collapsed .kp-sidebar-user {
        justify-content: center;
        padding-left: 0;
        padding-right: 0;
    }

    body.kp-sidebar-collapsed .kp-profile-link {
        justify-content: center;
        padding-left: 0;
        padding-right: 0;
    }

    /* TOOLTIPS */
    body.kp-sidebar-collapsed .kp-nav-item[data-tooltip]::after,
    body.kp-sidebar-collapsed .kp-profile-link[data-tooltip]::after {
        content: attr(data-tooltip);
        position: absolute;
        left: calc(100% + 12px);
        top: 50%;
        transform: translateY(-50%);
        padding: 7px 10px;
        border-radius: 6px;
        color: #fff;
        background: var(--kp-theme-dark);
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.15s ease;
        z-index: 2000;
    }

    body.kp-sidebar-collapsed .kp-nav-item[data-tooltip]:hover::after,
    body.kp-sidebar-collapsed .kp-profile-link[data-tooltip]:hover::after {
        opacity: 1;
    }

    /* MOBILE */
    @media (max-width: 900px) {
        .kp-sidebar {
            width: var(--kp-sidebar-width);
            height: 100vh;
            min-height: 100vh;
            transform: translateX(-100%);
            box-shadow: 8px 0 25px rgba(0, 0, 0, 0.12);
        }

        body.kp-mobile-sidebar-open .kp-sidebar {
            transform: translateX(0);
        }

        body.kp-sidebar-collapsed .kp-sidebar {
            width: var(--kp-sidebar-width);
        }

        body.kp-sidebar-collapsed .kp-brand-text,
        body.kp-sidebar-collapsed .kp-nav-label,
        body.kp-sidebar-collapsed .kp-nav-heading,
        body.kp-sidebar-collapsed .kp-user-details {
            display: block;
        }

        body.kp-sidebar-collapsed .kp-sidebar-header {
            justify-content: space-between;
            padding: 0 13px 0 16px;
        }

        body.kp-sidebar-collapsed .kp-sidebar-toggle {
            position: static;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            box-shadow: none;
        }

        body.kp-sidebar-collapsed .kp-sidebar-toggle svg {
            transform: none;
        }

        body.kp-sidebar-collapsed .kp-nav-item {
            justify-content: flex-start;
            padding: 0 11px;
        }

        body.kp-sidebar-collapsed .kp-sidebar-user {
            justify-content: flex-start;
            padding: 8px 7px 10px;
        }

        body.kp-sidebar-collapsed .kp-profile-link {
            justify-content: flex-start;
            padding-left: 11px;
            padding-right: 11px;
        }

        body.kp-sidebar-collapsed .kp-nav-item[data-tooltip]::after,
        body.kp-sidebar-collapsed .kp-profile-link[data-tooltip]::after {
            display: none;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const body = document.body;
        const sidebar = document.getElementById('kpSidebar');
        const toggle = document.getElementById('kpSidebarToggle');
        const storageKey = 'dieteraiPayrollSidebarCollapsed';

        if (!sidebar || !toggle) {
            return;
        }

        try {
            const savedState = localStorage.getItem(storageKey);

            if (savedState === 'true' && window.innerWidth > 900) {
                body.classList.add('kp-sidebar-collapsed');
            }
        } catch (error) {
            // Continue normally if localStorage is unavailable.
        }

        toggle.addEventListener('click', function () {
            if (window.innerWidth <= 900) {
                body.classList.toggle('kp-mobile-sidebar-open');
                return;
            }

            body.classList.toggle('kp-sidebar-collapsed');

            try {
                localStorage.setItem(
                    storageKey,
                    body.classList.contains('kp-sidebar-collapsed') ? 'true' : 'false'
                );
            } catch (error) {
                // Continue without persistence if localStorage is unavailable.
            }
        });

        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 900) {
                    body.classList.remove('kp-mobile-sidebar-open');
                }
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 900) {
                body.classList.remove('kp-mobile-sidebar-open');
            }
        });
    });
</script>