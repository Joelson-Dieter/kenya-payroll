<?php

namespace Database\Seeders;

use App\Models\PayeTaxBand;
use Illuminate\Database\Seeder;

class PayeTaxBandSeeder extends Seeder
{
    /**
     * Seed the current Kenya PAYE tax bands.
     *
     * Current monthly PAYE bands:
     *
     * First KSh 24,000        - 10%
     * Next KSh 8,333          - 25%
     * Next KSh 467,667        - 30%
     * Next KSh 300,000        - 32.5%
     * Above KSh 800,000       - 35%
     *
     * These bands are effective from 1 July 2023.
     *
     * Important:
     * - This table stores taxable-income bands only.
     * - Personal relief is handled separately.
     * - The bands are versioned by effective_from/effective_to
     *   so future KRA changes can be added without changing
     *   historical payroll calculations.
     */
    public function run(): void
    {
        $effectiveFrom = '2023-07-01';

        /*
         * Current Kenya PAYE tax bands.
         *
         * minimum_amount is inclusive.
         * maximum_amount is inclusive.
         *
         * A NULL maximum_amount means there is no upper limit.
         */
        $bands = [
            [
                'name' => 'First KSh 24,000',
                'minimum_amount' => 0.00,
                'maximum_amount' => 24000.00,
                'tax_rate' => 10.00,
                'sort_order' => 1,
            ],

            [
                'name' => 'Next KSh 8,333',
                'minimum_amount' => 24000.00,
                'maximum_amount' => 32333.00,
                'tax_rate' => 25.00,
                'sort_order' => 2,
            ],

            [
                'name' => 'Next KSh 467,667',
                'minimum_amount' => 32333.00,
                'maximum_amount' => 500000.00,
                'tax_rate' => 30.00,
                'sort_order' => 3,
            ],

            [
                'name' => 'Next KSh 300,000',
                'minimum_amount' => 500000.00,
                'maximum_amount' => 800000.00,
                'tax_rate' => 32.50,
                'sort_order' => 4,
            ],

            [
                'name' => 'Above KSh 800,000',
                'minimum_amount' => 800000.00,
                'maximum_amount' => null,
                'tax_rate' => 35.00,
                'sort_order' => 5,
            ],
        ];

        /*
         * Make sure this PAYE version is the active version.
         *
         * We only deactivate bands belonging to an older effective
         * version. Historical records are retained.
         */
        PayeTaxBand::query()
            ->where('effective_from', '<', $effectiveFrom)
            ->where('is_active', true)
            ->update([
                'is_active' => false,
            ]);

        foreach ($bands as $band) {
            PayeTaxBand::updateOrCreate(
                [
                    'sort_order' => $band['sort_order'],
                    'effective_from' => $effectiveFrom,
                ],
                [
                    'name' => $band['name'],
                    'minimum_amount' => $band['minimum_amount'],
                    'maximum_amount' => $band['maximum_amount'],
                    'tax_rate' => $band['tax_rate'],
                    'effective_to' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}
