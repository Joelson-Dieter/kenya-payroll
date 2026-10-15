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
        Schema::create('salary_components', function (Blueprint $table) {
            $table->id();

            /*
             * Component identification
             */
            $table->string('name');
            $table->string('code', 50)->unique();

            $table->text('description')->nullable();

            /*
             * Component classification
             *
             * earning    = increases gross pay
             * deduction  = reduces employee net pay
             * employer   = employer-side cost/contribution
             */
            $table->string('type', 20)
                ->default('earning')
                ->index();

            /*
             * How the component is calculated.
             *
             * fixed                  = fixed monetary amount
             * percentage             = percentage of configured base
             * percentage_of_basic    = percentage of basic salary
             */
            $table->string('calculation_type', 30)
                ->default('fixed')
                ->index();

            /*
             * Default value/rate for the component.
             *
             * For fixed:
             *     5000.00
             *
             * For percentage:
             *     10.00 means 10%
             */
            $table->decimal('default_value', 15, 2)
                ->default(0);

            /*
             * Tax treatment
             */
            $table->boolean('taxable')
                ->default(false)
                ->index();

            /*
             * Whether this component forms part of pensionable pay.
             */
            $table->boolean('pensionable')
                ->default(false)
                ->index();

            /*
             * Whether the component is statutory.
             *
             * Examples:
             * PAYE, NSSF, SHA, pension contribution.
             */
            $table->boolean('statutory')
                ->default(false)
                ->index();

            /*
             * Whether the component is automatically included
             * whenever a salary structure uses it.
             */
            $table->boolean('recurring')
                ->default(true);

            /*
             * Minimum and maximum values can be used later
             * when payroll calculations require limits.
             */
            $table->decimal('minimum_value', 15, 2)
                ->nullable();

            $table->decimal('maximum_value', 15, 2)
                ->nullable();

            /*
             * Component display/calculation order.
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

            $table->timestamps();

            /*
             * Helpful lookup index.
             */
            $table->index(['type', 'status']);
            $table->index(['statutory', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_components');
    }
};