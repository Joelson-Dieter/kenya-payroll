<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('p9a_export_requests', function (Blueprint $table) {
            $table->id();

            // The user who requested the report.
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // The company whose payroll data is being exported.
            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('year');

            /*
             * Supported types:
             * p9a_zip
             * p9a_combined
             * employer_annual_csv
             * employer_annual_pdf
             */
            $table->string('export_type', 40);

            // queued, processing, completed, failed
            $table->string('status', 20)->default('queued');

            $table->unsignedInteger('total_employees')->default(0);
            $table->unsignedInteger('processed_employees')->default(0);
            $table->unsignedInteger('failed_employees')->default(0);
            $table->unsignedInteger('warnings_count')->default(0);

            // Relative path on the private local storage disk.
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();

            // Diagnostic information only; never store payroll data here.
            $table->text('error_message')->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->index(
                ['company_id', 'year', 'status'],
                'p9a_exports_company_year_status_idx'
            );

            $table->index(
                ['user_id', 'created_at'],
                'p9a_exports_user_created_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('p9a_export_requests');
    }
};
