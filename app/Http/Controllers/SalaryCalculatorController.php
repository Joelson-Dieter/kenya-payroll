<?php

namespace App\Http\Controllers;

use App\Models\HousingLevyRate;
use App\Models\ShifRate;
use App\Services\Payroll\NssfCalculationService;
use App\Services\Payroll\PayeCalculationService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use InvalidArgumentException;

class SalaryCalculatorController extends Controller
{
    private const PENSION_TAX_DEDUCTION_LIMIT = 30000.00;

    private const MORTGAGE_INTEREST_MONTHLY_LIMIT = 25000.00;

    public function __construct(
        private readonly PayeCalculationService $payeCalculationService,
        private readonly NssfCalculationService $nssfCalculationService,
    ) {
    }

    /**
     * Display the standalone salary calculator.
     */
    public function index()
    {
        return view('salary-calculator.index', [
            'result' => null,
            'defaults' => [
                'payroll_month' => now()->format('Y-m'),
                'gross_salary' => '',
                'pension_contribution' => '0',
                'mortgage_interest' => '0',
            ],
        ]);
    }

    /**
     * Calculate estimated statutory deductions and net salary.
     *
     * No employee, payroll period, payroll run, or payslip is created.
     */
    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'payroll_month' => [
                'required',
                'date_format:Y-m',
                'before_or_equal:' . now()->format('Y-m'),
            ],
            'gross_salary' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999',
            ],
            'pension_contribution' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999',
            ],
            'mortgage_interest' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999',
            ],
        ]);

        $gross = round((float) $validated['gross_salary'], 2);

        $pension = round(
            (float) ($validated['pension_contribution'] ?? 0),
            2
        );

        $mortgageInterest = round(
            (float) ($validated['mortgage_interest'] ?? 0),
            2
        );

        $calculationDate = Carbon::createFromFormat(
            '!Y-m',
            $validated['payroll_month']
        )->endOfMonth();

        /*
         * Resolve statutory rates applicable to the selected month.
         */
        $shifRate = ShifRate::applicableFor($calculationDate);

        $housingRate = HousingLevyRate::applicableFor(
            $calculationDate
        );

        if (! $shifRate) {
            return back()
                ->withInput()
                ->withErrors([
                    'gross_salary' =>
                        'No active SHIF rate is configured for the selected month.',
                ]);
        }

        if (! $housingRate) {
            return back()
                ->withInput()
                ->withErrors([
                    'gross_salary' =>
                        'No active Housing Levy rate is configured for the selected month.',
                ]);
        }

        if (! $this->payeCalculationService->hasApplicableBands(
            $calculationDate
        )) {
            return back()
                ->withInput()
                ->withErrors([
                    'gross_salary' =>
                        'No applicable PAYE tax bands are configured for the selected month.',
                ]);
        }

        try {
            /*
             * Reuse the existing NSSF calculation service.
             */
            $nssf = $this->nssfCalculationService->calculate(
                $gross,
                $calculationDate
            );

            $nssfEmployee = round(
                (float) $nssf['employee_contribution'],
                2
            );

            $nssfEmployer = round(
                (float) $nssf['employer_contribution'],
                2
            );

            /*
             * Use existing effective-dated rate model calculations.
             */
            $shif = round(
                $shifRate->calculateContribution($gross),
                2
            );

            $housingEmployee = round(
                $housingRate->calculateEmployeeContribution($gross),
                2
            );

            $housingEmployer = round(
                $housingRate->calculateEmployerContribution($gross),
                2
            );

            /*
             * NSSF and employee pension contributions share the
             * configured KSh 30,000 tax-deduction ceiling.
             *
             * This is an estimate based on the user's entered
             * pension contribution, not a verified pension enrollment.
             */
            $allowableNssfAndPension = min(
                self::PENSION_TAX_DEDUCTION_LIMIT,
                $nssfEmployee + $pension
            );

            /*
             * Mortgage interest is not a take-home-pay deduction.
             * Only the assumed allowable monthly amount reduces
             * taxable income in this estimate.
             */
            $allowableMortgageInterest = min(
                self::MORTGAGE_INTEREST_MONTHLY_LIMIT,
                $mortgageInterest
            );

            /*
             * Follow the taxable-pay sequence in the existing
             * payroll processing logic, with mortgage interest
             * added as an optional estimator input.
             */
            $taxableIncome = max(
                0,
                round(
                    $gross
                    - $allowableNssfAndPension
                    - $shif
                    - $housingEmployee
                    - $allowableMortgageInterest,
                    2
                )
            );

            $payeResult = $this->payeCalculationService->calculate(
                $taxableIncome,
                $calculationDate
            );

            $paye = round((float) $payeResult['paye'], 2);

            $totalDeductions = round(
                $nssfEmployee
                + $pension
                + $shif
                + $housingEmployee
                + $paye,
                2
            );

            $netSalary = round(
                max(0, $gross - $totalDeductions),
                2
            );

            $result = [
                'payroll_month' => $validated['payroll_month'],
                'calculation_date' => $calculationDate->toDateString(),

                'gross_salary' => $gross,
                'taxable_income' => $taxableIncome,

                'paye' => $paye,
                'gross_tax' => (float) $payeResult['gross_tax'],
                'personal_relief' => (float) $payeResult['personal_relief_applied'],

                'nssf' => $nssfEmployee,
                'nssf_employer' => $nssfEmployer,
                'nssf_rate_name' => $nssf['nssf_rate_name'],

                'pension' => $pension,
                'allowable_nssf_pension' => $allowableNssfAndPension,

                'shif' => $shif,
                'shif_rate_name' => $shifRate->name,

                'housing_levy' => $housingEmployee,
                'housing_levy_employer' => $housingEmployer,
                'housing_rate_name' => $housingRate->name,

                'mortgage_interest_entered' => $mortgageInterest,
                'mortgage_interest_allowed' => $allowableMortgageInterest,

                'total_deductions' => $totalDeductions,
                'net_salary' => $netSalary,

                'employer_contributions' => round(
                    $nssfEmployer + $housingEmployer,
                    2
                ),

                'total_employment_cost' => round(
                    $gross + $nssfEmployer + $housingEmployer,
                    2
                ),
            ];

            return view('salary-calculator.index', [
                'result' => $result,
                'defaults' => [
                    'payroll_month' => $validated['payroll_month'],
                    'gross_salary' => $validated['gross_salary'],
                    'pension_contribution' => $validated['pension_contribution'] ?? '0',
                    'mortgage_interest' => $validated['mortgage_interest'] ?? '0',
                ],
            ]);
        } catch (ModelNotFoundException) {
            return back()
                ->withInput()
                ->withErrors([
                    'gross_salary' =>
                        'No applicable NSSF rate is configured for the selected month.',
                ]);
        } catch (InvalidArgumentException $exception) {
            return back()
                ->withInput()
                ->withErrors([
                    'gross_salary' => $exception->getMessage(),
                ]);
        }
    }
}
