<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_pension_enrollments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            $table->foreignId('pension_scheme_id')
                ->constrained('pension_schemes')
                ->restrictOnDelete();

            $table->string('membership_number')->nullable();

            $table->date('enrollment_date');
            $table->date('exit_date')->nullable();

            /*
             * Allows employee-specific override of the
             * scheme's contribution basis.
             */
            $table->string('contribution_basis')
                ->nullable();

            /*
             * Employee contribution override.
             */
            $table->string('employee_contribution_type')
                ->nullable();

            $table->decimal('employee_contribution_rate', 8, 4)
                ->nullable();

            $table->decimal('employee_fixed_amount', 15, 2)
                ->nullable();

            /*
             * Employer contribution override.
             */
            $table->string('employer_contribution_type')
                ->nullable();

            $table->decimal('employer_contribution_rate', 8, 4)
                ->nullable();

            $table->decimal('employer_fixed_amount', 15, 2)
                ->nullable();

            $table->boolean('is_active')->default(true);

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index([
                'employee_id',
                'is_active',
            ]);

            $table->index([
                'pension_scheme_id',
                'is_active',
            ]);

            $table->index('membership_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_pension_enrollments');
    }
};