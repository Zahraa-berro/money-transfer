<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransfersTable extends Migration
{
    public function up()
    {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();

            // relationships
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('beneficiary_id')->constrained('beneficiaries')->cascadeOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained('agents')->nullOnDelete();

            // core amounts
            $table->decimal('amount', 10, 2);
            $table->string('currency_from');
            $table->string('currency_to');

            // VERY PRECISE exchange rate
            $table->decimal('exchange_rate', 20, 10);

            // fees
            $table->decimal('fee', 10, 2);
            $table->decimal('total_amount', 10, 2);

            // payout + status
            $table->enum('payout_method', ['bank', 'cash', 'wallet', 'agent']);
            $table->enum('status', ['pending', 'completed', 'rejected']);
            $table->string('tracking_code')->unique();

            // timestamps
            $table->timestamp('initiated_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            // -------------------------------
            //  REVIEW / ADMIN FIELDS
            // -------------------------------
            $table->foreignId('reviewed_by_admin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('admin_notes')->nullable();

            // -------------------------------
            //  FRAUD FIELDS
            // -------------------------------
            $table->boolean('requires_review')->default(false);
            $table->boolean('flagged_as_fraud')->default(false);

            $table->string('fraud_reason')->nullable();
            $table->timestamp('fraud_detected_at')->nullable();
            $table->string('transaction_hash')->nullable();

            // indexes
            $table->unique('transaction_hash');
            $table->index('flagged_as_fraud');
            $table->index('requires_review');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transfers');
    }
}
