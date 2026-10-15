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
        Schema::create('employee_salary_structures', function (Blueprint $table) {
            $table->id();

            /*
             * Employee receiving this salary structure.
             */
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            /*
             * Salary structure assigned to the employee.
             */
            $table->foreignId('salary_structure_id')
                ->constrained('salary_structures')
                ->restrictOnDelete();

            /*
             * Date from which this assignment becomes effective.
             */
            $table->date('effective_from')
                ->index();

            /*
             * Optional date when this assignment stops being effective.
             *
             * NULL means the assignment has no defined end date.
             */
            $table->date('effective_to')
                ->nullable()
                ->index();

            /*
             * Optional employee-specific basic salary.
             *
             * If NULL, the payroll engine can fall back to the
             * employee's normal basic salary.
             */
            $table->decimal('basic_salary', 15, 2)
                ->nullable();

            /*
             * Internal notes about the assignment.
             */
            $table->text('notes')
                ->nullable();

            /*
             * Assignment lifecycle.
             *
             * active   = currently usable
             * inactive = manually disabled
             */
            $table->string('status', 20)
                ->default('active')
                ->index();

            $table->timestamps();

            /*
             * Useful indexes for finding an employee's current
             * and historical salary assignments efficiently.
             */
            $table->index([
                'employee_id',
                'effective_from',
            ]);

            $table->index([
                'employee_id',
                'status',
                'effective_from',
            ]);

            $table->index([
                'salary_structure_id',
                'status',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_salary_structures');
    }
};