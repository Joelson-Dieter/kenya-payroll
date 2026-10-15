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
        Schema::create('payslip_email_deliveries', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Delivery References
            |--------------------------------------------------------------------------
            */

            $table->foreignId('payslip_id')
                ->constrained('payslips')
                ->cascadeOnDelete();

            $table->foreignId('requested_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Batch and Recipient
            |--------------------------------------------------------------------------
            */

            $table->uuid('batch_id');

            // Snapshot the recipient to preserve the delivery audit trail.
            $table->string('recipient_email', 254);

            /*
            |--------------------------------------------------------------------------
            | Delivery Status
            |--------------------------------------------------------------------------
            |
            | queued   = waiting for a queue worker
            | sending  = currently being processed
            | sent     = mail transport accepted the message
            | failed   = delivery attempt failed
            | skipped  = delivery was intentionally skipped
            |
            */

            $table->string('status', 20)->default('queued');

            $table->unsignedSmallInteger('attempts')->default(0);

            /*
            |--------------------------------------------------------------------------
            | Delivery Timestamps
            |--------------------------------------------------------------------------
            */

            $table->timestamp('queued_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('failed_at')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Failure Information
            |--------------------------------------------------------------------------
            */

            $table->text('last_error')->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            // Prevent duplicate records for one payslip in the same batch.
            $table->unique(
                ['batch_id', 'payslip_id'],
                'payslip_email_batch_payslip_unique'
            );

            $table->index(
                ['status', 'queued_at'],
                'payslip_email_status_queued_index'
            );

            $table->index(
                ['payslip_id', 'status'],
                'payslip_email_payslip_status_index'
            );

            $table->index('batch_id', 'payslip_email_batch_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payslip_email_deliveries');
    }
};