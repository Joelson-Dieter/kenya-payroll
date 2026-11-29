<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('p10_employee_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('p10_return_revision_id')
                ->constrained('p10_return_revisions')
                ->cascadeOnDelete();

            $table->foreignId('statutory_return_item_id')
                ->constrained('statutory_return_items')
                ->cascadeOnDelete();

            /*
             * Employee identity snapshots.
             */
            $table->string('employee_pin', 30)->nullable();

            $table->string('employee_name', 255);

            $table->string('resident_status', 30)->nullable();

            $table->string('employee_type', 50)->nullable();

            $table->boolean('is_person_with_disability')->default(false);

            $table->string('exemption_certificate_number', 100)->nullable();

            /*
             * Cash and non-cash benefits.
             */
            $table->decimal('total_cash_pay', 15, 2)->default(0);

            $table->decimal('car_benefit', 15, 2)->default(0);

            $table->decimal('meals_benefit', 15, 2)->default(0);

            $table->decimal('other_non_cash_benefits', 15, 2)->default(0);

            $table->string('housing_type', 50)->nullable();

            $table->decimal('housing_benefit', 15, 2)->default(0);

            $table->decimal('other_benefits', 15, 2)->default(0);

            $table->decimal('total_gross_pay', 15, 2)->default(0);

            /*
             * Statutory deductions and allowable deductions.
             */
            $table->decimal('shif_contribution', 15, 2)->default(0);

            $table->decimal('nssf_contribution', 15, 2)->default(0);

            $table->decimal('other_pension_contribution', 15, 2)->default(0);

            $table->decimal('post_retirement_medical_fund', 15, 2)->default(0);

            $table->decimal('mortgage_interest', 15, 2)->default(0);

            $table->decimal('affordable_housing_levy', 15, 2)->default(0);

            /*
             * Tax calculation snapshots.
             */
            $table->decimal('taxable_pay', 15, 2)->default(0);

            $table->decimal('monthly_personal_relief', 15, 2)->default(0);

            $table->decimal('insurance_relief', 15, 2)->default(0);

            $table->decimal('paye_tax', 15, 2)->default(0);

            $table->decimal('self_assessed_paye_tax', 15, 2)->default(0);

            /*
             * Review and validation information.
             */
            $table->string('validation_status', 30)->default('pending');

            $table->json('validation_errors')->nullable();

            $table->json('source_snapshot')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(
                ['p10_return_revision_id', 'statutory_return_item_id'],
                'p10_employee_revision_item_unique'
            );

            $table->index(
                ['p10_return_revision_id', 'validation_status'],
                'p10_employee_revision_validation_index'
            );

            $table->index(
                'employee_pin',
                'p10_employee_pin_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('p10_employee_details');
    }
};
