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

class CryptoBinanceJustinStrategyTwoNew extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:justin-strategy-two-new
     *
     * @var string
     */
    protected $signature = 'crypto-binance:justin-strategy-two-new';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安：Justin-策略二-20240506';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . '：開始', 'alert');

        // 變數整理
        $debug = env('BINANCE_DEBUG', true);// 除錯
        $app = env('APP_NAME');
        $redis = [];// 緩存用
        $redis['run'] = ['key' => $app . '_run_9month_two', 'time' => 9,];
        $redis['profit_count'] = ['key' => $app . '_%s_PROFIT_COUNT', 'time' => 720,];// 止盈計數，第二次後12小時後才能開單
        $redis['stop_count'] = ['key' => $app . '_%s_STOP_COUNT', 'time' => 720,];// 止損計數
        $def = [];// 預設值
        $opt = [];// 設定
        $formula = [];// 公式用變數
        $trade = [];// 交易量
        $remark = [];// 寫資料庫備註json用

        # 在策略時段
        $this->message('# 在策略時段', 'question');

        $now = Carbon::now()->tz('Asia/Taipei');
        $time = $now->format('H:i:s');
        $this->message('現在日期時間：' . $now);
        $this->message('現在時間：' . $time);

        # 任務時段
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

            // 取排程設定資料
            $cron_data = $records->first();
            $opt['strategy'] = $cron_data->strategy;// 轉換策略
            // print_r($opt);
            $formula = $opt['strategy']['formula'];// 獨立出公式用變數
            // print_r($formula);
            $trade = $opt['strategy']['trade'];// 交易量
            // print_r($trade);

            // lib
            $JS = new JustinUSDTStrategy();// Lib創建
            // print_r($JS);
            $symbols = $JS->getUsdtSymbolsInfo();// 預讀Symbols清單產生緩存
            // print_r($symbols);

        # 1.補倉
            $this->message('# 1.補倉' . time(), 'question');
            # 抓止損單
            foreach ( $symbols as $key=>$symbol ) {
                // break;
                // print_r($symbol);break;
                // 查詢交易對的最後一筆成立訂單
                // $modelLog = CryptoTargetLog::where('crypto', '=', $symbol['symbol'])->where('way', '=', '2')->where('contract', '=', true)->orderBy('id', 'desc');
                $modelLog = CryptoTargetLog::where('crypto', '=', $symbol['symbol'])->where('contract', '=', true)->orderBy('id', 'desc');
                $logExecuted = $modelLog->exists();//->toSql();
                if ( $logExecuted ) {
                    $this->message('[' . $symbol['symbol'] . ']查訂單資料：有');
                    $targetLog = $modelLog->first();
                    // print_r($targetLog);

                    $remark = [];// 備註用
                    $remark['msg'][] = ['message' => '補倉檢查'];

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
                    // $symbol_hour = $JS->querySpotSymbol24Hour($symbol['symbol']);// 現貨查詢
                    $symbol_hour = $JS->queryUsdtSymbol24Hour($symbol['symbol']);// 合約查詢
                    // print_r($symbol_hour['price']);
                    // exit();

                    // $remark['refer'] = ['crypto'=> $refer_hour['symbol'], 'cdr' => $refer_hour['cdr']];
                    // $remark['where'] = ['profit' => $cron_data->profit, 'stop' => $cron_data->stop];
                    $remark['where'] = ['profit' => $cron_data->profit, 'stop' => $cron_data->stop];// 獲利100%
                    $data = [
                        'target_id' => $cron_data->id,
                        'crypto' => $symbol['symbol'],
                        'side' => $targetLog->side,
                        'way' => 4,
                        'round' => $targetLog->round + 1,
                        'leverage' => $cron_data->leverage,
                        'value' => $cron_data->value,
                        'cdr' => $symbol_hour['cdr'],
                        'price' => $symbol_hour['price'],
                        'day_high' => $symbol_hour['day_high'],
                        'day_low' => $symbol_hour['day_low'],
                        'remark' => json_encode($remark),
                    ];
                    $Target = CryptoTargetLog::create($data);

                    // 確認交易對：未持單
                    $modelLog = CryptoTargetLog::where('crypto', '=', $symbol['symbol'])->where('contract', '=', true)->where('order_status', '!=', 'READY')->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->orderBy('id', 'desc');
                    $logExecuted = $modelLog->exists();//->toSql();
                    // $logExecuted = true;
                    if ( $logExecuted ) {
                        $this->message('[' . $symbol['symbol'] . ']查訂單資料：有');
                        $remark['msg'][] = ['message' => '紀錄上該交易對查到有合約：不開單'];
                        $Target->remark = json_encode($remark);
                        $Target->save();
                        continue;
                    } else {
                        $this->message('[' . $symbol['symbol'] . ']查訂單資料：無', 'warn');
                        $remark['msg'][] = ['message' => '紀錄上該交易對查無合約：能開單'];
                        $Target->remark = json_encode($remark);
                    }

                    // $targetLog->side = 'BUY';
                    if ( $targetLog->side == 'BUY' ) {
                        # 多單止損：價錢低於止損價
                        if ( isset($old_stop['stopPrice']) && $symbol_hour['price'] > $old_stop['stopPrice'] ) {
                            $this->message('補倉：多單止損：價錢低於止損價：[高於]', 'warn');
                            $remark['msg'][] = ['message' => sprintf("補倉：現價%s低於多單止損%s才開單：[高於]不開單", $symbol_hour['price'], $old_stop['stopPrice'])];
                            $Target->remark = json_encode($remark);
                            $Target->save();        
                            continue;
                        } else {
                            // 為了測試順利加的
                            if ( !isset($old_stop['stopPrice']) ) {
                                $old_stop['stopPrice'] = '0 測試無舊價錢 0';
                            }
                            $remark['msg'][] = ['message' => sprintf("補倉：現價%s低於多單止損%s才開單：開單", $symbol_hour['price'], $old_stop['stopPrice'])];
                            $Target->remark = json_encode($remark);
                        }
                        $JS->setSide('BUY');
                    } else {
                        # 空單止損：價錢高於止損價
                        if ( isset($old_stop['stopPrice']) && $symbol_hour['price'] < $old_stop['stopPrice'] ) {
                            $this->message('補倉：空單止損：價錢高於止損價：[低於]', 'warn');
                            $remark['msg'][] = ['message' => sprintf("補倉：現價%s高於空單止損%s才開單：[低於]不開單", $symbol_hour['price'], $old_stop['stopPrice'])];
                            $Target->remark = json_encode($remark);
                            $Target->save();        
                            continue;
                        } else {
                            // 為了測試順利加的
                            if ( !isset($old_stop['stopPrice']) ) {
                                $old_stop['stopPrice'] = '0 測試無舊價錢 0';
                            }
                            $remark['msg'][] = ['message' => sprintf("「補倉」現價%s高於空單止損%s才開單：開單", $symbol_hour['price'], $old_stop['stopPrice'])];
                            $Target->remark = json_encode($remark);
                        }
                        $JS->setSide('SELL');
                    }
                    if ( $targetLog->round == 1 ) {
                        // $remark['msg'][] = ['message' => sprintf("「補倉」第%d次，價值變為%d", $targetLog->round, $cron_data->value * 2)];
                        // $JS->setValue($cron_data->value * 2);// 排成的
                        $remark['msg'][] = ['message' => sprintf("「補倉」第%d次，價值變為%d", $targetLog->round, $targetLog->value * 1)];
                        $Target->remark = json_encode($remark);
                        $JS->setValue($targetLog->value * 1);// 跟前單
                        $Target->value = $targetLog->value * 1;
                    }
                    if ( $targetLog->round == 2 ) {
                        // $remark['msg'][] = ['message' => sprintf("「補倉」第%d次，價值變為%d", $targetLog->round, $cron_data->value * 4)];
                        // $JS->setValue($cron_data->value * 4);// 排成的
                        $remark['msg'][] = ['message' => sprintf("「補倉」第%d次，價值變為%d", $targetLog->round, $targetLog->value * 2)];
                        $Target->remark = json_encode($remark);
                        $JS->setValue($targetLog->value * 2);// 跟前單
                        $Target->value = $targetLog->value * 2;
                    }

                    // 購買合約設定
                    $symbol_hour = $JS->queryUsdtSymbol24Hour($symbol['symbol']);// 查詢價錢整理數量
                    $JS->setSymbol($symbol['symbol']);
                    // $JS->setSide();// 拉去樓上執行，反轉那邊
                    // $opt['strategy']['remedy']['leverage'] = 10;
                    if ( isset($opt['strategy']['remedy']['leverage']) ) {
                        $Target->leverage = $opt['strategy']['remedy']['leverage'];// 排程上規則的json
                        $JS->setMarginType($cron_data->margintype)->setLeverage($Target->leverage);// 改變補倉槓桿倍數
                        $remark['msg'][] = ['message' => sprintf("「補倉」保證金模式：%s, 槓桿倍數：%s", $cron_data->margintype, $Target->leverage)];
                        $Target->remark = json_encode($remark);
                    } else {
                        $JS->setMarginType($cron_data->margintype)->setLeverage($cron_data->leverage);// 跟排成一樣倍數
                        $remark['msg'][] = ['message' => sprintf("「補倉」保證金模式：%s, 槓桿倍數：%s", $cron_data->margintype, $cron_data->leverage)];
                        $Target->remark = json_encode($remark);
                    }
                    $m = $JS->sendMarginType();
                    $l = $JS->sendLeverage();

                    // 誤差設定
                    $JS->setQuantityMax($symbol['maxMoveOrderLimit']);
                    $JS->setQuantityPrecision($symbol['quantityPrecision']);
                    $JS->setPricePrecision($symbol['pricePrecision']);

                    // $JS->setValue($cron_data->value);// 拉去樓上執行，補倉倍數那邊
                    $JS->setProfit($cron_data->profit)->setStop($cron_data->stop);// 排程的設定止損止盈％
                    $tmpQ = $JS->setFPrice($symbol_hour['price']);// 合約版客制設定
                    $Target->quantity = $tmpQ['quantity'];

                    $order_data = $JS->tidyMarketOrderApiData();// 市價整理
                    // $order_data = $JS->tidyLimitOrderApiData();// 現價整理
                    // print_r($order_data);
                    $Target->order_data = $order_data;

                    // 價錢精度紀錄
                    $remark['msg'][] = ['message' => sprintf("目標幣種最大交易量：%s(要乘槓桿)，單位精度：%s，價錢精度：%s，開倉估價：%s，開倉單位：%s，預估價值：%s", $symbol['maxMoveOrderLimit'], $symbol['quantityPrecision'], $symbol['pricePrecision'], $symbol_hour['price'], $order_data['quantity'], $symbol_hour['price'] * $order_data['quantity'])];
                    $Target->remark = json_encode($remark);
                    // 除錯標記到購買合約跳離
                    if ($debug) {
                        $this->message('DEBUG模式：只跑過程不做訂單處理', 'question');
                        $Target->save();
                        continue;
                    }
                    $order_res = $JS->sendUsdtOrder();// 合約訂單
                    // $order_res = [
                    //     'symbol' => 'TRBUSDT',
                    //     'orderId' => '20792535398',
                    //     'status' => 'NEW',
                    // ];
                    $Target->order_response = $order_res;
                    // 錯誤紀錄
                    if ( isset($order_res['code']) ) {
                        $remark['msg'][] = ['message' => sprintf("送API發生錯誤：%s", $order_res['msg'])];
                        $Target->remark = json_encode($remark);

                        // 改10X倍署重送一次
                        if ( $targetLog->round == 1 ) {
                            $remark['msg'][] = ['message' => sprintf("「重新10X補倉」第%d次，價值變為%d", $targetLog->round, $targetLog->value * 2)];
                            $Target->remark = json_encode($remark);
                            $JS->setValue($targetLog->value * 2);// 跟前單
                            $Target->value = $targetLog->value * 2;
                        }
                        if ( $targetLog->round == 2 ) {
                            $remark['msg'][] = ['message' => sprintf("「重新10X補倉」第%d次，價值變為%d", $targetLog->round, $targetLog->value * 4)];
                            $Target->remark = json_encode($remark);
                            $JS->setValue($targetLog->value * 4);// 跟前單
                            $Target->value = $targetLog->value * 4;
                        }

                        $JS->setLeverage($cron_data->leverage);// 跟排成一樣倍數
                        $remark['msg'][] = ['message' => sprintf("「重新10X補倉」保證金模式：%s, 槓桿倍數：%s", $cron_data->margintype, $cron_data->leverage)];
                        $Target->remark = json_encode($remark);
                        $l = $JS->sendLeverage();

                        $tmpQ = $JS->setFPrice($symbol_hour['price']);// 合約版客制設定
                        $Target->quantity = $tmpQ['quantity'];
    
                        $order_data = $JS->tidyMarketOrderApiData();// 市價整理
                        // $order_data = $JS->tidyLimitOrderApiData();// 現價整理
                        // print_r($order_data);
                        $Target->order_data = $order_data;
    
                        // 價錢精度紀錄
                        $remark['msg'][] = ['message' => sprintf("「重新10X補倉」目標幣種最大交易量：%s(要乘槓桿)，單位精度：%s，價錢精度：%s，開倉估價：%s，開倉單位：%s，預估價值：%s", $symbol['maxMoveOrderLimit'], $symbol['quantityPrecision'], $symbol['pricePrecision'], $symbol_hour['price'], $order_data['quantity'], $symbol_hour['price'] * $order_data['quantity'])];
                        $Target->remark = json_encode($remark);
                        // 除錯標記到購買合約跳離
                        if ($debug) {
                            $this->message('DEBUG模式：「重新10X補倉」只跑過程不做訂單處理', 'question');
                            $Target->save();
                            continue;
                        }
                        $order_res = $JS->sendUsdtOrder();// 合約訂單
                        // $order_res = [
                        //     'symbol' => 'TRBUSDT',
                        //     'orderId' => '20792535398',
                        //     'status' => 'NEW',
                        // ];
                        $Target->order_response = $order_res;
                        if ( isset($order_res['code']) ) {
                            $remark['msg'][] = ['message' => sprintf("「重新10X補倉」送API發生錯誤：%s", $order_res['msg'])];
                            $Target->remark = json_encode($remark);
                        }    
                    }
                    $Target->save();
                    if ( isset($order_res['orderId']) && !empty($order_res['orderId']) ) {
                        $Target->order_id = $order_res['orderId'];
                        $Target->order_status = $order_res['status'];
                        $Target->contract = true;
                        // $Target->profit_status = 'NEW';
                        // $Target->stop_status = 'NEW';
                        $Target->save();    
                        // $usdtOrder = $JS->queryUsdtOrder('TRBUSDT', '20792535398');
                        $usdtOrder = $JS->queryUsdtOrder($order_res['symbol'], $order_res['orderId']);

                        // $JS->setSymbol($usdtOrder['symbol'])->setSide($usdtOrder['side']);
                        // $JS->setPrice($usdtOrder['avgPrice'])->setQuantity($usdtOrder['executedQty']);
                        $t = $JS->tidStopProfitData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);

                        $profit_data = $JS->tidyProfitMarketOrderApiData($symbol['tickSize']);
                        $Target->profit_data = $profit_data;
                        $profit_res = $JS->sendUsdtProfit();// 止盈合約訂單
                        if ( isset($profit_res['code'] )) {
                            // 發生錯誤就在執行一次看看
                            $profit_res = $JS->sendUsdtProfit();// 止盈合約訂單
                        }
                        $Target->profit_response = $profit_res;
                        $Target->save();
                        if ( isset($profit_res['orderId']) && !empty($profit_res['orderId']) ) {
                            $Target->profit_id = $profit_res['orderId'];
                            $Target->profit_status = $profit_res['status'];
                        }

                        $stop_data = $JS->tidyStorMarketOrderApiData($symbol['tickSize']);
                        $Target->stop_data = $stop_data;
                        $stop_res = $JS->sendUsdtStop();// 止損合約訂單
                        if ( isset($stop_res['code'] )) {
                            // 發生錯誤就在執行一次看看
                            $stop_res = $JS->sendUsdtStop();// 止損合約訂單
                        }
                        $Target->stop_response = $stop_res;
                        $Target->save();
                        if ( isset($stop_res['orderId']) && !empty($stop_res['orderId']) ) {
                            $Target->stop_id = $stop_res['orderId'];
                            $Target->stop_status = $stop_res['status'];
                        }
                    }
                    $Target->remark = json_encode($remark);
                    $Target->save();
                    unset($Target);
                } else {
                    // $this->message('[' . $symbol['symbol'] . ']查訂單資料：無', 'warn');
                }
                // continue;
                // break;
            }
            // exit();

        # 2.策略二開單
            $this->message('# 2.策略二開單' . time(), 'question');
            $remark_main = [];
            $remark_main['msg'][] = ['message' => '策略二開單策略'];

            // BTC查詢api的CRD
            $refer_hour = $JS->querySpotSymbol24Hour($opt['strategy']['refer']);
