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
        // 檢查table是否存在
        if(!Schema::hasTable('crypto_supervision_one'))
        {
            Schema::create('crypto_supervision_one', function (Blueprint $table) {
                $table->id();
                $table->string('symbol', 20)->comment('交易對(貨幣代號)');
                $table->enum('side', ['PAUSE', 'ALL', 'BUY', 'SELL'])->default('PAUSE')->comment('做單方向(PAUSE:暫停,ALL:多空,BUY:做多,SELL:做空');
                $table->smallInteger('undulation')->default(20)->comment('通知波動0~9999');
                $table->tinyInteger('k_refer')->default(10)->comment('K棒參考數0~127');
                $table->tinyInteger('k_target')->default(3)->comment('K棒目標0~127');
                $table->boolean('status')->default(false)->comment('狀態');
                $table->timestamps();
                // 索引
                $table->index(['status'], 'cron_index');
            });
            DB::statement("ALTER TABLE `crypto_supervision_one` comment '加密貨幣-插針監控'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 檢查table是否存在
        if(Schema::hasTable('crypto_supervision_one'))
        {
            Schema::dropIfExists('crypto_supervision_one');
        }
    }
};
