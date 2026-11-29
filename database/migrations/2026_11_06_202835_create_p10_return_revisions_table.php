<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('p10_return_revisions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('statutory_return_id')
                ->constrained('statutory_returns')
                ->cascadeOnDelete();

            $table->unsignedInteger('revision_number')->default(1);

            $table->string('return_type', 30)->default('original');

            $table->string('status', 30)->default('draft');

            $table->string('employer_pin', 30)->nullable();

            $table->string('entity_type', 30)->nullable();

            $table->date('period_start');

            $table->date('period_end');

            $table->unsignedBigInteger('supersedes_revision_id')->nullable();

            $table->string('submission_reference', 150)->nullable();

            $table->timestamp('submitted_at')->nullable();

            $table->text('amendment_reason')->nullable();

            $table->json('declarations')->nullable();

            $table->json('summary_snapshot')->nullable();

            $table->timestamp('generated_at')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['statutory_return_id', 'revision_number'],
                'p10_revision_return_number_unique'
            );

            $table->index(
                ['statutory_return_id', 'status'],
                'p10_revision_return_status_index'
            );

            $table->index(
                ['period_start', 'period_end'],
                'p10_revision_period_index'
            );

            $table->foreign('supersedes_revision_id')
                ->references('id')
                ->on('p10_return_revisions')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('p10_return_revisions');
    }
};
