<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('module')->nullable();
            $table->string('action')->nullable();

            $table->text('description')->nullable();

            $table->boolean('is_system')->default(true);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['module']);
            $table->index(['action']);
            $table->index(['is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};