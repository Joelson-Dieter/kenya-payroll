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
        Schema::create('payroll_periods', function (Blueprint $table) {
            $table->id();

            /*
             * Payroll period identification
             */
            $table->string('name');
            $table->string('code')->unique();

            /*
             * Period dates
             */
            $table->date('start_date');
            $table->date('end_date');
            $table->date('pay_date')->nullable();

            /*
             * Payroll workflow
             *
             * open       = period is being prepared
             * processing = payroll calculations are underway
             * processed  = payroll calculations completed
             * approved   = payroll approved
             * paid       = payroll paid
             * closed     = period permanently locked
             */
            $table->enum('status', [
                'open',
                'processing',
                'processed',
                'approved',
                'paid',
                'closed',
            ])->default('open')->index();

            /*
             * Additional information
             */
            $table->text('notes')->nullable();

            /*
             * Audit timestamps
             */
            $table->timestamps();

            /*
             * Useful indexes for payroll period searches
             */
            $table->index(['start_date', 'end_date']);
            $table->index('pay_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_periods');
    }
};