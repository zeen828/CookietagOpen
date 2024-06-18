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

class CryptoBinanceJustinHedging extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:justin-hedging
     *
     * @var string
     */
    protected $signature = 'crypto-binance:justin-hedging';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安:Justin-對沖消單(2024-05-29)';

    protected $strategy = '
    <b>對沖策略:</b><br/>
    1.每三十分鐘<br/>
    2-1.180分鐘3HＫ線最高最低達到現價1%<br/>
    2-2.360分鐘6HＫ線最高最低達到現價1.5%<br/>
    2-3.720分鐘12HＫ線最高最低達到現價2%<br/>
    (三種達成其一即可)<br/>
    3.參考交易對BTC獲取資料跟算公式資料<br/>
    4-1.開單判斷<br/>
    4-2.推力&拉力反向開單方向<br/>
    5.與開趨勢反向的關閉<br/>';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . ':開始', 'alert');

        // 變數整理
        $debug = env('BINANCE_DEBUG', true);// 除錯

        $conf = config('binance');
        $redis = [];// 緩存用
        $redis = $conf['redisKey'];
        $strategy = $conf['strategy']['2'];// 策略編號,看設定檔
        $opt = [];// 設定
        $formula = [];// 公式用變數
        $remark_main = [];// 主線備註

        $JS = new JustinUSDTStrategy();// Lib創建

        # 在策略時段
        $this->message('＃一、獲取排程設定資料', 'line');

        $now = Carbon::now()->tz('Asia/Taipei');
        // $time = $now->format('H:i:s');
        $this->message('#現在日期時間:' . $now);
        // $this->message('#現在時間:' . $time);

        # 任務時段
        $CronDatas = $JS->QueryHedgingTasks();
        if ( $CronDatas->isNotEmpty() ) {
            $this->message('#獲取排程設定資料:有', 'warn');

            $remark_main = [];
            // $remark_main['remark'] = '對沖';
            $remark_main['msg'][] = ['message' => $this->strategy];
            $remark_main['msg'][] = ['message' => '「對沖」:排程時段'];
            foreach ( $CronDatas as $fck=>$cron_data ) {
                // print_r($cron_data);

                # 間隔十分鐘才能執行一次
                // $runKey = sprintf($redis['run_hedging']['key'],  $cron_data->id);
                // $runKeyTime = $redis['run_hedging']['time'];
                // $this->message('間隔三十分鐘Key: ' . $runKey);
                // if ( $debug ) {
                //     $this->message('DEBUG模式:開啟', 'question');
                //     Cache::pull($runKey);// 清除
                // }
                // if ( Cache::has($runKey) ) {
                //     // 未超過9分鍾
                //     $at = Cache::get($runKey);
                //     $this->message('時間間隔太短上次建立時間:' . $at, 'error');
                //     break;
                // }
                // Cache::put($runKey, $now, $runKeyTime);// 更新緩存9分鐘

                $this->message('＃二、變數調整', 'line');

                // 從策略轉換出變數
                $opt['strategy'] = $cron_data->strategy;// 轉換策略
                // print_r($opt);
                $formula = $opt['strategy']['formula'];// 獨立出公式用變數
                // print_r($formula);
                $remark = $remark_main;

                // 公式前防呆預設值
                (!isset($formula['one_sub']))? $formula['one_sub'] = 60000 : null;
                (!isset($formula['one_div']))? $formula['one_div'] = 60000 : null;
                (!isset($formula['a_min']))? $formula['a_min'] = 1 : null;
                (!isset($formula['a_max']))? $formula['a_max'] = 30 : null;
                (!isset($formula['two_refer']))? $formula['two_refer'] = 1.02 : null;
                (!isset($formula['three_refer']))? $formula['three_refer'] = 0.5 : null;
                (!isset($formula['three_add_where']))? $formula['three_add_where'] = 60000 : null;

                // BTC查詢api的價值
                $refer_price = $JS->queryUsdtSymbolPrice($opt['strategy']['refer']);
                // print_r($refer_price);
                $remark['msg'][] = ['message' => sprintf('「%s」抓價錢資料:現價(%s), api-time(%s), time(%s)', $opt['strategy']['refer'], $refer_price['price'], $refer_price['time'], time())];

                // BTC查詢api的3小時K線
                $refer_3hk = $JS->queryUsdtSymbolHourKlinesHour($opt['strategy']['refer'], 3);
                // print_r($refer_3hk);
                $remark['msg'][] = ['message' => sprintf('「%s」抓 3H資料: 3H開盤(%s), 3H最高(%s), 3H最低(%s), 3H收盤(%s), 3H-CDR(%s), time(%s)', $opt['strategy']['refer'], $refer_3hk['open'], $refer_3hk['high'], $refer_3hk['low'], $refer_3hk['close'], $refer_3hk['cdr'], time())];

                // BTC查詢api的6小時K線
                $refer_6hk = $JS->queryUsdtSymbolHourKlinesHour($opt['strategy']['refer'], 6);
                // print_r($refer_6hk);
                $remark['msg'][] = ['message' => sprintf('「%s」抓 6H資料: 6H開盤(%s), 6H最高(%s), 6H最低(%s), 6H收盤(%s), 6H-CDR(%s), time(%s)', $opt['strategy']['refer'], $refer_6hk['open'], $refer_6hk['high'], $refer_6hk['low'], $refer_6hk['close'], $refer_6hk['cdr'], time())];

                // BTC查詢api的12小時K線
                $refer_12hk = $JS->queryUsdtSymbolHourKlinesHour($opt['strategy']['refer'], 12);
                // print_r($refer_12hk);
                $remark['msg'][] = ['message' => sprintf('「%s」抓 12H資料: 12H開盤(%s), 12H最高(%s), 12H最低(%s), 12H收盤(%s), 12H-CDR(%s), time(%s)', $opt['strategy']['refer'], $refer_12hk['open'], $refer_12hk['high'], $refer_12hk['low'], $refer_12hk['close'], $refer_12hk['cdr'], time())];

                $this->message('＃三、漲幅判斷(180m,3h)', 'line');
                // 震幅
                $amplitude_3h = abs($refer_3hk['high'] - $refer_3hk['low']);
                $amplitude_3h_where = $refer_price['price'] * 0.01;
                $this->message('＃三、漲幅判斷(360m,6h)', 'line');
                // 震幅
                $amplitude_6h = abs($refer_6hk['high'] - $refer_6hk['low']);
                $amplitude_6h_where = $refer_price['price'] * 0.015;
                $this->message('＃三、漲幅判斷(720m,12h)', 'line');
                // 震幅
                $amplitude_12h = abs($refer_12hk['high'] - $refer_12hk['low']);
                $amplitude_12h_where = $refer_price['price'] * 0.02;
                if ( $amplitude_3h < $amplitude_3h_where && $amplitude_6h < $amplitude_6h_where && $amplitude_12h < $amplitude_12h_where ) {

                    break;
                } else {

                }

                // if ( $amplitude_3h < $amplitude_3h_where ) {
                //     // 未滿足條件不執行
                //     $msg = sprintf('<span class="label-info">「對沖-條件」</span>:[%s]未滿足漲幅(%s)達現價(%s)1％(%s)條件不執行對沖', $opt['strategy']['refer'], $amplitude_3h, $refer_price['price'], $amplitude_3h_where);

                //     $this->message($msg, 'warn');
                //     Log::info($msg);
                //     break;
                // } else {
                //     $msg = sprintf('<span class="label-info">「對沖-條件」</span>:[%s]滿足漲幅(%s)達現價(%s)1％(%s)條件執行對沖', $opt['strategy']['refer'], $amplitude_3h, $refer_price['price'], $amplitude_3h_where);

                //     $this->message($msg, 'warn');
                //     Log::info($msg);

                //     $remark['msg'][] = ['message' => $msg];
                // }

                // if ( $amplitude_6h < $amplitude_6h_where ) {
                //     // 未滿足條件不執行
                //     $msg = sprintf('<span class="label-info">「對沖-條件」</span>:[%s]未滿足漲幅(%s)達現價(%s)1.5％(%s)條件不執行對沖', $opt['strategy']['refer'], $amplitude_6h, $refer_price['price'], $amplitude_6h_where);

                //     $this->message($msg, 'warn');
                //     Log::info($msg);
                //     break;
                // } else {
                //     $msg = sprintf('<span class="label-info">「對沖-條件」</span>:[%s]滿足漲幅(%s)達現價(%s)1.5％(%s)條件執行對沖', $opt['strategy']['refer'], $amplitude_6h, $refer_price['price'], $amplitude_6h_where);

                //     $this->message($msg, 'warn');
                //     Log::info($msg);

                //     $remark['msg'][] = ['message' => $msg];
                // }

                // if ( $amplitude_12h < $amplitude_12h_where ) {
                //     // 未滿足條件不執行
                //     $msg = sprintf('<span class="label-info">「對沖-條件」</span>:[%s]未滿足漲幅(%s)達現價(%s)2％(%s)條件不執行對沖', $opt['strategy']['refer'], $amplitude_12h, $refer_price['price'], $amplitude_12h_where);

                //     $this->message($msg, 'warn');
                //     Log::info($msg);
                //     break;
                // } else {
                //     $msg = sprintf('<span class="label-info">「對沖-條件」</span>:[%s]滿足漲幅(%s)達現價(%s)2％(%s)條件執行對沖', $opt['strategy']['refer'], $amplitude_12h, $refer_price['price'], $amplitude_12h_where);

                //     $this->message($msg, 'warn');
                //     Log::info($msg);

                //     $remark['msg'][] = ['message' => $msg];
                // }

                $this->message('＃四、公式驗算', 'line');
                // BTC查詢api的CRD
                $refer_hour = $JS->queryUsdtSymbol24Hour($opt['strategy']['refer']);
                // print_r($refer_hour);
                $remark['msg'][] = ['message' => sprintf('「%s」抓24H資料:24H開盤(X),24H最高(%s),24H最低(%s),24H收盤(X),24H-CDR(%s),最新成交價(%s),time(%s)', $opt['strategy']['refer'], $refer_hour['day_high'], $refer_hour['day_low'], $refer_hour['cdr'], $refer_hour['price'], time())];

                // BTC查詢api的1小時K線
                $refer_1hk = $JS->queryUsdtSymbolMinuteKlinesHour($opt['strategy']['refer'], 1);
                // print_r($refer_1hk);
                $remark['msg'][] = ['message' => sprintf('「%s」抓 1H資料: 1H開盤(%s), 1H最高(%s), 1H最低(%s), 1H收盤(%s), 1H-CDR(%s),time(%s)', $opt['strategy']['refer'], $refer_1hk['open'], $refer_1hk['high'], $refer_1hk['low'], $refer_1hk['close'], $refer_1hk['cdr'], time())];

                # 開倉判斷用公式參數計算
                // 2024-05-11 Line 調整新策略第二版本
                // ( 參考幣(BTC)目前價 - 60000 ) / 60000 = A : 取絕對值,介於1-30
                $open_a = abs( ( $refer_price['price'] - $formula['one_sub'] ) / $formula['one_div'] );
                ( $open_a <= $formula['a_min'] )? $open_a = $formula['a_min'] : null;
                ( $open_a >= $formula['a_max'] )? $open_a = $formula['a_max'] : null;
                $remark['msg'][] = ['message' => sprintf('「對沖-公式」:| ( [%s]現價(%s) - %s ) / %s ) | = A(%s), A介於%s~%s', $opt['strategy']['refer'], $refer_price['price'], $formula['one_sub'], $formula['one_div'], $open_a, $formula['a_min'], $formula['a_max'] )];

                // A * ( 1.02^A ) = B
                $open_b = $open_a * ( pow( $formula['two_refer'], $open_a ) );
                $remark['msg'][] = ['message' => sprintf('「對沖-公式」:A(%s) * ( %s^A(%s) ) = B(%s)', $open_a, $formula['two_refer'], $open_a, $open_b)];

                // 2024-05-12 line說公式錯了改
                if ( $refer_price['price'] > $formula['three_add_where'] ) {
                    // [ ( 24H最高 - 24H最低) * (1 + (B / 100)) * 0.5 ] + 24H最低 = C : 參考幣(BTC)目前價 高於[60000] : 1 + (B / 100)
                    // 24C
                    $open_24c = ( ( $refer_hour['day_high'] - $refer_hour['day_low'] ) * ( 1 + ( $open_b / 100 ) ) * $formula['three_refer'] ) + $refer_hour['day_low'];
                    $remark['msg'][] = ['message' => sprintf('「對沖-公式」:[ ( 24H最高(%s) - 24H最低(%s) ) * ( 1 + ( B(%s) / 100)) * %s ] + 24H最低(%s) = 24-C(%s)', $refer_hour['day_high'], $refer_hour['day_low'], $open_b, $formula['three_refer'], $refer_hour['day_low'], $open_24c)];
                    // 1C
                    $open_1c = ( ( $refer_1hk['high'] - $refer_1hk['low'] ) * ( 1 + ( $open_b / 100 ) ) * $formula['three_refer'] ) + $refer_1hk['low'];
                    $remark['msg'][] = ['message' => sprintf('「對沖-公式」:[ ( 1H最高(%s) - 1H最低(%s) ) * ( 1 + ( B(%s) / 100)) * %s ] + 1H最低(%s) = 1-C(%s)', $refer_1hk['high'], $refer_1hk['low'], $open_b, $formula['three_refer'], $refer_1hk['low'], $open_1c)];
                } else {
                    // [ (24H最高 - 24H最低) * (1 - (B / 100)) * 0.5 ] + 24H最低 = C : 參考幣(BTC)目前價 低於[60000] : 1 - (B / 100)
                    // 24C
                    $open_24c = ( ( $refer_hour['day_high'] - $refer_hour['day_low'] ) * ( 1 - ( $open_b / 100 ) ) * $formula['three_refer'] ) + $refer_hour['day_low'];
                    $remark['msg'][] = ['message' => sprintf('「對沖-公式」:[ ( 24H最高(%s) - 24H最低(%s) ) * ( 1 - ( B(%s) / 100)) * %s ] + 24H最低(%s) = 24-C(%s)', $refer_hour['day_high'], $refer_hour['day_low'], $open_b, $formula['three_refer'], $refer_hour['day_low'], $open_24c)];
                    // 1C
                    $open_1c = ( ( $refer_1hk['high'] - $refer_1hk['low'] ) * ( 1 - ( $open_b / 100 ) ) * $formula['three_refer'] ) + $refer_1hk['low'];
                    $remark['msg'][] = ['message' => sprintf('「對沖-公式」:[ ( 1H最高(%s) - 1H最低(%s) ) * ( 1 - ( B(%s) / 100)) * %s ] + 1H最低(%s) = 1-C(%s)', $refer_1hk['high'], $refer_1hk['low'], $open_b, $formula['three_refer'], $refer_1hk['low'], $open_1c)];
                }

                // 推力&拉力
                // 推力&拉力 = [(現價 - 1H開盤) - (1C - 現價)]
                $pull_where = (($refer_price['price'] - $refer_1hk['open']) - ($open_1c - $refer_price['price']));
                $remark['msg'][] = ['message' => sprintf('「公式」:推拉力(%s) = [現價(%s) - 1h開盤(%s)] - [1C(%s) - 現價(%s)]', $pull_where, $refer_price['price'], $refer_1hk['open'], $open_1c, $refer_price['price'])];

                // 測試用
                if ( $debug ) {
                    // $refer_hour['cdr'] = -5;// 空
                    // $refer_hour['cdr'] = 5;// 多
                    // $cdr = -5;// 空
                    // $cdr = 5;// 多
                    // $refer_price['price'] = 5000;// 多
                    // $refer_price['price'] = 100000;// 空
                }

                $this->message('＃五、象限判斷', 'line');
                // 策略二開單判定
                if ( $refer_price['price'] > $open_24c ) {
                    if ( $refer_1hk['cdr'] < 0) {
                        // C < Btc, Btc CDR < 0 做空後三
                        $this->message('1:現價 > 24-C, 1-CDR < 0(空): 做空後三');
                        $open_side = 'SELL';// 開單方向
                        $reverse_side = 'BUY';// 開單反向

                        $remark['msg'][] = ['message' => sprintf('<span class="label-info">「對沖-策略」</span>:1.現價(%s) ＞ 24-C(%s), 1-CDR(%s) ＜ 0(空):<span class="label-danger">做空</span>', $refer_price['price'], $open_24c, $refer_1hk['cdr'])];

                        // 推拉力反向開單
                        // 空反轉 推力&拉力 > 0 && 現價 介於 1C~24C
                        if ( $pull_where > 0 && $refer_price['price'] >= min($open_1c, $open_24c) && $refer_price['price'] <= max($open_1c, $open_24c) ) {
                            $this->message('反向');
                            $open_side = 'BUY';// 開單方向
                            $reverse_side = 'SELL';// 開單反向

                            $answer_str = '反向<span class="label-success">做多</span>';
                        } else {
                            $answer_str = '不反向';
                        }
                        $remark['msg'][] = ['message' => sprintf('「對沖-策略-反向」:1-2.拉力(%s), 現價(%s)介於1-C(%s)~24-C(%s): %s', $pull_where, $refer_price['price'], $open_1c, $open_24c, $answer_str)];
                        unset($answer_str);

                        // 逆向關單
                        $this->message('逆向關單(多)');
                        $closeTargets = CryptoTargetLog::where('side', '=', $reverse_side)->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                        if ( $closeTargets->isNotEmpty() ) {
                            $this->message('逆向關單(多):有資料');
                            foreach ( $closeTargets as $mstK=>$closeTarget ) {
                                $JS->CloseUsdtOrderUpdateModel($closeTarget, $remark['msg']);
                                // $this->closeModelUsdtOrder($closeTarget, $remark['msg']);
                            }
                        }
                    } else{
                        // C < Btc, Btc CDR > 0 不動作
                        $this->message('2:現價 > 24-C, 1-CDR > 0(多): 不動作');
                        $open_side = 'BUY';// 開單方向
                        $reverse_side = 'SELL';// 開單反向

                        $remark['msg'][] = ['message' => sprintf('<span class="label-info">「對沖-策略」</span>:2.現價(%s) ＞ 24-C(%s), 1-CDR(%s) ＞ 0(多):<span class="label-warning">不動作</span>', $refer_price['price'], $open_24c, $refer_1hk['cdr'])];

                        // 推拉力反向開單
                        // 多反轉 推力&拉力 < 0 && 現價 介於 1C~24C
                        if ( $pull_where < 0 && $refer_price['price'] >= min($open_1c, $open_24c) && $refer_price['price'] <= max($open_1c, $open_24c) ) {
                            $this->message('反向');
                            $open_side = 'SELL';// 開單方向
                            $reverse_side = 'BUY';// 開單反向

                            $answer_str = '反向<span class="label-danger">做空</span>';
                        } else {
                            $answer_str = '不反向';
                        }
                        $remark['msg'][] = ['message' => sprintf('「對沖-策略-反向」:2-2.推力(%s), 現價(%s)介於1-C(%s)~24-C(%s): %s', $pull_where, $refer_price['price'], $open_1c, $open_24c, $answer_str)];
                        unset($answer_str);

                        // 逆向關單
                        $this->message('逆向關單(空)');
                        $closeTargets = CryptoTargetLog::where('side', '=', $reverse_side)->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                        if ( $closeTargets->isNotEmpty() ) {
                            $this->message('逆向關單(空):有資料');
                            foreach ( $closeTargets as $mbtK=>$closeTarget ) {
                                $JS->CloseUsdtOrderUpdateModel($closeTarget, $remark['msg']);
                                // $this->closeModelUsdtOrder($closeTarget, $remark['msg']);
                            }
                        }
                    }
                } else {
                    if ( $refer_1hk['cdr'] > 0) {
                        // C > Btc, Btc CDR > 0 做多前三
                        $this->message('3:現價 < 24-C, 1-CDR > 0(多): 做多前三');
                        $open_side = 'BUY';// 開單方向
                        $reverse_side = 'SELL';// 開單反向

                        $remark['msg'][] = ['message' => sprintf('<span class="label-info">「對沖-策略」</span>:3.現價(%s) ＜ 24-C(%s), 1-CDR(%s) ＞ 0(多):<span class="label-success">做多</span>', $refer_price['price'], $open_24c, $refer_1hk['cdr'])];

                        // 推拉力反向開單
                        if ( $pull_where < 0 && $refer_price['price'] >= min($open_1c, $open_24c) && $refer_price['price'] <= max($open_1c, $open_24c) ) {
                            $this->message('反向');
                            $open_side = 'SELL';// 開單方向
                            $reverse_side = 'BUY';// 開單反向

                            $answer_str = '反向<span class="label-danger">做空</span>';
                        } else {
                            $answer_str = '不反向';
                        }
                        $remark['msg'][] = ['message' => sprintf('「對沖-策略-反向」:3-2.推力(%s), 現價(%s)介於1-C(%s)~24-C(%s): %s', $pull_where, $refer_price['price'], $open_1c, $open_24c, $answer_str)];
                        unset($answer_str);

                        // 逆向關單
                        $this->message('逆向關單(空)');
                        $closeTargets = CryptoTargetLog::where('side', '=', $reverse_side)->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                        if ( $closeTargets->isNotEmpty() ) {
                            $this->message('逆向關單(空):有資料');
                            foreach ( $closeTargets as $mbtK=>$closeTarget ) {
                                $JS->CloseUsdtOrderUpdateModel($closeTarget, $remark['msg']);
                                // $this->closeModelUsdtOrder($closeTarget, $remark['msg']);
                            }
                        }
                    } else{
                        // C > Btc, Btc CDR < 0 不動作
                        $this->message('4:現價 < 24-C, 1-CDR < 0(空): 不動作');
                        $open_side = 'SELL';// 開單方向
                        $reverse_side = 'BUY';// 開單反向

                        $remark['msg'][] = ['message' => sprintf('<span class="label-info">「對沖-策略」</span>:4.現價(%s) ＜ 24-C(%s), 1-CDR(%s) ＜ 0(空):<span class="label-warning">不動作</span>', $refer_price['price'], $open_24c, $refer_1hk['cdr'])];

                        // 推拉力反向開單
                        if ( $pull_where > 0 && $refer_price['price'] >= min($open_1c, $open_24c) && $refer_price['price'] <= max($open_1c, $open_24c) ) {
                            $this->message('反向');
                            $open_side = 'BUY';// 開單方向
                            $reverse_side = 'SELL';// 開單反向

                            $answer_str = '反向<span class="label-success">做多</span>';
                        } else {
                            $answer_str = '不反向';
                        }
                        $remark['msg'][] = ['message' => sprintf('「對沖-策略-反向」:4-2.拉力(%s), 現價(%s)介於1-C(%s)~24-C(%s): %s', $pull_where, $refer_price['price'], $open_1c, $open_24c, $answer_str)];
                        unset($answer_str);

                        // 逆向關單
                        $this->message('逆向關單(多)');
                        $closeTargets = CryptoTargetLog::where('side', '=', $reverse_side)->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                        if ( $closeTargets->isNotEmpty() ) {
                            $this->message('逆向關單(多):有資料');
                            foreach ( $closeTargets as $mstK=>$closeTarget ) {
                                $JS->CloseUsdtOrderUpdateModel($closeTarget, $remark['msg']);
                                // $this->closeModelUsdtOrder($closeTarget, $remark['msg']);
                            }
                        }
                    }
                }
                break;
            }
        } else {
            $this->message('#獲取排程設定資料:無', 'error');
        }

        $this->message('', 'newLine');
        $this->message($this->description . ':結束', 'alert');
    }

    public function closeModelUsdtOrder($Target, $MsgArray=[])
    {
        $debug = env('BINANCE_DEBUG', true);// 除錯
        $now = Carbon::now()->tz('Asia/Taipei');
        $conf = config('binance');
        $redis = [];// 緩存用
        $redis = $conf['redisKey'];

        $JS = new JustinUSDTStrategy();// Lib創建

        $remark = json_decode($Target->remark, true);
        // print_r($remark);
        $remark['remark'] = '對沖取消';
        // $remark['msg'][] = ['message' => $this->strategy];
        $remark['msg'] = array_merge($remark['msg'], $MsgArray);
        
        if ( !$debug ) {
            $closeStart = $JS->closeUsdtOrder($Target->symbol, $Target->order_id, $Target->profit_id, $Target->stop_id);
            if ( $closeStart == false ) {
                $remark['msg'][] = ['message' => sprintf('「對沖-取消」:幣安api取消失敗:TW-%s', $now)];
            }
        }
        $remark['msg'][] = ['message' => sprintf('「對沖-取消」:<span class="label-warning">訂單取消</span>:TW-%s', $now)];
        $Target->order_status = 'CANCELED';
        $Target->profit_status = 'CANCELED';
        $Target->stop_status = 'CANCELED';
        $Target->remark = json_encode($remark);
        $Target->save();

        $redisCountKey = sprintf($redis['canceled_count']['key'], $Target->symbol);
        $redisTimeKey = sprintf($redis['canceled_time']['key'], $Target->symbol);
        $time = $redis['canceled_count']['time'];
        // $this->message('KEY:' . $redisCountKey);
        // Cache::pull($redisCountKey);// 清除
        if ( Cache::has($redisCountKey) ) {
            $this->message('緩存:有');

            $count = Cache::get($redisCountKey);
            // var_dump($count);
            $count++;
            Cache::put($redisCountKey, $count, $time);
            Cache::put($redisTimeKey, time(), $time);
        } else {
            $this->message('緩存:無');

            $count = 1;
            Cache::put($redisCountKey, $count, $time);
            Cache::put($redisTimeKey, time(), $time);
        }

        return true;
    }

    // 自訂輸出,為了在Controller跑時不用刪除輸出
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
