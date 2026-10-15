<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create employee M-Pesa salary payment records.
     */
    public function up(): void
    {
        Schema::create('mpesa_salary_payments', function (Blueprint $table) {
            $table->id();

            // Links to the payroll calculation and employee.
            $table->foreignId('payroll_run_id')
                ->constrained('payroll_runs')
                ->restrictOnDelete();

            $table->foreignId('payroll_run_item_id')
                ->unique()
                ->constrained('payroll_run_items')
                ->restrictOnDelete();

            $table->foreignId('payslip_id')
                ->nullable()
                ->constrained('payslips')
                ->nullOnDelete();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            // Snapshot of the employee's payment details.
            $table->string('employee_number')->nullable();
            $table->string('employee_name');
            $table->string('phone_number', 30);

            // All amounts are recorded in the payroll currency.
            $table->decimal('net_pay', 12, 2);
            $table->decimal('fee_amount', 12, 2)->default(0);
            $table->enum('fee_payer', ['employer', 'employee'])
                ->default('employer');
            $table->decimal('transfer_amount', 12, 2);

            // Payment lifecycle is independent of payroll status.
            $table->enum('status', [
                'pending',
                'processing',
                'successful',
                'failed',
                'reversed',
            ])->default('pending')->index();

            // M-Pesa transaction and reconciliation details.
            $table->string('transaction_reference', 100)
                ->nullable()
                ->unique();

            $table->timestamp('initiated_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->timestamp('reversed_at')->nullable();

            $table->text('failure_reason')->nullable();
            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(
                ['payroll_run_id', 'status'],
                'mpesa_payments_run_status_index'
            );

            $table->index(
                ['employee_id', 'created_at'],
                'mpesa_payments_employee_date_index'
            );

            $table->index(
                ['status', 'paid_at'],
                'mpesa_payments_status_paid_index'
            );
        });
    }

    /**
     * Remove the M-Pesa salary payment table.
     */
    public function down(): void
    {
        Schema::dropIfExists('mpesa_salary_payments');
    }
};