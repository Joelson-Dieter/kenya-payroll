<?php

namespace App\Http\Requests;

use App\Models\PayrollPeriod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePayrollPeriodRequest extends FormRequest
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
        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            /*
             * Code is optional because the controller can automatically
             * generate one when it is not supplied.
             */
            'code' => [
                'nullable',
                'string',
                'max:100',
                'alpha_dash',
                Rule::unique('payroll_periods', 'code'),
            ],

            'start_date' => [
                'required',
                'date',
                'before_or_equal:end_date',
            ],

            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],

            'pay_date' => [
                'nullable',
                'date',
                'after_or_equal:end_date',
            ],

            'status' => [
                'nullable',
                Rule::in(array_keys(PayrollPeriod::statuses())),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter the payroll period name.',

            'name.string' => 'The payroll period name must be valid text.',

            'name.max' => 'The payroll period name may not exceed 255 characters.',

            'code.string' => 'The payroll period code must be valid text.',

            'code.max' => 'The payroll period code may not exceed 100 characters.',

            'code.alpha_dash' => 'The payroll period code may only contain letters, numbers, dashes and underscores.',

            'code.unique' => 'This payroll period code is already in use. Please use a different code.',

            'start_date.required' => 'Please enter the payroll period start date.',

            'start_date.date' => 'Please enter a valid payroll period start date.',

            'start_date.before_or_equal' => 'The start date must be on or before the end date.',

            'end_date.required' => 'Please enter the payroll period end date.',

            'end_date.date' => 'Please enter a valid payroll period end date.',

            'end_date.after_or_equal' => 'The end date must be on or after the start date.',

            'pay_date.date' => 'Please enter a valid pay date.',

            'pay_date.after_or_equal' => 'The pay date must be on or after the payroll period end date.',

            'status.in' => 'The selected payroll period status is invalid.',

            'notes.string' => 'The notes must be valid text.',

            'notes.max' => 'The notes may not exceed 5,000 characters.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $data = [];

        if ($this->has('name')) {
            $data['name'] = $this->filled('name')
                ? trim((string) $this->input('name'))
                : null;
        }

        if ($this->has('code')) {
            $data['code'] = $this->filled('code')
                ? strtoupper(trim((string) $this->input('code')))
                : null;
        }

        if ($this->has('notes')) {
            $data['notes'] = $this->filled('notes')
                ? trim((string) $this->input('notes'))
                : null;
        }

        if (!empty($data)) {
            $this->merge($data);
        }
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            /*
             * Only perform overlap checking when both dates are present.
             */
            if (
                !$this->filled('start_date') ||
                !$this->filled('end_date')
            ) {
                return;
            }

            $startDate = $this->input('start_date');
            $endDate = $this->input('end_date');

            /*
             * Prevent overlapping payroll periods.
             *
             * A payroll period cannot overlap another existing payroll
             * period, regardless of its status.
             */
            $overlapExists = PayrollPeriod::query()
                ->overlapping($startDate, $endDate)
                ->exists();

            if ($overlapExists) {
                $validator->errors()->add(
                    'start_date',
                    'The selected dates overlap an existing payroll period.'
                );
            }

            /*
             * Perform an explicit duplicate-code check when a code
             * has actually been supplied.
             *
             * This provides a clear application-level validation message
             * in addition to the database unique constraint.
             */
            if ($this->filled('code')) {
                $duplicateCodeExists = PayrollPeriod::query()
                    ->where('code', $this->input('code'))
                    ->exists();

                if ($duplicateCodeExists) {
                    $validator->errors()->add(
                        'code',
                        'This payroll period code is already in use. Please use a different code.'
                    );
                }
            }
        });
    }
}
