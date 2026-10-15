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
        Schema::create('employee_payroll_adjustments', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Employee & Adjustment
            |--------------------------------------------------------------------------
            */

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            $table->foreignId('payroll_adjustment_id')
                ->constrained('payroll_adjustments')
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Employee-Specific Calculation
            |--------------------------------------------------------------------------
            |
            | amount:
            |   Used for fixed-value adjustments.
            |
            | rate:
            |   Used for percentage-based adjustments.
            |
            | The master PayrollAdjustment remains the source of the
            | calculation type and default configuration.
            |
            */

            $table->decimal('amount', 15, 2)
                ->nullable();

            $table->decimal('rate', 8, 4)
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Effective Period
            |--------------------------------------------------------------------------
            */

            $table->date('effective_from')
                ->index();

            $table->date('effective_to')
                ->nullable()
                ->index();

            /*
            |--------------------------------------------------------------------------
            | Assignment Behaviour
            |--------------------------------------------------------------------------
            */

            $table->boolean('recurring')
                ->default(true)
                ->index();

            $table->string('status', 20)
                ->default('active')
                ->index();

            /*
            |--------------------------------------------------------------------------
            | Notes
            |--------------------------------------------------------------------------
            */

            $table->text('notes')
                ->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            $table->index(
                ['employee_id', 'status'],
                'epa_employee_status_index'
            );

            $table->index(
                ['payroll_adjustment_id', 'status'],
                'epa_adjustment_status_index'
            );

            $table->index(
                ['employee_id', 'payroll_adjustment_id'],
                'epa_employee_adjustment_index'
            );

            $table->index(
                ['employee_id', 'effective_from', 'effective_to'],
                'epa_employee_effective_period_index'
            );

            $table->index(
                ['employee_id', 'payroll_adjustment_id', 'effective_from'],
                'epa_assignment_history_index'
            );

            $table->index(
                ['recurring', 'status'],
                'epa_recurring_status_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_payroll_adjustments');
    }
};
