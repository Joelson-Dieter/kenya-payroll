<?php

namespace Database\Seeders;

use App\Models\NssfRate;
use Illuminate\Database\Seeder;

class NssfRateSeeder extends Seeder
{
    /**
     * Seed the Kenyan NSSF contribution configurations.
     *
     * Each configuration starts on 1 February and ends on
     * 31 January of the following year, except the current
     * configuration, which remains open-ended.
     *
     * Employee contribution: 6%.
     * Employer contribution: 6%.
     */
    public function run(): void
    {
        /*
         * Correct the previously seeded 2026 configuration,
         * which incorrectly started on 1 January 2026.
         *
         * Keep January 2026 separate from Year 4.
         */
        NssfRate::query()
            ->where('name', 'NSSF 2026')
            ->whereDate('effective_from', '2026-01-01')
            ->update([
                'effective_to' => '2026-01-31',
                'is_active' => true,
                'notes' => 'Legacy January 2026 configuration. Year 4 rates begin on 1 February 2026.',
            ]);

        $configurations = [
            [
                'name' => 'NSSF Year 1 - 2023',
                'effective_from' => '2023-02-01',
                'effective_to' => '2024-01-31',
                'lower_earnings_limit' => 6000.00,
                'upper_earnings_limit' => 18000.00,
                'employee_max_contribution' => 1080.00,
                'employer_max_contribution' => 1080.00,
                'notes' => 'Year 1 NSSF rates effective 1 February 2023. LEL KSh 6,000; UEL KSh 18,000.',
            ],
            [
                'name' => 'NSSF Year 2 - 2024',
                'effective_from' => '2024-02-01',
                'effective_to' => '2025-01-31',
                'lower_earnings_limit' => 7000.00,
                'upper_earnings_limit' => 36000.00,
                'employee_max_contribution' => 2160.00,
                'employer_max_contribution' => 2160.00,
                'notes' => 'Year 2 NSSF rates effective 1 February 2024. LEL KSh 7,000; UEL KSh 36,000.',
            ],
            [
                'name' => 'NSSF Year 3 - 2025',
                'effective_from' => '2025-02-01',
                'effective_to' => '2026-01-31',
                'lower_earnings_limit' => 8000.00,
                'upper_earnings_limit' => 72000.00,
                'employee_max_contribution' => 4320.00,
                'employer_max_contribution' => 4320.00,
                'notes' => 'Year 3 NSSF rates effective 1 February 2025. LEL KSh 8,000; UEL KSh 72,000.',
            ],
            [
                'name' => 'NSSF Year 4 - 2026',
                'effective_from' => '2026-02-01',
                'effective_to' => null,
                'lower_earnings_limit' => 9000.00,
                'upper_earnings_limit' => 108000.00,
                'employee_max_contribution' => 6480.00,
                'employer_max_contribution' => 6480.00,
                'notes' => 'Year 4 NSSF rates effective 1 February 2026. LEL KSh 9,000; UEL KSh 108,000. Employee and employer rates are each 6%.',
            ],
        ];

        foreach ($configurations as $configuration) {
            NssfRate::updateOrCreate(
                [
                    'effective_from' => $configuration['effective_from'],
                ],
                array_merge($configuration, [
                    'employee_rate' => 6.0000,
                    'employer_rate' => 6.0000,
                    'is_active' => true,
                ])
            );
        }
    }
}
