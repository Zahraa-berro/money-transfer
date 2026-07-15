<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFraudFieldsToTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('transfers', function (Blueprint $table) {
            $table->boolean('flagged_as_fraud')->default(false);
            $table->string('fraud_reason')->nullable();
            $table->timestamp('fraud_detected_at')->nullable();
            $table->string('transaction_hash')->nullable();
            $table->boolean('requires_review')->default(false);
            
            $table->unique('transaction_hash');
            $table->index('flagged_as_fraud');
            $table->index('requires_review');
        });
    }

    public function down()
    {
        Schema::table('transfers', function (Blueprint $table) {
            $table->dropColumn([
                'flagged_as_fraud',
                'fraud_reason',
                'fraud_detected_at',
                'transaction_hash',
                'requires_review'
            ]);
        });
    }
}