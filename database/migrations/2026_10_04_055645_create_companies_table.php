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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Company Identity
            |--------------------------------------------------------------------------
            */
            $table->string('name');
            $table->string('trading_name')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('business_type')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Kenyan Statutory Registration
            |--------------------------------------------------------------------------
            */
            $table->string('kra_pin', 30)->nullable()->index();
            $table->string('nssf_employer_number', 50)->nullable();
            $table->string('sha_employer_number', 50)->nullable();
            $table->string('nita_employer_number', 50)->nullable();

            /*
            |--------------------------------------------------------------------------
            | Contact Information
            |--------------------------------------------------------------------------
            */
            $table->string('email')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('alternative_phone', 50)->nullable();
            $table->string('website')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Physical / Postal Address
            |--------------------------------------------------------------------------
            */
            $table->text('physical_address')->nullable();
            $table->string('postal_address')->nullable();
            $table->string('city')->nullable();
            $table->string('county')->nullable();
            $table->string('country')->default('Kenya');

            /*
            |--------------------------------------------------------------------------
            | Payroll Configuration
            |--------------------------------------------------------------------------
            */
            $table->string('payroll_frequency')->default('monthly');
            $table->string('currency', 10)->default('KES');
            $table->unsignedTinyInteger('payroll_start_day')->default(1);
            $table->string('financial_year_start', 10)->default('01-01');

            /*
            |--------------------------------------------------------------------------
            | Payslip Configuration
            |--------------------------------------------------------------------------
            */
            $table->string('payslip_prefix', 20)->default('PS');
            $table->text('payslip_footer')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Banking Information
            |--------------------------------------------------------------------------
            */
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            $table->string('bank_account_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('bank_code', 20)->nullable();
            $table->string('branch_code', 20)->nullable();

            /*
            |--------------------------------------------------------------------------
            | Payment Information
            |--------------------------------------------------------------------------
            */
            $table->string('mpesa_paybill')->nullable();
            $table->string('mpesa_till')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Branding
            |--------------------------------------------------------------------------
            */
            $table->string('logo_path')->nullable();
            $table->string('primary_color', 20)->default('#0d4154');

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};