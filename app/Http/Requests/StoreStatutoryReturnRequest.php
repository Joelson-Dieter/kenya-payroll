<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStatutoryReturnRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'company_id' => [
                'required',
                'integer',
                'exists:companies,id',
            ],

            'payroll_period_id' => [
                'required',
                'integer',
                'exists:payroll_periods,id',
            ],

            'payroll_run_id' => [
                'required',
                'integer',
                'exists:payroll_runs,id',
            ],

            'return_type' => [
                'required',
                'string',
                'max:50',
                Rule::in([
                    'paye',
                    'nssf',
                    'shif',
                    'housing_levy',
                    'nita',
                    'pension',
                    'helb',
                ]),
            ],

            'return_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'authority' => [
                'nullable',
                'string',
                'max:100',
            ],

            'period_start' => [
                'required',
                'date',
            ],

            'period_end' => [
                'required',
                'date',
                'after_or_equal:period_start',
            ],

            'due_date' => [
                'nullable',
                'date',
            ],

            'status' => [
                'nullable',
                'string',
                Rule::in([
                    'draft',
                    'generated',
                    'reviewed',
                    'submitted',
                    'paid',
                    'filed',
                    'rejected',
                    'cancelled',
                ]),
            ],

            'employee_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'employer_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'total_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'submitted_at' => [
                'nullable',
                'date',
            ],

            'submission_reference' => [
                'nullable',
                'string',
                'max:150',
            ],

            'paid_at' => [
                'nullable',
                'date',
            ],

            'payment_reference' => [
                'nullable',
                'string',
                'max:150',
            ],

            'paid_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

            'metadata' => [
                'nullable',
                'array',
            ],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'return_type.in' =>
                'The selected statutory return type is invalid.',

            'period_end.after_or_equal' =>
                'The return period end date must be on or after the start date.',

            'employee_amount.min' =>
                'The employee amount cannot be negative.',

            'employer_amount.min' =>
                'The employer amount cannot be negative.',

            'total_amount.min' =>
                'The total amount cannot be negative.',

            'paid_amount.min' =>
                'The paid amount cannot be negative.',
        ];
    }
}