
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_leave_entitlements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->nullable()
                ->constrained('companies')
                ->nullOnDelete();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            $table->foreignId('leave_type_id')
                ->constrained('leave_types')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('entitlement_year');

            $table->decimal('entitled_days', 8, 2)->default(0);
            $table->decimal('carry_forward_days', 8, 2)->default(0);
            $table->decimal('adjustment_days', 8, 2)->default(0);

            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['employee_id', 'leave_type_id', 'entitlement_year'],
                'employee_leave_entitlement_year_unique'
            );

            $table->index(
                ['company_id', 'entitlement_year'],
                'leave_entitlements_company_year_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_leave_entitlements');
    }
};
