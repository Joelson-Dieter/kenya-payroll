<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Payroll Runs
        |--------------------------------------------------------------------------
        |
        | The payroll_runs table already has the payroll_period_id + status
        | reporting index in the existing schema.
        |
        | Therefore, we intentionally do not recreate it here.
        |
        */

        /*
        |--------------------------------------------------------------------------
        | Payroll Run Items
        |--------------------------------------------------------------------------
        |
        | Add indexes useful for payroll-history and statutory-history
        | reporting.
        |
        */

        Schema::table('payroll_run_items', function (Blueprint $table) {
            $table->index(
                ['payroll_run_id', 'employee_id'],
                'payroll_run_items_run_employee_index'
            );

            $table->index(
                'employee_id',
                'payroll_run_items_employee_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payroll_run_items', function (Blueprint $table) {
            $table->dropIndex(
                'payroll_run_items_run_employee_index'
            );

            $table->dropIndex(
                'payroll_run_items_employee_index'
            );
        });
    }
};