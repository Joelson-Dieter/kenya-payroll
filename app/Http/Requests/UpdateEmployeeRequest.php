<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    /**
     * Get the employee being updated.
     */
    protected function employee(): ?Employee
    {
        $employee = $this->route('employee');

        if ($employee instanceof Employee) {
            return $employee;
        }

        $companyId = $this->user()?->company_id;

        if (! $companyId || ! is_numeric($employee)) {
            return null;
        }

        return Employee::query()
            ->where('company_id', $companyId)
            ->find($employee);
    }

    /**
     * Determine whether the user may update this employee.
     */
    public function authorize(): bool
    {
        $companyId = $this->user()?->company_id;

        if (! $companyId) {
            return false;
        }

        $employee = $this->employee();

        return $employee !== null
            && (int) $employee->company_id === (int) $companyId;
    }

    /**
     * Get the validation rules.
     */
    public function rules(): array
    {
        $employee = $this->employee();

        abort_if($employee === null, 404);

        $employeeId = $employee->id;

        return [
            /*
            |--------------------------------------------------------------------------
            | Employee Identification
            |--------------------------------------------------------------------------
            */
            'employee_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('employees', 'employee_number')
                    ->ignore($employeeId),
            ],

            /*
            |--------------------------------------------------------------------------
            | Personal Information
            |--------------------------------------------------------------------------
            */
            'first_name' => [
                'required',
                'string',
                'max:100',
            ],

            'middle_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'last_name' => [
                'required',
                'string',
                'max:100',
            ],

            'other_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'gender' => [
                'nullable',
                Rule::in(['male', 'female', 'other']),
            ],

            'date_of_birth' => [
                'nullable',
                'date',
                'before:today',
            ],

            'national_id' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('employees', 'national_id')
                    ->ignore($employeeId),
            ],

            'passport_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('employees', 'passport_number')
                    ->ignore($employeeId),
            ],

            /*
            |--------------------------------------------------------------------------
            | Contact Information
            |--------------------------------------------------------------------------
            */
            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'alternative_phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'email' => [
                'nullable',
                'email',
                'max:150',
            ],

            'physical_address' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'city' => [
                'nullable',
                'string',
                'max:100',
            ],

            'county' => [
                'nullable',
                'string',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Employment Information
            |--------------------------------------------------------------------------
            */
            'employment_date' => [
                'required',
                'date',
            ],

            'probation_end_date' => [
                'nullable',
                'date',
                'after_or_equal:employment_date',
            ],

            'confirmation_date' => [
                'nullable',
                'date',
                'after_or_equal:employment_date',
            ],

            'employment_type' => [
                'required',
                Rule::in([
                    'permanent',
                    'contract',
                    'casual',
                    'part_time',
                    'intern',
                    'apprentice',
                    'temporary',
                ]),
            ],

            'department' => [
                'nullable',
                'string',
                'max:150',
            ],

            'job_title' => [
                'nullable',
                'string',
                'max:150',
            ],

            'work_location' => [
                'nullable',
                'string',
                'max:150',
            ],

            'supervisor' => [
                'nullable',
                'string',
                'max:150',
            ],

            /*
            |--------------------------------------------------------------------------
            | Payroll Information
            |--------------------------------------------------------------------------
            */
            'basic_salary' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],

            'pay_frequency' => [
                'required',
                Rule::in([
                    'monthly',
                    'weekly',
                    'bi_weekly',
                    'daily',
                ]),
            ],

            'overtime_eligible' => [
                'sometimes',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | Kenyan Statutory Information
            |--------------------------------------------------------------------------
            */
            'kra_pin' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('employees', 'kra_pin')
                    ->ignore($employeeId),
            ],

            'nssf_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('employees', 'nssf_number')
                    ->ignore($employeeId),
            ],

            'sha_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('employees', 'sha_number')
                    ->ignore($employeeId),
            ],

            /*
            |--------------------------------------------------------------------------
            | Tax / PAYE
            |--------------------------------------------------------------------------
            */
            'paye_applicable' => [
                'sometimes',
                'boolean',
            ],

            'tax_relief_applicable' => [
                'sometimes',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | Pension
            |--------------------------------------------------------------------------
            */
            'pension_applicable' => [
                'sometimes',
                'boolean',
            ],

            'employee_pension_rate' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],

            'employer_pension_rate' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Payment Information
            |--------------------------------------------------------------------------
            */
            'payment_method' => [
                'required',
                Rule::in(['bank', 'mpesa', 'cash']),
            ],

            'bank_name' => [
                'nullable',
                'string',
                'max:150',
            ],

            'bank_branch' => [
                'nullable',
                'string',
                'max:150',
            ],

            'bank_account_name' => [
                'nullable',
                'string',
                'max:150',
            ],

            'bank_account_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'mpesa_phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            /*
            |--------------------------------------------------------------------------
            | Next of Kin
            |--------------------------------------------------------------------------
            */
            'next_of_kin_name' => [
                'nullable',
                'string',
                'max:150',
            ],

            'next_of_kin_relationship' => [
                'nullable',
                'string',
                'max:100',
            ],

            'next_of_kin_phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'next_of_kin_address' => [
                'nullable',
                'string',
                'max:1000',
            ],

            /*
            |--------------------------------------------------------------------------
            | Employment Status
            |--------------------------------------------------------------------------
            */
            'status' => [
                'sometimes',
                Rule::in([
                    'active',
                    'inactive',
                    'suspended',
                    'terminated',
                    'resigned',
                    'retired',
                ]),
            ],

            'exit_date' => [
                'nullable',
                'date',
            ],

            'exit_reason' => [
                'nullable',
                'string',
                'max:500',
            ],

            /*
            |--------------------------------------------------------------------------
            | Notes
            |--------------------------------------------------------------------------
            */
            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ];
    }

    /**
     * Normalize submitted values before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'employee_number' => $this->employee_number
                ? strtoupper(trim($this->employee_number))
                : null,

            'kra_pin' => $this->kra_pin
                ? strtoupper(trim($this->kra_pin))
                : null,

            'nssf_number' => $this->nssf_number
                ? trim($this->nssf_number)
                : null,

            'sha_number' => $this->sha_number
                ? trim($this->sha_number)
                : null,

            'national_id' => $this->national_id
                ? trim($this->national_id)
                : null,

            'passport_number' => $this->passport_number
                ? strtoupper(trim($this->passport_number))
                : null,

            'email' => $this->email
                ? strtolower(trim($this->email))
                : null,
        ]);
    }
}
