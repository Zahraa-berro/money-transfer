<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150)->unique();
            $table->string('password', 255)->nullable();
            $table->enum('role', ['user', 'agent', 'admin'])->default('user');
            $table->string('country', 50);
            $table->string('phone', 30);

            // Add nullable currency here
$table->string('currency', 10)->default('USD');

            $table->string('stripe_account_id', 100)->nullable();
            $table->decimal('wallet_balance', 10, 2)->default(0.00);
            $table->boolean('verified')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
}
