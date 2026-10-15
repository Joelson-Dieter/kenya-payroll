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
        Schema::create('paye_tax_bands', function (Blueprint $table) {
            $table->id();

            /*
             * Human-readable name for the tax band.
             *
             * Examples:
             * - First KSh 24,000
             * - Next KSh 8,333
             * - Next KSh 467,667
             * - Next KSh 300,000
             * - Above KSh 800,000
             */
            $table->string('name');

            /*
             * Lower taxable-income boundary for the band.
             *
             * These values are monthly taxable-income boundaries
             * because the payroll system processes monthly payroll.
             */
            $table->decimal('minimum_amount', 15, 2);

            /*
             * Maximum amount covered by the band.
             *
             * NULL means the band has no upper limit.
             *
             * Example:
             * 35% band = minimum_amount 800000 + maximum_amount NULL
             */
            $table->decimal('maximum_amount', 15, 2)->nullable();

            /*
             * Tax rate stored as a percentage.
             *
             * Examples:
             * 10.00
             * 25.00
             * 30.00
             * 32.50
             * 35.00
             */
            $table->decimal('tax_rate', 5, 2);

            /*
             * Determines the order in which bands are applied.
             */
            $table->unsignedInteger('sort_order')->default(0);

            /*
             * Effective-date versioning allows future KRA tax-band
             * changes without modifying historical payroll calculations.
             */
            $table->date('effective_from');

            $table->date('effective_to')->nullable();

            /*
             * Allows a tax-band version to be disabled without deleting it.
             */
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            /*
             * Indexes used when retrieving the applicable PAYE bands
             * for a payroll period.
             */
            $table->index(
                ['effective_from', 'effective_to'],
                'paye_tax_bands_effective_dates_index'
            );

            $table->index(
                ['is_active', 'sort_order'],
                'paye_tax_bands_active_order_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paye_tax_bands');
    }
};