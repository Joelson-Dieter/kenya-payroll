<?php

namespace App\Http\Requests;

use App\Models\PayrollAdjustment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePayrollAdjustmentRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $payrollAdjustment = $this->route(
            'payroll_adjustment'
        );

        $id = $payrollAdjustment instanceof PayrollAdjustment
            ? $payrollAdjustment->getKey()
            : $payrollAdjustment;

        return [
            /*
            |--------------------------------------------------------------------------
            | Basic information
            |--------------------------------------------------------------------------
            */

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique(
                    'payroll_adjustments',
                    'code'
                )->ignore($id),
            ],

            'adjustment_type' => [
                'required',
                Rule::in([
                    PayrollAdjustment::TYPE_ALLOWANCE,
                    PayrollAdjustment::TYPE_BENEFIT,
                    PayrollAdjustment::TYPE_DEDUCTION,
                ]),
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            /*
            |--------------------------------------------------------------------------
            | Calculation
            |--------------------------------------------------------------------------
            */

            'calculation_type' => [
                'required',
                Rule::in([
                    PayrollAdjustment::CALCULATION_FIXED,
                    PayrollAdjustment::CALCULATION_PERCENTAGE,
                    PayrollAdjustment::CALCULATION_PERCENTAGE_OF_BASIC,
                ]),
            ],

            'default_value' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],

            'minimum_value' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],

            'maximum_value' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],

            /*
            |--------------------------------------------------------------------------
            | Payroll treatment
            |--------------------------------------------------------------------------
            */

            'taxable' => [
                'nullable',
                'boolean',
            ],

            'pensionable' => [
                'nullable',
                'boolean',
            ],

            'statutory' => [
                'nullable',
                'boolean',
            ],

            'recurring' => [
                'nullable',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | Display/status
            |--------------------------------------------------------------------------
            */

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
                'max:999999',
            ],

            'status' => [
                'required',
                Rule::in([
                    PayrollAdjustment::STATUS_ACTIVE,
                    PayrollAdjustment::STATUS_INACTIVE,
                ]),
            ],

            /*
            |--------------------------------------------------------------------------
            | Effective period
            |--------------------------------------------------------------------------
            */

            'effective_from' => [
                'nullable',
                'date',
            ],

            'effective_to' => [
                'nullable',
                'date',
                'after_or_equal:effective_from',
            ],
        ];
    }

    /**
     * Prepare input before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => $this->filled('code')
                ? strtoupper(trim((string) $this->input('code')))
                : null,

            'name' => $this->filled('name')
                ? trim((string) $this->input('name'))
                : null,

            'description' => $this->filled('description')
                ? trim((string) $this->input('description'))
                : null,

            'taxable' => $this->boolean('taxable'),

            'pensionable' => $this->boolean('pensionable'),

            'statutory' => $this->boolean('statutory'),

            'recurring' => $this->boolean('recurring'),

            'sort_order' => $this->input('sort_order') !== null
                && $this->input('sort_order') !== ''
                ? (int) $this->input('sort_order')
                : 0,

            'minimum_value' => $this->input('minimum_value') === ''
                ? null
                : $this->input('minimum_value'),

            'maximum_value' => $this->input('maximum_value') === ''
                ? null
                : $this->input('maximum_value'),

            'effective_from' => $this->input('effective_from') === ''
                ? null
                : $this->input('effective_from'),

            'effective_to' => $this->input('effective_to') === ''
                ? null
                : $this->input('effective_to'),
        ]);
    }

    /**
     * Add business-rule validation.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $this->validateBusinessRules($validator);
        });
    }

    /**
     * Validate payroll-specific rules.
     */
    protected function validateBusinessRules($validator): void
    {
        $minimum = $this->input('minimum_value');
        $maximum = $this->input('maximum_value');

        /*
        |--------------------------------------------------------------------------
        | Minimum / maximum
        |--------------------------------------------------------------------------
        */

        if (
            $minimum !== null &&
            $minimum !== '' &&
            $maximum !== null &&
            $maximum !== '' &&
            (float) $minimum > (float) $maximum
        ) {
            $validator->errors()->add(
                'maximum_value',
                'The maximum value must be greater than or equal to the minimum value.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Percentage validation
        |--------------------------------------------------------------------------
        */

        $percentageTypes = [
            PayrollAdjustment::CALCULATION_PERCENTAGE,
            PayrollAdjustment::CALCULATION_PERCENTAGE_OF_BASIC,
        ];

        if (
            in_array(
                $this->input('calculation_type'),
                $percentageTypes,
                true
            )
        ) {
            if ((float) $this->input('default_value', 0) > 100) {
                $validator->errors()->add(
                    'default_value',
                    'Percentage-based adjustments cannot exceed 100%.'
                );
            }

            if (
                $minimum !== null &&
                $minimum !== '' &&
                (float) $minimum > 100
            ) {
                $validator->errors()->add(
                    'minimum_value',
                    'Percentage limits cannot exceed 100%.'
                );
            }

            if (
                $maximum !== null &&
                $maximum !== '' &&
                (float) $maximum > 100
            ) {
                $validator->errors()->add(
                    'maximum_value',
                    'Percentage limits cannot exceed 100%.'
                );
            }
        }
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' =>
                'Please enter the name of the allowance, benefit or deduction.',

            'code.required' =>
                'Please enter a unique payroll adjustment code.',

            'code.unique' =>
                'This payroll adjustment code is already in use.',

            'code.alpha_dash' =>
                'The code may only contain letters, numbers, dashes and underscores.',

            'adjustment_type.required' =>
                'Please select whether this is an allowance, benefit or deduction.',

            'calculation_type.required' =>
                'Please select how the adjustment should be calculated.',

            'default_value.required' =>
                'Please enter the default amount or percentage.',

            'default_value.numeric' =>
                'The default value must be a valid number.',

            'default_value.min' =>
                'The default value cannot be negative.',

            'effective_to.after_or_equal' =>
                'The effective end date must be on or after the effective start date.',
        ];
    }

    /**
     * Get normalized data ready for persistence.
     */
    public function validatedForStorage(): array
    {
        $data = $this->validated();

        $data['code'] = strtoupper(
            trim((string) $data['code'])
        );

        $data['name'] = trim(
            (string) $data['name']
        );

        $data['description'] = isset($data['description'])
            ? trim((string) $data['description'])
            : null;

        $data['default_value'] = round(
            (float) ($data['default_value'] ?? 0),
            2
        );

        $data['minimum_value'] = isset($data['minimum_value'])
            ? round((float) $data['minimum_value'], 2)
            : null;

        $data['maximum_value'] = isset($data['maximum_value'])
            ? round((float) $data['maximum_value'], 2)
            : null;

        $data['taxable'] = (bool) ($data['taxable'] ?? false);
        $data['pensionable'] = (bool) ($data['pensionable'] ?? false);
        $data['statutory'] = (bool) ($data['statutory'] ?? false);
        $data['recurring'] = (bool) ($data['recurring'] ?? false);

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
