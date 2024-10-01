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
                $table->tinyInteger('scale')->default(30)->comment('通知條件-比例(0~9999)');
                $table->enum('k_refer', ['1m', '5m', '30m', '1h', '1d'])->default('1m')->comment('參考資料K選項(1m:一分鐘K,5m:五分鐘K,30m:三十分鐘K,1h:一小時K,1d:一日K');
                $table->tinyInteger('k_target')->default(5)->comment('K棒目標K棒數0~127');
                $table->enum('side', ['PAUSE', 'ALL', 'BUY', 'SELL'])->default('PAUSE')->comment('做單方向(PAUSE:暫停,ALL:多空,BUY:做多,SELL:做空');
                $table->json('strategy')->nullable()->comment('策略JSON');
                $table->boolean('status')->default(false)->comment('狀態');
                $table->timestamps();
                // 索引
                $table->index(['status'], 'cron_index');
            });
            DB::statement("ALTER TABLE `crypto_supervision_one` comment '加密貨幣-插針監控'");
        }

        if(!Schema::hasTable('crypto_supervision_target_one_log'))
        {
            Schema::create('crypto_supervision_target_one_log', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('target_id')->comment('目標ID');
                $table->string('symbol', 20)->comment('交易對(貨幣代號)');
                $table->enum('side', ['PAUSE', 'BUY', 'SELL'])->default('PAUSE')->comment('做單方向(PAUSE:暫停,BUY:做多,SELL:做空');
                $table->tinyInteger('way')->default(1)->comment('方式(1:策略一,2:策略二,11:策略一補倉,12:策略二補倉)');
                $table->tinyInteger('round')->default(1)->comment('回合');
                $table->tinyInteger('leverage')->default(10)->comment('槓桿0~127');
                $table->integer('value')->default(10)->comment('目標價錢');
                $table->integer('quantity')->default(0)->comment('購買數量');
                $table->string('price', 30)->default(0)->comment('當下價錢');
                $table->boolean('contract')->default(false)->comment('購買合約');
                $table->text('order_data')->nullable()->comment('Order資料');
                $table->text('order_response')->nullable()->comment('Order回應');
                $table->string('order_id', 20)->nullable()->comment('Order ID');
                $table->enum('order_status', ['READY', 'NEW', 'PARTIALLY_FILLED', 'FILLED', 'CANCELED', 'REJECTED', 'EXPIRED', 'EXPIRED_IN_MATCH', 'OVER'])->default('READY')->comment('Order狀態(READY:準備,OVER:結束,其他的參考幣安訂單狀態)');
                $table->text('profit_data')->nullable()->comment('Profit資料');
                $table->text('profit_response')->nullable()->comment('Profit回應');
                $table->string('profit_id', 20)->nullable()->comment('Profit Order ID');
                $table->enum('profit_status', ['READY', 'NEW', 'PARTIALLY_FILLED', 'FILLED', 'CANCELED', 'REJECTED', 'EXPIRED', 'EXPIRED_IN_MATCH', 'OVER'])->default('READY')->comment('Profit Order狀態(READY:準備,OVER:結束,其他的參考幣安訂單狀態)');
                $table->text('stop_data')->nullable()->comment('Stop資料');
                $table->text('stop_response')->nullable()->comment('Stop回應');
                $table->string('stop_id', 20)->nullable()->comment('Stop Order ID');
                $table->enum('stop_status', ['READY', 'NEW', 'PARTIALLY_FILLED', 'FILLED', 'CANCELED', 'REJECTED', 'EXPIRED', 'EXPIRED_IN_MATCH', 'OVER'])->default('READY')->comment('Stop Order狀態(READY:準備,OVER:結束,其他的參考幣安訂單狀態)');
                $table->json('remark')->nullable()->comment('備註JSON');
                $table->timestamps();
                // 索引
                // 後台
                $table->index(['way', 'round', 'contract', 'order_status', 'profit_status', 'stop_status', 'created_at'], 'chart_index');// 圖表用
                $table->index(['symbol', 'way', 'contract', 'profit_status', 'stop_status'], 'admin_query_index');
                // 策略二
                $table->index(['symbol', 'way', 'contract'], 'last_index');// 查詢交易對的最後一筆成立訂單
                $table->index(['symbol', 'way', 'contract', 'order_status', 'profit_status', 'stop_status'], 'no_repeating_index');// 確認交易對:未持單
                $table->index(['side', 'way', 'contract', 'profit_status'], 'side_count_index');// 判斷多空各三單上限
                $table->index(['symbol', 'way', 'contract', 'order_status'], 'no_order_index');// 確認交易對:未持單
                // 更新任務
                $table->index(['contract', 'order_status', 'profit_status', 'stop_status'], 'update_status_index');// 開立合約訂單記錄NEW需要更新
                // 補止盈止損單
                $table->index(['contract', 'order_id', 'profit_id', 'stop_id'], 'update_profit_stop_index');// 查無止盈止損ID,補止盈止損
            });
            DB::statement("ALTER TABLE `crypto_supervision_target_one_log` comment '加密貨幣-排程紀錄'");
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

        // 檢查table是否存在
        if(Schema::hasTable('crypto_supervision_target_one_log'))
        {
            Schema::dropIfExists('crypto_supervision_target_one_log');
        }
    }
};
