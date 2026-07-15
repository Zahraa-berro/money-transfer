<?php
// database/migrations/xxxxxx_add_fraud_detection_fields_to_users_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFraudDetectionFieldsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('failed_login_attempts')->default(0);
            $table->boolean('account_locked')->default(false);
            $table->timestamp('account_locked_until')->nullable();
            $table->timestamp('last_failed_login_attempt')->nullable();
            $table->integer('lock_offense_count')->default(0);
            $table->timestamp('last_lock_date')->nullable();
            $table->boolean('requires_admin_unlock')->default(false);
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'failed_login_attempts',
                'account_locked', 
                'account_locked_until',
                'last_failed_login_attempt',
                'lock_offense_count',
                'last_lock_date',
                'requires_admin_unlock'
            ]);
        });
    }
}