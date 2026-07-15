<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProfileFieldsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // 🟢 Optional personal fields
            if (!Schema::hasColumn('users', 'dob')) {
                $table->date('dob')->nullable()->after('country');
            }

            if (!Schema::hasColumn('users', 'gender')) {
                $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('dob');
            }

            // 🟢 Notification preferences
            if (!Schema::hasColumn('users', 'email_notifications')) {
                $table->boolean('email_notifications')->default(true)->after('verified');
            }

            if (!Schema::hasColumn('users', 'sms_notifications')) {
                $table->boolean('sms_notifications')->default(false)->after('email_notifications');
            }

            if (!Schema::hasColumn('users', 'app_notifications')) {
                $table->boolean('app_notifications')->default(true)->after('sms_notifications');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'dob',
                'gender',
                'email_notifications',
                'sms_notifications',
                'app_notifications',
            ]);
        });
    }
}
