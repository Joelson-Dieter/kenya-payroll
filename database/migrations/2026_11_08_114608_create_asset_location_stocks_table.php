<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_location_stocks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('asset_id')
                ->constrained('assets')
                ->restrictOnDelete();

            $table->foreignId('asset_location_id')
                ->constrained('asset_locations')
                ->restrictOnDelete();

            $table->unsignedInteger('quantity')->default(0);

            $table->timestamps();

            $table->unique(
                ['asset_id', 'asset_location_id'],
                'asset_location_stocks_asset_location_unique'
            );

            $table->index(
                ['company_id', 'asset_location_id'],
                'asset_location_stocks_company_location_index'
            );
        });

        // Initialize location balances for existing assets.
        // The existing asset location is treated as the starting location.
        DB::table('assets')
            ->whereNull('deleted_at')
            ->whereNotNull('asset_location_id')
            ->whereRaw('total_quantity > COALESCE(disposed_quantity, 0)')
            ->orderBy('id')
            ->chunkById(500, function ($assets) {
                $now = now();

                $stocks = [];

                foreach ($assets as $asset) {
                    $quantity = max(
                        0,
                        (int) $asset->total_quantity -
                        (int) ($asset->disposed_quantity ?? 0)
                    );

                    if ($quantity < 1) {
                        continue;
                    }

                    $stocks[] = [
                        'company_id' => $asset->company_id,
                        'asset_id' => $asset->id,
                        'asset_location_id' => $asset->asset_location_id,
                        'quantity' => $quantity,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if (!empty($stocks)) {
                    DB::table('asset_location_stocks')->insert($stocks);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_location_stocks');
    }
};
