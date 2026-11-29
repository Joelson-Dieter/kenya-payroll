<?php

namespace App\Http\Requests;

use App\Models\PayrollPeriod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePayrollRunRequest extends FormRequest
{
    /**
     * Determine whether the authenticated user can create a payroll run.
     */
    public function authorize(): bool
    {
        return auth()->check()
            && ! empty(auth()->user()?->company_id);
    }

    /**
     * Prepare incoming data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'payroll_period_id' => $this->payroll_period_id !== null
                && $this->payroll_period_id !== ''
                    ? (int) $this->payroll_period_id
                    : null,

            'notes' => $this->notes !== null
                ? trim((string) $this->notes)
                : null,
        ]);
    }

    /**
     * Get the authenticated user's company ID.
     */
    protected function companyId(): int
    {
        $companyId = auth()->user()?->company_id;

        if (! $companyId) {
            abort(403, 'Your account is not linked to a company.');
        }

        return (int) $companyId;
    }

    /**
     * Validation rules.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $companyId = $this->companyId();

        return [
            'payroll_period_id' => [
                'required',
                'integer',
                Rule::exists('payroll_periods', 'id')
                    ->where(function ($query) use ($companyId) {
                        $query->where('company_id', $companyId);
                    }),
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
                'The selected payroll period could not be found in your company.',

            'notes.max' =>
                'Payroll run notes may not exceed 5,000 characters.',
        ];
    }

    /**
     * Configure additional validation.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $periodId = $this->input('payroll_period_id');

            if (
                ! $periodId
                || $validator->errors()->has('payroll_period_id')
            ) {
                return;
            }

            /*
             * Only retrieve a payroll period belonging to this company.
             */
            $period = PayrollPeriod::query()
                ->where('company_id', $this->companyId())
                ->find($periodId);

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
             * An approved period must follow the appropriate
             * reset or recovery workflow before another run.
             */
            if ($period->isApproved()) {
                $validator->errors()->add(
                    'payroll_period_id',
                    'This payroll period is already approved. A new payroll run cannot be started.'
                );

                return;
            }

            /*
             * Prevent multiple active runs for the same period.
             */
            if ($period->isProcessing()) {
                $validator->errors()->add(
                    'payroll_period_id',
                    'This payroll period is already being processed.'
                );

                return;
            }

            /*
             * An already processed period should be reviewed
             * or recalculated through the existing payroll workflow.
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
     * Get the selected payroll period belonging to this company.
     */
    public function payrollPeriod(): PayrollPeriod
    {
        return PayrollPeriod::query()
            ->where('company_id', $this->companyId())
            ->findOrFail((int) $this->input('payroll_period_id'));
    }
}
