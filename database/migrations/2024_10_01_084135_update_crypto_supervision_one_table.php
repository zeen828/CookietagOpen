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
                $table->tinyInteger('scale_sell')->default(30)->comment('Sell通知條件-比例(0~9999)')->after('scale');
                $table->tinyInteger('scale_buy')->default(30)->comment('Buy通知條件-比例(0~9999)')->after('scale');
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
                $table->dropColumn('scale_buy');
                $table->dropColumn('scale_sell');
            });
        }
    }
};
