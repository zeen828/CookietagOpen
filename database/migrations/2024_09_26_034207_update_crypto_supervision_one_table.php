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
                $table->integer('value')->default(10)->comment('目標價錢')->after('side');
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
                $table->dropColumn('value');
            });
        }
    }
};
