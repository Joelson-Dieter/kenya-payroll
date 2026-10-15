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
        Schema::create('statutory_returns', function (Blueprint $table) {
            $table->id();

            /*
             * Company / tenant ownership.
             */
            $table->foreignId('company_id')
                ->constrained()
                ->cascadeOnDelete();

            /*
             * Payroll period from which the return is generated.
             */
            $table->foreignId('payroll_period_id')
                ->constrained('payroll_periods')
                ->cascadeOnDelete();

            /*
             * Payroll run used as the source for the return.
             */
            $table->foreignId('payroll_run_id')
                ->constrained('payroll_runs')
                ->cascadeOnDelete();

            /*
             * Statutory return type.
             *
             * Supported values:
             * paye
             * nssf
             * shif
             * housing_levy
             * nita
             * pension
             * helb
             */
            $table->string('return_type', 50);

            /*
             * Human-readable return/reference number.
             */
            $table->string('return_number', 100)->nullable();

            /*
             * Authority / institution receiving the return.
             */
            $table->string('authority', 100)->nullable();

            /*
             * Return period.
             *
             * Stored separately from payroll_period_id so that the
             * return remains historically identifiable.
             */
            $table->date('period_start');
            $table->date('period_end');

            /*
             * Return filing due date.
             */
            $table->date('due_date')->nullable();

            /*
             * Workflow:
             * draft
             * generated
             * reviewed
             * submitted
             * paid
             * filed
             * rejected
             * cancelled
             */
            $table->string('status', 30)->default('draft');

            /*
             * Financial totals.
             */
            $table->decimal('employee_amount', 15, 2)->default(0);

            $table->decimal('employer_amount', 15, 2)->default(0);

            $table->decimal('total_amount', 15, 2)->default(0);

            /*
             * Submission information.
             */
            $table->date('submitted_at')->nullable();

            $table->string('submission_reference', 150)->nullable();

            /*
             * Payment information.
             */
            $table->date('paid_at')->nullable();

            $table->string('payment_reference', 150)->nullable();

            $table->decimal('paid_amount', 15, 2)->default(0);

            /*
             * Review / filing notes.
             */
            $table->text('notes')->nullable();

            /*
             * Optional metadata for authority-specific information,
             * API responses, export information, etc.
             */
            $table->json('metadata')->nullable();

            $table->timestamps();

            /*
             * A payroll run should not normally generate duplicate
             * returns of the same statutory type.
             */
            $table->unique(
                ['payroll_run_id', 'return_type'],
                'statutory_returns_run_type_unique'
            );

            /*
             * Useful filtering indexes.
             */
            $table->index(
                ['company_id', 'return_type'],
                'statutory_returns_company_type_index'
            );

            $table->index(
                ['company_id', 'status'],
                'statutory_returns_company_status_index'
            );

            $table->index(
                ['company_id', 'period_start', 'period_end'],
                'statutory_returns_company_period_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statutory_returns');
    }
};