// print_r($refer_hour);
            $remark_main['msg'][] = ['message' => sprintf("[%s]抓24H資料：24H最高(%s)，24H最低(%s)，CDR(%s)，最新成交價錢(%s)：time(%s)", $opt['strategy']['refer'], $refer_hour['day_high'], $refer_hour['day_low'], $refer_hour['cdr'], $refer_hour['price'], time())];
            $refer_price = $JS->queryUsdtSymbolPrice($opt['strategy']['refer']);
            $remark_main['msg'][] = ['message' => sprintf("[%s]抓價錢資料：最新價錢(%s)：api-time(%s)：time(%s)", $opt['strategy']['refer'], $refer_price['price'], $refer_price['time'], time())];

$refer_k = $JS->queryUsdtSymbolKlinesHour($opt['strategy']['refer']);
$remark_main['msg'][] = ['message' => sprintf("[%s]抓1H資料：1H最高(%s)，1H最低(%s)，CDR(%s)：time(%s)", $opt['strategy']['refer'], $refer_k['high'], $refer_k['low'], $refer_k['cdr'], time())];
// print_r($refer_k);

            // 幣種資訊 & 24hour資訊
            $symbols = $JS->mergeUsdtSymbols24HourInfo();// 預讀Symbols清單產生緩存

            // 公式前防呆預設值
            (!isset($formula['one_sub']))? $formula['one_sub'] = 60000 : null;
            (!isset($formula['one_div']))? $formula['one_div'] = 60000 : null;
            (!isset($formula['a_min']))? $formula['a_min'] = 1 : null;
            (!isset($formula['a_max']))? $formula['a_max'] = 30 : null;
            (!isset($formula['two_refer']))? $formula['two_refer'] = 1.02 : null;
            (!isset($formula['three_refer']))? $formula['three_refer'] = 0.5 : null;
            (!isset($formula['three_add_where']))? $formula['three_add_where'] = 60000 : null;
            // (!isset($formula['three_sub_where']))? $formula['three_sub_where'] = 60000 : null;
            (!isset($formula['items']))? $formula['items'] = 3 : null;
            (!isset($formula['x_min']))? $formula['x_min'] = 1 : null;
            (!!isset($formula['x_max']))? $formula['x_max'] = 5 : null;
            (!isset($formula['prime_buy']))? $formula['prime_buy'] = 1.05 : null;
            (!isset($formula['prime_sell']))? $formula['prime_sell'] = 1.1 : null;
            (!isset($formula['reverse']))? $formula['reverse'] = 1.1 : null;
            // 忽略
            (!isset($trade['pass_min']))? $trade['pass_min'] = 100 : null;
            (!isset($trade['pass_max']))? $trade['pass_max'] = 999999999999 : null;
            (!isset($trade['min']))? $trade['min'] = 50000 : null;
            (!isset($trade['max']))? $trade['max'] = 4000000 : null;
            (!isset($trade['dynamically']))? $trade['dynamically'] = '250_900' : null;

            # 開倉判斷用公式參數計算
            // $refer_hour['cdr'] = -5;// 空
            // $refer_hour['cdr'] = 5;// 多
            // $refer_price['price'] = 5000;// 多
            // $refer_price['price'] = 100000;// 空
            // 2024-05-11 Line 調整新策略第二版本
            // (參考幣(BTC)目前價 - 60000) / 60000 = A : 取絕對值,介於1-30
            $openA = abs( ( $refer_price['price'] - $formula['one_sub'] ) / $formula['one_div'] );
            ( $openA <= $formula['a_min'] )? $openA = $formula['a_min'] : null;
            ( $openA >= $formula['a_max'] )? $openA = $formula['a_max'] : null;

            // A * ([1.02]^A) = B
            $openB = $openA * ( pow( $formula['two_refer'], $openA ) );

