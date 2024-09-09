<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if(Schema::hasTable('crypto_supervision_one'))
        {
            Schema::table('crypto_supervision_one', function (Blueprint $table) {
                // 增加欄位
                $table->smallInteger('stop')->default(70)->comment('止損比0~100')->after('side');
                $table->smallInteger('profit')->default(200)->comment('止盈比0~9999')->after('side');
            });
        }

        if(Schema::hasTable('crypto_supervision_target_one_log'))
        {
            Schema::table('crypto_supervision_target_one_log', function (Blueprint $table) {
                // 增加欄位
                $table->smallInteger('stop')->default(70)->comment('止損比0~100')->after('price');
                $table->smallInteger('profit')->default(200)->comment('止盈比0~9999')->after('price');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasTable('crypto_supervision_one'))
        {
            Schema::table('crypto_supervision_one', function (Blueprint $table) {
                // 移除欄位
                $table->dropColumn('profit');
                $table->dropColumn('stop');
            });
        }

        if(Schema::hasTable('crypto_supervision_target_one_log'))
        {
            Schema::table('crypto_supervision_target_one_log', function (Blueprint $table) {
                // 移除欄位
                $table->dropColumn('profit');
                $table->dropColumn('stop');
            });
        }
    }
};
