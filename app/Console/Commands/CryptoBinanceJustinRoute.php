<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// Redis
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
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
        Log::info($this->description);

        $this->message($this->description . '：開始');

        // 基礎資料預設
        $debug = env('BINANCE_DEBUG', true);
        $def = [];// 預設值
        $def['key'] = ['run' => 'run_9month',];
        $def['round'] = ['1' => 1, '2' => 1, '3' => 1,];// 止損單加倉倍數
        $opt = [];// 設定
        $remark = [];// 寫資料庫備註json用

        # 階段一：資料庫抓排成時段
        $now = Carbon::now()->tz('Asia/Taipei');
        $time = $now->format('H:i:s');
        $this->message('現在日期時間：' . $now);
        $this->message('現在時間：' . $time);

        # 階段二：取得目標排程任務 (原本是這指定貨幣，改api跑全部這邊就忽略貨幣只看時間段)
        $records = CryptoTarget::where('start_time', '<=', $time)->where('end_time', '>', $time)->where('status' , '=', true)->get();
        // print_r($records);
        // exit();
        if ($records->isNotEmpty()) {
            $this->message('TW:' . $time . '時間區是否有任務：有');

            # 階段三：做十分鐘間隔，排成五分鐘所以大於5小於10即可
            // Cache::pull($def['key']['run']);// 清除
            if (Cache::has($def['key']['run'])) {
                // 未超過9分鍾
                $run_time = Cache::get($def['key']['run']);
                $this->message('TW:' . $run_time . '時間間隔太短9分');
                exit();
            }
            Cache::put($def['key']['run'], $time, 60 * 9);// 更新緩存9分鐘
            // exit();

            // 老闆策略開始
            $justinRoute = new BinanceJustinRoute();
            $binance = new BinanceApiOrder();

            // 取得目標排程任務第一筆
            $cron_data = $records->first();
            // print_r($cron_data);
            // exit();
            $opt['side'] = $cron_data->side;
            $opt['margintype'] = $cron_data->margintype;
            $opt['leverage'] = $cron_data->leverage;
            $opt['profit'] = $cron_data->profit;// 止盈比率
            $opt['stop'] = $cron_data->stop;// 止損比率
            $opt['value'] = $cron_data->value;// 幣安最小5這邊設定10去算
            $strategy = $cron_data->strategy;
            // $this->message('排程資料：策略壓縮：' . $strategy);
            $one = $cron_data->one;// 條件一
            // $this->message('排程資料：條件一：' . $one);
            $two = $cron_data->two;// 條件二
            // $this->message('排程資料：條件二：' . $two);
            $three = $cron_data->three;// 條件三
            // $this->message('排程資料：條件三：' . $three);
            $four = $cron_data->four;// 條件四
            // $this->message('排程資料：條件四：' . $four);
            // exit();

            // 時間區段
            // $start_at = Carbon::parse($cron_data->start_time)->copy();
            // $this->message('任務時間：開始：' . $start_at);
            // $end_at = Carbon::parse($cron_data->end_time)->copy();
            // $this->message('任務時間：結束：' . $end_at);
            // exit();

            # 階段四：lib裡面透過參考幣來判斷多條件用哪個 (條件設定，這邊設定只需要一次不用再回圈一直跑)
            if ( !empty($strategy) ) {
                // $strategy_arr = json_decode($strategy, true);// Model沒有設定json
                $strategy_arr = $strategy;// Model設定json
                $refer_crypto = $strategy_arr['refer'];
                $list = $strategy_arr['list'];
                // 取參考交易對24H資料
                $refer_data = $justinRoute->getReferCdr($refer_crypto);
                $refer_cdr = $refer_data['refer_cdr'];
                $this->message('條件參考：' . $refer_crypto . '：' . $refer_cdr);
                // 備註-參考資料
                $remark['refer'] = ['crypto'=> $refer_crypto, 'cdr' => $refer_cdr];
                // $refer_cdr = -10.1;
                // exit();
                if ( $list['a']['min'] > $refer_cdr && $refer_cdr >= $list['a']['max'] ) {
                    $this->message('多行策略-O-A');
                    $one = $list['a']['x'];
                    $two = $list['a']['y'];
                    $three = $list['a']['z'];
                    $opt['profit'] = $list['a']['profit'];
                    $opt['stop'] = $list['a']['stop'];
                    $round_multiples = $list['a']['round'];
                } else if ( $list['b']['min'] > $refer_cdr && $refer_cdr >= $list['b']['max'] ) {
                    $this->message('多行策略-O-B');
                    $one = $list['b']['x'];
                    $two = $list['b']['y'];
                    $three = $list['b']['z'];
                    $opt['profit'] = $list['b']['profit'];
                    $opt['stop'] = $list['b']['stop'];
                    $round_multiples = $list['b']['round'];
                } else if ( $list['c']['min'] > $refer_cdr && $refer_cdr >= $list['c']['max'] ) {
                    $this->message('多行策略-O-C');
                    $one = $list['c']['x'];
                    $two = $list['c']['y'];
                    $three = $list['c']['z'];
                    $opt['profit'] = $list['c']['profit'];
                    $opt['stop'] = $list['c']['stop'];
                    $round_multiples = $list['c']['round'];
                }
            }
            $three = 20;
            // print_r($round_multiples);
            // exit();

            // 備註-判Btc後當下條件
            $remark['where'] = ['one'=> $one, 'two' => $two, 'three' => $three, 'four' => $four, 'profit' => $opt['profit'], 'stop' => $opt['stop'],];
            $justinRoute->setOne($one);
            $justinRoute->setTwo($two);
            $justinRoute->setThree($three);
            $justinRoute->setFour($four);
            // print_r($justinRoute);
            // exit();

            # 階段五：幣安Api查詢U本位交易對
            $this->message('開始抓幣安U本位交易對Api資料');
            // lib裡面取得幣安加密貨幣USDT交易對資訊
            $UsdtPairs = $justinRoute->getApiUsdtInfo();
            // print_r($UsdtPairs);
            // exit();
            if (count($UsdtPairs) >= 1) {
                foreach ($UsdtPairs as $key=>$UsdtPair) {
                    // print_r($UsdtPair);
                    // exit();

                    // 有改寫迴圈初始化
                    $round = 1;
                    $opt['value'] = $cron_data['value'];

                    $symbol = $UsdtPair['symbol'];
                    $minQty = $UsdtPair['minQty'];
                    // $symbol = 'BOMEUSDT';

                    // 設定交易對
                    $justinRoute->setSymbol($symbol);

                    # 階段六：抓取24小時基本資料
                    $this->message($symbol . '」：24H資料收集');
                    $day = $justinRoute->runDay();
                    // print_r($day);
                    // exit();

                    # 階段七：先判斷CDR有無達標，沒有的話跳過交易對幣種
                    if (empty($day['cdr']) || $day['cdr'] < $one) {
                        $this->message('開始「' . $symbol . '」：CDR不符合');
                        continue;
                    }

                    // // 已有購買查詢
                    // // $logExecuted = CryptoTargetLog::where('crypto', '=', $symbol)->where('contract', '=', true)->whereBetween('created_at', [$start_at, $end_at])->exists();
                    // $logExecuted = CryptoTargetLog::where('crypto', '=', $symbol)->where('contract', '=', true)->where(function ($query) {
                    //     $query->where('profit_status', '=', 'NEW')->orWhere('stop_status', '=', 'NEW');
                    // })->exists();//->toSql();
                    // // select * from `crypto_target_log` where `crypto` = ? and `contract` = ? and (`profit_status` = ? or `stop_status` = ?)"
                    // // $logExecuted = CryptoTargetLog::where('crypto', '=', $symbol)->whereBetween('created_at', [$start_at, $end_at])->exists();
                    // if ( $logExecuted ) {
                    //     $this->message($symbol . '：此幣種已經買入');
                    //     continue;
                    // } else {
                    //     $this->message($symbol . '：此幣種沒紀錄');
                    // }
                    // // exit();

                    // 不需要綁時段
                    $modelLog = CryptoTargetLog::where('crypto', '=', $symbol)->where('contract', '=', true)->orderBy('id', 'desc');
                    $logExecuted = $modelLog->exists();//->toSql();
                    if ( $logExecuted ) {
                        $this->message($symbol . '：此幣種Ｏ紀錄');
                        $targetLog = $modelLog->first();
                        if ( $targetLog->order_status == 'FILLED' && $targetLog->profit_status == 'NEW' && $targetLog->stop_status == 'NEW' ) {
                            // 手上有單
                            $this->message($symbol . '：此幣種線上有合約');
                            continue;
                        }else if ( $targetLog->stop_status == 'FILLED' ) {
                            $this->message($symbol . '：此幣種有止損紀錄');
                            // 當下金額小於止損金額忽略
                            $old_stop = json_decode($targetLog->stop_data, true);
                            // 現在價比舊止損單價還小不加倉
                            if ( $day['price'] < $old_stop['stopPrice'] ){
                                // $this->message($symbol . '：價錢低於前次止損');
                                $remark['pass'] = [
                                    'status' => true,
                                    'message' => '價錢低於前次止損',
                                ];
                                // continue;
                            }
                            // 記錄回合數
                            $round = ($targetLog->round == 3)? 1 : $targetLog->round + 1;
                            $opt['value'] = $opt['value'] * $round_multiples[$round];
                        }
                        // 條件外因該只剩止盈單
                    } else {
                        $this->message($symbol . '：此幣種Ｘ紀錄');
                    }

                    $this->message('開始「' . $symbol . '」：近三個月資料收集，暫時');
                    $month = $justinRoute->run3Month();
                    $year = $month;
                    // print_r($year);
                    // exit();

                    // $this->message('開始「' . $symbol . '」：近一年資料收集');
                    // $year = $justinRoute->runYear();
                    // print_r($year);
                    // exit();

                    // 備註-避免小數點太小都存到json
                    $remark['api_data'] = [
                        'price' => $day['price'],
                        'cdr' => $day['cdr'],
                        'day_high' => $day['day_high'],
                        'day_low' => $day['day_low'],
                        'month_high' => $month['year_high'],
                        'month_low' => $month['year_low'],
                        'year_high' => $year['year_high'],
                        'year_low' => $year['year_low'],
                    ];

                    // 交易對判斷策略
                    $this->message('開始「' . $symbol . '」：策略判斷');
                    $justin = $justinRoute->runJustin();
                    // var_dump($justin);
                    // exit();

                    // 備註-避免小數點太小都存到json
                    $remark['justin'] = [
                        'one_val' => $justin['one_val'],
                        'one_term' => $justin['one_term'],
                        'two_val' => $justin['two_val'],
                        'two_term' => $justin['two_term'],
                        'three_val' => $justin['three_val'],
                        'three_term' => $justin['three_term'],
                    ];

                    // 初始化檢測紀錄資料
                    $data = [
                        'target_id' => $cron_data->id,
                        'crypto' => $symbol,
                        'side' => $opt['side'],
                        'round' => $round,
                        // Day
                        'cdr' => $day['cdr'],
                        'price' => $day['price'],
                        'day_high' => $day['day_high'],
                        'day_low' => $day['day_low'],
                        'year_high' => $year['year_high'],
                        'year_low' => $year['year_low'],
                        'one_val' => $justin['one_val'],
                        'one_term' => $justin['one_term'],
                        'two_val' => $justin['two_val'],
                        'two_term' => $justin['two_term'],
                        'three_val' => ($justin['three_val'] >= 99999.123)? 123456.789 : $justin['three_val'],// 換算會超出計算時改寫
                        'three_term' => $justin['three_term'],
                        'remark' => json_encode($remark),
                    ];
                    // print_r($data);

                    // 先寫log紀錄，執行裹成後續回寫
                    $Target = CryptoTargetLog::create($data);
                    // print_r($Target);
                    // exit();
                    if ( isset($remark['pass']) && $remark['pass']['status'] == true) {
                        unset($remark['pass']);
                        continue;
                    }

                    // 策略檢查，通過就發送合約
                    // if (true) {
                    if ($justin['one_term'] && $justin['two_term'] && $justin['three_term']) {
                        $this->message('開始「' . $symbol . '」：三個條件都符合-O');
                        // exit();
                        // 幣安合約Lib設定
                        $binance->setSymbol($symbol);
                        $binance->setSide($opt['side']);
                        $binance->setMarginType($opt['margintype']);// 保證金模式
                        $binance->setLeverage($opt['leverage']);// 槓桿
                        $binance->setProfit($opt['profit']);
                        $binance->setStop($opt['stop']);
                        $binance->setValue($opt['value']);// 價值回合數
                        $binance->setPrice($day['price']);
                        // 全倉逐倉調整
                        $api_res = $binance->sendMarginType();
                        // print_r($api_res);
                        // exit();
                        // 桿倍數固定10X
                        $api_res = $binance->sendLeverage();
                        // print_r($api_res);
                        // exit();

                        // 幣安合約訂單資料整理
                        $order_data = $binance->tidyMarketOrderApiData();
                        // print_r($order_data);
                        $Target->order_data = json_encode($order_data);

                        // $profit_data = $binance->tidyProfitMarketOrderApiData();
                        // // print_r($profit_data);
                        // $Target->profit_data = json_encode($profit_data);

                        // $stor_data = $binance->tidyStorMarketOrderApiData();
                        // // print_r($stor_data);
                        // $Target->stop_data = json_encode($stor_data);

                        $Target->save();
                        // exit();
                        // 跳過下單
                        // continue;

                        // 正式打合約建立api
                        $order_res = $binance->sendOrderData();
                        $Target->order_response = $order_res;
                        if ( isset($order_res['orderId']) && !empty($order_res['orderId']) ) {
                            $orderId = $order_res['orderId'];
                            $Target->order_id = $order_res['orderId'];
                            $Target->order_status = $order_res['status'];
                            $Target->contract = true;

                            // 止盈
                            $profit_data = $binance->tidyProfitMarketOrderApiData();
                            $Target->profit_data = json_encode($profit_data);
                            $profit_res = $binance->sendProfitOrderData();
                            $Target->profit_response = $profit_res;
                            if ( isset($profit_res['orderId']) && !empty($profit_res['orderId']) ) {
                                $Target->profit_id = $profit_res['orderId'];
                                $Target->profit_status = $profit_res['status'];
                            }

                            // 止損
                            $stop_data = $binance->tidyStorMarketOrderApiData();
                            $Target->stop_data = json_encode($stop_data);
                            $stop_res = $binance->sendStopOrderData();
                            $Target->stop_response = $stop_res;
                            if ( isset($stop_res['orderId']) && !empty($stop_res['orderId']) ) {
                                $Target->stop_id = $stop_res['orderId'];
                                $Target->stop_status = $stop_res['status'];
                            }
                            
                            // 查詢訂單資料
                            // $api_res = $binance->getOrder($orderId);
                            // 換算止損止盈點位
                            // $binance->tidStopProfitData($api_res['avgPrice'], $api_res['origQty'], $api_res['cumQuote']);// 整理止損止盈資料
                            // 合約止損
                            // $api_res = $binance->sendOrderStopPrice($orderId);
                            // 合約止盈
                            // $api_res = $binance->sendOrderProfitPrice($orderId);
                        }

                        $Target->save();
                    } else {
                        $this->message('開始「' . $symbol . '」：三個條件沒滿足-X');
                    }
                }
            }
        } else {
            $this->message('TW:' . $time . '時間區是否有任務：無');
        }

        $this->message($this->description . '：結束');
    }

    // 自訂輸出，為了在Controller跑時不用刪除輸出
    protected function message($message)
    {
        $this->info(sprintf('[UTC:%s]%s', date('Y-m-d H:i:s'), $message));
    }
}