// 2024-05-12 line說公式錯了改
if ( $refer_price['price'] > $formula['three_add_where'] ) {
    // [ (24h最大值 - 24h最小值) * (1 + (B / 100)) * 0.5 ] + 24h最小值 = C : 參考幣(BTC)目前價 高於[60000] : 1 + (B / 100)
    $openC = ( ( $refer_k['high'] - $refer_k['low'] ) * ( 1 + ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_k['low'];
} else {
    // [ (24h最大值 - 24h最小值) * (1 - (B / 100)) * 0.5 ] + 24h最小值 = C : 參考幣(BTC)目前價 低於[60000] : 1 - (B / 100)
    $openC = ( ( $refer_k['high'] - $refer_k['low'] ) * ( 1 - ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_k['low'];
}
// echo 'A:', $openA, 'B:', $openB, 'C:', $openC;
$remark_main['msg'][] = ['message' => sprintf("一小時資料: A(%s), B(%s), C(%s)", $openA, $openB, $openC)];

if ( $openC > $refer_price['price'] ) {
    if ( $refer_hour['cdr'] > 0) {
        // C > Btc, Btc CDR > 0 做多前三
        $remark_main['msg'][] = ['message' => sprintf("一小時資料-C(%s) 大於 目前價格(%s):CDR(%s)正向：左下：做多前三：獲利%s％：time(%s)", $openC, $refer_price['price'], $refer_hour['cdr'], '?%', time())];

    } else {
        // C > Btc, Btc CDR < 0 不動作
        $remark_main['msg'][] = ['message' => sprintf("一小時資料-C(%s) 大於 目前價格(%s):CDR(%s)負向：右下：不動作：time(%s)", $openC, $refer_price['price'], $refer_hour['cdr'], time())];
    }
} else {
    if ( $refer_hour['cdr'] > 0) {
        // C < Btc, Btc CDR > 0 不動作
        $remark_main['msg'][] = ['message' => sprintf("一小時資料-C(%s) 小於 目前價格(%s):CDR(%s)正向：左上：不動作：time(%s)", $openC, $refer_price['price'], $refer_hour['cdr'], time())];
    } else {
        // C < Btc, Btc CDR < 0 做空後三
        $remark_main['msg'][] = ['message' => sprintf("一小時資料-C(%s) 小於 目前價格(%s):CDR(%s)負向：右上：做空後三：獲利%s％：time(%s)", $openC, $refer_price['price'], $refer_hour['cdr'], '?%', time())];
    }
}

if ( $openC > $refer_price['price'] ) {
    if ( $refer_k['cdr'] > 0) {
        // C > Btc, Btc CDR > 0 做多前三
        $remark_main['msg'][] = ['message' => sprintf("一小時資料-C(%s) 大於 目前價格(%s):一小時資料-CDR(%s)正向：左下：做多前三：獲利%s％：time(%s)", $openC, $refer_price['price'], $refer_k['cdr'], '?%', time())];

    } else {
        // C > Btc, Btc CDR < 0 不動作
        $remark_main['msg'][] = ['message' => sprintf("一小時資料-C(%s) 大於 目前價格(%s):一小時資料-CDR(%s)負向：右下：不動作：time(%s)", $openC, $refer_price['price'], $refer_k['cdr'], time())];
    }
} else {
    if ( $refer_k['cdr'] > 0) {
        // C < Btc, Btc CDR > 0 不動作
        $remark_main['msg'][] = ['message' => sprintf("一小時資料-C(%s) 小於 目前價格(%s):一小時資料-CDR(%s)正向：左上：不動作：time(%s)", $openC, $refer_price['price'], $refer_k['cdr'], time())];
    } else {
        // C < Btc, Btc CDR < 0 做空後三
        $remark_main['msg'][] = ['message' => sprintf("一小時資料-C(%s) 小於 目前價格(%s):一小時資料-CDR(%s)負向：右上：做空後三：獲利%s％：time(%s)", $openC, $refer_price['price'], $refer_k['cdr'], '?%', time())];
    }
}

            // 2024-05-12 line說公式錯了改
            if ( $refer_price['price'] > $formula['three_add_where'] ) {
                // [ (24h最大值 - 24h最小值) * (1 + (B / 100)) * 0.5 ] + 24h最小值 = C : 參考幣(BTC)目前價 高於[60000] : 1 + (B / 100)
                $openC = ( ( $refer_hour['day_high'] - $refer_hour['day_low'] ) * ( 1 + ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_hour['day_low'];
            } else {
                // [ (24h最大值 - 24h最小值) * (1 - (B / 100)) * 0.5 ] + 24h最小值 = C : 參考幣(BTC)目前價 低於[60000] : 1 - (B / 100)
                $openC = ( ( $refer_hour['day_high'] - $refer_hour['day_low'] ) * ( 1 - ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_hour['day_low'];
            }
            // echo 'A:', $openA, 'B:', $openB, 'C:', $openC;
            $remark_main['msg'][] = ['message' => sprintf("A(%s), B(%s), C(%s)", $openA, $openB, $openC)];

            # 浮動獲利％公式參數計算
            // 2024-05-13 16:18 酷奇鐵克：Justin.TMC 這個改成/200
            // 2024-05-13 09:07 酷奇鐵克：Justin.TMC (Current BTC - C)/100 = X，X介於1~5
            $refer_x = abs(($refer_price['price'] - $openC) / 200);// abs()絕對值，算出來最小1最大5
            // $refer_x = abs($refer_hour['cdr']);// abs()絕對值，算出來最小1最大5
            ( $refer_x <= $formula['x_min'] )? $refer_x = $formula['x_min'] : null;
            ( $refer_x >= $formula['x_max'] )? $refer_x = $formula['x_max'] : null;
            // 浮動獲利%
            // 做多 Y = X * (1.05^X) * 10
            $refer_buy_profit = intval($refer_x * pow($formula['prime_buy'], $refer_x) * 10);// intval()取整數
            // 做空 Y = X * (1.1^X) * 10
            $refer_sell_profit = intval($refer_x * pow($formula['prime_sell'], $refer_x) * 10);// intval()取整數
            $remark_main['msg'][] = ['message' => sprintf("X(%s), 多獲利(%s)％, 空獲利(%s)％", $refer_x, $refer_buy_profit, $refer_sell_profit)];

            // if ( $openC > $refer_hour['price'] ) {
            if ( $openC > $refer_price['price'] ) {
                if ( $refer_hour['cdr'] > 0) {
                    // C > Btc, Btc CDR > 0 做多前三
                    $this->message('1:C > Btc, Btc CDR > 0 做多前三');
                    $side = 'BUY';
                    $sort_symbols = array_slice($symbols, 0, $formula['items']);// 取前三個元素
                    $refer_profit = $refer_buy_profit;

                    $remark_main['msg'][] = ['message' => sprintf("C(%s) 大於 目前價格(%s):CDR(%s)正向：左下：做多前三：獲利%s％：time(%s)", $openC, $refer_price['price'], $refer_hour['cdr'], $refer_profit, time())];

                } else {
                    // C > Btc, Btc CDR < 0 不動作
                    $this->message('2:C > Btc, Btc CDR < 0 不動作');

                    $remark_main['msg'][] = ['message' => sprintf("C(%s) 大於 目前價格(%s):CDR(%s)負向：右下：不動作：time(%s)", $openC, $refer_price['price'], $refer_hour['cdr'], time())];
                    $data = [
                        'target_id' => $cron_data->id,
                        'crypto' => $refer_hour['symbol'],
                        'side' => 'PAUSE',
                        'way' => 2,
                        'round' => 1,
                        'leverage' => $cron_data->leverage,
                        'value' => $cron_data->value,
                        'cdr' => $refer_hour['cdr'],
                        'price' => $refer_price['price'],
                        'day_high' => $refer_hour['day_high'],
                        'day_low' => $refer_hour['day_low'],
                        'remark' => json_encode($remark_main),
                    ];
                    $Target = CryptoTargetLog::create($data);
                }
            } else {
                if ( $refer_hour['cdr'] > 0) {
                    // C < Btc, Btc CDR > 0 不動作
                    $this->message('3:C < Btc, Btc CDR > 0 不動作');

                    $remark_main['msg'][] = ['message' => sprintf("C(%s) 小於 目前價格(%s):CDR(%s)正向：左上：不動作：time(%s)", $openC, $refer_price['price'], $refer_hour['cdr'], time())];
                    $data = [
                        'target_id' => $cron_data->id,
                        'crypto' => $refer_hour['symbol'],
                        'side' => 'PAUSE',
                        'way' => 2,
                        'round' => 1,
                        'leverage' => $cron_data->leverage,
                        'value' => $cron_data->value,
                        'cdr' => $refer_hour['cdr'],
                        'price' => $refer_price['price'],
                        'day_high' => $refer_hour['day_high'],
                        'day_low' => $refer_hour['day_low'],
                        'remark' => json_encode($remark_main),
                    ];
                    $Target = CryptoTargetLog::create($data);
                } else {
                    // C < Btc, Btc CDR < 0 做空後三
                    $this->message('4:C < Btc, Btc CDR < 0 做空後三');
                    $side = 'SELL';
                    $sort_symbols = array_slice($symbols, (0 - $formula['items']));// 取後三個元素
                    $refer_profit = $refer_sell_profit;

                    $remark_main['msg'][] = ['message' => sprintf("C(%s) 小於 目前價格(%s):CDR(%s)負向：右上：做空後三：獲利%s％：time(%s)", $openC, $refer_price['price'], $refer_hour['cdr'], $refer_profit, time())];
                }
            }

            // 逆轉比對條件，放這邊是因為不需要重複計算
            $reverse_where = intval(pow($formula['reverse'], $refer_x) * 28);

            // 目標回圈
            if ( isset($sort_symbols) && count($sort_symbols) >= 1 ) {
                foreach ($sort_symbols as $key=>$sort) {
                    // print_r($sort);break;
                    $remark = $remark_main;// 主備註延續
                    $remark['refer'] = ['crypto'=> $refer_hour['symbol'], 'cdr' => $refer_hour['cdr'], 'x' => $refer_x];
                    $remark['where'] = ['buy_profit' => $refer_buy_profit, 'sell_profit' => $refer_sell_profit, 'stop' => $cron_data->stop];
                    $remark['msg'][] = ( $side == 'BUY' )? ['message' => sprintf("[%s]前三排名第%d名", $sort['symbol'], $key + 1)] : ['message' => sprintf("[%s]後三排名第%d名", $sort['symbol'], abs($key - 3))];

                    // 14:45 酷奇鐵克：Justin.TMC 把做多的反轉條件改成這個
                    // 14:46 酷奇鐵克：Justin.TMC (最大值-最小值）/最小值- CDR >5%，則做多反轉
                    // 14:46 酷奇鐵克：Justin.TMC 該幣種(最大值-最小值）/最小值- 該幣種CDR >5%，則做多反轉
                    // 14:46 酷奇鐵克：Justin.TMC 做空造舊
                    // 多空反轉
                    $symbol_side = $side;
                    if ( $side == 'BUY' ) {
                        // 多的反轉條件
                        // | ((該幣24h最大 - 該幣24h最小) / 該幣24h最小) - 該幣CDR |  > 5%
                        $reverse_buy = abs(( ( $sort['day_high'] - $sort['day_low'] ) / $sort['day_low'] ) - $sort['cdr']);
                        // $reverse_buy = 1;
                        $remark['msg'][] = ['message' => sprintf("做多反轉條件：[ ( 該幣24h最大(%s) - 該幣24h最小(%s) ) / 該幣24h最小(%s) ] - 該幣CDR(%s) = %s％：大於5％才反轉", $sort['day_high'], $sort['day_low'], $sort['day_low'], $sort['cdr'], $reverse_buy)];
                        if ( $reverse_buy > 5 ) {
                            $symbol_side = 'SELL';
                            $refer_profit = $refer_sell_profit;
                            $remark['msg'][] = ['message' => sprintf("反轉：%s to %s：獲益%s％", $side, $symbol_side, $refer_profit)];
                        } else {
                            $remark['msg'][] = ['message' => sprintf("不反轉：%s to %s：獲益%s％", $side, $symbol_side, $refer_profit)];
                        }
                    } else {
                        // 空的反轉條件
                        // | 該幣[CDR] - BTC[cdr] | >= 1.1^X * 28 (比對值放到迴圈外算不用一直重算)
                        $reverse_sell = abs($sort['cdr'] - $refer_hour['cdr']);
                        // $reverse_sell = 60;
                        $remark['msg'][] = ['message' => sprintf("做空反轉條件：｜ 該幣CDR(%s) - BTC-CDR(%s) ｜ = %s％：大於 1.1^%s * 28 = %s％才反轉", $sort['cdr'], $refer_hour['cdr'], $reverse_sell, $refer_x, $reverse_where)];
                        if ( $reverse_sell > $reverse_where ) {
                            // $remark['msg'][] = ['message' => sprintf("做空反轉條件：｜ 該幣CDR(%s) - BTC-CDR(%s) ｜ = %s", $sort['cdr'], $refer_hour['cdr'], $reverse_sell)];
                            $symbol_side = 'BUY';
                            $refer_profit = $refer_buy_profit;
                            $remark['msg'][] = ['message' => sprintf("反轉：%s to %s：獲益%s％", $side, $symbol_side, $refer_profit)];
                        } else {
                            $remark['msg'][] = ['message' => sprintf("不反轉：%s to %s：獲益%s％", $side, $symbol_side, $refer_profit)];
                        }
                    }

                    // 建立紀錄
                    $data = [
                        'target_id' => $cron_data->id,
                        'crypto' => $sort['symbol'],
                        'side' => $symbol_side,
                        'way' => 2,
                        'round' => 1,
                        'leverage' => $cron_data->leverage,
                        'value' => $cron_data->value,
                        'cdr' => $sort['cdr'],
                        'price' => $sort['price'],
                        'day_high' => $sort['day_high'],
                        'day_low' => $sort['day_low'],
                        'remark' => json_encode($remark),
                    ];
                    $Target = CryptoTargetLog::create($data);

                    // 限定策略二，止盈單計數第二次止盈後12小時才能再開單
                    $redisKey = sprintf($redis['profit_count']['key'], $sort['symbol']);
                    // $this->message('KEY：' . $redisKey);
                    // Cache::put($redisKey, 2, 60 * $redis['profit_count']['time']);
                    // Cache::pull($redisKey);// 清除
                    if ( Cache::has($redisKey) ) {
                        $count = Cache::get($redisKey);
                        if ( $count >= 2 ) {
                            $this->message('止盈二次未超過12小時：不開單');
                            $remark['msg'][] = ['message' => '止盈二次未超過12小時：不開單'];
                            $Target->remark = json_encode($remark);
                            $Target->save();
                            continue;    
                        }
                    }

                    // 確認交易對：未持單
                    // $modelLog = CryptoTargetLog::where('crypto', '=', $sort['symbol'])->where('contract', '=', true)->where('order_status', '!=', 'READY')->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->orderBy('id', 'desc');
                    // 改策略，有需要補單的狀態不進策略二需調整這段
                    $modelLog = CryptoTargetLog::where('crypto', '=', $sort['symbol'])->where('contract', '=', true)->where('order_status', '!=', 'READY')->orderBy('id', 'desc');
                    $logExecuted = $modelLog->exists();//->toSql();
                    // $logExecuted = true;
                    if ( $logExecuted ) {
                        $this->message('[' . $sort['symbol'] . ']查訂單資料：有');

                        $targetStatus = $modelLog->first();
                        // print_r($targetStatus);
                        if ( $targetStatus->profit_status == 'NEW' || $targetStatus->stop_status == 'NEW') {
                            // 線上有單
                            $remark['msg'][] = ['message' => '紀錄上該交易對查到有合約：不開單'];
                            $Target->remark = json_encode($remark);
                            $Target->save();
                            continue;    
                        }

                        if ( $targetStatus->profit_status == 'OVER' || $targetStatus->stop_status == 'FILLED') {
                            // 止損單
                            $remark['msg'][] = ['message' => '止損單等待補單：不開單'];
                            $Target->remark = json_encode($remark);
                            $Target->save();
                            continue;    
                        }
                        unset($targetStatus);
                    } else {
                        $this->message('[' . $sort['symbol'] . ']查訂單資料：無', 'warn');
                        $remark['msg'][] = ['message' => '紀錄上該交易對查無合約：能開單'];
                        $Target->remark = json_encode($remark);
                    }

                    // 查詢交易對掛單資料算平均
                    // $sort['symbol'] = 'BTCUSDT';
                    // $symbol_depth = $JS->queryUsdtSymbolDepth($sort['symbol']);// 查詢掛單價錢
                    // 查詢交易對成交量
                    $symbol_Trades = $JS->queryUsdtSymbolTrades($sort['symbol']);// 查詢成交量
                    // print_r($symbol_Trades);
                    // exit();
                    // 成交量不做單條件
                    if ( $symbol_Trades['totalAmountQty'] < $trade['pass_min'] || $symbol_Trades['totalAmountQty'] > $trade['pass_max'] ) {
                        $this->message('[' . $sort['symbol'] . ']成交量未達標：避開幣種');
                        $remark['msg'][] = ['message' => sprintf('「避開幣種」成交量%s，小於%s，大於%s：不做', $symbol_Trades['totalAmountQty'], $trade['pass_min'], $trade['pass_max'])];
                        $Target->remark = json_encode($remark);
                        $Target->save();
                        continue;
                    }
                    // 浮動價值
                    // $symbol_Trades['average_amount'] = 500;// 測試數值用
                    $dynValue = $JS->adjustValueDynamically($symbol_Trades['totalAmountQty'], $trade['min'], $trade['max'], $trade['dynamically']);
                    // 2024-05-13 09:15 酷奇鐵克：Justin.TMC 做空倉位，優化倉位成1單位* (1+X*10%),做多倉位，優化倉位成1單位* (1+X*5%)
                    if ( $symbol_side == 'BUY' ) {
                        // 做多倉位，優化倉位成1單位* (1+X*5%)
                        $newValue = (1 + ($refer_x * 0.05)) * $dynValue;
                    } else {
                        // 做空倉位，優化倉位成1單位* (1+X*10%)
                        $newValue = (1 + ($refer_x * 0.1)) * $dynValue;
                    }

                    $JS->setValue($newValue);
                    $Target->value = $newValue;
                    // 浮動價值備註
                    $remark['msg'][] = ['message' => sprintf("「浮動價值」24H成交額：%s，最小平均：%s，最大平均：%s，浮動價值：%s，多空加成後價值：%s，運算區間：%s", $symbol_Trades['totalAmountQty'], $trade['min'], $trade['max'], $dynValue, $newValue, $trade['dynamically'])];
                    $Target->remark = json_encode($remark);

                    // 購買合約設定
                    $symbol_hour = $JS->queryUsdtSymbol24Hour($sort['symbol']);// 查詢價錢整理數量
                    $JS->setSymbol($sort['symbol']);
                    $JS->setSide($symbol_side);
                    $JS->setMarginType($cron_data->margintype)->setLeverage($cron_data->leverage);
                    $m = $JS->sendMarginType();
                    $l = $JS->sendLeverage();

                    // 誤差設定
                    $JS->setQuantityMax($sort['maxMoveOrderLimit']);
                    $JS->setQuantityPrecision($sort['quantityPrecision']);
                    $JS->setPricePrecision($sort['pricePrecision']);

                    // $JS->setValue($cron_data->value);// 上面使用掛單平均值換算浮動價值
                    // $JS->setProfit($cron_data->profit)->setStop($cron_data->stop);// 排程的設定止損止盈％
                    $JS->setProfit($refer_profit)->setStop($cron_data->stop);// 參考CDR公式彈性止盈％，止損一樣看排程
                    $tmpQ = $JS->setFPrice($symbol_hour['price']);// 合約版客制設定
                    $Target->quantity = $tmpQ['quantity'];

                    $order_data = $JS->tidyMarketOrderApiData();// 市價整理
                    // $order_data = $JS->tidyLimitOrderApiData();// 現價整理
                    // print_r($order_data);
                    $Target->order_data = $order_data;

                    // 價錢精度紀錄做備註
                    $remark['msg'][] = ['message' => sprintf("「開單精準度」目標幣種最大交易量：%s(要乘槓桿)，單位精度：%s，價錢精度：%s，開倉估價：%s，開倉單位：%s，預估價值：%s", $sort['maxMoveOrderLimit'], $sort['quantityPrecision'], $sort['pricePrecision'], $symbol_hour['price'], $order_data['quantity'], $symbol_hour['price'] * $order_data['quantity'])];
                    $Target->remark = json_encode($remark);
                    // 除錯標記到購買合約跳離
                    if ($debug) {
                        $this->message('DEBUG模式：只跑過程不做訂單處理', 'question');
                        $Target->save();
                        continue;
                    }
                    $order_res = $JS->sendUsdtOrder();// 合約訂單
                    // $order_res = [
                    //     'orderId' => '20792535398',
                    //     'symbol' => 'TRBUSDT',
                    //     'side' => 'SELL',
                    //     'status' => 'NEW',
                    // ];    
                    $Target->order_response = $order_res;
                    // 錯誤紀錄
                    if ( isset($order_res['code']) ) {
                        $remark['msg'][] = ['message' => sprintf("送API發生錯誤：%s", $order_res['msg'])];
                        $Target->remark = json_encode($remark);
                    }
                    $Target->save();
                    if ( isset($order_res['orderId']) && !empty($order_res['orderId']) ) {
                        $Target->order_id = $order_res['orderId'];
                        $Target->order_status = $order_res['status'];
                        $Target->contract = true;
                        // $Target->profit_status = 'NEW';
                        // $Target->stop_status = 'NEW';
                        $Target->save();
                        // $usdtOrder = $JS->queryUsdtOrder('TRBUSDT', '20792535398');
                        $usdtOrder = $JS->queryUsdtOrder($order_res['symbol'], $order_res['orderId']);

                        // $JS->setSymbol($usdtOrder['symbol'])->setSide($usdtOrder['side']);
                        // $JS->setPrice($usdtOrder['avgPrice'])->setQuantity($usdtOrder['executedQty']);
                        $t = $JS->tidStopProfitData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);

                        $profit_data = $JS->tidyProfitMarketOrderApiData($sort['tickSize']);
                        $Target->profit_data = $profit_data;
                        $profit_res = $JS->sendUsdtProfit();// 止盈合約訂單
                        if ( isset($profit_res['code'] )) {
                            // 發生錯誤就在執行一次看看
                            $profit_res = $JS->sendUsdtProfit();// 止盈合約訂單
                        }
                        $Target->profit_response = $profit_res;
                        $Target->save();
                        if ( isset($profit_res['orderId']) && !empty($profit_res['orderId']) ) {
                            $Target->profit_id = $profit_res['orderId'];
                            $Target->profit_status = $profit_res['status'];
                        }

                        $stop_data = $JS->tidyStorMarketOrderApiData($sort['tickSize']);
                        $Target->stop_data = $stop_data;
                        $stop_res = $JS->sendUsdtStop();// 止損合約訂單
                        if ( isset($stop_res['code'] )) {
                            // 發生錯誤就在執行一次看看
                            $stop_res = $JS->sendUsdtStop();// 止損合約訂單
                        }
                        $Target->stop_response = $stop_res;
                        $Target->save();
                        if ( isset($stop_res['orderId']) && !empty($stop_res['orderId']) ) {
                            $Target->stop_id = $stop_res['orderId'];
                            $Target->stop_status = $stop_res['status'];
                        }
                    }
                    $Target->remark = json_encode($remark);
                    $Target->save();
                    unset($Target);
                    // continue;
                    // break;
                }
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
