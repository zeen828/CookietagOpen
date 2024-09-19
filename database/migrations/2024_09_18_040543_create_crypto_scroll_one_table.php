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
        if(!Schema::hasTable('crypto_scroll_target_one'))
        {
            Schema::create('crypto_scroll_target_one', function (Blueprint $table) {
                $table->id();
                $table->string('symbol', 20)->comment('交易對');
                $table->tinyInteger('scroll')->default(1)->comment('滾倉次數');
                $table->tinyInteger('round')->default(0)->comment('開倉回合');
                $table->enum('side', ['PAUSE', 'BUY', 'SELL'])->default('PAUSE')->comment('做單方向(PAUSE:暫停,BUY:做多,SELL:做空');
                $table->string('price_start', 30)->default(0)->comment('開始價錢');
                $table->string('price_end', 30)->default(0)->comment('結束價錢');
                $table->string('price_revise', 30)->default(0)->comment('修正價錢');
                $table->enum('margintype', ['ISOLATED', 'CROSSED'])->default('ISOLATED')->comment('保證金模式(ISOLATED:逐倉,CROSSED:全倉');
                $table->tinyInteger('leverage')->default(10)->comment('槓桿0~127');
                $table->tinyInteger('leverage_scroll')->default(1)->comment('滾倉衰退槓桿');
                $table->integer('value')->default(10)->comment('開倉成本');
                $table->smallInteger('profit')->default(15)->comment('止盈比0~9999');
                $table->smallInteger('stop')->default(25)->comment('止損比0~100');
                $table->json('strategy')->nullable()->comment('策略JSON');
                $table->boolean('status')->default(false)->comment('狀態');
                $table->timestamps();
                // 索引
                $table->index(['symbol', 'scroll', 'round', 'status'], 'cron_index');
            });
            DB::statement("ALTER TABLE `crypto_scroll_target_one` comment '加密貨幣-滾倉任務'");
        }

        if(!Schema::hasTable('crypto_scroll_one_log'))
        {
            Schema::create('crypto_scroll_one_log', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('target_id')->comment('目標ID');
                $table->string('symbol', 20)->comment('交易對(貨幣代號)');
                $table->enum('side', ['PAUSE', 'BUY', 'SELL'])->default('PAUSE')->comment('做單方向(PAUSE:暫停,BUY:做多,SELL:做空');
                $table->tinyInteger('scroll')->default(1)->comment('目標開倉數');
                $table->tinyInteger('round')->default(1)->comment('開倉回合');
                $table->enum('margintype', ['ISOLATED', 'CROSSED'])->default('ISOLATED')->comment('保證金模式(ISOLATED:逐倉,CROSSED:全倉');
                $table->tinyInteger('leverage')->default(10)->comment('槓桿0~127');
                $table->integer('value')->default(10)->comment('開倉成本');
                $table->integer('quantity')->default(0)->comment('購買數量');
                $table->string('price', 30)->default(0)->comment('當下價錢');
                $table->smallInteger('profit')->default(15)->comment('止盈比0~9999');
                $table->smallInteger('stop')->default(25)->comment('止損比0~100');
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
                $table->text('settlement')->nullable()->comment('結算');
                $table->json('remark')->nullable()->comment('備註JSON');
                $table->timestamps();
                // 索引
                // 後台
                $table->index(['round', 'contract', 'order_status', 'profit_status', 'stop_status', 'created_at'], 'chart_index');// 圖表用
                $table->index(['symbol', 'contract', 'order_status', 'profit_status', 'stop_status'], 'order_index');// 確認交易對:未持單
                // 更新任務
                $table->index(['contract', 'order_status', 'profit_status', 'stop_status'], 'update_status_index');// 開立合約訂單記錄NEW需要更新
                // 補止盈止損單
                $table->index(['contract', 'order_id', 'profit_id', 'stop_id'], 'update_profit_stop_index');// 查無止盈止損ID,補止盈止損
            });
            DB::statement("ALTER TABLE `crypto_scroll_one_log` comment '加密貨幣-滾倉紀錄'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 檢查table是否存在
        if(Schema::hasTable('crypto_scroll_target_one'))
        {
            Schema::dropIfExists('crypto_scroll_target_one');
        }

        // 檢查table是否存在
        if(Schema::hasTable('crypto_scroll_one_log'))
        {
            Schema::dropIfExists('crypto_scroll_one_log');
        }
    }
};
