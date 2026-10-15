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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Employee Identification
            |--------------------------------------------------------------------------
            */
            $table->string('employee_number')->unique();

            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('other_name')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Personal Information
            |--------------------------------------------------------------------------
            */
            $table->enum('gender', [
                'male',
                'female',
                'other',
            ])->nullable();

            $table->date('date_of_birth')->nullable();

            $table->string('national_id')->nullable()->unique();
            $table->string('passport_number')->nullable()->unique();

            /*
            |--------------------------------------------------------------------------
            | Contact Information
            |--------------------------------------------------------------------------
            */
            $table->string('phone')->nullable();
            $table->string('alternative_phone')->nullable();
            $table->string('email')->nullable();

            $table->text('physical_address')->nullable();
            $table->string('city')->nullable();
            $table->string('county')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Employment Information
            |--------------------------------------------------------------------------
            */
            $table->date('employment_date');

            $table->date('probation_end_date')->nullable();

            $table->date('confirmation_date')->nullable();

            $table->enum('employment_type', [
                'permanent',
                'contract',
                'casual',
                'part_time',
                'intern',
                'apprentice',
                'temporary',
            ])->default('permanent');

            $table->string('department')->nullable();
            $table->string('job_title')->nullable();

            $table->string('work_location')->nullable();

            $table->string('supervisor')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Payroll Information
            |--------------------------------------------------------------------------
            */
            $table->decimal('basic_salary', 15, 2)->default(0);

            $table->enum('pay_frequency', [
                'monthly',
                'weekly',
                'bi_weekly',
                'daily',
            ])->default('monthly');

            $table->boolean('overtime_eligible')->default(true);

            /*
            |--------------------------------------------------------------------------
            | Kenyan Statutory Information
            |--------------------------------------------------------------------------
            */
            $table->string('kra_pin')->nullable()->unique();

            $table->string('nssf_number')->nullable()->unique();

            $table->string('sha_number')->nullable()->unique();

            /*
            |--------------------------------------------------------------------------
            | Tax / PAYE Information
            |--------------------------------------------------------------------------
            */
            $table->boolean('paye_applicable')->default(true);

            $table->boolean('tax_relief_applicable')->default(true);

            /*
            |--------------------------------------------------------------------------
            | Pension Information
            |--------------------------------------------------------------------------
            */
            $table->boolean('pension_applicable')->default(false);

            $table->decimal('employee_pension_rate', 8, 4)
                ->default(0);

            $table->decimal('employer_pension_rate', 8, 4)
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | Payment / Bank Information
            |--------------------------------------------------------------------------
            */
            $table->enum('payment_method', [
                'bank',
                'mpesa',
                'cash',
            ])->default('bank');

            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            $table->string('bank_account_name')->nullable();
            $table->string('bank_account_number')->nullable();

            $table->string('mpesa_phone')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Next of Kin
            |--------------------------------------------------------------------------
            */
            $table->string('next_of_kin_name')->nullable();
            $table->string('next_of_kin_relationship')->nullable();
            $table->string('next_of_kin_phone')->nullable();
            $table->text('next_of_kin_address')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Employment Status
            |--------------------------------------------------------------------------
            */
            $table->enum('status', [
                'active',
                'inactive',
                'suspended',
                'terminated',
                'resigned',
                'retired',
            ])->default('active');

            $table->date('exit_date')->nullable();

            $table->string('exit_reason')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Additional Information
            |--------------------------------------------------------------------------
            */
            $table->text('notes')->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */
            $table->index('status');
            $table->index('employment_type');
            $table->index('employment_date');
            $table->index('department');
            $table->index('job_title');
            $table->index('kra_pin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};