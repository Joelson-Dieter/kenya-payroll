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
        Schema::create('nssf_rates', function (Blueprint $table) {
            $table->id();

            /*
             * Human-readable name for the configuration.
             * Example: NSSF Year 2026
             */
            $table->string('name');

            /*
             * Date from which this NSSF configuration applies.
             */
            $table->date('effective_from');

            /*
             * Optional date when this configuration stops applying.
             * NULL means it is currently open-ended.
             */
            $table->date('effective_to')->nullable();

            /*
             * Earnings limits used when calculating NSSF.
             */
            $table->decimal('lower_earnings_limit', 15, 2);
            $table->decimal('upper_earnings_limit', 15, 2);

            /*
             * Employee and employer contribution rates.
             * Stored as percentages.
             *
             * Example:
             * 6.00 = 6%
             */
            $table->decimal('employee_rate', 8, 4);
            $table->decimal('employer_rate', 8, 4);

            /*
             * Maximum employee and employer contribution amounts.
             *
             * These are stored explicitly because statutory limits
             * may change independently of the rates.
             */
            $table->decimal('employee_max_contribution', 15, 2)->nullable();
            $table->decimal('employer_max_contribution', 15, 2)->nullable();

            /*
             * Whether this configuration is available for payroll
             * calculations.
             */
            $table->boolean('is_active')->default(true);

            /*
             * Optional notes for administrators.
             */
            $table->text('notes')->nullable();

            $table->timestamps();

            /*
             * Prevent duplicate configurations with the same name
             * and effective date.
             */
            $table->unique(
                ['name', 'effective_from'],
                'nssf_rates_name_effective_from_unique'
            );

            /*
             * Useful for finding the applicable statutory rate quickly.
             */
            $table->index(
                ['is_active', 'effective_from'],
                'nssf_rates_active_effective_from_index'
            );

            $table->index(
                'effective_to',
                'nssf_rates_effective_to_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nssf_rates');
    }
};