<?php

namespace App\Libraries\Binance;

use App\Libraries\Binance\BinanceFApi;
// Model
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// 時間
use Carbon\Carbon;

class JustinUSDTStrategy extends BinanceFApi
{
    public function __construct()
    {
        parent::__construct();
    }

    // 查詢 策略 任務
    public function QueryStrategyTasks()
    {
        $now = Carbon::now()->tz('Asia/Taipei');
        $time = $now->format('H:i:s');

        $tasks = CryptoTarget::where('start_time', '<=', $time)->where('end_time', '>', $time)->where('status' , '=', true)->get();

        return $tasks;
    }

    // 取得 U本位 策略 資料
    public function GetUsdtStrategyDatas()
    {
        // $this->
        
    }

    // 策略二
    public function TwoStrategy()
    {
        
    }

    // 購買合約
    public function USDT()
    {
        
    }

    // 買合約
    public function buy()
    {
        $order_data = $this->tidyMarketOrderApiData();// 市價整理
        // $order_data = $this->tidyLimitOrderApiData();// 現價整理
        // $Target->order_data = $order_data;
        // $order_res = $this->sendUsdtOrder();// 合約訂單
        $order_res = [
            'symbol' => 'TRBUSDT',
            'orderId' => '20792535398',
            'status' => 'NEW',
        ];
        // $Target->order_response = $order_res;
        // $Target->save();
        if ( isset($order_res['orderId']) && !empty($order_res['orderId']) ) {
        //     $Target->order_id = $order_res['orderId'];
        //     $Target->order_status = $order_res['status'];
        //     $Target->contract = true;
        //     // $usdtOrder = $this->queryUsdtOrder('TRBUSDT', '20792535398');
            $usdtOrder = $this->queryUsdtOrder($order_res['symbol'], $order_res['orderId']);
            print_r($usdtOrder);

        //     // $this->setSymbol($usdtOrder['symbol'])->setSide($usdtOrder['side']);
        //     // $this->setPrice($usdtOrder['avgPrice'])->setQuantity($usdtOrder['executedQty']);
            $t = $this->tidStopProfitData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);
            print_r($t);

            $profit_data = $this->tidyProfitMarketOrderApiData();
            print_r($profit_data);
        //     $Target->profit_data = $profit_data;
        //     $profit_res = $this->sendUsdtProfit();// 止盈合約訂單
        //     $Target->profit_response = $profit_res;
        //     if ( isset($profit_res['orderId']) && !empty($profit_res['orderId']) ) {
        //         $Target->profit_id = $profit_res['orderId'];
        //         $Target->profit_status = $profit_res['status'];
        //     }

            $stop_data = $this->tidyStorMarketOrderApiData();
            print_r($stop_data);
        //     $Target->stop_data = $stop_data;
        //     $stop_res = $this->sendUsdtStop();// 止損合約訂單
        //     $Target->stop_response = $stop_res;
        //     if ( isset($stop_res['orderId']) && !empty($stop_res['orderId']) ) {
        //         $Target->stop_id = $stop_res['orderId'];
        //         $Target->stop_status = $stop_res['status'];
        //     }
        }
        // $Target->save();
    }
}
