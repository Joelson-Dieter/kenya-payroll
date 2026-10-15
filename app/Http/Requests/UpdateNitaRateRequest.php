<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNitaRateRequest extends FormRequest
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

            /*
             * NITA is an employer-paid levy per employee.
             * It is not an employee payroll deduction.
             */
            'levy_amount' => [
                'required',
                'numeric',
                'min:0',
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
            'name.required' => 'The NITA rate name is required.',
            'name.string' => 'The NITA rate name must be a valid text value.',
            'name.max' => 'The NITA rate name cannot exceed 255 characters.',

            'levy_amount.required' => 'The NITA levy amount is required.',
            'levy_amount.numeric' => 'The NITA levy amount must be a valid number.',
            'levy_amount.min' => 'The NITA levy amount cannot be negative.',

            'effective_from.required' => 'The effective-from date is required.',
            'effective_from.date' => 'The effective-from date must be a valid date.',

            'effective_to.date' => 'The effective-to date must be a valid date.',
            'effective_to.after_or_equal' => 'The effective-to date cannot be earlier than the effective-from date.',

            'notes.string' => 'Notes must be a valid text value.',
            'notes.max' => 'Notes cannot exceed 5,000 characters.',
        ];
    }
}