<?php

namespace Database\Seeders;

use App\Models\PensionScheme;
use Illuminate\Database\Seeder;

class PensionSchemeSeeder extends Seeder
{
    /**
     * Seed pension schemes.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Standard Pension Scheme
        |--------------------------------------------------------------------------
        |
        | This is a configurable example pension scheme.
        | The 5% employee and 5% employer rates are defaults for testing
        | and demonstration only. They are NOT hard-coded statutory
        | Kenyan pension rates.
        |
        */

        PensionScheme::updateOrCreate(
            [
                'name' => 'Standard Pension Scheme',
            ],
            [
                'scheme_type' => 'pension',

                'provider_name' => 'Employer Pension Scheme',
                'registration_number' => null,

                'description' => 'A configurable employer pension scheme. Contribution rates and rules should be configured according to the employer pension arrangement and applicable scheme rules.',

                /*
                |--------------------------------------------------------------------------
                | Contribution Basis
                |--------------------------------------------------------------------------
                |
                | Available basis values:
                | - pensionable_salary
                | - basic_salary
                | - gross_salary
                | - fixed_amount
                |
                */

                'contribution_basis' => 'pensionable_salary',

                /*
                |--------------------------------------------------------------------------
                | Employee Contribution
                |--------------------------------------------------------------------------
                */

                'employee_contribution_type' => 'percentage',
                'employee_contribution_rate' => 5.0000,
                'employee_fixed_amount' => 0,

                /*
                |--------------------------------------------------------------------------
                | Employer Contribution
                |--------------------------------------------------------------------------
                */

                'employer_contribution_type' => 'percentage',
                'employer_contribution_rate' => 5.0000,
                'employer_fixed_amount' => 0,

                /*
                |--------------------------------------------------------------------------
                | Tax Configuration
                |--------------------------------------------------------------------------
                |
                | Current monthly tax-deductible ceiling for qualifying
                | retirement contributions.
                |
                */

                'tax_deductible_monthly_limit' => 30000,

                /*
                |--------------------------------------------------------------------------
                | Scheme Contribution Limit
                |--------------------------------------------------------------------------
                |
                | Null means that this scheme does not impose an additional
                | monthly contribution ceiling at scheme configuration level.
                |
                */

                'maximum_monthly_contribution' => null,

                /*
                |--------------------------------------------------------------------------
                | Effective Dates
                |--------------------------------------------------------------------------
                */

                'effective_from' => now()->startOfYear()->toDateString(),
                'effective_to' => null,

                'is_active' => true,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Provident Fund Scheme
        |--------------------------------------------------------------------------
        |
        | A separate configurable provident fund example.
        |
        */

        PensionScheme::updateOrCreate(
            [
                'name' => 'Provident Fund Scheme',
            ],
            [
                'scheme_type' => 'provident',

                'provider_name' => 'Employer Provident Fund',
                'registration_number' => null,

                'description' => 'A configurable employer provident fund scheme. Contribution rates can be adjusted to match the employer arrangement and applicable scheme rules.',

                'contribution_basis' => 'pensionable_salary',

                /*
                |--------------------------------------------------------------------------
                | Employee Contribution
                |--------------------------------------------------------------------------
                */

                'employee_contribution_type' => 'percentage',
                'employee_contribution_rate' => 5.0000,
                'employee_fixed_amount' => 0,

                /*
                |--------------------------------------------------------------------------
                | Employer Contribution
                |--------------------------------------------------------------------------
                */

                'employer_contribution_type' => 'percentage',
                'employer_contribution_rate' => 5.0000,
                'employer_fixed_amount' => 0,

                /*
                |--------------------------------------------------------------------------
                | Tax Configuration
                |--------------------------------------------------------------------------
                */

                'tax_deductible_monthly_limit' => 30000,

                'maximum_monthly_contribution' => null,

                /*
                |--------------------------------------------------------------------------
                | Effective Dates
                |--------------------------------------------------------------------------
                */

                'effective_from' => now()->startOfYear()->toDateString(),
                'effective_to' => null,

                'is_active' => true,
            ]
        );
    }
}
