<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// 時間
use Carbon\Carbon;
// 自訂幣安api
use App\Libraries\USDT\BinanceJustinRoute;
use App\Libraries\USDT\BinanceApiOrder;

class CryptoBinanceJustinRoute extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:justin-route
     *
     * @var string
     */
    protected $signature = 'crypto-binance:justin-route';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安：Justin策略';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info('[UTC:' . date('Y-m-d H:i:s') . ']' . $this->description . '：開始');

        $now = Carbon::now()->tz('Asia/Taipei');
        $time = $now->format('H:i:s');
        $this->info($now);
        $this->info($time);

        // 取得目標排程任務(原本是這指定貨幣，改api跑全部這邊就忽略貨幣只看時間段)
        $records = CryptoTarget::where('start_time', '<=', $time)->where('end_time', '>', $time)->where('status' , '=', true)->get();
        // print_r($records);
        if ($records->isNotEmpty()) {
            $this->info('[UTC:' . date('Y-m-d H:i:s') . ']TW:' . $time . '時間區是否有任務：有');
            // 老闆策略開始
            $justinRoute = new BinanceJustinRoute();
            $binance = new BinanceApiOrder();

            // 排程資料
            // foreach ($records as $key=>$target) {
            //     // print_r($target);
            //     $justinRoute->setTargetId($target->id);
            //     $justinRoute->setSymbol($target->crypto);
            //     $justinRoute->setQuantity($target->quantity);
            //     $day = $justinRoute->runDay();
            //     print_r($day);
            //     $year = $justinRoute->runYear();
            //     print_r($year);
            //     $justin = $justinRoute->runJustin();
            //     var_dump($justin);
            //     $justinRoute->routeJustin();
            //     var_dump($justinRoute);
            // }

            // 取得目標排程任務第一筆
            $cron_data = $records->first();
            // print_r($cron_data);
            $start_at = Carbon::parse($cron_data->start_time)->copy();
            $this->info('任務時間：開始：' . $start_at);
            $end_at = Carbon::parse($cron_data->end_time)->copy();
            $this->info('任務時間：開始：' . $end_at);

            // 幣安Api查詢U本位交易對
            // $this->info('[UTC:' . date('Y-m-d H:i:s') . ']開始抓幣安U本位交易對資料');
            // lib裡面取得幣安加密貨幣USDT交易對資訊
            $UsdtPairs = $justinRoute->getApiUsdtInfo();
            // print_r($UsdtPairs);
            // exit();
            if (count($UsdtPairs) >= 1) {
                foreach ($UsdtPairs as $key=>$UsdtPair) {
                    // print_r($UsdtPair);
                    $symbol = $UsdtPair['symbol'];

                    // 已有購買查詢
                    $logExecuted = CryptoTargetLog::where('crypto', '=', $symbol)->where('contract', '=', true)->whereBetween('created_at', [$start_at, $end_at])->exists();
                    // $logExecuted = CryptoTargetLog::where('crypto', '=', $symbol)->whereBetween('created_at', [$start_at, $end_at])->exists();
                    if ( $logExecuted ) {
                        $this->info('[UTC:' . date('Y-m-d H:i:s') . ']' . $symbol . '：此幣種已經買入');
                        continue;
                    } else {
                        $this->info('[UTC:' . date('Y-m-d H:i:s') . ']' . $symbol . '：此幣種沒紀錄');
                    }

                    // 初始化薪資資料
                    $data = [
                        'target_id' => $cron_data->id,
                        'crypto' => $symbol,
                        'quantity' => $cron_data->quantity,
                    ];

                    // $this->info('[UTC:' . date('Y-m-d H:i:s') . ']開始「' . $symbol . '」：24H資料收集');
                    $justinRoute->setSymbol($symbol);
                    $justinRoute->setMinQty($UsdtPair['minQty']);
                    $day = $justinRoute->runDay();
                    // print_r($day);
                    if (empty($day['cdr']) || $day['cdr'] < 40) {
                        // $this->info('[UTC:' . date('Y-m-d H:i:s') . ']開始「' . $symbol . '」：CDR不符合');
                        continue;
                    }
                    $data['cdr'] = $day['cdr'];
                    $data['price'] = $day['price'];
                    $data['day_high'] = $day['day_high'];
                    $data['day_low'] = $day['day_low'];

                    // $this->info('[UTC:' . date('Y-m-d H:i:s') . ']開始「' . $symbol . '」：近一年資料收集');
                    $year = $justinRoute->runYear();
                    // print_r($year);
                    $data['year_high'] = $year['year_high'];
                    $data['year_low'] = $year['year_low'];

                    // $this->info('[UTC:' . date('Y-m-d H:i:s') . ']開始「' . $symbol . '」：策略判斷');
                    $justin = $justinRoute->runJustin();
                    // var_dump($justin);
                    $data['one_val'] = $justin['one_val'];
                    $data['one_term'] = $justin['one_term'];
                    $data['two_val'] = $justin['two_val'];
                    $data['two_term'] = $justin['two_term'];
                    $data['three_val'] = $justin['three_val'];
                    $data['three_term'] = $justin['three_term'];

                    // 先寫log紀錄，執行裹成後續回寫
                    $TargetLog = CryptoTargetLog::create($data);

                    // 策略檢查，通過就發送合約
                    if ($justin['one_term'] && $justin['two_term'] && $justin['three_term']) {
                        $this->info('[UTC:' . date('Y-m-d H:i:s') . ']開始「' . $symbol . '」：三個條件都符合-O');
                        // 整理訂單預備串api資料
                        $api = $justinRoute->tidyOrderApiData();
                        // print_r($api);
                        // (
                        //     [api_data] => Array
                        //         (
                        //             [symbol] => RUNEUSDT
                        //             [side] => SELL
                        //             [type] => LIMIT
                        //             [timeInForce] => GTC
                        //             [quantity] => 1
                        //             [price] => 7.92700000
                        //             [timestamp] => 1709887559189
                        //         )
                        
                        //     [minQty] => 0.10000000
                        // )
                        // exit();

                        // 幣安合約Lib設定
                        $binance->setSymbol($api['api_data']['symbol']);
                        $binance->setSide($api['api_data']['side']);
                        // 
                        $binance->setQuantity($api['api_data']['quantity']);
                        $binance->setPrice($api['api_data']['price'], 10);// 成本10U
                        // 幣安合約Lib設定
                        $api_data = $binance->tidyMarketOrderApiData();
                        // 全倉逐倉調整
                        $api_res = $binance->sendMarginType();
                        // 桿倍數固定10X
                        $api_res = $binance->setLeverage(10)->sendLeverage();

                        // 正式打合約建立api
                        $api_res = $binance->sendOrderData();
                        $TargetLog->api_data = $api_data;
                        $TargetLog->api_response = $api_res;
                        if ( isset($api_res['orderId']) && !empty($api_res['orderId']) ) {
                            $orderId = $api_res['orderId'];
                            $TargetLog->contract = true;
                            // 查詢訂單資料
                            $api_res = $binance->getOrder($orderId);
                            // 換算止損止盈點位
                            $binance->tidStopProfitData($api_res['avgPrice'], $api_res['origQty'], $api_res['cumQuote']);// 整理止損止盈資料
                            // 合約止損
                            $api_res = $binance->sendOrderStopPrice($orderId);
                            // 合約止盈
                            $api_res = $binance->sendOrderProfitPrice($orderId);
                        }

                        $TargetLog->save();
                    } else {
                        $this->info('[UTC:' . date('Y-m-d H:i:s') . ']開始「' . $symbol . '」：三個條件沒滿足-X');
                        // $api = $justinRoute->tidyOrderApiData();
                        // print_r($api);
                    }
                }
            }
        } else {
            $this->info('[UTC:' . date('Y-m-d H:i:s') . ']TW:' . $time . '時間區是否有任務：無');
        }

        $this->info('[UTC:' . date('Y-m-d H:i:s') . ']' . $this->description . '：結束');
    }
}
