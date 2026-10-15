<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pension_contributions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            $table->foreignId('pension_scheme_id')
                ->constrained('pension_schemes')
                ->restrictOnDelete();

            $table->foreignId('employee_pension_enrollment_id')
                ->constrained('employee_pension_enrollments')
                ->restrictOnDelete();

            /*
             * Link to payroll period/run when processed.
             */
            $table->foreignId('payroll_period_id')
                ->constrained('payroll_periods')
                ->restrictOnDelete();

            $table->foreignId('payroll_run_id')
                ->constrained('payroll_runs')
                ->restrictOnDelete();

            /*
             * Amount used as the contribution basis.
             */
            $table->decimal('pensionable_earnings', 15, 2)
                ->default(0);

            /*
             * Snapshot of rates/types used at calculation time.
             */
            $table->string('employee_contribution_type')
                ->nullable();

            $table->decimal('employee_contribution_rate', 8, 4)
                ->nullable();

            $table->string('employer_contribution_type')
                ->nullable();

            $table->decimal('employer_contribution_rate', 8, 4)
                ->nullable();

            /*
             * Actual calculated contributions.
             */
            $table->decimal('employee_contribution', 15, 2)
                ->default(0);

            $table->decimal('employer_contribution', 15, 2)
                ->default(0);

            $table->decimal('total_contribution', 15, 2)
                ->default(0);

            /*
             * Tax treatment snapshot.
             */
            $table->decimal('tax_deductible_amount', 15, 2)
                ->default(0);

            $table->decimal('non_deductible_amount', 15, 2)
                ->default(0);

            /*
             * Processing status.
             */
            $table->string('status')->default('calculated');

            $table->date('contribution_date');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique([
                'employee_id',
                'pension_scheme_id',
                'payroll_run_id',
            ], 'pension_contrib_employee_scheme_run_unique');

            $table->index([
                'payroll_period_id',
                'status',
            ]);

            $table->index([
                'pension_scheme_id',
                'contribution_date',
            ]);

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pension_contributions');
    }
};