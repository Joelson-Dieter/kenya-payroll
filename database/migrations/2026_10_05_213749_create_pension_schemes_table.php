<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pension_schemes', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('scheme_type')->default('pension');
            $table->string('provider_name')->nullable();
            $table->string('registration_number')->nullable();

            $table->text('description')->nullable();

            /*
             * Contribution basis:
             * pensionable_salary
             * basic_salary
             * gross_salary
             * fixed_amount
             */
            $table->string('contribution_basis')->default('pensionable_salary');

            /*
             * Employee contribution configuration.
             */
            $table->string('employee_contribution_type')
                ->default('percentage');

            $table->decimal('employee_contribution_rate', 8, 4)
                ->default(0);

            $table->decimal('employee_fixed_amount', 15, 2)
                ->default(0);

            /*
             * Employer contribution configuration.
             */
            $table->string('employer_contribution_type')
                ->default('percentage');

            $table->decimal('employer_contribution_rate', 8, 4)
                ->default(0);

            $table->decimal('employer_fixed_amount', 15, 2)
                ->default(0);

            /*
             * Tax-deductible limit currently applicable
             * to registered pension/provident/retirement
             * contributions.
             *
             * This is configurable so future legislation
             * does not require a schema change.
             */
            $table->decimal('tax_deductible_monthly_limit', 15, 2)
                ->default(30000);

            /*
             * Optional scheme-level maximum contribution.
             */
            $table->decimal('maximum_monthly_contribution', 15, 2)
                ->nullable();

            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['is_active', 'effective_from']);
            $table->index('scheme_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pension_schemes');
    }
};