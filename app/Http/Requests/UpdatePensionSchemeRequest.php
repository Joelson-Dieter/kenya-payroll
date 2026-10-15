<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePensionSchemeRequest extends FormRequest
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
        $schemeId = $this->route('pension_scheme')?->id
            ?? $this->route('pensionScheme')?->id
            ?? $this->route('id');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('pension_schemes', 'name')
                    ->ignore($schemeId),
            ],

            'scheme_type' => [
                'required',
                'string',
                Rule::in([
                    'pension',
                    'provident',
                    'individual_retirement',
                    'other',
                ]),
            ],

            'provider_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'registration_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'contribution_basis' => [
                'required',
                'string',
                Rule::in([
                    'pensionable_salary',
                    'basic_salary',
                    'gross_salary',
                    'fixed_amount',
                ]),
            ],

            /*
             * Employee contribution.
             */
            'employee_contribution_type' => [
                'required',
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
                'required_if:employee_contribution_type,percentage',
            ],

            'employee_fixed_amount' => [
                'nullable',
                'numeric',
                'min:0',
                'required_if:employee_contribution_type,fixed_amount',
            ],

            /*
             * Employer contribution.
             */
            'employer_contribution_type' => [
                'required',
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
                'required_if:employer_contribution_type,percentage',
            ],

            'employer_fixed_amount' => [
                'nullable',
                'numeric',
                'min:0',
                'required_if:employer_contribution_type,fixed_amount',
            ],

            'tax_deductible_monthly_limit' => [
                'required',
                'numeric',
                'min:0',
            ],

            'maximum_monthly_contribution' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'effective_from' => [
                'nullable',
                'date',
            ],

            'effective_to' => [
                'nullable',
                'date',
                'after_or_equal:effective_from',
            ],

            'is_active' => [
                'nullable',
                'boolean',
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
            'name.required' => 'The pension scheme name is required.',
            'name.unique' => 'A pension scheme with this name already exists.',

            'scheme_type.in' => 'Please select a valid pension scheme type.',

            'contribution_basis.in' => 'Please select a valid contribution basis.',

            'employee_contribution_rate.required_if' =>
                'The employee contribution rate is required when the contribution type is percentage.',

            'employee_fixed_amount.required_if' =>
                'The employee fixed amount is required when the contribution type is fixed amount.',

            'employer_contribution_rate.required_if' =>
                'The employer contribution rate is required when the contribution type is percentage.',

            'employer_fixed_amount.required_if' =>
                'The employer fixed amount is required when the contribution type is fixed amount.',

            'employee_contribution_rate.max' =>
                'The employee contribution rate cannot exceed 100%.',

            'employer_contribution_rate.max' =>
                'The employer contribution rate cannot exceed 100%.',

            'effective_to.after_or_equal' =>
                'The effective end date must be on or after the effective start date.',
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