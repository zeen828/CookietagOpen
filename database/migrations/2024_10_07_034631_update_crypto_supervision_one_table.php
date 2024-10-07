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
                $table->tinyInteger('leverage')->default(5)->comment('槓桿0~127')->after('side');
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
                $table->dropColumn('leverage');
            });
        }
    }
};
