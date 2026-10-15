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
        Schema::create('departments', function (Blueprint $table) {
            $table->id();

            /*
             * Company / tenant ownership.
             */
            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            /*
             * Department identity.
             */
            $table->string('name');
            $table->string('code', 30);

            /*
             * Department information.
             */
            $table->text('description')->nullable();

            /*
             * The employee who heads the department will be
             * connected after the Employees module is built.
             *
             * We intentionally do not create the foreign key yet.
             */
            $table->unsignedBigInteger('department_head_id')->nullable();

            /*
             * Department status.
             */
            $table->string('status', 20)->default('active');

            /*
             * Internal administrative notes.
             */
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            /*
             * A department code must be unique within a company,
             * but different companies may use the same code.
             */
            $table->unique(
                ['company_id', 'code'],
                'departments_company_code_unique'
            );

            /*
             * Useful indexes for filtering and reporting.
             */
            $table->index(
                ['company_id', 'status'],
                'departments_company_status_index'
            );

            $table->index(
                ['company_id', 'name'],
                'departments_company_name_index'
            );

            $table->index(
                'department_head_id',
                'departments_department_head_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};