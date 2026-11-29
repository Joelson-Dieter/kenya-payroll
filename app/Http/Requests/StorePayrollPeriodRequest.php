<?php

namespace App\Http\Requests;

use App\Models\PayrollPeriod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePayrollPeriodRequest extends FormRequest
{
    /**
     * Determine whether the authenticated user can create
     * a payroll period.
     */
    public function authorize(): bool
    {
        return auth()->check()
            && ! empty(auth()->user()?->company_id);
    }

    /**
     * Get the validation rules.
     */
    public function rules(): array
    {
        $companyId = auth()->user()?->company_id;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'nullable',
                'string',
                'max:100',
                'alpha_dash',

                Rule::unique('payroll_periods', 'code')
                    ->where(function ($query) use ($companyId) {
                        $query->where('company_id', $companyId);
                    }),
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

            /*
             * The controller always sets new periods to Open.
             * This rule is retained for compatibility with the form,
             * but the submitted status is not trusted.
             */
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
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' =>
                'Please enter the payroll period name.',

            'name.string' =>
                'The payroll period name must be valid text.',

            'name.max' =>
                'The payroll period name may not exceed 255 characters.',

            'code.string' =>
                'The payroll period code must be valid text.',

            'code.max' =>
                'The payroll period code may not exceed 100 characters.',

            'code.alpha_dash' =>
                'The payroll period code may only contain letters, numbers, dashes and underscores.',

            'code.unique' =>
                'This payroll period code is already in use by your company. Please use a different code.',

            'start_date.required' =>
                'Please enter the payroll period start date.',

            'start_date.date' =>
                'Please enter a valid payroll period start date.',

            'start_date.before_or_equal' =>
                'The start date must be on or before the end date.',

            'end_date.required' =>
                'Please enter the payroll period end date.',

            'end_date.date' =>
                'Please enter a valid payroll period end date.',

            'end_date.after_or_equal' =>
                'The end date must be on or after the start date.',

            'pay_date.date' =>
                'Please enter a valid pay date.',

            'pay_date.after_or_equal' =>
                'The pay date must be on or after the payroll period end date.',

            'status.in' =>
                'The selected payroll period status is invalid.',

            'notes.string' =>
                'The notes must be valid text.',

            'notes.max' =>
                'The notes must not exceed 5,000 characters.',
        ];
    }

    /**
     * Normalize incoming data before validation.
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

        if (! empty($data)) {
            $this->merge($data);
        }
    }

    /**
     * Perform additional company-specific validation.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $companyId = auth()->user()?->company_id;

            if (! $companyId) {
                $validator->errors()->add(
                    'company_id',
                    'Your account is not linked to a company.'
                );

                return;
            }

            /*
             * Only check overlapping periods when both dates
             * have been supplied and passed basic validation.
             */
            if (
                ! $this->filled('start_date')
                || ! $this->filled('end_date')
                || $validator->errors()->has('start_date')
                || $validator->errors()->has('end_date')
            ) {
                return;
            }

            $startDate = $this->input('start_date');
            $endDate = $this->input('end_date');

            /*
             * Prevent overlapping periods within this company only.
             *
             * Other companies may have identical payroll dates.
             */
            $overlapExists = PayrollPeriod::query()
                ->where('company_id', $companyId)
                ->overlapping($startDate, $endDate)
                ->exists();

            if ($overlapExists) {
                $validator->errors()->add(
                    'start_date',
                    'The selected dates overlap an existing payroll period belonging to your company.'
                );
            }

            /*
             * Explicit duplicate-code validation.
             */
            if ($this->filled('code')) {
                $duplicateCodeExists = PayrollPeriod::query()
                    ->where('company_id', $companyId)
                    ->where('code', $this->input('code'))
                    ->exists();

                if ($duplicateCodeExists) {
                    $validator->errors()->add(
                        'code',
                        'This payroll period code is already in use by your company. Please use a different code.'
                    );
                }
            }
        });
    }
}
