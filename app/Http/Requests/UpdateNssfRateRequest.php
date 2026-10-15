<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNssfRateRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        $nssfRate = $this->route('nssfRate');

        $nssfRateId = is_object($nssfRate)
            ? $nssfRate->id
            : $nssfRate;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('nssf_rates', 'name')
                    ->ignore($nssfRateId)
                    ->where(function ($query) {
                        return $query->where(
                            'effective_from',
                            $this->input('effective_from')
                        );
                    }),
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

            'lower_earnings_limit' => [
                'required',
                'numeric',
                'min:0',
            ],

            'upper_earnings_limit' => [
                'required',
                'numeric',
                'min:0',
                'gte:lower_earnings_limit',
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

            'employee_max_contribution' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'employer_max_contribution' => [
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
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The NSSF rate name is required.',

            'effective_from.required' =>
                'The effective-from date is required.',

            'effective_to.after_or_equal' =>
                'The effective-to date must be on or after the effective-from date.',

            'lower_earnings_limit.required' =>
                'The lower earnings limit is required.',

            'upper_earnings_limit.required' =>
                'The upper earnings limit is required.',

            'upper_earnings_limit.gte' =>
                'The upper earnings limit must be greater than or equal to the lower earnings limit.',

            'employee_rate.required' =>
                'The employee contribution rate is required.',

            'employer_rate.required' =>
                'The employer contribution rate is required.',

            'employee_rate.max' =>
                'The employee contribution rate cannot exceed 100%.',

            'employer_rate.max' =>
                'The employer contribution rate cannot exceed 100%.',
        ];
    }

    /**
     * Get validated data with normalized numeric values.
     *
     * @return array<string, mixed>
     */
    public function validatedData(): array
    {
        $data = $this->validated();

        $data['lower_earnings_limit'] = round(
            (float) $data['lower_earnings_limit'],
            2
        );

        $data['upper_earnings_limit'] = round(
            (float) $data['upper_earnings_limit'],
            2
        );

        $data['employee_rate'] = round(
            (float) $data['employee_rate'],
            4
        );

        $data['employer_rate'] = round(
            (float) $data['employer_rate'],
            4
        );

        if (
            array_key_exists('employee_max_contribution', $data) &&
            $data['employee_max_contribution'] !== null
        ) {
            $data['employee_max_contribution'] = round(
                (float) $data['employee_max_contribution'],
                2
            );
        }

        if (
            array_key_exists('employer_max_contribution', $data) &&
            $data['employer_max_contribution'] !== null
        ) {
            $data['employer_max_contribution'] = round(
                (float) $data['employer_max_contribution'],
                2
            );
        }

        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        return $data;
    }
}