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
        Schema::create('payroll_runs', function (Blueprint $table) {
            $table->id();

            /*
             * Payroll period being processed.
             *
             * A payroll period may have more than one run because
             * recalculations/reprocessing should remain traceable.
             */
            $table->foreignId('payroll_period_id')
                ->constrained('payroll_periods')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            /*
             * Unique identifier for each payroll calculation run.
             * Example: PR-2026-10-001
             */
            $table->string('run_number', 100)->unique();

            /*
             * Payroll run workflow:
             *
             * draft
             * processing
             * processed
             * reviewed
             * approved
             * posted
             * cancelled
             */
            $table->enum('status', [
                'draft',
                'processing',
                'processed',
                'reviewed',
                'approved',
                'posted',
                'cancelled',
            ])->default('draft')->index();

            /*
             * Processing lifecycle timestamps.
             */
            $table->dateTime('processing_started_at')->nullable();
            $table->dateTime('processed_at')->nullable();
            $table->dateTime('reviewed_at')->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->dateTime('posted_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();

            /*
             * Payroll totals.
             *
             * All monetary values are stored in KES with two decimal places.
             */
            $table->unsignedInteger('employee_count')->default(0);

            $table->decimal('gross_pay', 15, 2)->default(0);
            $table->decimal('total_deductions', 15, 2)->default(0);
            $table->decimal('net_pay', 15, 2)->default(0);

            /*
             * Employer-side payroll costs.
             */
            $table->decimal('employer_contributions', 15, 2)->default(0);
            $table->decimal('total_payroll_cost', 15, 2)->default(0);

            /*
             * Audit users.
             */
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('posted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('cancelled_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            /*
             * Additional processing information.
             */
            $table->text('notes')->nullable();

            /*
             * Stores calculation/processing errors where a run
             * fails and needs to be investigated.
             */
            $table->text('error_message')->nullable();

            $table->timestamps();

            /*
             * Query optimization.
             */
            $table->index(
                ['payroll_period_id', 'status'],
                'payroll_runs_period_status_index'
            );

            $table->index(
                ['status', 'created_at'],
                'payroll_runs_status_created_at_index'
            );

            $table->index('processing_started_at');
            $table->index('processed_at');
            $table->index('approved_at');
            $table->index('posted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_runs');
    }
};