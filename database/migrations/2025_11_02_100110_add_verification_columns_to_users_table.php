<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('validation_token')->nullable()->after('password');
            $table->dateTime('validation_token_expiry_date')->nullable()->after('validation_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['validation_token', 'validation_token_expiry_date']);
        });
    }
};
