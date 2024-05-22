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
        // https://api.binance.com/api/v3/ticker/24hr?symbol=BTCUSDT
        // https://api.binance.com/api/v3/klines?symbol=BTCUSDT&interval=3m&limit=4

        // * CDR(現階段漲幅)>40%
        // CDR 现阶段涨幅(%)=( 当前价格−开盘价格 / 开盘价格 )×100
        // 1. DH(24小時最大值)/ DL(24小時最小值)>50%
        //     YH(一年內最大值)/ CN(現階段數值)> 90%
        // 2. 做空金額順序0.5k-> 1k-> 2k (下幅20%結算)

        // *杜拜最佳賣出時間 700-730pm(-3hr) 1200-1230pm(x) 1045-1115am(-4hr) 0145-0215pm (-2hr)
        // ()為買進時間，抓一小時區間

        // 杜拜 7:00 PM -> 台灣 11:00 PM -> UTC+0 3:00 PM
        // 杜拜 7:30 PM -> 台灣 11:30 PM -> UTC+0 3:30 PM
        // 杜拜 12:00 PM -> 台灣 4:00 PM -> UTC+0 8:00 AM
        // 杜拜 12:30 PM -> 台灣 4:30 PM -> UTC+0 8:30 AM
        // 杜拜 10:45 AM -> 台灣 2:45 PM -> UTC+0 6:45 AM
        // 杜拜 11:15 AM -> 台灣 3:15 PM -> UTC+0 7:15 AM
        // 杜拜 1:45 PM -> 台灣 5:45 PM -> UTC+0 9:45 AM
        // 杜拜 2:15 PM -> 台灣 6:15 PM -> UTC+0 10:15 AM

        // 檢查table是否存在
        if(!Schema::hasTable('crypto_target'))
        {
            Schema::create('crypto_target', function (Blueprint $table) {
                $table->id();
                $table->string('title', 255)->comment('標題');
                // $table->string('crypto', 20)->comment('交易對(貨幣代號)');
                $table->enum('side', ['BUY', 'SELL'])->default('SELL')->comment('做單方向(BUY:做多,SELL:做空');
                $table->enum('margintype', ['ISOLATED', 'CROSSED'])->default('ISOLATED')->comment('保證金模式(ISOLATED:逐倉,CROSSED:全倉');
                $table->tinyInteger('leverage')->default(10)->comment('槓桿0~127');
                $table->integer('value')->default(10)->comment('目標價錢');
                $table->integer('value_min')->default(10)->comment('最小目標價錢');
                $table->integer('value_max')->default(30)->comment('最大目標價錢');
                // 策略壓縮
                $table->json('strategy')->nullable()->comment('策略JSON');
                // 條件一：CDR(現階段漲幅)>40%
                $table->smallInteger('one')->default(40)->comment('條件一');
                // 條件二：DH(24小時最大值)/ DL(24小時最小值)>50%
                $table->smallInteger('two')->default(50)->comment('條件二');
                // 條件三：YH(一年內最大值)/ CN(現階段數值)> 90%
                $table->smallInteger('three')->default(90)->comment('條件三');
                // 條件四：交易量大漲30%
                $table->smallInteger('four')->default(30)->comment('條件四');
                $table->smallInteger('profit')->default(200)->comment('止盈比0~9999');
                $table->smallInteger('stop')->default(70)->comment('止損比0~100');
                $table->time('target_start_time')->nullable()->comment('目標開始時間');
                $table->time('target_end_time')->nullable()->comment('目標結束時間');
                $table->integer('minutes_before')->default(0)->comment('提前執行分鐘');
                $table->time('start_time')->nullable()->comment('開始時間');
                $table->time('end_time')->nullable()->comment('結束時間');
                $table->boolean('status')->default(false)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['start_time', 'end_time', 'status', 'deleted_at'], 'cron_index');
            });
            DB::statement("ALTER TABLE `crypto_target` comment '加密貨幣-排程運作目標設定'");
        }

        if(!Schema::hasTable('crypto_target_log'))
        {
            Schema::create('crypto_target_log', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('target_id')->comment('目標ID');
                $table->string('crypto', 20)->comment('交易對(貨幣代號)');
                $table->enum('side', ['PAUSE', 'BUY', 'SELL'])->default('PAUSE')->comment('做單方向(PAUSE:暫停,BUY:做多,SELL:做空');
                $table->tinyInteger('way')->default(1)->comment('方式(1:策略一,2:策略二,3:策略一補倉,4:策略二補倉)');
                $table->tinyInteger('round')->default(1)->comment('回合');
                $table->tinyInteger('leverage')->default(10)->comment('槓桿0~127');
                $table->integer('value')->default(10)->comment('目標價錢');
                $table->integer('quantity')->default(0)->comment('購買數量');
                $table->float('cdr')->default(0)->comment('現階段漲幅CDR');
                $table->float('price')->default(0)->comment('當下價錢');
                $table->float('day_high')->default(0)->comment('日最高');
                $table->float('day_low')->default(0)->comment('日最低');
                $table->float('year_high')->default(0)->comment('年最高');
                $table->float('year_low')->default(0)->comment('年最低');
                $table->float('one_val')->default(0)->comment('條件一運算');
                $table->boolean('one_term')->default(false)->comment('條件一');
                $table->float('two_val')->default(0)->comment('條件二運算');
                $table->boolean('two_term')->default(false)->comment('條件二');
                $table->float('three_val')->default(0)->comment('條件三運算');
                $table->boolean('three_term')->default(false)->comment('條件三');
                $table->float('four_val')->default(0)->comment('條件四運算');
                $table->boolean('four_term')->default(false)->comment('條件四');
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
                $table->index(['way', 'one_term', 'two_term', 'three_term', 'four_term', 'contract'], 'query_index');// 取任務
                // 後台
                $table->index(['way', 'round', 'contract', 'order_status', 'profit_status', 'stop_status', 'created_at'], 'chart_index');// 圖表用
                $table->index(['crypto', 'way', 'contract', 'profit_status', 'stop_status'], 'admin_query_index');
                // 策略二
                $table->index(['crypto', 'way', 'contract'], 'last_index');// 查詢交易對的最後一筆成立訂單
                $table->index(['crypto', 'way', 'contract', 'order_status', 'profit_status', 'stop_status'], 'no_repeating_index');// 確認交易對:未持單
                $table->index(['side', 'way', 'contract', 'profit_status'], 'side_count_index');// 判斷多空各三單上限
                $table->index(['crypto', 'way', 'contract', 'order_status'], 'no_order_index');// 確認交易對:未持單
                // 更新任務
                $table->index(['contract', 'order_status', 'profit_status', 'stop_status'], 'update_status_index');// 開立合約訂單記錄NEW需要更新
                // 補止盈止損單
                $table->index(['contract', 'order_id', 'profit_id', 'stop_id'], 'update_profit_stop_index');// 查無止盈止損ID,補止盈止損
            });
            DB::statement("ALTER TABLE `crypto_target_log` comment '加密貨幣-排程紀錄'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 檢查table是否存在
        if(Schema::hasTable('crypto_target'))
        {
            Schema::dropIfExists('crypto_target');
        }

        // 檢查table是否存在
        if(Schema::hasTable('crypto_target_log'))
        {
            Schema::dropIfExists('crypto_target_log');
        }
    }
};
