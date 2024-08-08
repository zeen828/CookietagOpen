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
                $table->string('symbol', 20)->comment('交易對');
                $table->enum('goal', ['POINT', 'SCALE'])->default('SCALE')->comment('通知目標數值(POINT:點數,SCALE:比例');
                $table->float('point')->default(0)->comment('通知條件-點數');
                $table->tinyInteger('scale')->default(3)->comment('通知條件-比例(0~9999)');
                $table->enum('k_refer', ['1m', '5m', '30m', '1h', '1d'])->default('1m')->comment('參考資料K選項(1m:一分鐘K,5m:五分鐘K,30m:三十分鐘K,1h:一小時K,1d:一日K');
                $table->tinyInteger('k_target')->default(5)->comment('K棒目標K棒數0~127');
                $table->enum('side', ['PAUSE', 'ALL', 'BUY', 'SELL'])->default('PAUSE')->comment('做單方向(PAUSE:暫停,ALL:多空,BUY:做多,SELL:做空');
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
