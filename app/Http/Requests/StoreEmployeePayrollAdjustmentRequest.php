<?php

namespace App\Http\Requests;

use App\Models\EmployeeAssignment;
use App\Models\EmployeePayrollAdjustment;
use App\Models\PayrollAdjustment;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreEmployeePayrollAdjustmentRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'employee_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],

            'employee_assignment_id' => [
                'required',
                'integer',
                'exists:employee_assignments,id',
            ],

            'payroll_adjustment_id' => [
                'required',
                'integer',
                'exists:payroll_adjustments,id',
            ],

            /*
             * For fixed adjustments:
             * - amount may be supplied as an employee-specific override.
             * - null means use the master adjustment default_value.
             *
             * For percentage adjustments:
             * - amount is ignored/cleared during normalization.
             */
            'amount' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],

            /*
             * For percentage and percentage_of_basic adjustments:
             * - rate may be supplied as an employee-specific override.
             * - null means use the master adjustment default_value.
             */
            'rate' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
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

            'recurring' => [
                'required',
                'boolean',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $this->validatePayrollAdjustmentAssignment($validator);
        });
    }

    /**
     * Validate assignment-specific business rules.
     */
    protected function validatePayrollAdjustmentAssignment(
        Validator $validator
    ): void {
        $employeeId = (int) $this->input('employee_id');
        $employeeAssignmentId = (int) $this->input('employee_assignment_id');
        $adjustmentId = (int) $this->input('payroll_adjustment_id');

        $effectiveFrom = Carbon::parse(
            $this->input('effective_from')
        )->startOfDay();

        $effectiveTo = $this->filled('effective_to')
            ? Carbon::parse($this->input('effective_to'))->endOfDay()
            : null;

        $status = (string) $this->input('status');
        $recurring = $this->boolean('recurring');

        /*
         * -------------------------------------------------------------
         * Employee assignment validation.
         * -------------------------------------------------------------
         *
         * The assignment must belong to the selected employee.
         */
        /** @var EmployeeAssignment|null $employeeAssignment */
        $employeeAssignment = EmployeeAssignment::query()
            ->whereKey($employeeAssignmentId)
            ->where('employee_id', $employeeId)
            ->first();

        if (! $employeeAssignment) {
            $validator->errors()->add(
                'employee_assignment_id',
                'The selected employee assignment does not belong to the selected employee.'
            );

            return;
        }

        /*
         * -------------------------------------------------------------
         * The adjustment effective date must fall within the employee
         * assignment period.
         * -------------------------------------------------------------
         *
         * This allows historical assignments to be used when recording
         * historical payroll adjustments.
         */
        $assignmentEffectiveFrom = $employeeAssignment
            ->effective_from
            ->startOfDay();

        $assignmentEffectiveTo = $employeeAssignment->effective_to
            ? $employeeAssignment->effective_to->endOfDay()
            : null;

        if ($effectiveFrom->lt($assignmentEffectiveFrom)) {
            $validator->errors()->add(
                'effective_from',
                'The payroll adjustment cannot start before the selected employee assignment begins.'
            );
        }

        if (
            $assignmentEffectiveTo !== null
            && $effectiveFrom->gt($assignmentEffectiveTo)
        ) {
            $validator->errors()->add(
                'effective_from',
                'The payroll adjustment cannot start after the selected employee assignment ends.'
            );
        }

        /*
         * If the payroll adjustment itself has an end date, make sure
         * the employee-specific adjustment does not continue beyond
         * the employee assignment period.
         */
        if (
            $effectiveTo !== null
            && $assignmentEffectiveTo !== null
            && $effectiveTo->gt($assignmentEffectiveTo)
        ) {
            $validator->errors()->add(
                'effective_to',
                'The payroll adjustment cannot continue beyond the selected employee assignment end date.'
            );
        }

        /*
         * -------------------------------------------------------------
         * Active employee assignment validation.
         * -------------------------------------------------------------
         *
         * A new active payroll adjustment should not be attached to an
         * assignment that has already ended before its effective date.
         */
        if (
            $status === EmployeePayrollAdjustment::STATUS_ACTIVE
            && $employeeAssignment->status === EmployeeAssignment::STATUS_ENDED
            && (
                $assignmentEffectiveTo === null
                || $effectiveFrom->gt($assignmentEffectiveTo)
            )
        ) {
            $validator->errors()->add(
                'employee_assignment_id',
                'An active payroll adjustment cannot be assigned outside the effective period of an ended employee assignment.'
            );
        }

        /** @var PayrollAdjustment|null $adjustment */
        $adjustment = PayrollAdjustment::query()->find($adjustmentId);

        if (! $adjustment) {
            return;
        }

        /*
         * -------------------------------------------------------------
         * Master adjustment must be active.
         * -------------------------------------------------------------
         */
        if (! $adjustment->isActive()) {
            $validator->errors()->add(
                'payroll_adjustment_id',
                'The selected payroll adjustment is inactive and cannot be assigned to an employee.'
            );
        }

        /*
         * -------------------------------------------------------------
         * Master adjustment must be available on the assignment start
         * date.
         * -------------------------------------------------------------
         */
        if (! $adjustment->isAvailable($effectiveFrom)) {
            $validator->errors()->add(
                'effective_from',
                'The selected payroll adjustment is not available on the specified effective date.'
            );
        }

        /*
         * -------------------------------------------------------------
         * Assignment period must stay within the master adjustment's
         * effective period.
         * -------------------------------------------------------------
         */
        if (
            $adjustment->effective_from !== null
            && $effectiveFrom->lt(
                $adjustment->effective_from->startOfDay()
            )
        ) {
            $validator->errors()->add(
                'effective_from',
                'The assignment cannot start before the payroll adjustment becomes effective.'
            );
        }

        if (
            $adjustment->effective_to !== null
            && (
                $effectiveTo === null
                || $effectiveTo->gt(
                    $adjustment->effective_to->endOfDay()
                )
            )
        ) {
            $validator->errors()->add(
                'effective_to',
                'The assignment period cannot extend beyond the payroll adjustment effective period.'
            );
        }

        /*
         * -------------------------------------------------------------
         * Value validation according to the master calculation type.
         *
         * Null is intentionally allowed because the assignment may use
         * the master adjustment's default_value.
         * -------------------------------------------------------------
         */
        switch ($adjustment->calculation_type) {
            case PayrollAdjustment::CALCULATION_FIXED:

                if ($this->filled('rate')) {
                    $validator->errors()->add(
                        'rate',
                        'A rate cannot be supplied for a fixed payroll adjustment.'
                    );
                }

                break;

            case PayrollAdjustment::CALCULATION_PERCENTAGE:
            case PayrollAdjustment::CALCULATION_PERCENTAGE_OF_BASIC:

                if ($this->filled('amount')) {
                    $validator->errors()->add(
                        'amount',
                        'An amount cannot be supplied for a percentage-based payroll adjustment.'
                    );
                }

                break;
        }

        /*
         * -------------------------------------------------------------
         * Recurring business rule.
         *
         * A one-off assignment must have an end date. This prevents
         * one-off adjustments from accidentally remaining active
         * indefinitely.
         * -------------------------------------------------------------
         */
        if (
            ! $recurring
            && ! $this->filled('effective_to')
        ) {
            $validator->errors()->add(
                'effective_to',
                'An end date is required for a non-recurring employee payroll adjustment.'
            );
        }

        /*
         * -------------------------------------------------------------
         * If the master adjustment itself is non-recurring, the
         * employee assignment cannot be recurring.
         * -------------------------------------------------------------
         */
        if (
            ! $adjustment->recurring
            && $recurring
        ) {
            $validator->errors()->add(
                'recurring',
                'This payroll adjustment is defined as non-recurring and cannot be assigned as recurring.'
            );
        }

        /*
         * -------------------------------------------------------------
         * Active assignments must not overlap for the same employee
         * and payroll adjustment.
         *
         * Historical inactive records are intentionally allowed.
         *
         * Assignment history does not replace this rule because the
         * same payroll adjustment should not have overlapping active
         * periods for one employee.
         * -------------------------------------------------------------
         */
        if (
            $status === EmployeePayrollAdjustment::STATUS_ACTIVE
        ) {
            $overlappingAssignment = EmployeePayrollAdjustment::query()
                ->where('employee_id', $employeeId)
                ->where(
                    'payroll_adjustment_id',
                    $adjustmentId
                )
                ->where(
                    'status',
                    EmployeePayrollAdjustment::STATUS_ACTIVE
                )
                ->where(function ($query) use (
                    $effectiveFrom,
                    $effectiveTo
                ): void {
                    /*
                     * Existing assignment starts before the new
                     * assignment ends.
                     */
                    if ($effectiveTo !== null) {
                        $query->whereDate(
                            'effective_from',
                            '<=',
                            $effectiveTo->toDateString()
                        );
                    }

                    /*
                     * Existing assignment ends after the new
                     * assignment starts, or has no end date.
                     */
                    $query->where(function ($query) use (
                        $effectiveFrom
                    ): void {
                        $query
                            ->whereNull('effective_to')
                            ->orWhereDate(
                                'effective_to',
                                '>=',
                                $effectiveFrom->toDateString()
                            );
                    });

                    /*
                     * When the new assignment has no end date, only
                     * existing assignments that have already started
                     * can overlap.
                     */
                    if ($effectiveTo === null) {
                        $query->whereDate(
                            'effective_from',
                            '<=',
                            $effectiveFrom->toDateString()
                        );
                    }
                })
                ->exists();

            if ($overlappingAssignment) {
                $validator->errors()->add(
                    'effective_from',
                    'An active employee payroll adjustment for this employee and payroll adjustment already exists during the selected period.'
                );
            }
        }
    }

    /**
     * Return normalized data ready for storage.
     *
     * The master PayrollAdjustment remains the source of truth for
     * calculation type, taxable status, pensionable status, statutory
     * status, and other configuration.
     *
     * A null amount/rate means the payroll engine should use the
     * master adjustment default value.
     *
     * @return array<string, mixed>
     */
    public function validatedForStorage(): array
    {
        $data = $this->validated();

        $adjustment = PayrollAdjustment::query()->find(
            (int) $data['payroll_adjustment_id']
        );

        if ($adjustment) {
            if (
                $adjustment->calculation_type
                === PayrollAdjustment::CALCULATION_FIXED
            ) {
                $data['rate'] = null;

                if ($data['amount'] !== null) {
                    $data['amount'] = round(
                        (float) $data['amount'],
                        2
                    );
                }
            } else {
                $data['amount'] = null;

                if ($data['rate'] !== null) {
                    $data['rate'] = round(
                        (float) $data['rate'],
                        4
                    );
                }
            }
        }

        $data['employee_id'] = (int) $data['employee_id'];

        $data['employee_assignment_id'] = (int) (
            $data['employee_assignment_id']
        );

        $data['payroll_adjustment_id'] = (int) (
            $data['payroll_adjustment_id']
        );

        $data['recurring'] = (bool) $data['recurring'];

        return $data;
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'employee_id.required' =>
                'Please select an employee.',

            'employee_id.exists' =>
                'The selected employee does not exist.',

            'employee_assignment_id.required' =>
                'Please select the employee assignment.',

            'employee_assignment_id.exists' =>
                'The selected employee assignment does not exist.',

            'payroll_adjustment_id.required' =>
                'Please select a payroll adjustment.',

            'payroll_adjustment_id.exists' =>
                'The selected payroll adjustment does not exist.',

            'amount.numeric' =>
                'The amount must be a valid number.',

            'amount.min' =>
                'The amount cannot be negative.',

            'rate.numeric' =>
                'The rate must be a valid number.',

            'rate.min' =>
                'The rate cannot be negative.',

            'rate.max' =>
                'The rate cannot exceed 100%.',

            'effective_from.required' =>
                'Please provide the effective start date.',

            'effective_from.date' =>
                'The effective start date must be a valid date.',

            'effective_to.date' =>
                'The effective end date must be a valid date.',

            'effective_to.after_or_equal' =>
                'The effective end date must be on or after the effective start date.',

            'recurring.required' =>
                'Please specify whether this adjustment is recurring.',

            'recurring.boolean' =>
                'The recurring value must be valid.',

            'status.required' =>
                'Please select the assignment status.',

            'status.in' =>
                'The assignment status must be active or inactive.',

            'notes.max' =>
                'Notes cannot exceed 5,000 characters.',
        ];
    }
}