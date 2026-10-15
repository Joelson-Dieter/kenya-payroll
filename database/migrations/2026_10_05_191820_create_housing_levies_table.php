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
        Schema::create('housing_levies', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            $table->date('effective_from');
            $table->date('effective_to')->nullable();

            $table->decimal('employee_rate', 8, 4);
            $table->decimal('employer_rate', 8, 4);

            $table->decimal('minimum_contribution', 12, 2)
                ->nullable();

            $table->decimal('maximum_contribution', 12, 2)
                ->nullable();

            $table->boolean('is_active')
                ->default(true);

            $table->text('notes')
                ->nullable();

            $table->timestamps();

            $table->index([
                'is_active',
                'effective_from',
            ]);

            $table->index('effective_to');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('housing_levies');
    }
};