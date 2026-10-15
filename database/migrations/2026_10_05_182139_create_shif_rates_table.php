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
        Schema::create('shif_rates', function (Blueprint $table) {
            $table->id();

            /*
             * Human-readable name for the SHIF configuration.
             * Example:
             * "SHIF 2.75% - 2024"
             */
            $table->string('name');

            /*
             * Statutory effective period.
             */
            $table->date('effective_from');
            $table->date('effective_to')->nullable();

            /*
             * Employee contribution percentage.
             *
             * Example:
             * 2.75 = 2.75%
             */
            $table->decimal('employee_rate', 5, 2);

            /*
             * Minimum employee contribution.
             *
             * This is useful where legislation specifies a
             * minimum monthly SHIF contribution.
             */
            $table->decimal('minimum_contribution', 12, 2)->nullable();

            /*
             * Maximum employee contribution, where applicable.
             *
             * Nullable because SHIF may operate without a
             * statutory maximum.
             */
            $table->decimal('maximum_contribution', 12, 2)->nullable();

            /*
             * Indicates whether this configuration is available
             * for payroll calculations.
             */
            $table->boolean('is_active')->default(true);

            /*
             * Optional administrative explanation or reference.
             */
            $table->text('notes')->nullable();

            $table->timestamps();

            /*
             * Indexes used when finding the rate applicable to
             * a particular payroll period.
             */
            $table->index(
                ['effective_from', 'effective_to'],
                'shif_rates_effective_dates_index'
            );

            $table->index(
                ['is_active', 'effective_from'],
                'shif_rates_active_effective_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shif_rates');
    }
};