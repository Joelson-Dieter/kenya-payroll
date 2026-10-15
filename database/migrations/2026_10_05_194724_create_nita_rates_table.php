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
        Schema::create('nita_rates', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            /*
             * NITA Industrial Training Levy payable by the employer
             * per employee per month for the configured effective period.
             *
             * This is NOT an employee payroll deduction.
             */
            $table->decimal('levy_amount', 15, 2)
                ->default(50.00);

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
        Schema::dropIfExists('nita_rates');
    }
};