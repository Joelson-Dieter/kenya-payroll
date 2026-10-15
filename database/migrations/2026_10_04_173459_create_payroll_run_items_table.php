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
        Schema::create('payroll_run_items', function (Blueprint $table) {
            $table->id();

            /*
             * Payroll run this employee calculation belongs to.
             */
            $table->foreignId('payroll_run_id')
                ->constrained('payroll_runs')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            /*
             * Employee being paid.
             */
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            /*
             * Employee snapshot information.
             *
             * These fields preserve the employee details used during
             * payroll processing even if the employee record changes later.
             */
            $table->string('employee_number', 100)->nullable();
            $table->string('employee_name')->nullable();

            /*
             * Basic payroll information.
             */
            $table->decimal('basic_salary', 15, 2)->default(0);

            $table->decimal('housing_allowance', 15, 2)->default(0);
            $table->decimal('transport_allowance', 15, 2)->default(0);
            $table->decimal('other_allowances', 15, 2)->default(0);

            $table->decimal('overtime_pay', 15, 2)->default(0);
            $table->decimal('bonus', 15, 2)->default(0);
            $table->decimal('commission', 15, 2)->default(0);

            /*
             * Gross earnings before deductions.
             */
            $table->decimal('gross_pay', 15, 2)->default(0);

            /*
             * Statutory deductions.
             *
             * Kenya payroll processing will use these fields for
             * PAYE, NSSF, SHIF and other statutory calculations.
             */
            $table->decimal('paye', 15, 2)->default(0);
            $table->decimal('nssf', 15, 2)->default(0);
            $table->decimal('shif', 15, 2)->default(0);
            $table->decimal('housing_levy', 15, 2)->default(0);

            /*
             * Other employee deductions.
             */
            $table->decimal('loan_deductions', 15, 2)->default(0);
            $table->decimal('advance_deductions', 15, 2)->default(0);
            $table->decimal('pension_deductions', 15, 2)->default(0);
            $table->decimal('other_deductions', 15, 2)->default(0);

            /*
             * Total deductions and final employee pay.
             */
            $table->decimal('total_deductions', 15, 2)->default(0);
            $table->decimal('net_pay', 15, 2)->default(0);

            /*
             * Employer contributions.
             */
            $table->decimal('employer_nssf', 15, 2)->default(0);
            $table->decimal('employer_housing_levy', 15, 2)->default(0);
            $table->decimal('employer_pension', 15, 2)->default(0);
            $table->decimal('other_employer_contributions', 15, 2)->default(0);

            $table->decimal('total_employer_contributions', 15, 2)->default(0);

            /*
             * Total cost of employing this employee for this payroll run.
             */
            $table->decimal('total_employment_cost', 15, 2)->default(0);

            /*
             * Payroll processing information.
             */
            $table->unsignedInteger('days_in_period')->default(0);
            $table->unsignedInteger('days_worked')->default(0);
            $table->unsignedInteger('days_absent')->default(0);

            $table->decimal('unpaid_leave_deduction', 15, 2)->default(0);

            /*
             * Taxable/non-taxable earnings used by the calculation engine.
             */
            $table->decimal('taxable_pay', 15, 2)->default(0);
            $table->decimal('non_taxable_pay', 15, 2)->default(0);

            /*
             * Reliefs and tax adjustments.
             */
            $table->decimal('personal_relief', 15, 2)->default(0);
            $table->decimal('insurance_relief', 15, 2)->default(0);
            $table->decimal('other_reliefs', 15, 2)->default(0);

            /*
             * Processing status.
             */
            $table->enum('status', [
                'pending',
                'calculated',
                'reviewed',
                'approved',
                'posted',
                'excluded',
            ])->default('pending')->index();

            /*
             * Indicates whether this employee's payroll item should
             * be included in the final payroll.
             */
            $table->boolean('is_payable')->default(true)->index();

            /*
             * Notes and calculation information.
             */
            $table->text('notes')->nullable();
            $table->text('calculation_notes')->nullable();

            /*
             * Timestamps.
             */
            $table->timestamps();

            /*
             * An employee should appear only once in a particular
             * payroll run.
             */
            $table->unique(
                ['payroll_run_id', 'employee_id'],
                'payroll_run_employee_unique'
            );

            /*
             * Common lookup indexes.
             */
            $table->index(
                ['payroll_run_id', 'status'],
                'payroll_run_items_run_status_index'
            );

            $table->index(
                ['employee_id', 'created_at'],
                'payroll_run_items_employee_created_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_run_items');
    }
};