<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('p10_fringe_benefits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('p10_return_revision_id')
                ->constrained('p10_return_revisions')
                ->cascadeOnDelete();

            $table->foreignId('statutory_return_item_id')
                ->constrained('statutory_return_items')
                ->cascadeOnDelete();

            /*
             * Employee identity snapshot.
             */
            $table->string('employee_pin', 30)->nullable();

            $table->string('employee_name', 255);

            /*
             * Employer loan information.
             */
            $table->string('loan_account_number', 100)->nullable();

            $table->decimal('loan_amount', 15, 2)->default(0);

            $table->decimal('outstanding_loan_amount', 15, 2)->default(0);

            $table->decimal('interest_charged', 15, 2)->default(0);

            /*
             * Prescribed market interest information.
             */
            $table->decimal('employee_interest_rate', 8, 4)->default(0);

            $table->decimal('prescribed_market_interest_rate', 8, 4)->default(0);

            $table->decimal('prescribed_market_interest', 15, 2)->default(0);

            /*
             * Fringe benefit tax.
             */
            $table->decimal('fringe_benefit_amount', 15, 2)->default(0);

            $table->decimal('fringe_benefit_tax_rate', 8, 4)->default(0);

            $table->decimal('fringe_benefit_tax', 15, 2)->default(0);

            /*
             * Review and audit.
             */
            $table->string('validation_status', 30)->default('pending');

            $table->json('validation_errors')->nullable();

            $table->json('source_snapshot')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(
                ['p10_return_revision_id', 'employee_pin'],
                'p10_fringe_revision_employee_index'
            );

            $table->index(
                'loan_account_number',
                'p10_fringe_loan_account_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('p10_fringe_benefits');
    }
};
