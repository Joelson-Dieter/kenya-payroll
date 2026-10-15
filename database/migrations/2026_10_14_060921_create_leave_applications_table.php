
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->nullable()
                ->constrained('companies')
                ->nullOnDelete();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            $table->foreignId('leave_type_id')
                ->constrained('leave_types')
                ->restrictOnDelete();

            $table->date('start_date');
            $table->date('end_date');

            $table->decimal('requested_days', 8, 2);

            // Snapshot of the paid/unpaid classification at submission.
            $table->boolean('is_unpaid')->default(false);

            $table->text('reason');
            $table->text('handover_notes')->nullable();
            $table->string('attachment_path')->nullable();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'cancelled',
            ])->default('pending');

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();

            // Unpaid leave requires review, never an automatic deduction.
            $table->enum('payroll_review_status', [
                'not_required',
                'pending',
                'reviewed',
            ])->default('not_required');

            $table->foreignId('payroll_reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('payroll_reviewed_at')->nullable();
            $table->text('payroll_review_notes')->nullable();

            $table->timestamps();

            $table->index(
                ['company_id', 'status', 'start_date'],
                'leave_applications_company_status_start_index'
            );

            $table->index(
                ['employee_id', 'status', 'start_date', 'end_date'],
                'leave_applications_employee_dates_index'
            );

            $table->index(
                ['payroll_review_status', 'status'],
                'leave_applications_payroll_review_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_applications');
    }
};
