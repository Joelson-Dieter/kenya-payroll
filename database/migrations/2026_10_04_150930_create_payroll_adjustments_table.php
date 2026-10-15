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
        Schema::create('payroll_adjustments', function (Blueprint $table) {
            $table->id();

            /*
             * Basic identification
             */
            $table->string('name');
            $table->string('code', 50)->unique();

            /*
             * adjustment_type:
             * - allowance
             * - benefit
             * - deduction
             */
            $table->string('adjustment_type', 20)->index();

            $table->text('description')->nullable();

            /*
             * How the amount is determined.
             *
             * fixed:
             *     A fixed monetary amount.
             *
             * percentage:
             *     Percentage of a payroll base.
             *
             * percentage_of_basic:
             *     Percentage specifically calculated from basic salary.
             */
            $table->string('calculation_type', 30)
                ->default('fixed')
                ->index();

            /*
             * Default configured value.
             *
             * For fixed:
             *     5000.00
             *
             * For percentage:
             *     10.00 = 10%
             */
            $table->decimal('default_value', 15, 2)
                ->default(0);

            /*
             * Optional calculation limits.
             */
            $table->decimal('minimum_value', 15, 2)
                ->nullable();

            $table->decimal('maximum_value', 15, 2)
                ->nullable();

            /*
             * Payroll/tax treatment.
             */
            $table->boolean('taxable')
                ->default(false)
                ->index();

            $table->boolean('pensionable')
                ->default(false)
                ->index();

            /*
             * Marks items that are statutory in nature.
             *
             * Actual statutory calculations should be handled
             * by the payroll calculation engine rather than
             * hardcoded in this model.
             */
            $table->boolean('statutory')
                ->default(false)
                ->index();

            /*
             * Whether the item normally repeats every payroll
             * period or is normally treated as one-off.
             */
            $table->boolean('recurring')
                ->default(true)
                ->index();

            /*
             * Display/calculation ordering.
             */
            $table->unsignedInteger('sort_order')
                ->default(0)
                ->index();

            /*
             * active / inactive
             */
            $table->string('status', 20)
                ->default('active')
                ->index();

            /*
             * When this configuration becomes effective.
             */
            $table->date('effective_from')
                ->nullable()
                ->index();

            $table->date('effective_to')
                ->nullable()
                ->index();

            $table->timestamps();

            /*
             * Composite indexes useful for payroll configuration
             * and filtering.
             */
            $table->index(
                ['adjustment_type', 'status'],
                'payroll_adjustments_type_status_index'
            );

            $table->index(
                ['statutory', 'status'],
                'payroll_adjustments_statutory_status_index'
            );

            $table->index(
                ['recurring', 'status'],
                'payroll_adjustments_recurring_status_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_adjustments');
    }
};