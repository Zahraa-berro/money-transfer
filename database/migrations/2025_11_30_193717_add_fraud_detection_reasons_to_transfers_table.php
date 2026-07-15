<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFraudDetectionReasonsToTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
  public function up()
{
    Schema::table('transfers', function (Blueprint $table) {
        $table->text('fraud_detection_reasons')->nullable();
    });
}

public function down()
{
    Schema::table('transfers', function (Blueprint $table) {
        $table->dropColumn('fraud_detection_reasons');
    });
}

}
