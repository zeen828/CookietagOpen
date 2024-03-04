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
        // * CDR(現階段漲幅)>40%
        // CDR 现阶段涨幅(%)=( 当前价格−开盘价格 / 开盘价格 )×100
        // 1. DH(24小時最大值)/ DL(24小時最小值)>50%
        //     YH(一年內最大值)/ CN(現階段數值)> 90%
        // 2. 做空金額順序0.5k-> 1k-> 2k (下幅20%結算)

        // *杜拜最佳賣出時間 700-730pm(-3hr) 1200-1230pm(x) 1045-1115am(-4hr) 0145-0215pm (-2hr)
        // ()為買進時間，抓一小時區間
        // https://api.binance.com/api/v3/ticker/24hr?symbol=BTCUSDT
        // https://api.binance.com/api/v3/klines?symbol=BTCUSDT&interval=3m&limit=4
        // 檢查table是否存在
        if(!Schema::hasTable('crypto_target'))
        {
            Schema::create('crypto_target', function (Blueprint $table) {
                $table->id();
                $table->string('crypto', 10)->comment('貨幣');
                $table->float('cdr', 3, 3)->default(0)->comment('現階段漲幅CDR');
                $table->float('day_high', 8, 8)->default(0)->comment('日最高');
                $table->float('day_low', 8, 8)->default(0)->comment('日最低');
                $table->float('day_r', 8, 8)->default(0)->comment('日率');
                $table->float('year_high', 8, 8)->default(0)->comment('年最高');
                $table->float('year_low', 8, 8)->default(0)->comment('年最低');
                $table->float('year_r', 8, 8)->default(0)->comment('年率');
                $table->boolean('status')->default(false)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
            });
            DB::statement("ALTER TABLE `crypto_target` comment '加密貨幣-目標'");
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
    }
};
