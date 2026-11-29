<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\P10EmployeeDetail;
use App\Models\P10ReturnRevision;
use App\Models\StatutoryReturn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class P10ReviewController extends Controller
{
    /**
     * Open the latest available P10 review for the logged-in company.
     */
    public function latestReview(): RedirectResponse
    {
        $companyId = auth()->user()?->company_id;

        if (! $companyId) {
            abort(403, 'Your account is not linked to a company.');
        }

        $statutoryReturn = StatutoryReturn::query()
            ->where('company_id', $companyId)
            ->where('return_type', 'paye')
            ->whereHas('p10Revisions')
            ->latest('id')
            ->first();

        if (! $statutoryReturn) {
            return redirect()
                ->route('statutory-returns.index', [
                    'return_type' => 'paye',
                ])
                ->with(
                    'error',
                    'No P10 review is available yet. Please prepare a P10 return first.'
                );
        }

        return redirect()->route(
            'statutory-returns.p10-review',
            $statutoryReturn
        );
    }

    /**
     * Display a P10 return and employee-level review information.
     */
    public function show(
        StatutoryReturn $statutoryReturn
    ): View|RedirectResponse {
        $this->ensureReturnOwnership($statutoryReturn);

        if ($statutoryReturn->return_type !== 'paye') {
            abort(404, 'A P10 review is only available for PAYE returns.');
        }

        $statutoryReturn->load([
            'payrollPeriod',
            'payrollRun',
        ]);

        $revision = $statutoryReturn->p10Revisions()
            ->with([
                'employeeDetails' => fn ($query) => $query
                    ->orderBy('employee_name'),
                'lumpSumPayments',
                'fringeBenefits',
            ])
            ->orderByDesc('revision_number')
            ->first();

        if (! $revision) {
            return redirect()
                ->route('statutory-returns.index', [
                    'return_type' => 'paye',
                ])
                ->with(
                    'error',
                    'This PAYE return has not yet been prepared for P10 review. '
                    . 'No P10 revision exists for this return.'
                );
        }

        $employeeDetails = $revision->employeeDetails;
        $summary = $revision->summary_snapshot ?? [];

        $totalEmployees = $employeeDetails->count();

        $employeesRequiringReview = $employeeDetails
            ->where('validation_status', 'review_required')
            ->count();

        $employeesValid = $employeeDetails
            ->where('validation_status', 'valid')
            ->count();

        $employeesPending = $employeeDetails
            ->whereNotIn('validation_status', [
                'valid',
                'review_required',
            ])
            ->count();

        $totalWarnings = 0;

        foreach ($employeeDetails as $employee) {
            $errors = $employee->validation_errors ?? [];

            if (is_array($errors)) {
                $totalWarnings += count($errors);
            }
        }

        $totals = [
            'gross' => (float) (
                $summary['total_gross_pay']
                ?? $employeeDetails->sum('total_gross_pay')
            ),

            'taxable' => (float) (
                $summary['total_taxable_pay']
                ?? $employeeDetails->sum('taxable_pay')
            ),

            'paye' => (float) (
                $summary['total_paye']
                ?? $employeeDetails->sum('paye_tax')
            ),

            'shif' => (float) (
                $summary['total_shif']
                ?? $employeeDetails->sum('shif_contribution')
            ),

            'nssf' => (float) (
                $summary['total_nssf']
                ?? $employeeDetails->sum('nssf_contribution')
            ),

            'housing_levy' => (float) (
                $summary['total_housing_levy']
                ?? $employeeDetails->sum('affordable_housing_levy')
            ),
        ];

        $allEmployeesValid = $totalEmployees > 0
            && $employeesValid === $totalEmployees
            && $totalWarnings === 0;

        return view('statutory-returns.p10-review', [
            'statutoryReturn' => $statutoryReturn,
            'revision' => $revision,
            'employeeDetails' => $employeeDetails,
            'summary' => $summary,
            'totals' => $totals,
            'totalEmployees' => $totalEmployees,
            'employeesRequiringReview' => $employeesRequiringReview,
            'employeesValid' => $employeesValid,
            'employeesPending' => $employeesPending,
            'totalWarnings' => $totalWarnings,
            'allEmployeesValid' => $allEmployeesValid,
        ]);
    }

    /**
     * Export employee details in exact KRA P10 Sheet B A-Y order.
     *
     * Exactly 25 columns are written for each employee.
     *
     * N, U and X are intentionally blank because KRA calculates them.
     * Y contains actual PAYE deducted according to posted payroll.
     */
    public function exportCsv(
        Request $request,
        StatutoryReturn $statutoryReturn
    ): Response|RedirectResponse {
        $this->ensureReturnOwnership($statutoryReturn);

        if ($statutoryReturn->return_type !== 'paye') {
            abort(404, 'A P10 CSV export is only available for PAYE returns.');
        }

        $validated = $request->validate([
            'revision_id' => [
                'nullable',
                'integer',
            ],
        ]);

        $revisionQuery = $statutoryReturn->p10Revisions()
            ->with([
                'employeeDetails' => fn ($query) => $query
                    ->with([
                        'statutoryReturnItem.payrollRunItem',
                    ])
                    ->orderBy('employee_name')
                    ->orderBy('id'),
            ]);

        if (! empty($validated['revision_id'])) {
            $revisionQuery->whereKey($validated['revision_id']);
        } else {
            $revisionQuery->orderByDesc('revision_number');
        }

        $revision = $revisionQuery->first();

        if (! $revision) {
            return redirect()
                ->route('statutory-returns.index', [
                    'return_type' => 'paye',
                ])
                ->with(
                    'error',
                    'P10 CSV export is unavailable. This PAYE return '
                    . 'does not have a P10 revision.'
                );
        }

        if (in_array($revision->status, [
            'cancelled',
            'superseded',
        ], true)) {
            abort(403, 'This P10 revision cannot be exported.');
        }

        $company = Company::query()
            ->whereKey($statutoryReturn->company_id)
            ->first();

        if (! $company || blank($company->kra_pin)) {
            return back()->with(
                'error',
                'The employer KRA PIN is missing. Update the company details before exporting.'
            );
        }

        $employees = $revision->employeeDetails;

        if ($employees->isEmpty()) {
            return back()->with(
                'error',
                'There are no employee records to export.'
            );
        }

        /*
         * Validate employee reviews and KRA dropdown values.
         */
        $reviewProblems = [];

        foreach ($employees as $employee) {
            $warnings = $employee->validation_errors ?? [];

            if (! is_array($warnings)) {
                $warnings = [];
            }

            $confirmations = $employee->review_confirmations ?? [];

            if (! is_array($confirmations)) {
                $confirmations = [];
            }

            $requiredConfirmations = [
                'identity',
                'benefits',
                'deductions',
                'self_assessed_paye',
            ];

            $missingConfirmations = [];

            foreach ($requiredConfirmations as $confirmation) {
                if (empty($confirmations[$confirmation])) {
                    $missingConfirmations[] = $confirmation;
                }
            }

            $statutoryItem = $employee->statutoryReturnItem;
            $payrollItem = $statutoryItem?->payrollRunItem;
            $sourcePaye = $payrollItem?->paye;

            $payeLinkMissing = $statutoryItem === null
                || (int) $statutoryItem->statutory_return_id
                    !== (int) $statutoryReturn->id
                || $payrollItem === null
                || $sourcePaye === null;

            $payeMismatch = ! $payeLinkMissing
                && abs(
                    round((float) $employee->self_assessed_paye_tax, 2)
                    - round((float) $sourcePaye, 2)
                ) > 0.01;

            $invalidHousingType = $this->kraHousingType(
                $employee->housing_type
            ) === null;

            if (
                $employee->validation_status !== 'valid'
                || count($warnings) > 0
                || empty($employee->reviewed_at)
                || count($missingConfirmations) > 0
                || $payeLinkMissing
                || $payeMismatch
                || $invalidHousingType
                || blank($this->kraResidentStatus(
                    $employee->resident_status
                ))
                || blank($this->kraEmployeeType(
                    $employee->employee_type
                ))
                || $employee->is_person_with_disability === null
            ) {
                $reviewProblems[] = $employee->employee_name
                    ?: 'Employee record #' . $employee->id;
            }
        }

        if (count($reviewProblems) > 0) {
            $names = implode(', ', array_slice($reviewProblems, 0, 5));

            $message = 'P10 CSV export blocked. '
                . count($reviewProblems)
                . ' employee record(s) still require review.';

            if ($names !== '') {
                $message .= ' Examples: ' . $names . '.';
            }

            $message .= ' Check employee confirmations, KRA dropdown values, '
                . 'and ensure Self-Assessed PAYE agrees with posted payroll.';

            return back()->with('error', $message);
        }

        /*
         * Exact KRA P10 Sheet B mapping.
         *
         * N, U and X are left blank for the KRA workbook to calculate.
         * Y contains the actual PAYE deducted in posted payroll.
         */

        $filename = 'P10_Sheet_B_'
            . $statutoryReturn->return_number
            . '_Revision_'
            . $revision->revision_number
            . '.csv';

        return response()->streamDownload(
            function () use ($employees) {
                $output = fopen('php://output', 'wb');

                if ($output === false) {
                    throw new \RuntimeException(
                        'Unable to open the CSV output stream.'
                    );
                }

                foreach ($employees as $employee) {
                    $residentStatus = $this->kraResidentStatus(
                        $employee->resident_status
                    );

                    $employeeType = $this->kraEmployeeType(
                        $employee->employee_type
                    );

                    $pwd = $employee->is_person_with_disability === null
                        ? ''
                        : (
                            (bool) $employee->is_person_with_disability
                                ? 'Yes'
                                : 'No'
                        );

                    $housingType = $this->kraHousingType(
                        $employee->housing_type
                    );

                    $statutoryItem = $employee->statutoryReturnItem;
                    $payrollItem = $statutoryItem->payrollRunItem;

                    /*
                     * Column Y must use actual posted payroll PAYE.
                     * Never recalculate PAYE during CSV export.
                     */
                    $payrollPaye = (float) $payrollItem->paye;

                    /*
                     * Build exactly 25 columns, A through Y.
                     *
                     * Do not remove empty columns. Their positions
                     * are significant to the KRA import template.
                     */
                    $row = [
                        // A - Employee PIN
                        $this->csvText($employee->employee_pin),

                        // B - Employee Name
                        $this->csvText($employee->employee_name),

                        // C - Resident Status
                        $residentStatus,

                        // D - Type of Employee
                        $employeeType,

                        // E - PWD
                        $pwd,

                        // F - Exemption Certificate Number
                        $this->csvText(
                            $employee->exemption_certificate_number
                        ),

                        // G - Total Cash Pay (A)
                        $this->csvMoney($employee->total_cash_pay),

                        // H - Car Benefit (B)
                        $this->csvMoney($employee->car_benefit),

                        // I - Meals Benefit (C)
                        $this->csvMoney($employee->meals_benefit),

                        // J - Non-Cash Benefits (D)
                        $this->csvMoney(
                            $employee->other_non_cash_benefits
                        ),

                        // K - Type of Housing
                        $housingType,

                        // L - Housing Benefit (F)
                        $housingType === 'Benefit not given'
                            ? ''
                            : $this->csvMoney($employee->housing_benefit),

                        // M - Other Benefits (G)
                        $this->csvMoney($employee->other_benefits),

                        // N - Total Gross Pay (calculated by KRA)
                        '',

                        // O - SHIF (I)
                        $this->csvMoney($employee->shif_contribution),

                        // P - NSSF (J)
                        $this->csvMoney($employee->nssf_contribution),

                        // Q - Other Pension (K)
                        $this->csvMoney(
                            $employee->other_pension_contribution
                        ),

                        // R - Post Retirement Medical Fund (L)
                        $this->csvMoney(
                            $employee->post_retirement_medical_fund
                        ),

                        // S - Mortgage Interest (M)
                        $this->csvMoney($employee->mortgage_interest),

                        // T - Affordable Housing Levy (N)
                        $this->csvMoney(
                            $employee->affordable_housing_levy
                        ),

                        // U - Taxable Pay (calculated by KRA)
                        '',

                        // V - Monthly Personal Relief (P)
                        $this->csvMoney(
                            $employee->monthly_personal_relief
                        ),

                        // W - Insurance Relief (Q)
                        $this->csvMoney($employee->insurance_relief),

                        // X - PAYE Tax (calculated by KRA)
                        '',

                        // Y - Self-Assessed PAYE Tax (S)
                        $this->csvMoney($payrollPaye),
                    ];

                    if (count($row) !== 25) {
                        fclose($output);

                        throw new \RuntimeException(
                            'Invalid P10 CSV record. '
                            . 'Each employee must have exactly 25 columns, A to Y.'
                        );
                    }

                    $this->writeP10CsvRow($output, $row);
                }

                fclose($output);
            },
            $filename,
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
                'Pragma' => 'no-cache',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Convert database resident status to the exact KRA dropdown value.
     */
    private function kraResidentStatus(mixed $value): string
    {
        return match (strtolower(trim((string) $value))) {
            'resident' => 'Resident',
            'non_resident',
            'non-resident' => 'Non-Resident',
            default => '',
        };
    }

    /**
     * Convert database employee type to the exact KRA dropdown value.
     */
    private function kraEmployeeType(mixed $value): string
    {
        return match (strtolower(trim((string) $value))) {
            'primary',
            'primary employee' => 'Primary Employee',

            'secondary',
            'secondary employee' => 'Secondary Employee',

            default => '',
        };
    }

    /**
     * Normalize housing type to the exact KRA workbook dropdown values.
     */
    private function kraHousingType(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        if ($value === '') {
            return 'Benefit not given';
        }

        $normalized = strtolower(
            preg_replace('/[^a-z0-9]+/i', ' ', $value)
        );

        $normalized = trim(
            preg_replace('/\s+/', ' ', $normalized)
        );

        return match ($normalized) {
            'benefit not given' =>
                'Benefit not given',

            'employers owned house',
            'employer owned house',
            'employer owned',
            'employer owned property',
            'employer owned housing' =>
                "Employer's Owned House",

            'employers rented house',
            'employer rented house',
            'employer rented',
            'employer rented property',
            'employer rented housing' =>
                "Employer's Rented House",

            'agriculture farm',
            'agricultural farm' =>
                'Agriculture Farm',

            'house to non full time service director',
            'house to non full time director',
            'non full time service director' =>
                'House to Non full time service Director',

            default => null,
        };
    }

    /**
     * Calculate gross pay using the KRA simplified P10 Sheet B formula.
     *
     * KRA workbook formula:
     *
     * Cash pay
     * + Car benefit
     * + Meals benefit exceeding KSh 5,000
     * + Non-cash benefits where the value exceeds KSh 5,000
     * + Housing benefit
     * + Other benefits
     *
     * Note: For non-cash benefits, the workbook includes the full amount
     * when the amount exceeds KSh 5,000. It does not subtract KSh 5,000.
     */
    private function calculateKraGrossPay(
        P10EmployeeDetail $employee
    ): float {
        $cashPay = (float) ($employee->total_cash_pay ?? 0);
        $carBenefit = (float) ($employee->car_benefit ?? 0);
        $mealsBenefit = (float) ($employee->meals_benefit ?? 0);
        $nonCashBenefits = (float) (
            $employee->other_non_cash_benefits ?? 0
        );
        $housingBenefit = (float) ($employee->housing_benefit ?? 0);
        $otherBenefits = (float) ($employee->other_benefits ?? 0);

        $taxableMealsBenefit = max(
            0,
            $mealsBenefit - 5000
        );

        $taxableNonCashBenefits = $nonCashBenefits > 5000
            ? $nonCashBenefits
            : 0;

        $grossPay = $cashPay
            + $carBenefit
            + $taxableMealsBenefit
            + $taxableNonCashBenefits
            + $housingBenefit
            + $otherBenefits;

        return round($grossPay, 2);
    }

    /**
     * Convert numeric value to a consistent CSV money value.
     */
    private function csvMoney(mixed $value): string
    {
        return number_format(
            round((float) ($value ?? 0), 2),
            2,
            '.',
            ''
        );
    }

    /**
     * Convert text to a safe single-line CSV value.
     */
    private function csvText(mixed $value): string
    {
        return trim((string) ($value ?? ''));
    }

    /**
     * Write one properly escaped CSV record.
     */
    private function writeP10CsvRow($output, array $row): void
    {
        $fields = [];

        foreach ($row as $value) {
            $value = (string) ($value ?? '');

            if (
                str_contains($value, ',')
                || str_contains($value, '"')
                || str_contains($value, "\r")
                || str_contains($value, "\n")
            ) {
                $value = '"'
                    . str_replace('"', '""', $value)
                    . '"';
            }

            $fields[] = $value;
        }

        $written = fwrite(
            $output,
            implode(',', $fields) . "\r\n"
        );

        if ($written === false) {
            throw new \RuntimeException(
                'Unable to write a P10 CSV employee record.'
            );
        }
    }

    /**
     * Display an individual employee's P10 review form.
     */
    public function editEmployee(
        StatutoryReturn $statutoryReturn,
        P10EmployeeDetail $employeeDetail
    ): View {
        $revision = $this->ensureEmployeeBelongsToReturn(
            $statutoryReturn,
            $employeeDetail
        );

        $this->ensureReturnIsEditable(
            $statutoryReturn,
            $revision
        );

        $employeeDetail->load([
            'statutoryReturnItem.payrollRunItem',
        ]);

        $statutoryItem = $employeeDetail->statutoryReturnItem;

        if (
            $statutoryItem
            && (int) $statutoryItem->statutory_return_id
                === (int) $statutoryReturn->id
            && $statutoryItem->payrollRunItem
            && $statutoryItem->payrollRunItem->paye !== null
        ) {
            $employeeDetail->self_assessed_paye_tax =
                $statutoryItem->payrollRunItem->paye;
        }

        return view('statutory-returns.p10-employee-edit', [
            'statutoryReturn' => $statutoryReturn,
            'revision' => $revision,
            'employee' => $employeeDetail,
            'employeeDetail' => $employeeDetail,
        ]);
    }

    /**
     * Save reviewed employee information and rebuild validation warnings.
     */
    public function updateEmployee(
        Request $request,
        StatutoryReturn $statutoryReturn,
        P10EmployeeDetail $employeeDetail
    ): RedirectResponse {
        $revision = $this->ensureEmployeeBelongsToReturn(
            $statutoryReturn,
            $employeeDetail
        );

        $this->ensureReturnIsEditable(
            $statutoryReturn,
            $revision
        );

        $validated = $request->validate([
            'employee_pin' => [
                'nullable',
                'string',
                'max:30',
            ],

            'resident_status' => [
                'nullable',
                'string',
                'in:resident,non_resident',
            ],

            'employee_type' => [
                'nullable',
                'string',
                'in:primary,secondary',
            ],

            'is_person_with_disability' => [
                'nullable',
                'boolean',
            ],

            'exemption_certificate_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'car_benefit' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999.99',
            ],

            'meals_benefit' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999.99',
            ],

            'other_non_cash_benefits' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999.99',
            ],

            'housing_type' => [
                'nullable',
                'string',
                'max:100',
            ],

            'housing_benefit' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999.99',
            ],

            'other_benefits' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999.99',
            ],

            'other_pension_contribution' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999.99',
            ],

            'post_retirement_medical_fund' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999.99',
            ],

            'mortgage_interest' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999.99',
            ],

            'self_assessed_paye_tax' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999.99',
            ],

            'confirm_identity' => [
                'nullable',
                'boolean',
            ],

            'confirm_benefits' => [
                'nullable',
                'boolean',
            ],

            'confirm_deductions' => [
                'nullable',
                'boolean',
            ],

            'confirm_self_assessed_paye' => [
                'nullable',
                'boolean',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        /*
         * Self-Assessed PAYE must agree with actual posted payroll.
         */
        $employeeDetail->load([
            'statutoryReturnItem.payrollRunItem',
        ]);

        $statutoryItem = $employeeDetail->statutoryReturnItem;

        if (
            ! $statutoryItem
            || (int) $statutoryItem->statutory_return_id
                !== (int) $statutoryReturn->id
            || ! $statutoryItem->payrollRunItem
            || $statutoryItem->payrollRunItem->paye === null
        ) {
            throw ValidationException::withMessages([
                'self_assessed_paye_tax' =>
                    'The original payroll PAYE could not be located. '
                    . 'Please check the statutory return item and payroll link.',
            ]);
        }

        $sourcePaye = round(
            (float) $statutoryItem->payrollRunItem->paye,
            2
        );

        $submittedPaye = round(
            (float) $validated['self_assessed_paye_tax'],
            2
        );

        if (abs($sourcePaye - $submittedPaye) > 0.01) {
            throw ValidationException::withMessages([
                'self_assessed_paye_tax' =>
                    'Self-Assessed PAYE must match the PAYE deducted '
                    . 'in the original posted payroll: KSh '
                    . number_format($sourcePaye, 2) . '.',
            ]);
        }

        DB::transaction(function () use (
            $validated,
            $request,
            $statutoryReturn,
            $employeeDetail
        ) {
            $employee = P10EmployeeDetail::query()
                ->whereKey($employeeDetail->id)
                ->lockForUpdate()
                ->firstOrFail();

            $employee->fill([
                'employee_pin' => $validated['employee_pin'] ?? null,
                'resident_status' => $validated['resident_status'] ?? null,
                'employee_type' => $validated['employee_type'] ?? null,

                'is_person_with_disability' =>
                    $validated['is_person_with_disability'] ?? null,

                'exemption_certificate_number' =>
                    $validated['exemption_certificate_number'] ?? null,

                'car_benefit' => $validated['car_benefit'],
                'meals_benefit' => $validated['meals_benefit'],

                'other_non_cash_benefits' =>
                    $validated['other_non_cash_benefits'],

                'housing_type' => $validated['housing_type'] ?? null,
                'housing_benefit' => $validated['housing_benefit'],
                'other_benefits' => $validated['other_benefits'],

                'other_pension_contribution' =>
                    $validated['other_pension_contribution'],

                'post_retirement_medical_fund' =>
                    $validated['post_retirement_medical_fund'],

                'mortgage_interest' => $validated['mortgage_interest'],

                'self_assessed_paye_tax' =>
                    $validated['self_assessed_paye_tax'],

                'notes' => $validated['notes'] ?? null,
            ]);

            $employee->review_confirmations = [
                'identity' => $request->boolean('confirm_identity'),
                'benefits' => $request->boolean('confirm_benefits'),
                'deductions' => $request->boolean('confirm_deductions'),
                'self_assessed_paye' => $request->boolean(
                    'confirm_self_assessed_paye'
                ),
            ];

            $employee->reviewed_at = now();
            $employee->reviewed_by = auth()->id();

            $warnings = [];

            $employerPin = Company::query()
                ->whereKey($statutoryReturn->company_id)
                ->value('kra_pin');

            if (blank($employerPin)) {
                $warnings[] = 'Employer KRA PIN is missing.';
            }

            if (blank($employee->employee_pin)) {
                $warnings[] = 'Employee KRA PIN is missing.';
            }

            if (blank($employee->resident_status)) {
                $warnings[] = 'Resident status is missing.';
            }

            if (
                blank($employee->resident_status)
                || blank($this->kraResidentStatus(
                    $employee->resident_status
                ))
            ) {
                $warnings[] = 'Resident status is missing or invalid for the KRA template.';
            }

            if (blank($employee->employee_type)) {
                $warnings[] = 'Type of employee is missing.';
            }

            if (
                ! blank($employee->employee_type)
                && blank($this->kraEmployeeType(
                    $employee->employee_type
                ))
            ) {
                $warnings[] = 'Type of employee is not a valid KRA dropdown value.';
            }

            if ($employee->is_person_with_disability === null) {
                $warnings[] = 'Disability status has not been specified.';
            }

            if (empty($employee->review_confirmations['identity'])) {
                $warnings[] = 'Employee identity information has not been confirmed.';
            }

            if (empty($employee->review_confirmations['benefits'])) {
                $warnings[] = 'Employee benefits have not been confirmed.';
            }

            $housingType = $this->kraHousingType(
                $employee->housing_type
            );

            if (
                (float) $employee->housing_benefit > 0
                && (
                    blank($employee->housing_type)
                    || $housingType === 'Benefit not given'
                )
            ) {
                $warnings[] = 'Housing benefit has been entered, but the housing type indicates that no housing benefit was given.';
            } elseif ($housingType === null) {
                $warnings[] = 'Housing type does not match a valid KRA dropdown value.';
            }

            if (empty($employee->review_confirmations['deductions'])) {
                $warnings[] = 'Qualifying pension, mortgage interest and post-retirement medical fund information requires confirmation.';
            }

            if (empty($employee->review_confirmations['self_assessed_paye'])) {
                $warnings[] = 'Self-assessed PAYE information has not been confirmed.';
            }

            /*
             * Reconcile gross pay using the actual KRA simplified
             * P10 Sheet B calculation, not a simple sum of benefits.
             */
            $calculatedGrossPay = $this->calculateKraGrossPay(
                $employee
            );

            $postedGrossPay = round(
                (float) $employee->total_gross_pay,
                2
            );

            if (abs($calculatedGrossPay - $postedGrossPay) > 0.01) {
                $difference = $calculatedGrossPay - $postedGrossPay;

                $warnings[] = sprintf(
                    'KRA P10 gross pay does not reconcile with posted payroll gross pay. KRA-calculated gross: KSh %s; posted payroll gross: KSh %s; difference: KSh %s.',
                    number_format($calculatedGrossPay, 2),
                    number_format($postedGrossPay, 2),
                    number_format($difference, 2)
                );
            }

            $employee->validation_errors = array_values(
                array_unique($warnings)
            );

            $employee->validation_status = empty($warnings)
                ? 'valid'
                : 'review_required';

            $employee->save();
        });

        $employeeDetail->refresh();

        $remainingWarnings = count(
            $employeeDetail->validation_errors ?? []
        );

        if ($employeeDetail->validation_status === 'valid') {
            $message = 'Employee review saved successfully. All employee-level checks have passed.';
        } else {
            $message = 'Employee review saved successfully. '
                . $remainingWarnings
                . ' validation warning(s) remain.';
        }

        return redirect()
            ->route(
                'statutory-returns.p10-review',
                $statutoryReturn
            )
            ->with('success', $message);
    }

    /**
     * Confirm that the signed-in user owns the statutory return.
     */
    private function ensureReturnOwnership(
        StatutoryReturn $statutoryReturn
    ): void {
        $companyId = auth()->user()?->company_id;

        if (! $companyId) {
            abort(403, 'Your account is not linked to a company.');
        }

        if ((int) $statutoryReturn->company_id !== (int) $companyId) {
            abort(404, 'Statutory return not found.');
        }
    }

    /**
     * Confirm that the employee belongs to this return's P10 revision.
     */
    private function ensureEmployeeBelongsToReturn(
        StatutoryReturn $statutoryReturn,
        P10EmployeeDetail $employeeDetail
    ): P10ReturnRevision {
        $this->ensureReturnOwnership($statutoryReturn);

        if ($statutoryReturn->return_type !== 'paye') {
            abort(404, 'A P10 review is only available for PAYE returns.');
        }

        $revision = $employeeDetail->revision()
            ->with('statutoryReturn')
            ->firstOrFail();

        if (
            (int) $revision->statutory_return_id
            !== (int) $statutoryReturn->id
        ) {
            abort(404, 'Employee record not found in this P10 return.');
        }

        return $revision;
    }

    /**
     * Prevent editing a submitted or finalized return.
     */
    private function ensureReturnIsEditable(
        StatutoryReturn $statutoryReturn,
        P10ReturnRevision $revision
    ): void {
        $finalizedReturnStatuses = [
            'submitted',
            'paid',
            'filed',
            'cancelled',
        ];

        $finalizedRevisionStatuses = [
            'submitted',
            'filed',
            'cancelled',
            'superseded',
        ];

        if (
            in_array($statutoryReturn->status, $finalizedReturnStatuses, true)
            || in_array($revision->status, $finalizedRevisionStatuses, true)
        ) {
            abort(
                403,
                'This P10 return is finalized and can no longer be edited.'
            );
        }
    }
}