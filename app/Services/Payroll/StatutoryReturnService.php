<?php

namespace App\Services\Payroll;

use App\Models\NitaRate;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use App\Models\StatutoryReturn;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StatutoryReturnService
{
    /*
    |--------------------------------------------------------------------------
    | Supported Return Types
    |--------------------------------------------------------------------------
    */

    public const RETURN_TYPES = [
        'paye',
        'nssf',
        'shif',
        'housing_levy',
        'nita',
        'pension',
        'helb',
    ];

    /*
    |--------------------------------------------------------------------------
    | Statutory Authorities
    |--------------------------------------------------------------------------
    */

    public const AUTHORITIES = [
        'paye' => 'KRA',
        'nssf' => 'NSSF',
        'shif' => 'SHA',
        'housing_levy' => 'KRA',
        'nita' => 'NITA',
        'pension' => 'Pension Scheme',
        'helb' => 'HELB',
    ];

    /*
    |--------------------------------------------------------------------------
    | Generate All Returns
    |--------------------------------------------------------------------------
    */

    /**
     * Generate all supported statutory returns for a payroll run.
     */
    public function generateForPayrollRun(
        PayrollRun $payrollRun
    ): Collection {
        $this->validatePayrollRun($payrollRun);

        return DB::transaction(function () use ($payrollRun) {
            $returns = new Collection();

            foreach (self::RETURN_TYPES as $returnType) {
                $returns->push(
                    $this->generate(
                        $payrollRun,
                        $returnType
                    )
                );
            }

            return $returns;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Generate Single Return
    |--------------------------------------------------------------------------
    */

    /**
     * Generate a statutory return for a payroll run.
     *
     * This is the main method used by the controller.
     */
    public function generateReturn(
        PayrollRun $payrollRun,
        string $returnType
    ): StatutoryReturn {
        return $this->generate(
            $payrollRun,
            $returnType
        );
    }

    /**
     * Generate a statutory return.
     */
    public function generate(
        PayrollRun $payrollRun,
        string $returnType
    ): StatutoryReturn {
        $this->validateReturnType($returnType);
        $this->validatePayrollRun($payrollRun);

        return DB::transaction(function () use (
            $payrollRun,
            $returnType
        ) {
            /*
             * Resolve the company through:
             *
             * PayrollRun
             *     ↓
             * createdBy
             *     ↓
             * User
             *     ↓
             * company
             */
            $companyId = $this->resolveCompanyId($payrollRun);

            $existing = StatutoryReturn::query()
                ->where(
                    'payroll_run_id',
                    $payrollRun->id
                )
                ->where(
                    'return_type',
                    $returnType
                )
                ->first();

            if ($existing) {
                return $existing;
            }

            $period = $payrollRun->payrollPeriod;

            if (! $period) {
                throw ValidationException::withMessages([
                    'payroll_run_id' =>
                        'The payroll run is not linked to a payroll period.',
                ]);
            }

            $items = $this->getPayableItems($payrollRun);

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'payroll_run_id' =>
                        'The payroll run does not contain any payable payroll items.',
                ]);
            }

            $calculation = $this->calculateTotals(
                $payrollRun,
                $returnType,
                $items
            );

            [$periodStart, $periodEnd] =
                $this->getReturnPeriod($period);

            return StatutoryReturn::create([
                'company_id' => $companyId,

                'payroll_period_id' =>
                    $payrollRun->payroll_period_id,

                'payroll_run_id' =>
                    $payrollRun->id,

                'return_type' =>
                    $returnType,

                'return_number' =>
                    $this->generateReturnNumber(
                        $payrollRun,
                        $returnType
                    ),

                'authority' =>
                    self::AUTHORITIES[$returnType],

                'period_start' =>
                    $periodStart,

                'period_end' =>
                    $periodEnd,

                'due_date' =>
                    $this->calculateDueDate(
                        $periodEnd,
                        $returnType
                    ),

                'status' => 'generated',

                'employee_amount' =>
                    $calculation['employee_amount'],

                'employer_amount' =>
                    $calculation['employer_amount'],

                'total_amount' =>
                    $calculation['total_amount'],

                'paid_amount' => 0.00,

                'metadata' => [
                    'generated_from' => 'payroll_run',

                    'payroll_run_id' =>
                        $payrollRun->id,

                    'payroll_period_id' =>
                        $payrollRun->payroll_period_id,

                    'company_id' =>
                        $companyId,

                    'return_type' =>
                        $returnType,

                    'employee_count' =>
                        $calculation['employee_count'],

                    'eligible_employee_count' =>
                        $calculation['eligible_employee_count'],

                    'calculation' =>
                        $calculation,

                    'generated_at' =>
                        now()->toISOString(),
                ],
            ]);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Regenerate
    |--------------------------------------------------------------------------
    */

    /**
     * Regenerate an existing statutory return.
     */
    public function regenerate(
        PayrollRun $payrollRun,
        string $returnType
    ): StatutoryReturn {
        $this->validateReturnType($returnType);
        $this->validatePayrollRun($payrollRun);

        return DB::transaction(function () use (
            $payrollRun,
            $returnType
        ) {
            $companyId = $this->resolveCompanyId($payrollRun);

            $return = StatutoryReturn::query()
                ->where(
                    'payroll_run_id',
                    $payrollRun->id
                )
                ->where(
                    'return_type',
                    $returnType
                )
                ->first();

            if (! $return) {
                return $this->generate(
                    $payrollRun,
                    $returnType
                );
            }

            if (in_array(
                $return->status,
                [
                    'submitted',
                    'paid',
                    'filed',
                    'cancelled',
                ],
                true
            )) {
                throw ValidationException::withMessages([
                    'return' =>
                        'This statutory return cannot be regenerated because it has already been submitted, paid, filed or cancelled.',
                ]);
            }

            $period = $payrollRun->payrollPeriod;

            if (! $period) {
                throw ValidationException::withMessages([
                    'payroll_run_id' =>
                        'The payroll run is not linked to a payroll period.',
                ]);
            }

            $items = $this->getPayableItems($payrollRun);

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'payroll_run_id' =>
                        'The payroll run does not contain any payable payroll items.',
                ]);
            }

            $calculation = $this->calculateTotals(
                $payrollRun,
                $returnType,
                $items
            );

            [$periodStart, $periodEnd] =
                $this->getReturnPeriod($period);

            $existingMetadata =
                is_array($return->metadata)
                    ? $return->metadata
                    : [];

            $return->update([
                'company_id' => $companyId,

                'payroll_period_id' =>
                    $payrollRun->payroll_period_id,

                'period_start' =>
                    $periodStart,

                'period_end' =>
                    $periodEnd,

                'due_date' =>
                    $this->calculateDueDate(
                        $periodEnd,
                        $returnType
                    ),

                'status' => 'generated',

                'employee_amount' =>
                    $calculation['employee_amount'],

                'employer_amount' =>
                    $calculation['employer_amount'],

                'total_amount' =>
                    $calculation['total_amount'],

                'submitted_at' => null,

                'submission_reference' => null,

                'paid_at' => null,

                'payment_reference' => null,

                'paid_amount' => 0.00,

                'metadata' => array_merge(
                    $existingMetadata,
                    [
                        'company_id' =>
                            $companyId,

                        'regenerated_at' =>
                            now()->toISOString(),

                        'employee_count' =>
                            $calculation['employee_count'],

                        'eligible_employee_count' =>
                            $calculation['eligible_employee_count'],

                        'calculation' =>
                            $calculation,
                    ]
                ),
            ]);

            return $return->fresh();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Company Resolution
    |--------------------------------------------------------------------------
    */

    /**
     * Resolve the company that owns the payroll run.
     *
     * Current application relationship:
     *
     * PayrollRun
     *     -> createdBy()
     *     -> User
     *     -> company()
     */
    protected function resolveCompanyId(
        PayrollRun $payrollRun
    ): int {
        $user = $payrollRun->createdBy;

        if (! $user) {
            throw ValidationException::withMessages([
                'payroll_run_id' =>
                    'The payroll run was created by a user that could not be found.',
            ]);
        }

        if (empty($user->company_id)) {
            throw ValidationException::withMessages([
                'payroll_run_id' =>
                    'The user who created this payroll run is not assigned to a company.',
            ]);
        }

        /*
         * Confirm the company relationship can actually
         * resolve the company record.
         */
        if (! $user->company) {
            throw ValidationException::withMessages([
                'payroll_run_id' =>
                    'The user who created this payroll run has a company ID, but the company could not be found.',
            ]);
        }

        return (int) $user->company_id;
    }

    /*
    |--------------------------------------------------------------------------
    | Payroll Items
    |--------------------------------------------------------------------------
    */

    /**
     * Get payable items belonging to the payroll run.
     */
    protected function getPayableItems(
        PayrollRun $payrollRun
    ): Collection {
        return PayrollRunItem::query()
            ->where(
                'payroll_run_id',
                $payrollRun->id
            )
            ->payable()
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Calculate Totals
    |--------------------------------------------------------------------------
    */

    /**
     * Calculate statutory return totals.
     */
    protected function calculateTotals(
        PayrollRun $payrollRun,
        string $returnType,
        Collection $items
    ): array {
        $employeeAmount = 0.00;
        $employerAmount = 0.00;

        $employeeCount = 0;
        $eligibleEmployeeCount = 0;

        $details = [];

        foreach ($items as $item) {
            if ($item->employee_id !== null) {
                $employeeCount++;
            }

            $employeeContribution =
                $this->getEmployeeAmount(
                    $item,
                    $returnType
                );

            $employerContribution =
                $this->getEmployerAmount(
                    $item,
                    $returnType
                );

            if (
                $employeeContribution > 0
                || $employerContribution > 0
            ) {
                $eligibleEmployeeCount++;
            }

            $employeeAmount +=
                $employeeContribution;

            $employerAmount +=
                $employerContribution;

            if (
                $employeeContribution > 0
                || $employerContribution > 0
            ) {
                $details[] = [
                    'employee_id' =>
                        $item->employee_id,

                    'employee_number' =>
                        $item->employee_number,

                    'employee_name' =>
                        $item->employee_name,

                    'employee_amount' =>
                        round(
                            $employeeContribution,
                            2
                        ),

                    'employer_amount' =>
                        round(
                            $employerContribution,
                            2
                        ),

                    'total_amount' =>
                        round(
                            $employeeContribution
                            + $employerContribution,
                            2
                        ),
                ];
            }
        }

        $employeeAmount =
            round($employeeAmount, 2);

        $employerAmount =
            round($employerAmount, 2);

        return [
            'employee_amount' =>
                $employeeAmount,

            'employer_amount' =>
                $employerAmount,

            'total_amount' =>
                round(
                    $employeeAmount
                    + $employerAmount,
                    2
                ),

            'employee_count' =>
                $employeeCount,

            'eligible_employee_count' =>
                $eligibleEmployeeCount,

            'details' =>
                $details,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Employee Contributions
    |--------------------------------------------------------------------------
    */

    protected function getEmployeeAmount(
        PayrollRunItem $item,
        string $returnType
    ): float {
        return match ($returnType) {
            'paye' =>
                $this->value($item->paye),

            'nssf' =>
                $this->value($item->nssf),

            'shif' =>
                $this->value($item->shif),

            'housing_levy' =>
                $this->value($item->housing_levy),

            'pension' =>
                $this->getPensionEmployeeAmount(
                    $item
                ),

            'helb' =>
                $this->getHelbEmployeeAmount(
                    $item
                ),

            'nita' =>
                0.00,

            default =>
                0.00,
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Employer Contributions
    |--------------------------------------------------------------------------
    */

    protected function getEmployerAmount(
        PayrollRunItem $item,
        string $returnType
    ): float {
        return match ($returnType) {
            'nssf' =>
                $this->value(
                    $item->employer_nssf
                ),

            'housing_levy' =>
                $this->value(
                    $item->employer_housing_levy
                ),

            'nita' =>
                $this->getNitaAmount($item),

            'pension' =>
                $this->getPensionEmployerAmount(
                    $item
                ),

            default =>
                0.00,
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Pension
    |--------------------------------------------------------------------------
    */

    protected function getPensionEmployeeAmount(
        PayrollRunItem $item
    ): float {
        return $this->value(
            $item->pension_deductions
        );
    }

    protected function getPensionEmployerAmount(
        PayrollRunItem $item
    ): float {
        $metadata =
            is_array($item->metadata)
                ? $item->metadata
                : [];

        $paths = [
            'pension.employer_amount',
            'pension.employer_contribution',
            'pension_employer_amount',
            'employer_pension',
            'employer_pension_contribution',
        ];

        foreach ($paths as $path) {
            $amount = data_get(
                $metadata,
                $path
            );

            if ($amount !== null) {
                return $this->value($amount);
            }
        }

        return 0.00;
    }

    /*
    |--------------------------------------------------------------------------
    | HELB
    |--------------------------------------------------------------------------
    */

    protected function getHelbEmployeeAmount(
        PayrollRunItem $item
    ): float {
        $deductions =
            is_array($item->deductions)
                ? $item->deductions
                : [];

        $amount = 0.00;

        foreach ($deductions as $key => $deduction) {
            if (is_array($deduction)) {
                $name = strtolower(
                    trim(
                        (string) (
                            $deduction['name']
                            ?? $deduction['label']
                            ?? $deduction['code']
                            ?? $deduction['type']
                            ?? ''
                        )
                    )
                );

                $normalizedName = str_replace(
                    [
                        '-',
                        '_',
                        ' ',
                    ],
                    '',
                    $name
                );

                if (
                    str_contains(
                        $normalizedName,
                        'helb'
                    )
                    || str_contains(
                        $normalizedName,
                        'helsb'
                    )
                ) {
                    $amount += $this->value(
                        $deduction['amount']
                        ?? $deduction['value']
                        ?? $deduction['deduction']
                        ?? 0
                    );
                }

                continue;
            }

            if (is_string($key)) {
                $normalizedKey = str_replace(
                    [
                        '-',
                        '_',
                        ' ',
                    ],
                    '',
                    strtolower($key)
                );

                if (
                    str_contains(
                        $normalizedKey,
                        'helb'
                    )
                    || str_contains(
                        $normalizedKey,
                        'helsb'
                    )
                ) {
                    $amount +=
                        $this->value($deduction);
                }
            }
        }

        /*
         * Fallback to metadata.
         */
        if ($amount <= 0) {
            $metadata =
                is_array($item->metadata)
                    ? $item->metadata
                    : [];

            $metadataAmount =
                data_get(
                    $metadata,
                    'helb.amount'
                );

            if ($metadataAmount === null) {
                $metadataAmount =
                    data_get(
                        $metadata,
                        'helb.deduction_amount'
                    );
            }

            if ($metadataAmount === null) {
                $metadataAmount =
                    data_get(
                        $metadata,
                        'helb_deduction'
                    );
            }

            $amount =
                $this->value($metadataAmount);
        }

        return round(
            max(0, $amount),
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | NITA
    |--------------------------------------------------------------------------
    */

    protected function getNitaAmount(
        PayrollRunItem $item
    ): float {
        if (! $item->isNitaEligible()) {
            return 0.00;
        }

        $period =
            $item->payrollRun?->payrollPeriod;

        if (
            ! $period
            || ! $period->end_date
        ) {
            return 0.00;
        }

        $rate =
            NitaRate::applicableFor(
                $period->end_date
            );

        if (! $rate) {
            throw ValidationException::withMessages([
                'nita' => sprintf(
                    'No applicable NITA rate was found for the payroll period ending %s.',
                    Carbon::parse(
                        $period->end_date
                    )->format('d M Y')
                ),
            ]);
        }

        return $this->value(
            $rate->calculateContribution()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Return Period
    |--------------------------------------------------------------------------
    */

    protected function getReturnPeriod(
        PayrollPeriod $period
    ): array {
        $start =
            $period->start_date
                ? Carbon::parse(
                    $period->start_date
                )
                : null;

        $end =
            $period->end_date
                ? Carbon::parse(
                    $period->end_date
                )
                : null;

        if (! $start || ! $end) {
            throw ValidationException::withMessages([
                'payroll_period_id' =>
                    'The payroll period must have a start date and an end date.',
            ]);
        }

        if ($end->lt($start)) {
            throw ValidationException::withMessages([
                'payroll_period_id' =>
                    'The payroll period end date cannot be before the start date.',
            ]);
        }

        return [
            $start->toDateString(),
            $end->toDateString(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Due Date
    |--------------------------------------------------------------------------
    */

    protected function calculateDueDate(
        string $periodEnd,
        string $returnType
    ): string {
        $end =
            Carbon::parse($periodEnd);

        return $end
            ->copy()
            ->addMonthNoOverflow()
            ->startOfMonth()
            ->addDays(8)
            ->toDateString();
    }

    /*
    |--------------------------------------------------------------------------
    | Return Number
    |--------------------------------------------------------------------------
    */

    protected function generateReturnNumber(
        PayrollRun $payrollRun,
        string $returnType
    ): string {
        $period =
            $payrollRun->payrollPeriod;

        $periodCode =
            $period?->start_date
                ? Carbon::parse(
                    $period->start_date
                )->format('Ym')
                : now()->format('Ym');

        $typeCode =
            strtoupper(
                match ($returnType) {
                    'housing_levy' => 'HL',
                    default => $returnType,
                }
            );

        return sprintf(
            'SR-%s-%s-%s',
            $typeCode,
            $periodCode,
            $payrollRun->id
        );
    }

    
    /*
    |--------------------------------------------------------------------------
    | Review
    |--------------------------------------------------------------------------
    */

    /**
     * Review a generated statutory return.
     *
     * This method supports controllers calling review().
     */
    public function review(
        StatutoryReturn $statutoryReturn
    ): StatutoryReturn {
        return $this->markAsReviewed($statutoryReturn);
    }

    /**
     * Mark a generated statutory return as reviewed.
     */
    public function markAsReviewed(
        StatutoryReturn $statutoryReturn
    ): StatutoryReturn {
        if ($statutoryReturn->status !== 'generated') {
            throw ValidationException::withMessages([
                'return' =>
                    'Only generated statutory returns can be marked as reviewed.',
            ]);
        }

        $statutoryReturn->update([
            'status' => 'reviewed',
        ]);

        return $statutoryReturn->fresh();
    }


public function submit(
    StatutoryReturn $statutoryReturn,
    ?string $submissionReference = null,
    ?string $notes = null
): StatutoryReturn {
    if ($statutoryReturn->status !== 'reviewed') {
        throw ValidationException::withMessages([
            'return' =>
                'Only reviewed statutory returns can be submitted.',
        ]);
    }

    $submissionReference = trim(
        (string) $submissionReference
    );

    if ($submissionReference === '') {
        throw ValidationException::withMessages([
            'submission_reference' =>
                'Enter the acknowledgement reference received after submitting the return to the relevant authority.',
        ]);
    }

    $statutoryReturn->update([
        'status' => 'submitted',
        'submitted_at' => now(),
        'submission_reference' => $submissionReference,
        'notes' => $notes ?? $statutoryReturn->notes,
    ]);

    return $statutoryReturn->fresh();
}


    /*
    |--------------------------------------------------------------------------
    | Record Payment
    |--------------------------------------------------------------------------
    */

    public function recordPayment(
        StatutoryReturn $statutoryReturn,
        float $paidAmount,
        ?string $paymentReference = null
    ): StatutoryReturn {
        if (! in_array(
            $statutoryReturn->status,
            [
                'submitted',
                'paid',
            ],
            true
        )) {
            throw ValidationException::withMessages([
                'return' =>
                    'Only submitted or paid statutory returns can have payments recorded.',
            ]);
        }

        if ($paidAmount <= 0) {
            throw ValidationException::withMessages([
                'paid_amount' =>
                    'The payment amount must be greater than zero.',
            ]);
        }

        $paidAmount =
            round($paidAmount, 2);

        $totalAmount =
            $this->value(
                $statutoryReturn->total_amount
            );

        $previouslyPaid =
            $this->value(
                $statutoryReturn->paid_amount
            );

        $newPaidAmount =
            round(
                $previouslyPaid
                + $paidAmount,
                2
            );

        if ($newPaidAmount > $totalAmount) {
            throw ValidationException::withMessages([
                'paid_amount' =>
                    'The total paid amount cannot exceed the statutory return total.',
            ]);
        }

        $fullyPaid =
            $newPaidAmount >= $totalAmount;

        $statutoryReturn->update([
            'status' =>
                $fullyPaid
                    ? 'paid'
                    : 'submitted',

            'paid_at' =>
                $fullyPaid
                    ? now()->toDateString()
                    : $statutoryReturn->paid_at,

            'payment_reference' =>
                $paymentReference
                ?? $statutoryReturn->payment_reference,

            'paid_amount' =>
                $newPaidAmount,
        ]);

        return $statutoryReturn->fresh();
    }

    /*
    |--------------------------------------------------------------------------
    | Filed
    |--------------------------------------------------------------------------
    */

    public function markAsFiled(
        StatutoryReturn $statutoryReturn
    ): StatutoryReturn {
        if (! in_array(
            $statutoryReturn->status,
            [
                'submitted',
                'paid',
            ],
            true
        )) {
            throw ValidationException::withMessages([
                'return' =>
                    'Only submitted or paid statutory returns can be filed.',
            ]);
        }

        $statutoryReturn->update([
            'status' => 'filed',
        ]);

        return $statutoryReturn->fresh();
    }

    /*
    |--------------------------------------------------------------------------
    | Cancel
    |--------------------------------------------------------------------------
    */

    public function cancel(
        StatutoryReturn $statutoryReturn
    ): StatutoryReturn {
        if (in_array(
            $statutoryReturn->status,
            [
                'submitted',
                'paid',
                'filed',
                'cancelled',
            ],
            true
        )) {
            throw ValidationException::withMessages([
                'return' =>
                    'A submitted, paid, filed or already cancelled statutory return cannot be cancelled.',
            ]);
        }

        $statutoryReturn->update([
            'status' => 'cancelled',
        ]);

        return $statutoryReturn->fresh();
    }

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    protected function validateReturnType(
        string $returnType
    ): void {
        if (! in_array(
            $returnType,
            self::RETURN_TYPES,
            true
        )) {
            throw ValidationException::withMessages([
                'return_type' =>
                    'The selected statutory return type is not supported.',
            ]);
        }
    }

    /**
     * Validate that the payroll run can produce a statutory return.
     */
    protected function validatePayrollRun(
        PayrollRun $payrollRun
    ): void {
        if (! $payrollRun->exists) {
            throw ValidationException::withMessages([
                'payroll_run_id' =>
                    'The selected payroll run does not exist.',
            ]);
        }

        if (! $payrollRun->payroll_period_id) {
            throw ValidationException::withMessages([
                'payroll_run_id' =>
                    'The payroll run is not linked to a payroll period.',
            ]);
        }

        $period =
            $payrollRun->payrollPeriod;

        if (! $period) {
            throw ValidationException::withMessages([
                'payroll_run_id' =>
                    'The payroll run is linked to a payroll period that could not be found.',
            ]);
        }

        /*
         * The payroll run does not contain company_id.
         *
         * Company ownership is resolved through the user
         * who created the payroll run.
         */
        $this->resolveCompanyId($payrollRun);
    }

    /*
    |--------------------------------------------------------------------------
    | Numeric Helper
    |--------------------------------------------------------------------------
    */

    protected function value(
        mixed $value
    ): float {
        if (
            $value === null
            || $value === ''
        ) {
            return 0.00;
        }

        if (! is_numeric($value)) {
            return 0.00;
        }

        return round(
            (float) $value,
            2
        );
    }
}