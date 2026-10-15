<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\HelbDeduction;
use Illuminate\Database\Seeder;

class HelbDeductionSeeder extends Seeder
{
    /**
     * Seed HELB deduction records.
     */
    public function run(): void
    {
        $employees = Employee::query()
            ->orderBy('id')
            ->take(2)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | No employees yet
        |--------------------------------------------------------------------------
        |
        | HELB deductions are employee-specific. If the employee module has
        | not been seeded yet, do not create invalid foreign-key records.
        |
        */
        if ($employees->isEmpty()) {
            $this->command?->warn(
                'No employees found. HELB deduction records were not seeded.'
            );

            return;
        }

        foreach ($employees as $index => $employee) {
            $loanAmount = $index === 0 ? 180000.00 : 95000.00;
            $deductionAmount = $index === 0 ? 5000.00 : 3500.00;
            $outstandingBalance = $index === 0 ? 125000.00 : 70000.00;

            HelbDeduction::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'helb_account_number' => 'HELB-' . str_pad(
                        (string) $employee->id,
                        6,
                        '0',
                        STR_PAD_LEFT
                    ),
                ],
                [
                    'loan_reference' => 'LOAN-' . str_pad(
                        (string) $employee->id,
                        6,
                        '0',
                        STR_PAD_LEFT
                    ),
                    'deduction_amount' => $deductionAmount,
                    'original_loan_amount' => $loanAmount,
                    'outstanding_balance' => $outstandingBalance,
                    'start_date' => now()->startOfMonth()->toDateString(),
                    'end_date' => null,
                    'status' => 'active',
                    'is_recurring' => true,
                    'notes' => 'Sample HELB deduction record for payroll testing.',
                ]
            );
        }

        $this->command?->info(
            'HELB deduction records seeded successfully.'
        );
    }
}