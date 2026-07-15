<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRiskScoreToTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
{
    Schema::table('transfers', function (Blueprint $table) {
        $table->integer('risk_score')->default(0);
    });
}

public function down()
{
    Schema::table('transfers', function (Blueprint $table) {
        $table->dropColumn('risk_score');
    });
}

}
