<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmployeePensionEnrollmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'employee_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],

            'pension_scheme_id' => [
                'required',
                'integer',
                'exists:pension_schemes,id',
            ],

            'membership_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'enrollment_date' => [
                'required',
                'date',
            ],

            'exit_date' => [
                'nullable',
                'date',
                'after_or_equal:enrollment_date',
            ],

            /*
             * Optional employee-specific contribution basis.
             */
            'contribution_basis' => [
                'nullable',
                'string',
                Rule::in([
                    'pensionable_salary',
                    'basic_salary',
                    'gross_salary',
                    'fixed_amount',
                ]),
            ],

            /*
             * Employee contribution override.
             */
            'employee_contribution_type' => [
                'nullable',
                'string',
                Rule::in([
                    'percentage',
                    'fixed_amount',
                ]),
            ],

            'employee_contribution_rate' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],

            'employee_fixed_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            /*
             * Employer contribution override.
             */
            'employer_contribution_type' => [
                'nullable',
                'string',
                Rule::in([
                    'percentage',
                    'fixed_amount',
                ]),
            ],

            'employer_contribution_rate' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],

            'employer_fixed_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'employee_id.required' =>
                'Please select an employee.',

            'employee_id.exists' =>
                'The selected employee does not exist.',

            'pension_scheme_id.required' =>
                'Please select a pension scheme.',

            'pension_scheme_id.exists' =>
                'The selected pension scheme does not exist.',

            'enrollment_date.required' =>
                'The enrollment date is required.',

            'exit_date.after_or_equal' =>
                'The exit date must be on or after the enrollment date.',

            'employee_contribution_rate.max' =>
                'The employee contribution rate cannot exceed 100%.',

            'employer_contribution_rate.max' =>
                'The employer contribution rate cannot exceed 100%.',
        ];
    }

    /**
     * Prepare input before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active', true),
        ]);
    }
}