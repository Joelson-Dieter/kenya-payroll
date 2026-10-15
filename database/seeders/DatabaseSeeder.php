<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Roles & Permissions
        |--------------------------------------------------------------------------
        */
        $this->call([
            RolePermissionSeeder::class,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Test User
        |--------------------------------------------------------------------------
        |
        | updateOrCreate() prevents duplicate test users when the seeder
        | is executed more than once.
        |
        */
        User::updateOrCreate(
            [
                'email' => 'test@example.com',
            ],
            [
                'name' => 'Test User',
                'email_verified_at' => now(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Payroll Configuration
        |--------------------------------------------------------------------------
        */
        $this->call([
            HelbDeductionSeeder::class,
            SalaryComponentSeeder::class,
        ]);
    }
}