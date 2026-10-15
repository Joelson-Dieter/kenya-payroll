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
        Schema::create('payslips', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Payroll References
            |--------------------------------------------------------------------------
            */

            $table->foreignId('payroll_run_id')
                ->constrained('payroll_runs')
                ->cascadeOnDelete();

            $table->foreignId('payroll_run_item_id')
                ->constrained('payroll_run_items')
                ->cascadeOnDelete();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Payslip Identification
            |--------------------------------------------------------------------------
            */

            $table->string('payslip_number', 100)
                ->unique();

            $table->string('payroll_period_name', 150)
                ->nullable();

            $table->string('payroll_period_code', 100)
                ->nullable();

            $table->date('pay_period_start')
                ->nullable();

            $table->date('pay_period_end')
                ->nullable();

            $table->date('pay_date')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Employee Snapshot
            |--------------------------------------------------------------------------
            |
            | These values are intentionally duplicated from the employee/payroll
            | run item so historical payslips remain accurate.
            |
            */

            $table->string('employee_number', 100);

            $table->string('employee_name', 255);

            $table->string('employment_type', 100)
                ->nullable();

            $table->string('department', 150)
                ->nullable();

            $table->string('job_title', 150)
                ->nullable();

            $table->string('national_id', 100)
                ->nullable();

            $table->string('kra_pin', 100)
                ->nullable();

            $table->string('nssf_number', 100)
                ->nullable();

            $table->string('shif_number', 100)
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Employer / Business Snapshot
            |--------------------------------------------------------------------------
            |
            | Keeps the employer information displayed on the payslip stable
            | even if company settings are changed later.
            |
            */

            $table->string('employer_name', 255)
                ->nullable();

            $table->text('employer_address')
                ->nullable();

            $table->string('employer_phone', 100)
                ->nullable();

            $table->string('employer_email', 150)
                ->nullable();

            $table->string('employer_kra_pin', 100)
                ->nullable();

            $table->string('employer_nssf_number', 100)
                ->nullable();

            $table->string('employer_shif_number', 100)
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Currency
            |--------------------------------------------------------------------------
            */

            $table->string('currency', 10)
                ->default('KES');

            /*
            |--------------------------------------------------------------------------
            | Salary / Earnings Snapshot
            |--------------------------------------------------------------------------
            */

            $table->decimal('basic_salary', 15, 2)
                ->default(0);

            $table->decimal('gross_pay', 15, 2)
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | Earnings Breakdown
            |--------------------------------------------------------------------------
            |
            | Stores allowances and other earnings exactly as they appeared
            | when the payslip was generated.
            |
            */

            $table->json('earnings')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Statutory Deductions
            |--------------------------------------------------------------------------
            */

            $table->decimal('paye', 15, 2)
                ->default(0);

            $table->decimal('nssf', 15, 2)
                ->default(0);

            $table->decimal('shif', 15, 2)
                ->default(0);

            $table->decimal('housing_levy', 15, 2)
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | Other Deductions
            |--------------------------------------------------------------------------
            */

            $table->decimal('other_deductions', 15, 2)
                ->default(0);

            /*
            | Detailed deduction breakdown.
            */

            $table->json('deductions')
                ->nullable();

            $table->decimal('total_deductions', 15, 2)
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | Net Pay
            |--------------------------------------------------------------------------
            */

            $table->decimal('net_pay', 15, 2)
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | Employer Contributions
            |--------------------------------------------------------------------------
            */

            $table->decimal('employer_nssf', 15, 2)
                ->default(0);

            $table->decimal('employer_housing_levy', 15, 2)
                ->default(0);

            $table->decimal('other_employer_contributions', 15, 2)
                ->default(0);

            $table->decimal('employer_contributions', 15, 2)
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | Total Payroll Cost
            |--------------------------------------------------------------------------
            */

            $table->decimal('total_payroll_cost', 15, 2)
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | Payment Information
            |--------------------------------------------------------------------------
            |
            | These fields allow the payslip to show how the employee was
            | paid without making the payslip responsible for payment processing.
            |
            */

            $table->string('payment_method', 100)
                ->nullable();

            $table->string('payment_reference', 150)
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Payslip Status
            |--------------------------------------------------------------------------
            |
            | draft      = generated but not finalized
            | issued     = officially issued
            | cancelled  = invalidated
            |
            */

            $table->string('status', 30)
                ->default('draft');

            /*
            |--------------------------------------------------------------------------
            | Issuance / Audit Information
            |--------------------------------------------------------------------------
            */

            $table->timestamp('issued_at')
                ->nullable();

            $table->foreignId('issued_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('cancelled_at')
                ->nullable();

            $table->foreignId('cancelled_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('cancellation_reason')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Notes / Metadata
            |--------------------------------------------------------------------------
            */

            $table->text('notes')
                ->nullable();

            $table->json('metadata')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Timestamps
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            $table->index(
                'payroll_run_id',
                'payslips_payroll_run_id_index'
            );

            $table->index(
                'payroll_run_item_id',
                'payslips_payroll_run_item_id_index'
            );

            $table->index(
                'employee_id',
                'payslips_employee_id_index'
            );

            $table->index(
                'employee_number',
                'payslips_employee_number_index'
            );

            $table->index(
                'payroll_period_code',
                'payslips_period_code_index'
            );

            $table->index(
                'pay_date',
                'payslips_pay_date_index'
            );

            $table->index(
                'status',
                'payslips_status_index'
            );

            $table->index(
                ['employee_id', 'pay_date'],
                'payslips_employee_pay_date_index'
            );

            $table->index(
                ['payroll_run_id', 'employee_id'],
                'payslips_run_employee_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payslips');
    }
};