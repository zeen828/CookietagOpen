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
        if(!Schema::hasTable('crypto_target_two'))
        {
            Schema::create('crypto_target_two', function (Blueprint $table) {
                $table->id();
                $table->string('title', 255)->comment('標題');
                $table->string('symbol', 20)->comment('交易對(貨幣代號)');
                $table->enum('margintype', ['ISOLATED', 'CROSSED'])->default('ISOLATED')->comment('保證金模式(ISOLATED:逐倉,CROSSED:全倉');
                $table->tinyInteger('leverage')->default(10)->comment('槓桿0~127');
                $table->integer('value_min')->default(10)->comment('最小目標價錢');
                $table->integer('value')->default(10)->comment('目標價錢');
                $table->integer('value_max')->default(30)->comment('最大目標價錢');
                $table->json('strategy')->nullable()->comment('策略JSON');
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
            DB::statement("ALTER TABLE `crypto_target_two` comment '加密貨幣-排程運作目標設定'");
        }

        if(!Schema::hasTable('crypto_target_two_log'))
        {
            Schema::create('crypto_target_two_log', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('target_id')->comment('目標ID');
                $table->string('symbol', 20)->comment('交易對(貨幣代號)');
                $table->enum('side', ['PAUSE', 'BUY', 'SELL'])->default('PAUSE')->comment('做單方向(PAUSE:暫停,BUY:做多,SELL:做空');
                $table->tinyInteger('way')->default(1)->comment('方式(1:策略一,2:策略二,11:策略一補倉,12:策略二補倉)');
                $table->tinyInteger('round')->default(1)->comment('回合');
                $table->tinyInteger('leverage')->default(10)->comment('槓桿0~127');
                $table->integer('value')->default(10)->comment('目標價錢');
                $table->integer('quantity')->default(0)->comment('購買數量');
                $table->float('cdr')->default(0)->comment('現階段漲幅CDR');
                // $table->float('price')->default(0)->comment('當下價錢');
                $table->string('price', 30)->default(0)->comment('當下價錢');
                $table->float('day_high')->default(0)->comment('日最高');
                $table->float('day_low')->default(0)->comment('日最低');
                $table->string('profit', 30)->default(0)->comment('結算利潤');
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
            DB::statement("ALTER TABLE `crypto_target_two_log` comment '加密貨幣-排程紀錄'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 檢查table是否存在
        if(Schema::hasTable('crypto_target_two'))
        {
            Schema::dropIfExists('crypto_target_two');
        }

        // 檢查table是否存在
        if(Schema::hasTable('crypto_target_two_log'))
        {
            Schema::dropIfExists('crypto_target_two_log');
        }
    }
};
