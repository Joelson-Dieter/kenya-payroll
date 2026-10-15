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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Company
            |--------------------------------------------------------------------------
            | Settings are company-specific so the application can support
            | multiple payroll companies without mixing configuration.
            */
            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Setting Definition
            |--------------------------------------------------------------------------
            */
            $table->string('key', 150);

            $table->longText('value')->nullable();

            /*
            | Supported value types:
            | string, text, integer, decimal, boolean, json
            */
            $table->string('type', 30)
                ->default('string');

            /*
            | Categories allow the Settings screen to organize configuration:
            | payroll, payslip, statutory, hr, notifications, system, etc.
            */
            $table->string('category', 50)
                ->default('general');

            $table->text('description')->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            // Each company can have a setting key only once.
            $table->unique(
                ['company_id', 'key'],
                'settings_company_key_unique'
            );

            // Helps load settings by category efficiently.
            $table->index(
                ['company_id', 'category'],
                'settings_company_category_index'
            );

            // Helps category-based administration and filtering.
            $table->index(
                ['company_id', 'type'],
                'settings_company_type_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};