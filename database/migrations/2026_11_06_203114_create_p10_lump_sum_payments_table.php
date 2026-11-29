<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('p10_lump_sum_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('p10_return_revision_id')
                ->constrained('p10_return_revisions')
                ->cascadeOnDelete();

            $table->foreignId('statutory_return_item_id')
                ->constrained('statutory_return_items')
                ->cascadeOnDelete();

            /*
             * Payment classification.
             */
            $table->string('payment_type', 50);

            $table->string('payment_description', 255)->nullable();

            $table->string('lump_sum_option', 50)->nullable();

            /*
             * Employee and contract information.
             */
            $table->string('employee_pin', 30)->nullable();

            $table->string('employee_name', 255);

            $table->unsignedSmallInteger('contract_term_years')->nullable();

            $table->unsignedSmallInteger('remaining_term_years')->nullable();

            /*
             * Payment amounts.
             */
            $table->decimal('payment_amount', 15, 2)->default(0);

            $table->decimal('current_annual_remuneration', 15, 2)->default(0);

            $table->unsignedSmallInteger('spread_years')->nullable();

            $table->decimal('spread_amount_per_year', 15, 2)->default(0);

            /*
             * Arrears information.
             */
            $table->unsignedSmallInteger('relevant_year')->nullable();

            $table->unsignedTinyInteger('relevant_month')->nullable();

            $table->decimal('arrears_amount', 15, 2)->default(0);

            $table->decimal('taxable_pay_for_arrears_period', 15, 2)->default(0);

            /*
             * Tax information.
             */
            $table->decimal('tax_deducted', 15, 2)->default(0);

            $table->decimal('paye_payable', 15, 2)->default(0);

            $table->decimal('self_assessed_paye', 15, 2)->default(0);

            /*
             * Audit and review.
             */
            $table->string('validation_status', 30)->default('pending');

            $table->json('validation_errors')->nullable();

            $table->json('source_snapshot')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(
                ['p10_return_revision_id', 'payment_type'],
                'p10_lump_revision_type_index'
            );

            $table->index(
                ['relevant_year', 'relevant_month'],
                'p10_lump_relevant_period_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('p10_lump_sum_payments');
    }
};
