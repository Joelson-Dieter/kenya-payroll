
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->nullable()
                ->constrained('companies')
                ->nullOnDelete();

            $table->string('name', 100);
            $table->string('code', 40);
            $table->text('description')->nullable();

            $table->decimal('default_entitlement_days', 8, 2)
                ->nullable();

            $table->boolean('is_paid')->default(true);
            $table->boolean('requires_documentation')->default(false);
            $table->boolean('carry_forward_allowed')->default(false);

            $table->decimal('max_carry_forward_days', 8, 2)
                ->nullable();

            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['company_id', 'code'],
                'leave_types_company_code_unique'
            );

            $table->index(
                ['company_id', 'is_active'],
                'leave_types_company_active_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};
