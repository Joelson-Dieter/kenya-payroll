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
        Schema::create('salary_structure_components', function (Blueprint $table) {
            $table->id();

            /*
             * Parent salary structure.
             */
            $table->foreignId('salary_structure_id')
                ->constrained('salary_structures')
                ->cascadeOnDelete();

            /*
             * Salary component assigned to this structure.
             */
            $table->foreignId('salary_component_id')
                ->constrained('salary_components')
                ->restrictOnDelete();

            /*
             * Component calculation.
             *
             * This allows the same component to have a
             * different value/rate in different structures.
             */
            $table->string('calculation_type', 30)
                ->nullable();

            $table->decimal('value', 15, 2)
                ->nullable();

            /*
             * Optional minimum and maximum overrides
             * for this particular structure.
             */
            $table->decimal('minimum_value', 15, 2)
                ->nullable();

            $table->decimal('maximum_value', 15, 2)
                ->nullable();

            /*
             * Whether this component is enabled for
             * employees assigned to this structure.
             */
            $table->boolean('enabled')
                ->default(true)
                ->index();

            /*
             * Controls the order in which components
             * are displayed and later calculated.
             */
            $table->unsignedInteger('sort_order')
                ->default(0)
                ->index();

            /*
             * Optional notes for this structure-specific
             * component configuration.
             */
            $table->text('notes')
                ->nullable();

            $table->timestamps();

            /*
             * Prevent the same component from being added
             * twice to the same salary structure.
             */
            $table->unique(
                ['salary_structure_id', 'salary_component_id'],
                'salary_structure_component_unique'
            );

            /*
             * Useful for retrieving active components
             * in calculation order.
             */
            $table->index(
                ['salary_structure_id', 'enabled', 'sort_order'],
                'salary_structure_components_order_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_structure_components');
    }
};