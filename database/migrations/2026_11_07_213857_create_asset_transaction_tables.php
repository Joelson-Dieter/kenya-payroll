<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Asset Assignments
        |--------------------------------------------------------------------------
        */

        Schema::create('asset_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->foreignId('asset_id')
                ->constrained('assets')
                ->restrictOnDelete();

            $table->foreignId('employee_id')
                ->nullable()
                ->constrained('employees')
                ->nullOnDelete();

            $table->foreignId('department_id')
                ->nullable()
                ->constrained('departments')
                ->nullOnDelete();

            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedInteger('quantity_returned')->default(0);

            $table->date('issued_at');
            $table->date('expected_return_at')->nullable();
            $table->date('returned_at')->nullable();

            $table->string('condition_on_issue', 30)->default('good');
            $table->string('condition_on_return', 30)->nullable();

            $table->string('status', 30)->default('issued');

            $table->foreignId('issued_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('received_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'employee_id']);
            $table->index(['company_id', 'department_id']);
            $table->index('asset_id');
        });

        /*
        |--------------------------------------------------------------------------
        | Asset Transfers
        |--------------------------------------------------------------------------
        */

        Schema::create('asset_transfers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->foreignId('asset_id')
                ->constrained('assets')
                ->restrictOnDelete();

            $table->unsignedInteger('quantity')->default(1);

            // Transfer source
            $table->foreignId('from_employee_id')
                ->nullable()
                ->constrained('employees')
                ->nullOnDelete();

            $table->foreignId('from_department_id')
                ->nullable()
                ->constrained('departments')
                ->nullOnDelete();

            $table->foreignId('from_location_id')
                ->nullable()
                ->constrained('asset_locations')
                ->nullOnDelete();

            // Transfer destination
            $table->foreignId('to_employee_id')
                ->nullable()
                ->constrained('employees')
                ->nullOnDelete();

            $table->foreignId('to_department_id')
                ->nullable()
                ->constrained('departments')
                ->nullOnDelete();

            $table->foreignId('to_location_id')
                ->nullable()
                ->constrained('asset_locations')
                ->nullOnDelete();

            $table->date('transfer_date');

            $table->string('status', 30)->default('completed');

            $table->foreignId('transferred_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('reason')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['company_id', 'transfer_date']);
            $table->index(['company_id', 'asset_id']);
            $table->index(['company_id', 'status']);
        });

        /*
        |--------------------------------------------------------------------------
        | Asset Maintenance
        |--------------------------------------------------------------------------
        */

        Schema::create('asset_maintenance', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->foreignId('asset_id')
                ->constrained('assets')
                ->restrictOnDelete();

            $table->unsignedInteger('quantity')->default(1);

            $table->string('maintenance_type', 50)->default('repair');
            $table->text('issue_description');

            $table->string('service_provider')->nullable();

            $table->date('start_date');
            $table->date('expected_completion_date')->nullable();
            $table->date('completed_at')->nullable();

            $table->decimal('maintenance_cost', 15, 2)->default(0);

            $table->string('status', 30)->default('pending');

            $table->string('condition_before', 30)->nullable();
            $table->string('condition_after', 30)->nullable();

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'asset_id']);
        });

        /*
        |--------------------------------------------------------------------------
        | Asset Disposals
        |--------------------------------------------------------------------------
        */

        Schema::create('asset_disposals', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->foreignId('asset_id')
                ->constrained('assets')
                ->restrictOnDelete();

            $table->unsignedInteger('quantity')->default(1);

            $table->date('disposal_date');

            $table->string('disposal_method', 50)->nullable();

            $table->text('reason');

            // Financial information at disposal
            $table->decimal('unit_value_at_disposal', 15, 2)->default(0);
            $table->decimal('total_value_at_disposal', 15, 2)->default(0);
            $table->decimal('proceeds', 15, 2)->default(0);

            $table->string('status', 30)->default('pending');

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['company_id', 'disposal_date']);
            $table->index(['company_id', 'status']);
            $table->index('asset_id');
        });

        /*
        |--------------------------------------------------------------------------
        | Asset Movements
        |--------------------------------------------------------------------------
        | Central transaction history for asset quantity and lifecycle changes.
        */

        Schema::create('asset_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->foreignId('asset_id')
                ->constrained('assets')
                ->restrictOnDelete();

            $table->string('movement_type', 50);

            $table->unsignedInteger('quantity')->default(1);

            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30)->nullable();

            $table->foreignId('from_location_id')
                ->nullable()
                ->constrained('asset_locations')
                ->nullOnDelete();

            $table->foreignId('to_location_id')
                ->nullable()
                ->constrained('asset_locations')
                ->nullOnDelete();

            $table->decimal('unit_value', 15, 2)->default(0);
            $table->decimal('total_value', 15, 2)->default(0);

            // Links the movement to its assignment, transfer, disposal, etc.
            $table->string('reference_type', 100)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();

            $table->foreignId('performed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->json('metadata')->nullable();

            $table->timestamp('movement_date');
            $table->timestamps();

            $table->index(['company_id', 'movement_type']);
            $table->index(['company_id', 'asset_id']);
            $table->index(['company_id', 'movement_date']);
            $table->index(
                ['reference_type', 'reference_id'],
                'asset_movements_reference_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_movements');
        Schema::dropIfExists('asset_disposals');
        Schema::dropIfExists('asset_maintenance');
        Schema::dropIfExists('asset_transfers');
        Schema::dropIfExists('asset_assignments');
    }
};
