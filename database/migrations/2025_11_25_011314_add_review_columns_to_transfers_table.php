<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReviewColumnsToTransfersTable extends Migration
{

    public function up()
    {
        Schema::table('transfers', function (Blueprint $table) {
            // Add only NEW columns - no column modifications
            if (!Schema::hasColumn('transfers', 'reviewed_by_admin_id')) {
                $table->foreignId('reviewed_by_admin_id')->nullable()->constrained('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('transfers', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable();
            }
            if (!Schema::hasColumn('transfers', 'admin_notes')) {
                $table->text('admin_notes')->nullable();
            }
            if (!Schema::hasColumn('transfers', 'requires_review')) {
                $table->boolean('requires_review')->default(false);
            }
            if (!Schema::hasColumn('transfers', 'flagged_as_fraud')) {
                $table->boolean('flagged_as_fraud')->default(false);
            }
        });
    }

    public function down()
    {
        Schema::table('transfers', function (Blueprint $table) {
            $table->dropForeign(['reviewed_by_admin_id']);
            $table->dropColumn([
                'reviewed_by_admin_id',
                'reviewed_at', 
                'admin_notes',
                'requires_review',
                'flagged_as_fraud'
            ]);
        });
    }
}