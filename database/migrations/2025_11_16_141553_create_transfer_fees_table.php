<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransferFeesTable extends Migration
{
    public function up()
    {
        Schema::create('transfer_fees', function (Blueprint $table) {
            $table->id();
            $table->enum('transfer_type', ['wallet', 'agent', 'bank']);
            $table->decimal('fixed_fee', 10, 2)->default(0);
            $table->decimal('percentage_fee', 5, 2)->default(0);
            $table->timestamps();
            
            $table->unique(['transfer_type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('transfer_fees');
    }
}