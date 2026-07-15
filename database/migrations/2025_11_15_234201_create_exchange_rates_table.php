<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExchangeRatesTable extends Migration
{
    public function up()
    {
        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->string('from_currency', 3); // USD, EUR, etc.
            $table->string('to_currency', 3);   // LBP, EUR, etc.
            $table->decimal('rate', 15, 6);     // Exchange rate
            $table->timestamps();
            
            // Unique constraint to prevent duplicate currency pairs
            $table->unique(['from_currency', 'to_currency']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('exchange_rates');
    }
}