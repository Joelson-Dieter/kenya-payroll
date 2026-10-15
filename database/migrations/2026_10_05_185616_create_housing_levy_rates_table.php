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
        Schema::create('housing_levy_rates', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            $table->decimal('employee_rate', 8, 4)
                ->default(0);

            $table->decimal('employer_rate', 8, 4)
                ->default(0);

            $table->decimal('minimum_contribution', 15, 2)
                ->nullable();

            $table->decimal('maximum_contribution', 15, 2)
                ->nullable();

            $table->date('effective_from');

            $table->date('effective_to')
                ->nullable();

            $table->boolean('is_active')
                ->default(true);

            $table->text('notes')
                ->nullable();

            $table->timestamps();

            $table->index('effective_from');
            $table->index('effective_to');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('housing_levy_rates');
    }
};