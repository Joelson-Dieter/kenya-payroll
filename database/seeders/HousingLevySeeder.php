<?php

namespace Database\Seeders;

use App\Models\HousingLevy;
use Illuminate\Database\Seeder;

class HousingLevySeeder extends Seeder
{
    /**
     * Seed the Housing Levy statutory configuration.
     */
    public function run(): void
    {
        HousingLevy::updateOrCreate(
            [
                'name' => 'Affordable Housing Levy',
                'effective_from' => '2023-07-01',
            ],
            [
                'effective_to' => null,

                'employee_rate' => 1.5000,
                'employer_rate' => 1.5000,

                'minimum_contribution' => null,
                'maximum_contribution' => null,

                'is_active' => true,

                'notes' => 'Initial Affordable Housing Levy statutory configuration. Employee contribution is 1.5% and employer contribution is 1.5% of the applicable gross monthly salary.',
            ]
        );
    }
}