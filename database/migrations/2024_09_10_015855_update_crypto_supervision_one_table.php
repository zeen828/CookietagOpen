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
                $table->boolean('trend')->default(true)->comment('開單趨勢(true:順勢,false:逆勢)')->after('symbol');
            });
        }

        if(Schema::hasTable('crypto_supervision_target_one_log'))
        {
            Schema::table('crypto_supervision_target_one_log', function (Blueprint $table) {
                // 增加欄位
                $table->boolean('trend')->default(true)->comment('開單趨勢(true:順勢,false:逆勢)')->after('symbol');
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
                $table->dropColumn('trend');
            });
        }

        if(Schema::hasTable('crypto_supervision_target_one_log'))
        {
            Schema::table('crypto_supervision_target_one_log', function (Blueprint $table) {
                // 移除欄位
                $table->dropColumn('trend');
            });
        }
    }
};
