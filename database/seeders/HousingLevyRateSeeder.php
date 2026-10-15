<?php

namespace Database\Seeders;

use App\Models\HousingLevyRate;
use Illuminate\Database\Seeder;

class HousingLevyRateSeeder extends Seeder
{
    /**
     * Seed the housing levy rates.
     */
    public function run(): void
    {
        HousingLevyRate::query()->update([
            'is_active' => false,
        ]);

        HousingLevyRate::updateOrCreate(
            [
                'name' => 'Housing Levy - Current Rate',
                'effective_from' => '2024-03-01',
            ],
            [
                'employee_rate' => 1.50,
                'employer_rate' => 1.50,
                'minimum_contribution' => null,
                'maximum_contribution' => null,
                'effective_to' => null,
                'is_active' => true,
                'notes' => 'Current Affordable Housing Levy configuration. Employee and employer contributions are each calculated at 1.5% of the applicable payroll amount.',
            ]
        );
    }
}