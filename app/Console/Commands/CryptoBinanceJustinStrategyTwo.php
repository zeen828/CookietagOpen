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
use App\Libraries\Binance\JustinUSDTStrategy;

class CryptoBinanceJustinStrategyTwo extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:justin-strategy-two-old
     *
     * @var string
     */
    protected $signature = 'crypto-binance:justin-strategy-two-old';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安：Justin-策略二';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . '：開始', 'alert');

        // 變數整理
        $debug = env('BINANCE_DEBUG', true);// 除錯
        $redis = [];// 緩存用
        $redis['run'] = ['key' => 'run_9month_two', 'time' => 9,];
        $def = [];// 預設值
        $opt = [];// 設定
        $remark = [];// 寫資料庫備註json用

        # 在策略時段
        $this->message('# 在策略時段', 'question');

        $now = Carbon::now()->tz('Asia/Taipei');
        $time = $now->format('H:i:s');
        $this->message('現在日期時間：' . $now);
        $this->message('現在時間：' . $time);

        $records = CryptoTarget::where('start_time', '<=', $time)->where('end_time', '>', $time)->where('status' , '=', true)->get();
        if ($records->isNotEmpty()) {
            $this->message('時間段是否有任務：有');

            # 間隔十分鐘才能執行一次
            if ($debug) {
                $this->message('DEBUG模式：開啟', 'question');
                Cache::pull($redis['run']['key']);// 清除
            }
            if (Cache::has($redis['run']['key'])) {
                // 未超過9分鍾
                $time = Cache::get($redis['run']['key']);
                $this->message('時間間隔太短上次建立時間：' . $time);
                exit();
            }
            Cache::put($redis['run']['key'], $time, 60 * $redis['run']['time']);// 更新緩存9分鐘

            // 取資料
            $cron_data = $records->first();
            $opt['strategy'] = $cron_data->strategy;
            // print_r($opt);

            // lib
            $JS = new JustinUSDTStrategy();// Lib創建
            // print_r($JS);
            $symbols = $JS->getUsdtSymbolsInfo();// 預讀Symbols清單產生緩存
            // print_r($symbols);

        # 1.補倉
            $this->message('# 1.補倉' . time(), 'question');
            # 抓止損單
            foreach ( $symbols as $key=>$symbol ) {
                $remark = [];// 備註用
                $remark['msg'][] = ['message' => '補倉策略'];

                // print_r($symbol);
                $modelLog = CryptoTargetLog::where('crypto', '=', $symbol['symbol'])->where('way', '=', '2')->where('contract', '=', true)->orderBy('id', 'desc');
                // $modelLog = CryptoTargetLog::where('crypto', '=', $symbol['symbol'])->where('contract', '=', true)->orderBy('id', 'desc');
                $logExecuted = $modelLog->exists();//->toSql();
                if ( $logExecuted ) {
                    $this->message('[' . $symbol['symbol'] . ']查訂單資料：有');
                    $targetLog = $modelLog->first();
                    // print_r($targetLog);

                    // 非止損單紀錄排除
                    // $targetLog->stop_status = 'FILLED';
                    if ( $targetLog->round >= 3 || $targetLog->stop_status != 'FILLED' ) {
                        $this->message('不是需要補單的回合｜訂單不是止損單', 'warn');
                        continue;
                    }

                    // 價錢檢查＆多還空
                    $old_stop = json_decode($targetLog->stop_response, true);
                    // print_r($old_stop);
                    // print_r($old_stop['stopPrice']);
                    $symbol_hour = $JS->querySpotSymbol24Hour($targetLog->crypto);
                    // print_r($symbol_hour['price']);
                    // exit();

                    $remark = [];// 備註用
                    // $remark['refer'] = ['crypto'=> $refer_hour['symbol'], 'cdr' => $refer_hour['cdr']];
                    $remark['where'] = ['profit' => $cron_data->profit, 'stop' => $cron_data->stop];
                    $data = [
                        'target_id' => $cron_data->id,
                        'crypto' => $symbol['symbol'],
                        'side' => $targetLog->side,
                        'way' => 2,
                        'round' => $targetLog->round + 1,
                        'cdr' => $symbol_hour['cdr'],
                        'price' => $symbol_hour['price'],
                        'day_high' => $symbol_hour['day_high'],
                        'day_low' => $symbol_hour['day_low'],
                        'remark' => json_encode($remark),
                    ];
                    $Target = CryptoTargetLog::create($data);

                    // $targetLog->side = 'BUY';
                    if ( $targetLog->side == 'BUY' ) {
                        # 多單止損：價錢低於止損價
                        if ( $symbol_hour['price'] > $old_stop['stopPrice'] ) {
                            $this->message('補倉：多單止損：價錢低於止損價：[高於]', 'warn');
                            $remark['msg'][] = ['message' => sprintf("補倉：多單止損%s：價錢低於止損價：[%s高於]", $old_stop['stopPrice'], $symbol_hour['price'])];
                            $Target->remark = json_encode($remark);
                            $Target->save();        
                            continue;
                        }
                        $JS->setSide('BUY');
                    } else {
                        # 空單止損：價錢高於止損價
                        if ( $symbol_hour['price'] < $old_stop['stopPrice'] ) {
                            $this->message('補倉：空單止損：價錢高於止損價：[低於]', 'warn');
                            $remark['msg'][] = ['message' => sprintf("補倉：空單止損%s：價錢高於止損價：[%s低於]", $old_stop['stopPrice'], $symbol_hour['price'])];
                            $Target->remark = json_encode($remark);
                            $Target->save();        
                            continue;
                        }
                        $JS->setSide('SELL');
                    }
                    if ( $targetLog->round == 1 ) {
                        $JS->setValue($cron_data->value * 2);
                    }
                    if ( $targetLog->round == 2 ) {
                        $JS->setValue($cron_data->value * 4);
                    }

                    $JS->setMarginType($cron_data->margintype)->setLeverage($cron_data->leverage);
                    $m = $JS->sendMarginType();
                    $l = $JS->sendLeverage();

                    $JS->setQuantityPrecision($symbol['quantityPrecision']);
                    $JS->setPricePrecision($symbol['pricePrecision']);
                    $JS->setFPrice($symbol_hour['price']);// 合約版客制設定
                    $JS->setProfit($cron_data->profit)->setStop($cron_data->stop);
    
                    $order_data = $JS->tidyMarketOrderApiData();// 市價整理
                    // print_r($order_data);
                    // $order_data = $JS->tidyLimitOrderApiData();// 現價整理
                    $Target->order_data = $order_data;
                    $order_res = $JS->sendUsdtOrder();// 合約訂單
                    // $order_res = [
                    //     'symbol' => 'TRBUSDT',
                    //     'orderId' => '20792535398',
                    //     'status' => 'NEW',
                    // ];
                    $Target->order_response = $order_res;
                    $Target->remark = json_encode($remark);
                    if ( isset($order_res['orderId']) && !empty($order_res['orderId']) ) {
                        $Target->order_id = $order_res['orderId'];
                        $Target->order_status = $order_res['status'];
                        $Target->contract = true;
                        // $usdtOrder = $JS->queryUsdtOrder('TRBUSDT', '20792535398');
                        $usdtOrder = $JS->queryUsdtOrder($order_res['symbol'], $order_res['orderId']);
    
                        // $JS->setSymbol($usdtOrder['symbol'])->setSide($usdtOrder['side']);
                        // $JS->setPrice($usdtOrder['avgPrice'])->setQuantity($usdtOrder['executedQty']);
                        $t = $JS->tidStopProfitData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);
    
                        $profit_data = $JS->tidyProfitMarketOrderApiData();
                        $Target->profit_data = $profit_data;
                        $profit_res = $JS->sendUsdtProfit();// 止盈合約訂單
                        $Target->profit_response = $profit_res;
                        if ( isset($profit_res['orderId']) && !empty($profit_res['orderId']) ) {
                            $Target->profit_id = $profit_res['orderId'];
                            $Target->profit_status = $profit_res['status'];
                        }
    
                        $stop_data = $JS->tidyStorMarketOrderApiData();
                        $Target->stop_data = $stop_data;
                        $stop_res = $JS->sendUsdtStop();// 止損合約訂單
                        $Target->stop_response = $stop_res;
                        if ( isset($stop_res['orderId']) && !empty($stop_res['orderId']) ) {
                            $Target->stop_id = $stop_res['orderId'];
                            $Target->stop_status = $stop_res['status'];
                        }
                    }
                    $Target->save();
                    unset($Target);
    
            # 是第一次或第二次止損單
                # 止損單交易對查詢api價錢
                # 多單止損：價錢低於止損價
                    # 第一次
                        # 加開2倍單多單，止盈10%止損70%
                    # 第二次
                        # 加開4倍單多單，止盈10%止損70%
                # 空單止損：價錢高於止損價
                    # 第一次
                        # 加開2倍單空單，止盈10%止損70%
                    # 第二次
                        # 加開4倍單空單，止盈10%止損70%

                } else {
                    // $this->message('[' . $symbol['symbol'] . ']查訂單資料：無', 'warn');
                }
                // continue;
                // break;
            }

            // exit();

        # 2.策略開單
            $this->message('# 2.策略開單' . time(), 'question');
            # BTC查詢api的CRD
            $refer_hour = $JS->querySpotSymbol24Hour($opt['strategy']['refer']);
            # 查詢api永續合約交易對清單
                # 交易對查詢api的CRD跟價錢
            $symbols = $JS->getUsdtSymbols24HourInfo();// 預讀Symbols清單產生緩存
                # 全部交易對做CRD大到小排名，取前3名
            $sort_symbols = array_slice($symbols, 0, 3);// 取前三筆（陣列，開始筆數，取幾筆）
            foreach ($sort_symbols as $key=>$sort) {
                $remark = [];// 備註用
                $remark['refer'] = ['crypto'=> $refer_hour['symbol'], 'cdr' => $refer_hour['cdr']];
                $remark['where'] = ['profit' => $cron_data->profit, 'stop' => $cron_data->stop];
                $remark['msg'][] = ['message' => '開單策略'];
                $remark['msg'][] = ['message' => sprintf("排名第%d名", $key + 1)];
                // 建立紀錄
                $data = [
                    'target_id' => $cron_data->id,
                    'crypto' => $sort['symbol'],
                    // 'side' => ,
                    'way' => 2,
                    'round' => 1,
                    'cdr' => $sort['cdr'],
                    'price' => $sort['price'],
                    'day_high' => $sort['day_high'],
                    'day_low' => $sort['day_low'],
                    'remark' => json_encode($remark),
                ];
                $Target = CryptoTargetLog::create($data);

                # 確認交易對：未持單
                // $modelLog = CryptoTargetLog::where('crypto', '=', $sort['symbol'])->where('way', '=', '2')->where('contract', '=', true)->where('order_status', '!=', 'READY')->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->orderBy('id', 'desc');
                $modelLog = CryptoTargetLog::where('crypto', '=', $sort['symbol'])->where('contract', '=', true)->where('order_status', '!=', 'READY')->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->orderBy('id', 'desc');
                $logExecuted = $modelLog->exists();//->toSql();
                // $logExecuted = true;
                if ( $logExecuted ) {
                    $this->message('[' . $sort['symbol'] . ']查訂單資料：有');
                    $remark['msg'][] = ['message' => '紀錄上該交易對尚有合約：不開單'];
                    $Target->remark = json_encode($remark);
                    $Target->save();
                    continue;
                } else {
                    $this->message('[' . $sort['symbol'] . ']查訂單資料：無', 'warn');
                }

                // 購買合約設定
                $symbol_hour = $JS->querySpotSymbol24Hour($sort['symbol']);// 查詢價錢整理數量
                $JS->setSymbol($sort['symbol']);
                $JS->setMarginType($cron_data->margintype)->setLeverage($cron_data->leverage);
                $m = $JS->sendMarginType();
                $l = $JS->sendLeverage();

                    // BTC CDR漲幅超過5%才做多 以下都是做空 
                    //(2024-04-30 line 改策略參考BTC5%以上多以下空)
                // $btc_where = 5;
                    //(2024-05-04 line 改策略5%=>1%)
                $btc_where = 1;
                if ($refer_hour['cdr'] > $btc_where ) {
                    # BTC的CRD正值(5%以上做多)
                    $JS->setSide('BUY');
                    $Target->side = 'BUY';
                    $remark['msg'][] = ['message' => sprintf("%d％以上做多：%2.02f％", $btc_where, $refer_hour['cdr'])];
                    $Target->remark = json_encode($remark);
                    $Target->save();
                } else {
                    # BTC的CRD負值(5%以下做空)
                    $JS->setSide('SELL');
                    $Target->side = 'SELL';
                    $remark['msg'][] = ['message' => sprintf("%d％以下做空：%2.02f％", $btc_where, $refer_hour['cdr'])];
                    $Target->remark = json_encode($remark);
                    $Target->save();
                }

                // 浮動獲利
                // $refer_hour['cdr'] = -6.4;
                $cdr_x = abs($refer_hour['cdr']);
                if ( $cdr_x < 1 ) {
                    $cdr_x = 1;
                } else if ( $cdr_x > 5 ) {
                    $cdr_x = 5;
                }
                $btc_profit = intval($cdr_x * pow(1.1, $cdr_x) * 10);
                $remark['msg'][] = ['message' => sprintf("BTC的CDR%f％：浮動獲利%d％", $refer_hour['cdr'], $btc_profit)];
                // $JS->setProfit($cron_data->profit)->setStop($cron_data->stop);
                $JS->setProfit($btc_profit)->setStop($cron_data->stop);

                $JS->setValue($cron_data->value);
                $JS->setQuantityPrecision($sort['quantityPrecision']);
                $JS->setPricePrecision($sort['pricePrecision']);
                $JS->setFPrice($symbol_hour['price']);// 合約版客制設定

                $order_data = $JS->tidyMarketOrderApiData();// 市價整理
                // $order_data = $JS->tidyLimitOrderApiData();// 現價整理
                $Target->order_data = $order_data;
                $order_res = $JS->sendUsdtOrder();// 合約訂單
                // $order_res = [
                //     'orderId' => '20792535398',
                //     'symbol' => 'TRBUSDT',
                //     'side' => 'SELL',
                //     'status' => 'NEW',
                // ];
                $Target->order_response = $order_res;
                $Target->remark = json_encode($remark);
                if ( isset($order_res['orderId']) && !empty($order_res['orderId']) ) {
                    $Target->order_id = $order_res['orderId'];
                    $Target->order_status = $order_res['status'];
                    $Target->contract = true;
                    // $usdtOrder = $JS->queryUsdtOrder('TRBUSDT', '20792535398');
                    $usdtOrder = $JS->queryUsdtOrder($order_res['symbol'], $order_res['orderId']);

                    // $JS->setSymbol($usdtOrder['symbol'])->setSide($usdtOrder['side']);
                    // $JS->setPrice($usdtOrder['avgPrice'])->setQuantity($usdtOrder['executedQty']);
                    $t = $JS->tidStopProfitData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);

                    $profit_data = $JS->tidyProfitMarketOrderApiData();
                    $Target->profit_data = $profit_data;
                    $profit_res = $JS->sendUsdtProfit();// 止盈合約訂單
                    $Target->profit_response = $profit_res;
                    if ( isset($profit_res['orderId']) && !empty($profit_res['orderId']) ) {
                        $Target->profit_id = $profit_res['orderId'];
                        $Target->profit_status = $profit_res['status'];
                    }

                    $stop_data = $JS->tidyStorMarketOrderApiData();
                    $Target->stop_data = $stop_data;
                    $stop_res = $JS->sendUsdtStop();// 止損合約訂單
                    $Target->stop_response = $stop_res;
                    if ( isset($stop_res['orderId']) && !empty($stop_res['orderId']) ) {
                        $Target->stop_id = $stop_res['orderId'];
                        $Target->stop_status = $stop_res['status'];
                    }
                }
                $Target->save();
                unset($Target);
                // continue;
                // break;
            }
        } else {
            $this->message('時間段是否有任務：無', 'error');
        }
        
        $this->message('# 0.結束' . time(), 'question');

        $this->message('', 'newLine');
        $this->message($this->description . '：結束', 'alert');
    }

    // 自訂輸出，為了在Controller跑時不用刪除輸出
    protected function message($message, $ty = 'info')
    {
        $string = sprintf('[UTC:%s]%s', date('Y-m-d H:i:s'), $message);
        switch ( $ty ) {
            case 'newLine':
                $this->newLine($count = 1);// 空一行
                break;
            case 'alert':
                $this->alert($string, $verbosity = null);// 圖文字
                break;
            case 'warn':
                $this->warn($string, $verbosity = null);// 黃字
                break;
            case 'error':
                $this->error($string, $verbosity = null);// 紅底白字
                break;
            case 'question':
                $this->question($string, $verbosity = null);// 藍底黑字
                break;
            case 'comment':
                $this->comment($string, $verbosity = null);// 黃字
                break;
            case 'line':
                $this->line($string, $style = null, $verbosity = null);// 亮綠字
                break;
            default:
                $this->info($string, $verbosity = null);// 深綠字
        }
    }
}
