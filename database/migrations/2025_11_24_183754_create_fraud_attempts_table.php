<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFraudAttemptsTable extends Migration
{
    public function up()
    {
        Schema::create('fraud_attempts', function (Blueprint $table) {

            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');

            // Limit lengths so MySQL can index them (very important)
            $table->string('attempt_type', 50);
            $table->text('details')->nullable();
            $table->string('ip_address', 45)->nullable();      // IPv4 + IPv6 safe
            $table->string('user_agent', 191)->nullable();     // long user agents can break indexes

            $table->boolean('blocked')->default(false);
            $table->timestamp('resolved_at')->nullable();

            $table->timestamps();

            // Indexes (now safe)
            $table->index(['user_id', 'attempt_type', 'created_at']);
            $table->index(['ip_address', 'attempt_type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('fraud_attempts');
    }
}
