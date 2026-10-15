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
        Schema::create('positions', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Organizational Assignment
            |--------------------------------------------------------------------------
            */
            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('department_id')
                ->nullable()
                ->constrained('departments')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Position Identity
            |--------------------------------------------------------------------------
            */
            $table->string('title');
            $table->string('code', 50)->nullable();

            $table->text('description')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Job Classification
            |--------------------------------------------------------------------------
            */
            $table->string('job_level', 100)->nullable();

            $table->enum('employment_category', [
                'permanent',
                'contract',
                'temporary',
                'casual',
                'intern',
                'part_time',
            ])->default('permanent');

            /*
            |--------------------------------------------------------------------------
            | Salary Range
            |--------------------------------------------------------------------------
            | These are planning/reference values for the position.
            | Actual employee salary will be handled by Salary Structures.
            |--------------------------------------------------------------------------
            */
            $table->decimal('minimum_salary', 15, 2)
                ->nullable();

            $table->decimal('maximum_salary', 15, 2)
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Position Status
            |--------------------------------------------------------------------------
            */
            $table->boolean('is_active')
                ->default(true);

            /*
            |--------------------------------------------------------------------------
            | Additional Information
            |--------------------------------------------------------------------------
            */
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */
            $table->index(
                ['company_id', 'department_id'],
                'positions_company_department_index'
            );

            $table->index(
                ['company_id', 'is_active'],
                'positions_company_status_index'
            );

            $table->index(
                ['company_id', 'code'],
                'positions_company_code_index'
            );

            $table->index(
                ['company_id', 'title'],
                'positions_company_title_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};