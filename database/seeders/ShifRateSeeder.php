<?php

namespace Database\Seeders;

use App\Models\ShifRate;
use Illuminate\Database\Seeder;

class ShifRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
         * Current SHIF configuration.
         *
         * The rate is stored in the database so that future
         * statutory changes can be introduced without changing
         * payroll calculation code.
         */
        ShifRate::updateOrCreate(
            [
                'name' => 'SHIF 2.75% - 2024',
                'effective_from' => '2024-10-01',
            ],
            [
                'effective_to' => null,

                'employee_rate' => 2.75,

                /*
                 * SHIF does not use the old NHIF minimum
                 * contribution structure. Leave this null unless
                 * a configured statutory minimum is required.
                 */
                'minimum_contribution' => null,

                /*
                 * No maximum contribution is configured.
                 */
                'maximum_contribution' => null,

                'is_active' => true,

                'notes' => 'Social Health Insurance Fund (SHIF) employee contribution rate. The rate is maintained as a database configuration so that future statutory changes can be managed without modifying payroll calculation logic.',
            ]
        );
    }
}