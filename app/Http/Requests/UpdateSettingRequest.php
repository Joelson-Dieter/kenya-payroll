<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSettingRequest extends FormRequest
{
    /**
     * Determine whether the authenticated user may update settings.
     */
    public function authorize(): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->isAdministrator();
    }

    /**
     * Validation rules for all company settings.
     */
    public function rules(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | Payroll Settings
            |--------------------------------------------------------------------------
            */

            'payroll_frequency' => [
                'required',
                Rule::in([
                    'monthly',
                    'bi_monthly',
                    'weekly',
                    'bi_weekly',
                ]),
            ],

            'payroll_processing_day' => [
                'required',
                'integer',
                'min:1',
                'max:31',
            ],

            'default_working_days' => [
                'required',
                'numeric',
                'min:1',
                'max:31',
            ],

            'default_working_hours' => [
                'required',
                'numeric',
                'min:1',
                'max:24',
            ],

            'payroll_approval_required' => [
                'nullable',
                'boolean',
            ],

            'payroll_locking_required' => [
                'nullable',
                'boolean',
            ],

            'payroll_reversal_allowed' => [
                'nullable',
                'boolean',
            ],


            /*
            |--------------------------------------------------------------------------
            | Payslip Settings
            |--------------------------------------------------------------------------
            */

            'payslip_prefix' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Za-z0-9\-_]+$/',
            ],

            'payslip_numbering' => [
                'required',
                Rule::in([
                    'sequential',
                    'period_sequential',
                    'employee_based',
                ]),
            ],

            'payslip_show_employer_contributions' => [
                'nullable',
                'boolean',
            ],

            'payslip_show_statutory_details' => [
                'nullable',
                'boolean',
            ],

            'payslip_email_enabled' => [
                'nullable',
                'boolean',
            ],

            'payslip_footer' => [
                'nullable',
                'string',
                'max:2000',
            ],


            /*
            |--------------------------------------------------------------------------
            | Statutory Settings
            |--------------------------------------------------------------------------
            |
            | These settings only enable or disable statutory processing.
            | Actual statutory rates, bands, thresholds and effective dates
            | belong in the dedicated Statutory Rules module.
            |
            */

            'paye_enabled' => [
                'nullable',
                'boolean',
            ],

            'nssf_enabled' => [
                'nullable',
                'boolean',
            ],

            'shif_enabled' => [
                'nullable',
                'boolean',
            ],

            'housing_levy_enabled' => [
                'nullable',
                'boolean',
            ],

            'nita_enabled' => [
                'nullable',
                'boolean',
            ],

            'pension_enabled' => [
                'nullable',
                'boolean',
            ],

            'helb_enabled' => [
                'nullable',
                'boolean',
            ],


            /*
            |--------------------------------------------------------------------------
            | Human Resources & Leave Settings
            |--------------------------------------------------------------------------
            */

            'employee_number_prefix' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Za-z0-9\-_]+$/',
            ],

            'require_department' => [
                'nullable',
                'boolean',
            ],

            'require_position' => [
                'nullable',
                'boolean',
            ],

            'require_kra_pin' => [
                'nullable',
                'boolean',
            ],

            'require_nssf_number' => [
                'nullable',
                'boolean',
            ],

            'require_sha_number' => [
                'nullable',
                'boolean',
            ],

            'require_bank_details' => [
                'nullable',
                'boolean',
            ],

            'leave_enabled' => [
                'nullable',
                'boolean',
            ],

            'leave_approval_required' => [
                'nullable',
                'boolean',
            ],

            'annual_leave_days' => [
                'required',
                'numeric',
                'min:0',
                'max:366',
            ],

            'sick_leave_days' => [
                'required',
                'numeric',
                'min:0',
                'max:366',
            ],

            'maternity_leave_days' => [
                'required',
                'integer',
                'min:0',
                'max:366',
            ],

            'paternity_leave_days' => [
                'required',
                'integer',
                'min:0',
                'max:366',
            ],

            'carry_forward_leave' => [
                'nullable',
                'boolean',
            ],

            'maximum_carry_forward_days' => [
                'required',
                'integer',
                'min:0',
                'max:366',
            ],

            'leave_accrual_method' => [
                'required',
                Rule::in([
                    'annual',
                    'monthly',
                    'none',
                ]),
            ],


            /*
            |--------------------------------------------------------------------------
            | Notification Settings
            |--------------------------------------------------------------------------
            */

            'notification_payroll_completed' => [
                'nullable',
                'boolean',
            ],

            'notification_payroll_approval' => [
                'nullable',
                'boolean',
            ],

            'notification_payslip_email' => [
                'nullable',
                'boolean',
            ],

            'notification_statutory_deadlines' => [
                'nullable',
                'boolean',
            ],

            'notification_leave_requests' => [
                'nullable',
                'boolean',
            ],

            'notification_employee_updates' => [
                'nullable',
                'boolean',
            ],

            'notification_login_activity' => [
                'nullable',
                'boolean',
            ],

            'notification_system_alerts' => [
                'nullable',
                'boolean',
            ],


            /*
            |--------------------------------------------------------------------------
            | Security Settings
            |--------------------------------------------------------------------------
            */

            'security_session_timeout' => [
                'required',
                'integer',
                'min:5',
                'max:1440',
            ],

            'security_max_login_attempts' => [
                'required',
                'integer',
                'min:3',
                'max:20',
            ],

            'security_lockout_duration' => [
                'required',
                'integer',
                'min:1',
                'max:1440',
            ],

            'security_password_expiry_days' => [
                'required',
                'integer',
                'min:0',
                'max:3650',
            ],

            'security_min_password_length' => [
                'required',
                'integer',
                'min:8',
                'max:128',
            ],

            'security_require_uppercase' => [
                'nullable',
                'boolean',
            ],

            'security_require_lowercase' => [
                'nullable',
                'boolean',
            ],

            'security_require_number' => [
                'nullable',
                'boolean',
            ],

            'security_require_special_character' => [
                'nullable',
                'boolean',
            ],

            'security_two_factor_enabled' => [
                'nullable',
                'boolean',
            ],

            'security_login_notification' => [
                'nullable',
                'boolean',
            ],

            'security_audit_logging' => [
                'nullable',
                'boolean',
            ],

            'security_force_password_change' => [
                'nullable',
                'boolean',
            ],


            /*
            |--------------------------------------------------------------------------
            | System Settings
            |--------------------------------------------------------------------------
            */

            'date_format' => [
                'required',
                Rule::in([
                    'd/m/Y',
                    'd-m-Y',
                    'Y-m-d',
                    'm/d/Y',
                ]),
            ],

            'time_format' => [
                'required',
                Rule::in([
                    'H:i',
                    'H:i:s',
                    'h:i A',
                ]),
            ],

            'timezone' => [
                'required',
                'string',
                'max:100',
                Rule::in([
                    'Africa/Nairobi',
                    'UTC',
                    'Africa/Kampala',
                    'Africa/Dar_es_Salaam',
                    'Africa/Addis_Ababa',
                ]),
            ],

            'currency' => [
                'required',
                'string',
                'size:3',
                'regex:/^[A-Z]{3}$/',
            ],

            'system_maintenance_mode' => [
                'nullable',
                'boolean',
            ],

            'system_debug_mode' => [
                'nullable',
                'boolean',
            ],

            'system_activity_logging' => [
                'nullable',
                'boolean',
            ],

            'system_auto_backup' => [
                'nullable',
                'boolean',
            ],

            'system_backup_frequency' => [
                'required',
                Rule::in([
                    'daily',
                    'weekly',
                    'monthly',
                ]),
            ],

            'system_default_language' => [
                'required',
                Rule::in([
                    'en',
                ]),
            ],
        ];
    }

    /**
     * Normalize submitted values before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            /*
            |--------------------------------------------------------------------------
            | Payroll
            |--------------------------------------------------------------------------
            */

            'payroll_frequency' => $this->filled('payroll_frequency')
                ? strtolower(trim((string) $this->payroll_frequency))
                : $this->payroll_frequency,

            /*
            |--------------------------------------------------------------------------
            | Payslips
            |--------------------------------------------------------------------------
            */

            'payslip_prefix' => $this->filled('payslip_prefix')
                ? strtoupper(trim((string) $this->payslip_prefix))
                : $this->payslip_prefix,

            'payslip_footer' => $this->filled('payslip_footer')
                ? trim((string) $this->payslip_footer)
                : $this->payslip_footer,

            /*
            |--------------------------------------------------------------------------
            | Human Resources
            |--------------------------------------------------------------------------
            */

            'employee_number_prefix' => $this->filled('employee_number_prefix')
                ? strtoupper(trim((string) $this->employee_number_prefix))
                : $this->employee_number_prefix,

            'leave_accrual_method' => $this->filled('leave_accrual_method')
                ? strtolower(trim((string) $this->leave_accrual_method))
                : $this->leave_accrual_method,

            /*
            |--------------------------------------------------------------------------
            | System
            |--------------------------------------------------------------------------
            */

            'currency' => $this->filled('currency')
                ? strtoupper(trim((string) $this->currency))
                : $this->currency,

            'timezone' => $this->filled('timezone')
                ? trim((string) $this->timezone)
                : $this->timezone,

            'date_format' => $this->filled('date_format')
                ? trim((string) $this->date_format)
                : $this->date_format,

            'time_format' => $this->filled('time_format')
                ? trim((string) $this->time_format)
                : $this->time_format,

            'system_default_language' => $this->filled('system_default_language')
                ? strtolower(trim((string) $this->system_default_language))
                : $this->system_default_language,
        ]);
    }

    /**
     * Normalize checkbox values.
     *
     * HTML checkboxes are omitted completely when unchecked.
     * Every boolean setting therefore receives an explicit false.
     */
    protected function passedValidation(): void
    {
        $booleanFields = [

            /*
            |--------------------------------------------------------------------------
            | Payroll
            |--------------------------------------------------------------------------
            */

            'payroll_approval_required',
            'payroll_locking_required',
            'payroll_reversal_allowed',

            /*
            |--------------------------------------------------------------------------
            | Payslips
            |--------------------------------------------------------------------------
            */

            'payslip_show_employer_contributions',
            'payslip_show_statutory_details',
            'payslip_email_enabled',

            /*
            |--------------------------------------------------------------------------
            | Statutory
            |--------------------------------------------------------------------------
            */

            'paye_enabled',
            'nssf_enabled',
            'shif_enabled',
            'housing_levy_enabled',
            'nita_enabled',
            'pension_enabled',
            'helb_enabled',

            /*
            |--------------------------------------------------------------------------
            | Human Resources & Leave
            |--------------------------------------------------------------------------
            */

            'require_department',
            'require_position',
            'require_kra_pin',
            'require_nssf_number',
            'require_sha_number',
            'require_bank_details',

            'leave_enabled',
            'leave_approval_required',
            'carry_forward_leave',

            /*
            |--------------------------------------------------------------------------
            | Notifications
            |--------------------------------------------------------------------------
            */

            'notification_payroll_completed',
            'notification_payroll_approval',
            'notification_payslip_email',
            'notification_statutory_deadlines',
            'notification_leave_requests',
            'notification_employee_updates',
            'notification_login_activity',
            'notification_system_alerts',

            /*
            |--------------------------------------------------------------------------
            | Security
            |--------------------------------------------------------------------------
            */

            'security_require_uppercase',
            'security_require_lowercase',
            'security_require_number',
            'security_require_special_character',
            'security_two_factor_enabled',
            'security_login_notification',
            'security_audit_logging',
            'security_force_password_change',

            /*
            |--------------------------------------------------------------------------
            | System
            |--------------------------------------------------------------------------
            */

            'system_maintenance_mode',
            'system_debug_mode',
            'system_activity_logging',
            'system_auto_backup',
        ];

        $data = [];

        foreach ($booleanFields as $field) {
            $data[$field] = $this->boolean($field);
        }

        $this->merge($data);
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | Payroll
            |--------------------------------------------------------------------------
            */

            'payroll_frequency.required' =>
                'Please select the payroll frequency.',

            'payroll_frequency.in' =>
                'Please select a valid payroll frequency.',

            'payroll_processing_day.required' =>
                'Please specify the payroll processing day.',

            'payroll_processing_day.integer' =>
                'The payroll processing day must be a whole number.',

            'payroll_processing_day.min' =>
                'The payroll processing day must be between 1 and 31.',

            'payroll_processing_day.max' =>
                'The payroll processing day must be between 1 and 31.',

            'default_working_days.required' =>
                'Please specify the default number of working days.',

            'default_working_days.numeric' =>
                'Working days must be a valid number.',

            'default_working_days.min' =>
                'Working days must be at least 1.',

            'default_working_days.max' =>
                'Working days cannot exceed 31.',

            'default_working_hours.required' =>
                'Please specify the default working hours.',

            'default_working_hours.numeric' =>
                'Working hours must be a valid number.',

            'default_working_hours.min' =>
                'Working hours must be at least 1.',

            'default_working_hours.max' =>
                'Working hours cannot exceed 24.',


            /*
            |--------------------------------------------------------------------------
            | Payslips
            |--------------------------------------------------------------------------
            */

            'payslip_prefix.required' =>
                'Please enter a payslip prefix.',

            'payslip_prefix.max' =>
                'The payslip prefix cannot exceed 20 characters.',

            'payslip_prefix.regex' =>
                'The payslip prefix may contain only letters, numbers, hyphens and underscores.',

            'payslip_numbering.in' =>
                'Please select a valid payslip numbering method.',

            'payslip_footer.max' =>
                'The payslip footer cannot exceed 2,000 characters.',


            /*
            |--------------------------------------------------------------------------
            | Human Resources & Leave
            |--------------------------------------------------------------------------
            */

            'employee_number_prefix.required' =>
                'Please enter an employee number prefix.',

            'employee_number_prefix.max' =>
                'The employee number prefix cannot exceed 20 characters.',

            'employee_number_prefix.regex' =>
                'The employee number prefix may contain only letters, numbers, hyphens and underscores.',

            'annual_leave_days.required' =>
                'Please specify the default annual leave entitlement.',

            'annual_leave_days.numeric' =>
                'Annual leave entitlement must be a valid number.',

            'annual_leave_days.min' =>
                'Annual leave entitlement cannot be negative.',

            'annual_leave_days.max' =>
                'Annual leave entitlement cannot exceed 366 days.',

            'sick_leave_days.required' =>
                'Please specify the default sick leave entitlement.',

            'sick_leave_days.numeric' =>
                'Sick leave entitlement must be a valid number.',

            'sick_leave_days.min' =>
                'Sick leave entitlement cannot be negative.',

            'sick_leave_days.max' =>
                'Sick leave entitlement cannot exceed 366 days.',

            'maternity_leave_days.required' =>
                'Please specify the default maternity leave entitlement.',

            'maternity_leave_days.integer' =>
                'Maternity leave entitlement must be a whole number.',

            'maternity_leave_days.min' =>
                'Maternity leave entitlement cannot be negative.',

            'maternity_leave_days.max' =>
                'Maternity leave entitlement cannot exceed 366 days.',

            'paternity_leave_days.required' =>
                'Please specify the default paternity leave entitlement.',

            'paternity_leave_days.integer' =>
                'Paternity leave entitlement must be a whole number.',

            'paternity_leave_days.min' =>
                'Paternity leave entitlement cannot be negative.',

            'paternity_leave_days.max' =>
                'Paternity leave entitlement cannot exceed 366 days.',

            'maximum_carry_forward_days.required' =>
                'Please specify the maximum leave days that may be carried forward.',

            'maximum_carry_forward_days.integer' =>
                'Maximum carry-forward days must be a whole number.',

            'maximum_carry_forward_days.min' =>
                'Maximum carry-forward days cannot be negative.',

            'maximum_carry_forward_days.max' =>
                'Maximum carry-forward days cannot exceed 366 days.',

            'leave_accrual_method.required' =>
                'Please select the leave accrual method.',

            'leave_accrual_method.in' =>
                'Please select a valid leave accrual method.',


            /*
            |--------------------------------------------------------------------------
            | Security
            |--------------------------------------------------------------------------
            */

            'security_session_timeout.required' =>
                'Please specify the session timeout.',

            'security_session_timeout.integer' =>
                'The session timeout must be a whole number of minutes.',

            'security_session_timeout.min' =>
                'The session timeout must be at least 5 minutes.',

            'security_session_timeout.max' =>
                'The session timeout cannot exceed 1,440 minutes.',

            'security_max_login_attempts.required' =>
                'Please specify the maximum login attempts.',

            'security_max_login_attempts.integer' =>
                'The maximum login attempts must be a whole number.',

            'security_max_login_attempts.min' =>
                'The maximum login attempts must be at least 3.',

            'security_max_login_attempts.max' =>
                'The maximum login attempts cannot exceed 20.',

            'security_lockout_duration.required' =>
                'Please specify the account lockout duration.',

            'security_lockout_duration.integer' =>
                'The lockout duration must be a whole number of minutes.',

            'security_lockout_duration.min' =>
                'The lockout duration must be at least 1 minute.',

            'security_lockout_duration.max' =>
                'The lockout duration cannot exceed 1,440 minutes.',

            'security_password_expiry_days.required' =>
                'Please specify the password expiry period.',

            'security_password_expiry_days.integer' =>
                'The password expiry period must be a whole number of days.',

            'security_password_expiry_days.min' =>
                'The password expiry period cannot be negative.',

            'security_password_expiry_days.max' =>
                'The password expiry period cannot exceed 3,650 days.',

            'security_min_password_length.required' =>
                'Please specify the minimum password length.',

            'security_min_password_length.integer' =>
                'The minimum password length must be a whole number.',

            'security_min_password_length.min' =>
                'The minimum password length must be at least 8 characters.',

            'security_min_password_length.max' =>
                'The minimum password length cannot exceed 128 characters.',


            /*
            |--------------------------------------------------------------------------
            | System
            |--------------------------------------------------------------------------
            */

            'date_format.required' =>
                'Please select the date format.',

            'date_format.in' =>
                'Please select a valid date format.',

            'time_format.required' =>
                'Please select the time format.',

            'time_format.in' =>
                'Please select a valid time format.',

            'timezone.required' =>
                'Please select the system timezone.',

            'timezone.in' =>
                'Please select a supported timezone.',

            'currency.required' =>
                'Please select a currency.',

            'currency.size' =>
                'The currency must use a three-letter currency code.',

            'currency.regex' =>
                'The currency must contain three uppercase letters.',

            'system_backup_frequency.required' =>
                'Please select the backup frequency.',

            'system_backup_frequency.in' =>
                'Please select a valid backup frequency.',

            'system_default_language.required' =>
                'Please select the default system language.',

            'system_default_language.in' =>
                'Please select a supported system language.',
        ];
    }

    /**
     * Friendly field names.
     */
    public function attributes(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | Payroll
            |--------------------------------------------------------------------------
            */

            'payroll_frequency' =>
                'payroll frequency',

            'payroll_processing_day' =>
                'payroll processing day',

            'default_working_days' =>
                'default working days',

            'default_working_hours' =>
                'default working hours',

            'payroll_approval_required' =>
                'payroll approval requirement',

            'payroll_locking_required' =>
                'payroll locking requirement',

            'payroll_reversal_allowed' =>
                'payroll reversal permission',


            /*
            |--------------------------------------------------------------------------
            | Payslips
            |--------------------------------------------------------------------------
            */

            'payslip_prefix' =>
                'payslip prefix',

            'payslip_numbering' =>
                'payslip numbering',

            'payslip_show_employer_contributions' =>
                'employer contribution display',

            'payslip_show_statutory_details' =>
                'statutory details display',

            'payslip_email_enabled' =>
                'payslip email setting',

            'payslip_footer' =>
                'payslip footer',


            /*
            |--------------------------------------------------------------------------
            | Statutory
            |--------------------------------------------------------------------------
            */

            'paye_enabled' =>
                'PAYE setting',

            'nssf_enabled' =>
                'NSSF setting',

            'shif_enabled' =>
                'SHIF setting',

            'housing_levy_enabled' =>
                'Housing Levy setting',

            'nita_enabled' =>
                'NITA setting',

            'pension_enabled' =>
                'pension setting',

            'helb_enabled' =>
                'HELB setting',


            /*
            |--------------------------------------------------------------------------
            | Human Resources & Leave
            |--------------------------------------------------------------------------
            */

            'employee_number_prefix' =>
                'employee number prefix',

            'require_department' =>
                'department requirement',

            'require_position' =>
                'position requirement',

            'require_kra_pin' =>
                'KRA PIN requirement',

            'require_nssf_number' =>
                'NSSF number requirement',

            'require_sha_number' =>
                'SHA number requirement',

            'require_bank_details' =>
                'bank details requirement',

            'leave_enabled' =>
                'leave management setting',

            'leave_approval_required' =>
                'leave approval requirement',

            'annual_leave_days' =>
                'annual leave entitlement',

            'sick_leave_days' =>
                'sick leave entitlement',

            'maternity_leave_days' =>
                'maternity leave entitlement',

            'paternity_leave_days' =>
                'paternity leave entitlement',

            'carry_forward_leave' =>
                'leave carry-forward setting',

            'maximum_carry_forward_days' =>
                'maximum carry-forward days',

            'leave_accrual_method' =>
                'leave accrual method',


            /*
            |--------------------------------------------------------------------------
            | Notifications
            |--------------------------------------------------------------------------
            */

            'notification_payroll_completed' =>
                'payroll completion notifications',

            'notification_payroll_approval' =>
                'payroll approval notifications',

            'notification_payslip_email' =>
                'payslip email notifications',

            'notification_statutory_deadlines' =>
                'statutory deadline notifications',

            'notification_leave_requests' =>
                'leave request notifications',

            'notification_employee_updates' =>
                'employee update notifications',

            'notification_login_activity' =>
                'login activity notifications',

            'notification_system_alerts' =>
                'system alert notifications',


            /*
            |--------------------------------------------------------------------------
            | Security
            |--------------------------------------------------------------------------
            */

            'security_session_timeout' =>
                'session timeout',

            'security_max_login_attempts' =>
                'maximum login attempts',

            'security_lockout_duration' =>
                'account lockout duration',

            'security_password_expiry_days' =>
                'password expiry period',

            'security_min_password_length' =>
                'minimum password length',

            'security_require_uppercase' =>
                'uppercase password requirement',

            'security_require_lowercase' =>
                'lowercase password requirement',

            'security_require_number' =>
                'numeric password requirement',

            'security_require_special_character' =>
                'special character password requirement',

            'security_two_factor_enabled' =>
                'two-factor authentication',

            'security_login_notification' =>
                'login notifications',

            'security_audit_logging' =>
                'security audit logging',

            'security_force_password_change' =>
                'forced password change',


            /*
            |--------------------------------------------------------------------------
            | System
            |--------------------------------------------------------------------------
            */

            'date_format' =>
                'date format',

            'time_format' =>
                'time format',

            'timezone' =>
                'timezone',

            'currency' =>
                'currency',

            'system_maintenance_mode' =>
                'maintenance mode',

            'system_debug_mode' =>
                'debug mode',

            'system_activity_logging' =>
                'system activity logging',

            'system_auto_backup' =>
                'automatic backups',

            'system_backup_frequency' =>
                'backup frequency',

            'system_default_language' =>
                'default language',
        ];
    }
}
