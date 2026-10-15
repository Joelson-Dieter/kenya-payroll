<?php

namespace Database\Seeders;

use App\Models\NssfRate;
use Illuminate\Database\Seeder;

class NssfRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
         * NSSF Year 2023-2025
         *
         * Tier I:
         * Lower Earnings Limit = KSh 6,000
         * Employee = 6%
         * Employer = 6%
         *
         * Tier II:
         * Upper Earnings Limit = KSh 36,000
         *
         * Maximum employee contribution = KSh 2,160
         * Maximum employer contribution = KSh 2,160
         */
        NssfRate::updateOrCreate(
            [
                'name' => 'NSSF 2023-2025',
                'effective_from' => '2023-02-01',
            ],
            [
                'effective_to' => '2025-12-31',

                'lower_earnings_limit' => 6000.00,
                'upper_earnings_limit' => 36000.00,

                'employee_rate' => 6.0000,
                'employer_rate' => 6.0000,

                'employee_max_contribution' => 2160.00,
                'employer_max_contribution' => 2160.00,

                'is_active' => true,

                'notes' => 'NSSF contribution configuration applicable from February 2023 through December 2025.',
            ]
        );

        /*
         * NSSF 2026
         *
         * Lower Earnings Limit = KSh 9,000
         * Upper Earnings Limit = KSh 108,000
         * Employee contribution = 6%
         * Employer contribution = 6%
         *
         * Maximum employee contribution:
         * KSh 108,000 × 6% = KSh 6,480
         *
         * Maximum employer contribution:
         * KSh 108,000 × 6% = KSh 6,480
         */
        NssfRate::updateOrCreate(
            [
                'name' => 'NSSF 2026',
                'effective_from' => '2026-01-01',
            ],
            [
                'effective_to' => null,

                'lower_earnings_limit' => 9000.00,
                'upper_earnings_limit' => 108000.00,

                'employee_rate' => 6.0000,
                'employer_rate' => 6.0000,

                'employee_max_contribution' => 6480.00,
                'employer_max_contribution' => 6480.00,

                'is_active' => true,

                'notes' => 'NSSF Year 2026 configuration. Employee and employer contributions are calculated at 6% subject to the applicable pensionable earnings limits.',
            ]
        );
    }
}