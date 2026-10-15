<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePayeTaxBandRequest extends FormRequest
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

            'minimum_amount' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],

            'maximum_amount' => [
                'nullable',
                'numeric',
                'min:0',
                'decimal:0,2',
                'gte:minimum_amount',
            ],

            'tax_rate' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
                'decimal:0,2',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:1',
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
        ];
    }

    /**
     * Prepare the input before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->name)
                ? trim($this->name)
                : $this->name,

            'is_active' => $this->has('is_active')
                ? filter_var(
                    $this->is_active,
                    FILTER_VALIDATE_BOOLEAN,
                    FILTER_NULL_ON_FAILURE
                )
                : true,
        ]);
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' =>
                'The PAYE tax band name is required.',

            'minimum_amount.required' =>
                'The minimum taxable amount is required.',

            'minimum_amount.numeric' =>
                'The minimum taxable amount must be a valid number.',

            'minimum_amount.min' =>
                'The minimum taxable amount cannot be negative.',

            'maximum_amount.numeric' =>
                'The maximum taxable amount must be a valid number.',

            'maximum_amount.min' =>
                'The maximum taxable amount cannot be negative.',

            'maximum_amount.gte' =>
                'The maximum taxable amount must be greater than or equal to the minimum amount.',

            'tax_rate.required' =>
                'The PAYE tax rate is required.',

            'tax_rate.numeric' =>
                'The PAYE tax rate must be a valid number.',

            'tax_rate.min' =>
                'The PAYE tax rate cannot be negative.',

            'tax_rate.max' =>
                'The PAYE tax rate cannot exceed 100%.',

            'sort_order.required' =>
                'The tax band order is required.',

            'sort_order.integer' =>
                'The tax band order must be a whole number.',

            'sort_order.min' =>
                'The tax band order must be at least 1.',

            'effective_from.required' =>
                'The effective-from date is required.',

            'effective_from.date' =>
                'The effective-from date must be a valid date.',

            'effective_to.date' =>
                'The effective-to date must be a valid date.',

            'effective_to.after_or_equal' =>
                'The effective-to date cannot be before the effective-from date.',

            'is_active.boolean' =>
                'The active status must be either active or inactive.',
        ];
    }

    /**
     * Get custom attribute names.
     */
    public function attributes(): array
    {
        return [
            'minimum_amount' => 'minimum taxable amount',
            'maximum_amount' => 'maximum taxable amount',
            'tax_rate' => 'tax rate',
            'sort_order' => 'sort order',
            'effective_from' => 'effective from date',
            'effective_to' => 'effective to date',
            'is_active' => 'active status',
        ];
    }
}