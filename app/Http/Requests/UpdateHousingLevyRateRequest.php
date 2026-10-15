<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHousingLevyRateRequest extends FormRequest
{
    /**
     * Determine whether the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'employee_rate' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],

            'employer_rate' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],

            'minimum_contribution' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'maximum_contribution' => [
                'nullable',
                'numeric',
                'min:0',
                'gte:minimum_contribution',
            ],

            'effective_from' => [
                'required',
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

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The Housing Levy rate name is required.',

            'employee_rate.required' => 'The employee Housing Levy rate is required.',
            'employee_rate.numeric' => 'The employee rate must be a valid number.',
            'employee_rate.min' => 'The employee rate cannot be negative.',
            'employee_rate.max' => 'The employee rate cannot exceed 100%.',

            'employer_rate.required' => 'The employer Housing Levy rate is required.',
            'employer_rate.numeric' => 'The employer rate must be a valid number.',
            'employer_rate.min' => 'The employer rate cannot be negative.',
            'employer_rate.max' => 'The employer rate cannot exceed 100%.',

            'minimum_contribution.numeric' => 'The minimum contribution must be a valid number.',
            'minimum_contribution.min' => 'The minimum contribution cannot be negative.',

            'maximum_contribution.numeric' => 'The maximum contribution must be a valid number.',
            'maximum_contribution.min' => 'The maximum contribution cannot be negative.',
            'maximum_contribution.gte' => 'The maximum contribution must be greater than or equal to the minimum contribution.',

            'effective_from.required' => 'The effective-from date is required.',
            'effective_from.date' => 'The effective-from date must be a valid date.',

            'effective_to.date' => 'The effective-to date must be a valid date.',
            'effective_to.after_or_equal' => 'The effective-to date cannot be earlier than the effective-from date.',

            'notes.max' => 'Notes cannot exceed 5,000 characters.',
        ];
    }
}