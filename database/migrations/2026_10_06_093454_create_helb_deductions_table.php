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
        Schema::create('helb_deductions', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Employee
            |--------------------------------------------------------------------------
            */

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | HELB Identification
            |--------------------------------------------------------------------------
            */

            $table->string('helb_account_number', 100)
                ->nullable();

            $table->string('loan_reference', 100)
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Deduction Details
            |--------------------------------------------------------------------------
            |
            | HELB deductions are generally employee-specific. The system
            | therefore stores the actual deduction amount rather than
            | assuming one universal statutory percentage.
            |
            */

            $table->decimal('deduction_amount', 15, 2)
                ->default(0);

            $table->decimal('original_loan_amount', 15, 2)
                ->nullable();

            $table->decimal('outstanding_balance', 15, 2)
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Effective Period
            |--------------------------------------------------------------------------
            */

            $table->date('start_date');

            $table->date('end_date')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            $table->string('status', 30)
                ->default('active');

            /*
            |--------------------------------------------------------------------------
            | Payroll Treatment
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_recurring')
                ->default(true);

            /*
            |--------------------------------------------------------------------------
            | Notes
            |--------------------------------------------------------------------------
            */

            $table->text('notes')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Audit Timestamps
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            $table->index(
                ['employee_id', 'status'],
                'helb_employee_status_index'
            );

            $table->index(
                ['start_date', 'end_date'],
                'helb_effective_dates_index'
            );

            $table->index(
                'helb_account_number',
                'helb_account_number_index'
            );

            $table->index(
                'loan_reference',
                'helb_loan_reference_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('helb_deductions');
    }
};