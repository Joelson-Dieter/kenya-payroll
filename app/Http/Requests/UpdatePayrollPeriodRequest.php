<?php

namespace App\Http\Requests;

use App\Models\PayrollPeriod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePayrollPeriodRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the payroll period being edited.
     *
     * Laravel resource routes normally use {payroll_period},
     * while some custom routes may use {payrollPeriod}.
     *
     * Support both so validation works correctly regardless
     * of the route parameter naming.
     */
    protected function payrollPeriod(): ?PayrollPeriod
    {
        $routeParameters = [
            'payrollPeriod',
            'payroll_period',
        ];

        foreach ($routeParameters as $parameter) {
            $value = $this->route($parameter);

            if ($value instanceof PayrollPeriod) {
                return $value;
            }

            if (is_numeric($value)) {
                $payrollPeriod = PayrollPeriod::query()
                    ->find((int) $value);

                if ($payrollPeriod) {
                    return $payrollPeriod;
                }
            }
        }

        return null;
    }

    /**
     * Get the payroll period ID being edited.
     */
    protected function payrollPeriodId(): ?int
    {
        return $this->payrollPeriod()?->id;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $payrollPeriodId = $this->payrollPeriodId();

        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',

                Rule::unique('payroll_periods', 'code')
                    ->ignore($payrollPeriodId, 'id'),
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

            'code.required' => 'Please enter a payroll period code.',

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
            $payrollPeriod = $this->payrollPeriod();

            /*
             * If we cannot identify the record being edited,
             * stop the additional validation checks.
             */
            if (!$payrollPeriod) {
                $validator->errors()->add(
                    'payrollPeriod',
                    'The selected payroll period could not be found.'
                );

                return;
            }

            /*
             * Closed payroll periods are locked.
             */
            if ($payrollPeriod->isClosed()) {
                $validator->errors()->add(
                    'status',
                    'A closed payroll period cannot be modified.'
                );

                return;
            }

            /*
             * Processed, approved and paid periods should retain
             * their original payroll dates.
             */
            if (
                $this->filled('start_date') &&
                $this->filled('end_date') &&
                in_array(
                    $payrollPeriod->status,
                    [
                        PayrollPeriod::STATUS_PROCESSED,
                        PayrollPeriod::STATUS_APPROVED,
                        PayrollPeriod::STATUS_PAID,
                    ],
                    true
                )
            ) {
                $existingStartDate = $payrollPeriod->start_date?->toDateString();
                $existingEndDate = $payrollPeriod->end_date?->toDateString();

                $newStartDate = $this->input('start_date');
                $newEndDate = $this->input('end_date');

                if (
                    $existingStartDate !== $newStartDate ||
                    $existingEndDate !== $newEndDate
                ) {
                    $validator->errors()->add(
                        'start_date',
                        'The dates of a processed, approved or paid payroll period cannot be changed.'
                    );
                }
            }

            /*
             * Prevent this payroll period from overlapping
             * another payroll period.
             *
             * IMPORTANT:
             * The current payroll period is excluded from the query.
             */
            if (
                $this->filled('start_date') &&
                $this->filled('end_date')
            ) {
                $overlapExists = PayrollPeriod::query()
                    ->where('id', '!=', $payrollPeriod->id)
                    ->overlapping(
                        $this->input('start_date'),
                        $this->input('end_date')
                    )
                    ->exists();

                if ($overlapExists) {
                    $validator->errors()->add(
                        'start_date',
                        'The selected dates overlap an existing payroll period.'
                    );
                }
            }

            /*
             * Explicit duplicate-code protection.
             *
             * The current record is excluded, meaning an employee
             * can save the same code that already belongs to the
             * payroll period being edited.
             */
            if ($this->filled('code')) {
                $duplicateCodeExists = PayrollPeriod::query()
                    ->where('code', $this->input('code'))
                    ->where('id', '!=', $payrollPeriod->id)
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