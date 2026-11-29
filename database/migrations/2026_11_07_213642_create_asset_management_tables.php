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
        | Asset Categories
        |--------------------------------------------------------------------------
        */

        Schema::create('asset_categories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('code', 50)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['company_id', 'name'],
                'asset_categories_company_name_unique'
            );

            $table->unique(
                ['company_id', 'code'],
                'asset_categories_company_code_unique'
            );

            $table->index(['company_id', 'is_active']);
        });

        /*
        |--------------------------------------------------------------------------
        | Asset Locations
        |--------------------------------------------------------------------------
        */

        Schema::create('asset_locations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('code', 50)->nullable();
            $table->string('location_type', 50)->default('office');
            $table->string('address')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['company_id', 'name'],
                'asset_locations_company_name_unique'
            );

            $table->unique(
                ['company_id', 'code'],
                'asset_locations_company_code_unique'
            );

            $table->index(['company_id', 'is_active']);
        });

        /*
        |--------------------------------------------------------------------------
        | Assets
        |--------------------------------------------------------------------------
        */

        Schema::create('assets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->foreignId('asset_category_id')
                ->constrained('asset_categories')
                ->restrictOnDelete();

            $table->foreignId('asset_location_id')
                ->nullable()
                ->constrained('asset_locations')
                ->nullOnDelete();

            // Identification
            $table->string('asset_tag', 100);
            $table->string('asset_name');
            $table->string('tracking_type', 20)->default('individual');

            // Manufacturer and identification details
            $table->string('manufacturer')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();

            // Acquisition details
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_cost', 15, 2)->default(0);
            $table->string('supplier')->nullable();
            $table->string('invoice_number')->nullable();
            $table->date('warranty_expiry')->nullable();

            // Current valuation
            $table->decimal('current_value', 15, 2)->default(0);
            $table->date('valuation_date')->nullable();

            // Asset condition and lifecycle status
            $table->string('condition', 30)->default('good');
            $table->string('status', 30)->default('available');

            /*
             * Individual assets use quantity 1.
             * Bulk assets use the actual quantities.
             *
             * Stock quantities must be updated through
             * controlled asset transactions.
             */

            $table->unsignedInteger('total_quantity')->default(1);
            $table->unsignedInteger('available_quantity')->default(1);
            $table->unsignedInteger('assigned_quantity')->default(0);
            $table->unsignedInteger('maintenance_quantity')->default(0);
            $table->unsignedInteger('damaged_quantity')->default(0);
            $table->unsignedInteger('disposed_quantity')->default(0);

            $table->text('description')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['company_id', 'asset_tag'],
                'assets_company_asset_tag_unique'
            );

            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'tracking_type']);
            $table->index(['company_id', 'asset_category_id']);
            $table->index(['company_id', 'asset_location_id']);
            $table->index(['company_id', 'asset_name']);
            $table->index('serial_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
        Schema::dropIfExists('asset_locations');
        Schema::dropIfExists('asset_categories');
    }
};
