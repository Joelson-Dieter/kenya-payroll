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
        Schema::create('statutory_return_items', function (Blueprint $table) {
            $table->id();

            /*
             * Parent statutory return.
             */
            $table->foreignId('statutory_return_id')
                ->constrained('statutory_returns')
                ->cascadeOnDelete();

            /*
             * Employee represented on the return.
             */
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            /*
             * Payroll run item that produced the figures.
             *
             * Nullable so that a return can remain usable if the
             * underlying payroll-run-item relationship is unavailable
             * in a future import/reconciliation workflow.
             */
            $table->foreignId('payroll_run_item_id')
                ->nullable()
                ->constrained('payroll_run_items')
                ->nullOnDelete();

            /*
             * Employee identification snapshot.
             *
             * These are stored on the return item so historical
             * returns remain readable even if employee information
             * changes later.
             */
            $table->string('employee_number', 100)->nullable();

            $table->string('employee_name', 255)->nullable();

            $table->string('id_number', 100)->nullable();

            /*
             * Common payroll bases.
             */
            $table->decimal('gross_pay', 15, 2)->default(0);

            $table->decimal('taxable_pay', 15, 2)->default(0);

            $table->decimal('pensionable_pay', 15, 2)->default(0);

            /*
             * Employee statutory contribution/deduction.
             */
            $table->decimal('employee_amount', 15, 2)->default(0);

            /*
             * Employer statutory contribution.
             */
            $table->decimal('employer_amount', 15, 2)->default(0);

            /*
             * Total payable for this employee.
             */
            $table->decimal('total_amount', 15, 2)->default(0);

            /*
             * Optional statutory-specific values.
             *
             * For example:
             * - PAYE tax
             * - NSSF tier values
             * - SHIF contribution
             * - Housing Levy
             * - NITA levy
             * - Pension contribution
             * - HELB deduction
             */
            $table->json('breakdown')->nullable();

            /*
             * Optional notes for reconciliation or review.
             */
            $table->text('notes')->nullable();

            $table->timestamps();

            /*
             * One employee should appear only once on a particular
             * statutory return.
             */
            $table->unique(
                ['statutory_return_id', 'employee_id'],
                'statutory_return_items_return_employee_unique'
            );

            /*
             * Useful indexes.
             */
            $table->index(
                ['employee_id', 'statutory_return_id'],
                'statutory_return_items_employee_return_index'
            );

            $table->index(
                'payroll_run_item_id',
                'statutory_return_items_payroll_item_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statutory_return_items');
    }
};