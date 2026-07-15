<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFraudDetectionColumnsToTransfersTable extends Migration
{
    public function up()
    {
        Schema::table('transfers', function (Blueprint $table) {
            // Add fraud detection columns
            if (!Schema::hasColumn('transfers', 'risk_score')) {
                $table->decimal('risk_score', 5, 2)->default(0)->after('status');
            }
            
            if (!Schema::hasColumn('transfers', 'fraud_detection_reasons')) {
                $table->json('fraud_detection_reasons')->nullable()->after('risk_score');
            }
            
            if (!Schema::hasColumn('transfers', 'requires_review')) {
                $table->boolean('requires_review')->default(false)->after('fraud_detection_reasons');
            }
            
            if (!Schema::hasColumn('transfers', 'flagged_as_fraud')) {
                $table->boolean('flagged_as_fraud')->default(false)->after('requires_review');
            }
            
            if (!Schema::hasColumn('transfers', 'reviewed_by_admin_id')) {
                $table->foreignId('reviewed_by_admin_id')->nullable()->constrained('users')->after('flagged_as_fraud');
            }
            
            if (!Schema::hasColumn('transfers', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by_admin_id');
            }
            
            if (!Schema::hasColumn('transfers', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('reviewed_at');
            }
            
            if (!Schema::hasColumn('transfers', 'transaction_hash')) {
                $table->string('transaction_hash')->unique()->nullable()->after('id');
            }
        });
    }

    public function down()
    {
        Schema::table('transfers', function (Blueprint $table) {
            $table->dropColumn([
                'risk_score',
                'fraud_detection_reasons',
                'requires_review',
                'flagged_as_fraud',
                'reviewed_by_admin_id',
                'reviewed_at',
                'admin_notes',
                'transaction_hash'
            ]);
        });
    }
}