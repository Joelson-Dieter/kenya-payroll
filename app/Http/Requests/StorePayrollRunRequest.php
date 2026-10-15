<?php

namespace App\Http\Requests;

use App\Models\PayrollPeriod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePayrollRunRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Prepare incoming data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'payroll_period_id' => $this->payroll_period_id
                ? (int) $this->payroll_period_id
                : null,

            'notes' => $this->notes !== null
                ? trim((string) $this->notes)
                : null,
        ]);
    }

    /**
     * Validation rules.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'payroll_period_id' => [
                'required',
                'integer',
                Rule::exists('payroll_periods', 'id'),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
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
            'payroll_period_id.required' =>
                'Please select a payroll period.',

            'payroll_period_id.integer' =>
                'The selected payroll period is invalid.',

            'payroll_period_id.exists' =>
                'The selected payroll period could not be found.',

            'notes.max' =>
                'Payroll run notes may not exceed 5,000 characters.',
        ];
    }

    /**
     * Configure additional validation.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (! $this->payroll_period_id) {
                return;
            }

            $period = PayrollPeriod::query()->find(
                $this->payroll_period_id
            );

            if (! $period) {
                return;
            }

            /*
             * A closed period cannot be processed again.
             */
            if ($period->isClosed()) {
                $validator->errors()->add(
                    'payroll_period_id',
                    'This payroll period is closed and cannot be processed.'
                );

                return;
            }

            /*
             * A paid period should not receive a new payroll run.
             */
            if ($period->isPaid()) {
                $validator->errors()->add(
                    'payroll_period_id',
                    'This payroll period has already been paid and cannot be processed again.'
                );

                return;
            }

            /*
             * A period that is already approved should not start
             * another payroll run without being reset through the
             * proper workflow.
             */
            if ($period->isApproved()) {
                $validator->errors()->add(
                    'payroll_period_id',
                    'This payroll period is already approved. A new payroll run cannot be started.'
                );

                return;
            }

            /*
             * A period that is currently being processed should not
             * have a second active run started.
             */
            if ($period->isProcessing()) {
                $validator->errors()->add(
                    'payroll_period_id',
                    'This payroll period is already being processed.'
                );

                return;
            }

            /*
             * A period marked as processed already has a completed
             * calculation and should be reviewed/recalculated through
             * the payroll run workflow instead of creating a duplicate
             * run blindly.
             */
            if ($period->isProcessed()) {
                $validator->errors()->add(
                    'payroll_period_id',
                    'This payroll period has already been processed. Review or recalculate the existing payroll run instead.'
                );
            }
        });
    }

    /**
     * Get the selected payroll period.
     */
    public function payrollPeriod(): PayrollPeriod
    {
        return PayrollPeriod::query()->findOrFail(
            (int) $this->payroll_period_id
        );
    }
}