<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSoftDeletesToExchangeRatesTable extends Migration
{
   public function up()
{
    Schema::table('exchange_rates', function (Blueprint $table) {
        $table->softDeletes();
    });
}

public function down()
{
    Schema::table('exchange_rates', function (Blueprint $table) {
        $table->dropSoftDeletes();
    });
}
}