<?php

namespace Database\Seeders;

use App\Models\NitaRate;
use Illuminate\Database\Seeder;

class NitaRateSeeder extends Seeder
{
    /**
     * Seed the NITA levy rates.
     */
    public function run(): void
    {
        /*
         * Deactivate existing NITA rates first.
         *
         * Historical rates remain in the database,
         * but only the configured current rate remains active.
         */
        NitaRate::query()->update([
            'is_active' => false,
        ]);

        /*
         * Create or update the current NITA configuration.
         *
         * NITA is an employer-paid statutory levy of
         * KSh 50 per employee per month.
         *
         * It is NOT deducted from the employee's salary.
         */
        NitaRate::updateOrCreate(
            [
                'name' => 'NITA - Current Rate',
                'effective_from' => '2024-01-01',
            ],
            [
                'levy_amount' => 50.00,
                'effective_to' => null,
                'is_active' => true,
                'notes' => 'NITA Industrial Training Levy: KSh 50 per employee per month. Employer-paid statutory levy and not an employee payroll deduction.',
            ]
        );
    }
}