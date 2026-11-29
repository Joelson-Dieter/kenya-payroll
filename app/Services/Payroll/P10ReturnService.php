<?php

namespace App\Services\Payroll;

use App\Models\Company;
use App\Models\Employee;
use App\Models\P10EmployeeDetail;
use App\Models\P10ReturnRevision;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use App\Models\StatutoryReturn;
use App\Models\StatutoryReturnItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class P10ReturnService
{
    /**
     * Generate the original P10 revision from a posted payroll run.
     *
     * Important:
     * - Uses posted payroll snapshot values.
     * - Does not recalculate PAYE.
     * - Does not modify posted payroll records.
     * - Does not overwrite an existing reviewed P10 revision.
     */
    public function generate(PayrollRun $payrollRun): P10ReturnRevision
    {
        return DB::transaction(function () use ($payrollRun) {

            /*
             * Lock and reload the payroll run.
             */
            $run = PayrollRun::query()
                ->with('payrollPeriod')
                ->lockForUpdate()
                ->findOrFail($payrollRun->id);

            if (! $run->isPosted()) {
                throw ValidationException::withMessages([
                    'payroll_run_id' =>
                        'Only a posted payroll run can be used to generate a P10 return.',
                ]);
            }

            if (empty($run->company_id)) {
                throw ValidationException::withMessages([
                    'payroll_run_id' =>
                        'This payroll run does not have a company assigned.',
                ]);
            }

            $company = Company::query()->find($run->company_id);

            if (! $company) {
                throw ValidationException::withMessages([
                    'payroll_run_id' =>
                        'The company belonging to this payroll run could not be found.',
                ]);
            }

            /*
             * Validate payroll period.
             */
            $period = $run->payrollPeriod;

            if (! $period) {
                throw ValidationException::withMessages([
                    'payroll_run_id' =>
                        'This payroll run is not linked to a payroll period.',
                ]);
            }

            if ((int) $period->company_id !== (int) $company->id) {
                throw ValidationException::withMessages([
                    'payroll_run_id' =>
                        'The payroll period does not belong to the payroll run company.',
                ]);
            }

            if (! $period->start_date || ! $period->end_date) {
                throw ValidationException::withMessages([
                    'payroll_period_id' =>
                        'The payroll period must have a start date and an end date.',
                ]);
            }

            $periodStart = Carbon::parse($period->start_date);
            $periodEnd = Carbon::parse($period->end_date);

            if ($periodEnd->lt($periodStart)) {
                throw ValidationException::withMessages([
                    'payroll_period_id' =>
                        'The payroll period end date cannot be before its start date.',
                ]);
            }

            /*
             * Find an existing PAYE return for this payroll run.
             */
            $existingReturn = StatutoryReturn::query()
                ->where('payroll_run_id', $run->id)
                ->where('return_type', 'paye')
                ->lockForUpdate()
                ->first();

            if ($existingReturn) {

                if (
                    (int) $existingReturn->company_id
                    !== (int) $company->id
                ) {
                    throw ValidationException::withMessages([
                        'payroll_run_id' =>
                            'The existing PAYE return belongs to another company.',
                    ]);
                }

                if (
                    in_array(
                        $existingReturn->status,
                        ['submitted', 'filed', 'paid', 'cancelled'],
                        true
                    )
                ) {
                    throw ValidationException::withMessages([
                        'payroll_run_id' =>
                            'The existing PAYE return is finalized and cannot generate another original P10 revision.',
                    ]);
                }

                /*
                 * Reuse the existing original revision.
                 *
                 * This protects employee corrections and review
                 * confirmations from being overwritten.
                 */
                $existingRevision = P10ReturnRevision::query()
                    ->where('statutory_return_id', $existingReturn->id)
                    ->where('return_type', 'original')
                    ->latest('revision_number')
                    ->first();

                if ($existingRevision) {
                    return $existingRevision->load([
                        'statutoryReturn',
                        'employeeDetails',
                        'lumpSumPayments',
                        'fringeBenefits',
                    ]);
                }
            }

            /*
             * Only posted and payable payroll items are included.
             */
            $items = PayrollRunItem::query()
                ->where('payroll_run_id', $run->id)
                ->where('status', PayrollRunItem::STATUS_POSTED)
                ->where('is_payable', true)
                ->orderBy('employee_name')
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'payroll_run_id' =>
                        'This posted payroll run has no posted, payable employee items.',
                ]);
            }

            /*
             * Validate employee ownership and prevent duplicate
             * employee records in the same payroll run.
             */
            $employees = [];

            foreach ($items as $item) {

                if (empty($item->employee_id)) {
                    throw ValidationException::withMessages([
                        'payroll_run_id' =>
                            'A payable payroll item has no employee linked to it. Correct the payroll data before generating P10.',
                    ]);
                }

                $employee = Employee::query()
                    ->whereKey($item->employee_id)
                    ->where('company_id', $company->id)
                    ->first();

                if (! $employee) {
                    throw ValidationException::withMessages([
                        'payroll_run_id' =>
                            'An employee on this payroll run does not belong to the company. P10 generation has been stopped to protect company data.',
                    ]);
                }

                if (isset($employees[$employee->id])) {
                    throw ValidationException::withMessages([
                        'payroll_run_id' =>
                            'An employee appears more than once in this payroll run. Resolve the duplicate before generating P10.',
                    ]);
                }

                $employees[$employee->id] = $employee;
            }

            /*
             * Calculate the parent PAYE return amount using
             * the posted employee PAYE values.
             */
            $totalPaye = round(
                (float) $items->sum(
                    fn ($item) => (float) $item->paye
                ),
                2
            );

            /*
             * PAYE is due by the 9th day of the following month.
             */
            $dueDate = $periodEnd->copy()
                ->addMonthNoOverflow()
                ->startOfMonth()
                ->addDays(8)
                ->toDateString();

            /*
             * Create the parent statutory return if necessary.
             */
            $statutoryReturn = $existingReturn;

            if (! $statutoryReturn) {
                $statutoryReturn = StatutoryReturn::create([
                    'company_id' => $company->id,
                    'payroll_period_id' => $period->id,
                    'payroll_run_id' => $run->id,
                    'return_type' => 'paye',

                    'return_number' => sprintf(
                        'SR-PAYE-%s-%s',
                        $periodStart->format('Ym'),
                        $run->id
                    ),

                    'authority' => 'KRA',
                    'period_start' => $periodStart->toDateString(),
                    'period_end' => $periodEnd->toDateString(),
                    'due_date' => $dueDate,
                    'status' => 'generated',

                    'employee_amount' => $totalPaye,
                    'employer_amount' => 0,
                    'total_amount' => $totalPaye,
                    'paid_amount' => 0,

                    'metadata' => [
                        'generated_from' => 'p10_payroll_snapshot',
                        'payroll_run_id' => $run->id,
                        'payroll_period_id' => $period->id,
                        'company_id' => $company->id,
                    ],
                ]);
            }

            /*
             * Create the original P10 revision.
             */
            $revision = P10ReturnRevision::create([
                'statutory_return_id' => $statutoryReturn->id,
                'revision_number' => 1,
                'return_type' => 'original',
                'status' => 'draft',
                'employer_pin' => $company->kra_pin,
                'period_start' => $periodStart->toDateString(),
                'period_end' => $periodEnd->toDateString(),
                'generated_at' => now(),
                'created_by' => Auth::id(),
                'summary_snapshot' => [],
            ]);

            /*
             * Initialize summary values.
             */
            $employeeCount = 0;
            $missingPinCount = 0;
            $reviewCount = 0;

            $totalGrossPay = 0.00;
            $totalTaxablePay = 0.00;
            $totalEmployeePaye = 0.00;
            $totalShif = 0.00;
            $totalNssf = 0.00;
            $totalHousingLevy = 0.00;

            /*
             * Generate employee-level P10 details.
             */
            foreach ($items as $item) {

                $employee = $employees[$item->employee_id];

                /*
                 * Employee name.
                 */
                $employeeName = trim(
                    (string) (
                        $item->employee_name
                        ?: implode(' ', array_filter([
                            $employee->first_name,
                            $employee->middle_name,
                            $employee->last_name,
                            $employee->other_name,
                        ]))
                    )
                );

                if ($employeeName === '') {
                    $employeeName = 'Employee ' . $employee->id;
                }

                $employeePin = $employee->kra_pin ?: null;

                /*
                 * Cash earnings from the posted payroll components.
                 *
                 * These are the components currently available
                 * in the payroll run item snapshot.
                 */
                $cashPay = round(
                    (float) $item->basic_salary
                    + (float) $item->housing_allowance
                    + (float) $item->transport_allowance
                    + (float) $item->other_allowances
                    + (float) $item->overtime_pay
                    + (float) $item->bonus
                    + (float) $item->commission,
                    2
                );

                /*
                 * These values are taken directly from the
                 * posted payroll snapshot.
                 *
                 * Do not recalculate them in this service.
                 */
                $grossPay = round((float) $item->gross_pay, 2);
                $taxablePay = round((float) $item->taxable_pay, 2);
                $paye = round((float) $item->paye, 2);
                $shif = round((float) $item->shif, 2);
                $nssf = round((float) $item->nssf, 2);
                $housingLevy = round((float) $item->housing_levy, 2);

                /*
                 * Initial warnings.
                 *
                 * Missing information must be reviewed before
                 * this employee can be included in a final export.
                 */
                $warnings = [];

                if (blank($company->kra_pin)) {
                    $warnings[] = 'Employer KRA PIN is missing.';
                }

                if (blank($employeePin)) {
                    $warnings[] = 'Employee KRA PIN is missing.';
                    $missingPinCount++;
                }

                if ($grossPay < 0 || $cashPay < 0 || $taxablePay < 0) {
                    $warnings[] = 'Negative payroll earnings or taxable pay require investigation.';
                }

                if ($paye < 0 || $shif < 0 || $nssf < 0 || $housingLevy < 0) {
                    $warnings[] = 'One or more statutory payroll amounts are negative and require investigation.';
                }

                /*
                 * These identity fields must be confirmed
                 * by the reviewer.
                 */
                $warnings[] = 'Employee resident status requires confirmation.';

                $warnings[] = 'Employee type requires confirmation against the KRA return classification.';

                $warnings[] = 'Person with disability status has not been confirmed.';

                /*
                 * Cash earnings reconciliation.
                 *
                 * If the payroll gross differs from the sum of
                 * the available cash earnings components, the
                 * difference must be reviewed.
                 */
                if (abs($cashPay - $grossPay) > 0.01) {
                    $warnings[] = 'Cash earnings components do not reconcile with posted payroll gross pay. Review the difference and any separately reportable benefits.';
                }

                /*
                 * Benefits are initialized to zero because the
                 * current payroll snapshot does not separately
                 * establish these KRA benefit classifications.
                 *
                 * The reviewer must confirm the correct amounts.
                 */
                $warnings[] = 'Car, meals, other non-cash and housing benefits require review and confirmation.';

                /*
                 * Deduction classifications require review.
                 */
                $warnings[] = 'Qualifying pension, mortgage interest and post-retirement medical fund information requires confirmation.';

                if ((float) $item->pension_deductions > 0) {
                    $warnings[] = 'Pension deductions exist. Confirm the qualifying pension amount before entering it in the P10 return.';
                }

                /*
                 * Self-assessed PAYE is not separately captured
                 * by the current payroll snapshot.
                 */
                $warnings[] = 'Self-assessed PAYE information requires confirmation.';

                /*
                 * Find an existing statutory return employee item.
                 */
                $statutoryItem = StatutoryReturnItem::query()
                    ->where('statutory_return_id', $statutoryReturn->id)
                    ->where('employee_id', $employee->id)
                    ->first();

                /*
                 * Never silently relink an existing statutory item
                 * to a different payroll snapshot.
                 */
                if (
                    $statutoryItem
                    && (int) $statutoryItem->payroll_run_item_id
                        !== (int) $item->id
                ) {
                    throw ValidationException::withMessages([
                        'payroll_run_id' =>
                            'An existing statutory return employee record is linked to a different payroll item. Manual reconciliation is required.',
                    ]);
                }

                /*
                 * Create or update the statutory return employee item.
                 */
                $statutoryItem = StatutoryReturnItem::updateOrCreate(
                    [
                        'statutory_return_id' => $statutoryReturn->id,
                        'employee_id' => $employee->id,
                    ],
                    [
                        'payroll_run_item_id' => $item->id,

                        'employee_number' => $item->employee_number
                            ?: $employee->employee_number,

                        'employee_name' => $employeeName,
                        'id_number' => $employee->national_id,

                        'gross_pay' => $grossPay,
                        'taxable_pay' => $taxablePay,
                        'pensionable_pay' => 0,

                        'employee_amount' => $paye,
                        'employer_amount' => 0,
                        'total_amount' => $paye,

                        'breakdown' => [
                            'basic_salary' => (float) $item->basic_salary,
                            'housing_allowance' => (float) $item->housing_allowance,
                            'transport_allowance' => (float) $item->transport_allowance,
                            'other_allowances' => (float) $item->other_allowances,
                            'overtime_pay' => (float) $item->overtime_pay,
                            'bonus' => (float) $item->bonus,
                            'commission' => (float) $item->commission,

                            'shif' => $shif,
                            'nssf' => $nssf,
                            'housing_levy' => $housingLevy,
                            'pension_deductions' => (float) $item->pension_deductions,

                            'personal_relief' => (float) $item->personal_relief,
                            'insurance_relief' => (float) $item->insurance_relief,
                            'paye' => $paye,

                            'payroll_run_item_id' => $item->id,
                        ],
                    ]
                );

                /*
                 * All newly generated employees require review.
                 */
                $validationStatus = 'review_required';

                /*
                 * Generate the P10 employee detail.
                 */
                P10EmployeeDetail::updateOrCreate(
                    [
                        'p10_return_revision_id' => $revision->id,
                        'statutory_return_item_id' => $statutoryItem->id,
                    ],
                    [
                        'employee_pin' => $employeePin,
                        'employee_name' => $employeeName,

                        'resident_status' => null,
                        'employee_type' => null,
                        'is_person_with_disability' => null,
                        'exemption_certificate_number' => null,

                        /*
                         * KRA cash pay.
                         */
                        'total_cash_pay' => $cashPay,

                        /*
                         * Benefits are not assumed.
                         * The reviewer must confirm them.
                         */
                        'car_benefit' => 0,
                        'meals_benefit' => 0,
                        'other_non_cash_benefits' => 0,
                        'housing_type' => null,
                        'housing_benefit' => 0,
                        'other_benefits' => 0,

                        /*
                         * Posted payroll gross pay.
                         */
                        'total_gross_pay' => $grossPay,

                        /*
                         * Posted statutory deductions.
                         */
                        'shif_contribution' => $shif,
                        'nssf_contribution' => $nssf,
                        'affordable_housing_levy' => $housingLevy,

                        /*
                         * Do not automatically classify all
                         * payroll pension deductions as qualifying
                         * P10 pension contributions.
                         */
                        'other_pension_contribution' => 0,
                        'post_retirement_medical_fund' => 0,
                        'mortgage_interest' => 0,

                        /*
                         * Tax figures from the posted payroll run.
                         */
                        'taxable_pay' => $taxablePay,
                        'monthly_personal_relief' => (float) $item->personal_relief,
                        'insurance_relief' => (float) $item->insurance_relief,
                        'paye_tax' => $paye,

                        /*
                         * Not separately recorded in the current
                         * payroll snapshot.
                         */
                        'self_assessed_paye_tax' => $paye,

                        'validation_status' => $validationStatus,
                        'validation_errors' => $warnings,

                        /*
                         * Preserve the original posted payroll data
                         * for audit and reconciliation.
                         */
                        'source_snapshot' => [
                            'payroll_run_id' => $run->id,
                            'payroll_period_id' => $period->id,
                            'payroll_run_item_id' => $item->id,
                            'employee_id' => $employee->id,

                            'employee_number' => $item->employee_number,
                            'employee_pin' => $employeePin,
                            'national_id' => $employee->national_id,

                            'gross_pay' => $grossPay,
                            'taxable_pay' => $taxablePay,
                            'paye' => $paye,

                            'shif' => $shif,
                            'nssf' => $nssf,
                            'housing_levy' => $housingLevy,

                            'pension_deductions' => (float) $item->pension_deductions,

                            'personal_relief' => (float) $item->personal_relief,
                            'insurance_relief' => (float) $item->insurance_relief,

                            'cash_pay' => $cashPay,

                            'cash_earnings_components' => [
                                'basic_salary' => (float) $item->basic_salary,
                                'housing_allowance' => (float) $item->housing_allowance,
                                'transport_allowance' => (float) $item->transport_allowance,
                                'other_allowances' => (float) $item->other_allowances,
                                'overtime_pay' => (float) $item->overtime_pay,
                                'bonus' => (float) $item->bonus,
                                'commission' => (float) $item->commission,
                            ],
                        ],

                        'notes' => 'Generated from posted payroll data. Review all employee information, benefits and deductions before filing.',
                    ]
                );

                /*
                 * Update summary totals.
                 */
                $employeeCount++;
                $reviewCount++;

                $totalGrossPay += $grossPay;
                $totalTaxablePay += $taxablePay;
                $totalEmployeePaye += $paye;
                $totalShif += $shif;
                $totalNssf += $nssf;
                $totalHousingLevy += $housingLevy;
            }

            /*
             * Update parent PAYE statutory return totals.
             */
            $statutoryReturn->update([
                'employee_amount' => round($totalEmployeePaye, 2),
                'employer_amount' => 0,
                'total_amount' => round($totalEmployeePaye, 2),
            ]);

            /*
             * Save P10 revision summary.
             */
            $revision->update([
                'summary_snapshot' => [
                    'employee_count' => $employeeCount,
                    'employees_requiring_review' => $reviewCount,
                    'employees_missing_pin' => $missingPinCount,

                    'total_gross_pay' => round($totalGrossPay, 2),
                    'total_taxable_pay' => round($totalTaxablePay, 2),
                    'total_paye' => round($totalEmployeePaye, 2),

                    'total_shif' => round($totalShif, 2),
                    'total_nssf' => round($totalNssf, 2),
                    'total_housing_levy' => round($totalHousingLevy, 2),

                    'source' => 'posted_payroll_run',
                    'payroll_run_id' => $run->id,
                    'payroll_period_id' => $period->id,
                    'company_id' => $company->id,

                    'generated_at' => now()->toDateTimeString(),
                ],
            ]);

            return $revision->load([
                'statutoryReturn',
                'employeeDetails',
                'lumpSumPayments',
                'fringeBenefits',
            ]);
        });
    }
}
