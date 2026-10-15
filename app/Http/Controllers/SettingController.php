<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSettingRequest;
use App\Models\Company;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SettingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Settings Definitions
    |--------------------------------------------------------------------------
    |
    | This is the central definition for all configurable company settings.
    |
    | Company identity remains in the companies table.
    | Statutory rates, bands, thresholds and effective dates will eventually
    | be managed by the dedicated Statutory Rules module.
    |
    */

    protected function settingDefinitions(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | Payroll
            |--------------------------------------------------------------------------
            */

            'payroll_frequency' => [
                'default' => 'monthly',
                'type' => Setting::TYPE_STRING,
                'category' => Setting::CATEGORY_PAYROLL,
                'description' => 'Default payroll processing frequency.',
            ],

            'payroll_processing_day' => [
                'default' => 25,
                'type' => Setting::TYPE_INTEGER,
                'category' => Setting::CATEGORY_PAYROLL,
                'description' => 'Default day of the month for payroll processing.',
            ],

            'default_working_days' => [
                'default' => 26,
                'type' => Setting::TYPE_DECIMAL,
                'category' => Setting::CATEGORY_PAYROLL,
                'description' => 'Default working days used for payroll calculations.',
            ],

            'default_working_hours' => [
                'default' => 8,
                'type' => Setting::TYPE_DECIMAL,
                'category' => Setting::CATEGORY_PAYROLL,
                'description' => 'Default working hours per working day.',
            ],

            'payroll_approval_required' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_PAYROLL,
                'description' => 'Require payroll approval before posting.',
            ],

            'payroll_locking_required' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_PAYROLL,
                'description' => 'Lock posted payroll periods against unauthorized changes.',
            ],

            'payroll_reversal_allowed' => [
                'default' => false,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_PAYROLL,
                'description' => 'Allow authorized users to reverse posted payroll.',
            ],

            /*
            |--------------------------------------------------------------------------
            | Payslips
            |--------------------------------------------------------------------------
            */

            'payslip_prefix' => [
                'default' => 'PS',
                'type' => Setting::TYPE_STRING,
                'category' => Setting::CATEGORY_PAYSLIP,
                'description' => 'Prefix used when generating payslip numbers.',
            ],

            'payslip_numbering' => [
                'default' => 'sequential',
                'type' => Setting::TYPE_STRING,
                'category' => Setting::CATEGORY_PAYSLIP,
                'description' => 'Method used to generate payslip numbers.',
            ],

            'payslip_show_employer_contributions' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_PAYSLIP,
                'description' => 'Show employer contributions on payslips.',
            ],

            'payslip_show_statutory_details' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_PAYSLIP,
                'description' => 'Show statutory deduction details on payslips.',
            ],

            'payslip_email_enabled' => [
                'default' => false,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_PAYSLIP,
                'description' => 'Allow payslips to be sent by email.',
            ],

            'payslip_footer' => [
                'default' => 'This payslip is system generated and should be retained for your records.',
                'type' => Setting::TYPE_TEXT,
                'category' => Setting::CATEGORY_PAYSLIP,
                'description' => 'Footer displayed on generated payslips.',
            ],

            /*
            |--------------------------------------------------------------------------
            | Statutory Processing
            |--------------------------------------------------------------------------
            |
            | These settings only enable or disable statutory processing.
            | Actual statutory rates, bands, thresholds and effective dates
            | belong to the Statutory Rules module.
            |
            */

            'paye_enabled' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_STATUTORY,
                'description' => 'Enable PAYE processing.',
            ],

            'nssf_enabled' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_STATUTORY,
                'description' => 'Enable NSSF processing.',
            ],

            'shif_enabled' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_STATUTORY,
                'description' => 'Enable SHIF processing.',
            ],

            'housing_levy_enabled' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_STATUTORY,
                'description' => 'Enable Affordable Housing Levy processing.',
            ],

            'nita_enabled' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_STATUTORY,
                'description' => 'Enable NITA employer contribution processing.',
            ],

            'pension_enabled' => [
                'default' => false,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_STATUTORY,
                'description' => 'Enable pension contribution processing.',
            ],

            'helb_enabled' => [
                'default' => false,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_STATUTORY,
                'description' => 'Enable HELB deduction processing.',
            ],

            /*
            |--------------------------------------------------------------------------
            | Human Resources & Leave
            |--------------------------------------------------------------------------
            */

            'employee_number_prefix' => [
                'default' => 'EMP',
                'type' => Setting::TYPE_STRING,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Prefix used when generating employee numbers.',
            ],

            'require_department' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Require employees to be assigned to a department.',
            ],

            'require_position' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Require employees to be assigned to a position.',
            ],

            'require_kra_pin' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Require a KRA PIN when registering employees.',
            ],

            'require_nssf_number' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Require an NSSF number when registering employees.',
            ],

            'require_sha_number' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Require a SHA number when registering employees.',
            ],

            'require_bank_details' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Require employee payment details.',
            ],

            'leave_enabled' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Enable leave management.',
            ],

            'leave_approval_required' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Require approval before leave requests are confirmed.',
            ],

            'annual_leave_days' => [
                'default' => 21,
                'type' => Setting::TYPE_DECIMAL,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Default company annual leave configuration.',
            ],

            'sick_leave_days' => [
                'default' => 14,
                'type' => Setting::TYPE_DECIMAL,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Default company sick leave configuration.',
            ],

            'maternity_leave_days' => [
                'default' => 91,
                'type' => Setting::TYPE_INTEGER,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Default company maternity leave configuration.',
            ],

            'paternity_leave_days' => [
                'default' => 14,
                'type' => Setting::TYPE_INTEGER,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Default company paternity leave configuration.',
            ],

            'carry_forward_leave' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Allow unused leave to be carried forward according to company policy.',
            ],

            'maximum_carry_forward_days' => [
                'default' => 10,
                'type' => Setting::TYPE_INTEGER,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Maximum company-configured leave carry-forward days.',
            ],

            'leave_accrual_method' => [
                'default' => 'annual',
                'type' => Setting::TYPE_STRING,
                'category' => Setting::CATEGORY_HR,
                'description' => 'Method used for calculating company leave accrual.',
            ],

            /*
            |--------------------------------------------------------------------------
            | Notifications
            |--------------------------------------------------------------------------
            */

            'notification_payroll_completed' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_NOTIFICATIONS,
                'description' => 'Notify administrators when payroll processing is completed.',
            ],

            'notification_payroll_approval' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_NOTIFICATIONS,
                'description' => 'Notify authorized users when payroll requires approval.',
            ],

            'notification_payslip_email' => [
                'default' => false,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_NOTIFICATIONS,
                'description' => 'Enable employee payslip email notifications.',
            ],

            'notification_statutory_deadlines' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_NOTIFICATIONS,
                'description' => 'Notify administrators about statutory deadlines.',
            ],

            'notification_leave_requests' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_NOTIFICATIONS,
                'description' => 'Notify authorized users about leave requests.',
            ],

            'notification_employee_updates' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_NOTIFICATIONS,
                'description' => 'Notify authorized users about important employee changes.',
            ],

            'notification_login_activity' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_NOTIFICATIONS,
                'description' => 'Notify administrators about important login activity.',
            ],

            'notification_system_alerts' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_NOTIFICATIONS,
                'description' => 'Enable important system alert notifications.',
            ],

            /*
            |--------------------------------------------------------------------------
            | Security
            |--------------------------------------------------------------------------
            */

            'security_session_timeout' => [
                'default' => 120,
                'type' => Setting::TYPE_INTEGER,
                'category' => Setting::CATEGORY_SECURITY,
                'description' => 'Session timeout in minutes.',
            ],

            'security_max_login_attempts' => [
                'default' => 5,
                'type' => Setting::TYPE_INTEGER,
                'category' => Setting::CATEGORY_SECURITY,
                'description' => 'Maximum failed login attempts before temporary lockout.',
            ],

            'security_lockout_duration' => [
                'default' => 15,
                'type' => Setting::TYPE_INTEGER,
                'category' => Setting::CATEGORY_SECURITY,
                'description' => 'Account lockout duration in minutes.',
            ],

            'security_password_expiry_days' => [
                'default' => 0,
                'type' => Setting::TYPE_INTEGER,
                'category' => Setting::CATEGORY_SECURITY,
                'description' => 'Number of days before a password must be changed. Use 0 to disable expiry.',
            ],

            'security_min_password_length' => [
                'default' => 8,
                'type' => Setting::TYPE_INTEGER,
                'category' => Setting::CATEGORY_SECURITY,
                'description' => 'Minimum required password length.',
            ],

            'security_require_uppercase' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_SECURITY,
                'description' => 'Require at least one uppercase character in passwords.',
            ],

            'security_require_lowercase' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_SECURITY,
                'description' => 'Require at least one lowercase character in passwords.',
            ],

            'security_require_number' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_SECURITY,
                'description' => 'Require at least one number in passwords.',
            ],

            'security_require_special_character' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_SECURITY,
                'description' => 'Require at least one special character in passwords.',
            ],

            'security_two_factor_enabled' => [
                'default' => false,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_SECURITY,
                'description' => 'Enable two-factor authentication when supported.',
            ],

            'security_login_notification' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_SECURITY,
                'description' => 'Notify users about relevant login activity.',
            ],

            'security_audit_logging' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_SECURITY,
                'description' => 'Enable security-related audit logging.',
            ],

            'security_force_password_change' => [
                'default' => false,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_SECURITY,
                'description' => 'Force users to change their password when required by the system.',
            ],

            /*
            |--------------------------------------------------------------------------
            | System
            |--------------------------------------------------------------------------
            */

            'date_format' => [
                'default' => 'd/m/Y',
                'type' => Setting::TYPE_STRING,
                'category' => Setting::CATEGORY_SYSTEM,
                'description' => 'Default date format used throughout the application.',
            ],

            'time_format' => [
                'default' => 'H:i',
                'type' => Setting::TYPE_STRING,
                'category' => Setting::CATEGORY_SYSTEM,
                'description' => 'Default time format used throughout the application.',
            ],

            'timezone' => [
                'default' => 'Africa/Nairobi',
                'type' => Setting::TYPE_STRING,
                'category' => Setting::CATEGORY_SYSTEM,
                'description' => 'Company timezone used for payroll processing and timestamps.',
            ],

            'currency' => [
                'default' => 'KES',
                'type' => Setting::TYPE_STRING,
                'category' => Setting::CATEGORY_SYSTEM,
                'description' => 'Default payroll currency.',
            ],

            'system_maintenance_mode' => [
                'default' => false,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_SYSTEM,
                'description' => 'Enable application maintenance mode.',
            ],

            'system_debug_mode' => [
                'default' => false,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_SYSTEM,
                'description' => 'Enable application debug mode. This should normally remain disabled in production.',
            ],

            'system_activity_logging' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_SYSTEM,
                'description' => 'Enable general system activity logging.',
            ],

            'system_auto_backup' => [
                'default' => true,
                'type' => Setting::TYPE_BOOLEAN,
                'category' => Setting::CATEGORY_SYSTEM,
                'description' => 'Enable scheduled system backup processing when backup infrastructure is configured.',
            ],

            'system_backup_frequency' => [
                'default' => 'daily',
                'type' => Setting::TYPE_STRING,
                'category' => Setting::CATEGORY_SYSTEM,
                'description' => 'Default system backup frequency.',
            ],

            'system_default_language' => [
                'default' => 'en',
                'type' => Setting::TYPE_STRING,
                'category' => Setting::CATEGORY_SYSTEM,
                'description' => 'Default application language.',
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

    public function index(): View
    {
        $this->ensureAdministrator();

        $company = $this->currentCompany();

        $definitions = $this->settingDefinitions();

        $settings = Setting::query()
            ->forCompany($company->id)
            ->get()
            ->keyBy('key');

        /*
        |--------------------------------------------------------------------------
        | Configured Settings
        |--------------------------------------------------------------------------
        |
        | Provide every defined setting to the view. If a setting has not yet
        | been saved, the Blade view can safely fall back to its definition
        | default.
        |
        */

        $configuredSettings = collect();

        foreach ($definitions as $key => $definition) {
            $configuredSettings->put(
                $key,
                $settings->get($key)
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Grouped Definitions
        |--------------------------------------------------------------------------
        */

        $groupedDefinitions = collect($definitions)
            ->groupBy('category');

        return view('settings.index', [
            'company' => $company,
            'settings' => $settings,
            'configuredSettings' => $configuredSettings,
            'definitions' => $definitions,
            'groupedDefinitions' => $groupedDefinitions,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update(
        UpdateSettingRequest $request
    ): RedirectResponse {
        $this->ensureAdministrator();

        $company = $this->currentCompany();

        $validated = $request->validated();

        $definitions = $this->settingDefinitions();

        DB::transaction(function () use (
            $company,
            $validated,
            $definitions
        ): void {
            foreach ($definitions as $key => $definition) {
                /*
                |--------------------------------------------------------------------------
                | Resolve Value
                |--------------------------------------------------------------------------
                |
                | Checkbox values are normalized by UpdateSettingRequest.
                | If a setting is not present in the validated payload,
                | use the central definition default.
                |
                */

                $value = array_key_exists($key, $validated)
                    ? $validated[$key]
                    : $definition['default'];

                Setting::setValue(
                    companyId: $company->id,
                    key: $key,
                    value: $value,
                    type: $definition['type'],
                    category: $definition['category'],
                    description: $definition['description']
                );
            }
        });

        return redirect()
            ->route('settings.index')
            ->with(
                'success',
                'Company settings were updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Current Company
    |--------------------------------------------------------------------------
    */

    protected function currentCompany(): Company
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Assigned Company
        |--------------------------------------------------------------------------
        |
        | Company administrators are restricted to their own active company.
        |
        */

        if ($user && $user->company_id) {
            return Company::query()
                ->whereKey($user->company_id)
                ->where('is_active', true)
                ->firstOrFail();
        }

        /*
        |--------------------------------------------------------------------------
        | Super Administrator Fallback
        |--------------------------------------------------------------------------
        |
        | Until the commercial multi-company company-switching interface
        | exists, a super administrator without an assigned company works
        | with the first active company.
        |
        */

        return Company::query()
            ->active()
            ->orderBy('id')
            ->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization
    |--------------------------------------------------------------------------
    */

    protected function ensureAdministrator(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->isAdministrator(),
            403,
            'You are not authorized to manage company settings.'
        );
    }
}