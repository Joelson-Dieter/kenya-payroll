<?php

namespace App\Http\Requests;

use App\Models\HelbDeduction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHelbDeductionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the HELB deduction being updated.
     */
    protected function helbDeduction(): ?HelbDeduction
    {
        $helbDeduction = $this->route('helbDeduction');

        if ($helbDeduction instanceof HelbDeduction) {
            return $helbDeduction;
        }

        if (is_numeric($helbDeduction)) {
            return HelbDeduction::find($helbDeduction);
        }

        return null;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $helbDeduction = $this->helbDeduction();

        return [
            'employee_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],

            'helb_account_number' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('helb_deductions', 'helb_account_number')
                    ->ignore($helbDeduction?->id),
            ],

            'loan_reference' => [
                'nullable',
                'string',
                'max:100',
            ],

            'deduction_amount' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],

            'original_loan_amount' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],

            'outstanding_balance' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],

            'status' => [
                'required',
                Rule::in([
                    'active',
                    'inactive',
                    'completed',
                    'cancelled',
                ]),
            ],

            'is_recurring' => [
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
            'is_recurring' => $this->boolean('is_recurring'),
        ]);
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'employee_id.required' =>
                'Please select an employee.',

            'employee_id.exists' =>
                'The selected employee does not exist.',

            'helb_account_number.unique' =>
                'This HELB account number is already assigned to another record.',

            'deduction_amount.required' =>
                'Please enter the HELB deduction amount.',

            'deduction_amount.min' =>
                'The deduction amount cannot be negative.',

            'original_loan_amount.min' =>
                'The original loan amount cannot be negative.',

            'outstanding_balance.min' =>
                'The outstanding balance cannot be negative.',

            'end_date.after_or_equal' =>
                'The end date must be on or after the start date.',

            'status.in' =>
                'Please select a valid HELB status.',
        ];
    }
}