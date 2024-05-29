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

class CryptoBinanceJustinStrategyThree extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:justin-strategy-three
     *
     * @var string
     */
    protected $signature = 'crypto-binance:justin-strategy-three';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安:Justin-策略三(2024-05-28)';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . ':開始', 'alert');

        // 變數整理
        $app = env('APP_NAME');
        $debug = env('BINANCE_DEBUG', true);// 除錯
        $envCloseStrategy = env('BINANCE_STRATEGY_TWO_CLOSE_DATA', false);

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
        // $CronDatas = CryptoTarget::where('start_time', '<=', $time)->where('end_time', '>', $time)->where('status' , '=', true)->get();
        $CronDatas = $JS->QueryStrategyTasks();
        if ( $CronDatas->isNotEmpty() ) {
            $this->message('#獲取排程設定資料:有', 'warn');

            $remark_main = [];
            $remark_main['remark'] = '策略二(3)';
            $remark_main['msg'][] = ['message' => '「策略二」:排程時段'];
            foreach ( $CronDatas as $fck=>$cron_data ) {
                // print_r($cron_data);

                # 間隔十分鐘才能執行一次
                $runKey = sprintf($redis['run_two']['key'],  $cron_data->id);
                $runKeyTime = $redis['run_two']['time'];
                $this->message('間隔十分鐘Key: ' . $runKey);
                if ( $debug ) {
                    $this->message('DEBUG模式:開啟', 'question');
                    Cache::pull($runKey);// 清除
                }
                if ( Cache::has($runKey) ) {
                    // 未超過9分鍾
                    $at = Cache::get($runKey);
                    $this->message('時間間隔太短上次建立時間:' . $at, 'error');
                    break;
                }
                Cache::put($runKey, $now, $runKeyTime);// 更新緩存9分鐘

                $this->message('＃二、變數調整', 'line');
                // 從策略轉換出變數
                $opt['strategy'] = $cron_data->strategy;// 轉換策略
                // print_r($opt);
                $formula = $opt['strategy']['formula'];// 獨立出公式用變數
                // print_r($formula);
                $trade = $opt['strategy']['trade'];// 交易量
                // print_r($trade);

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

                // BTC查詢api的CRD
                $refer_hour = $JS->queryUsdtSymbol24Hour($opt['strategy']['refer']);
                // print_r($refer_hour);
                $remark_main['msg'][] = ['message' => sprintf('「%s」抓24H資料:24H開盤(X),24H最高(%s),24H最低(%s),24H收盤(X),24H-CDR(%s),最新成交價(%s),time(%s)', $opt['strategy']['refer'], $refer_hour['day_high'], $refer_hour['day_low'], $refer_hour['cdr'], $refer_hour['price'], time())];
                $remark_main['data']['refer_hour'] = $refer_hour;

                $refer_1hk = $JS->queryUsdtSymbolKlinesHour($opt['strategy']['refer'], 1);
                // print_r($refer_1hk);
                $remark_main['msg'][] = ['message' => sprintf('「%s」抓 1H資料: 1H開盤(%s), 1H最高(%s), 1H最低(%s), 1H收盤(%s), 1H-CDR(%s),time(%s)', $opt['strategy']['refer'], $refer_1hk['open'], $refer_1hk['high'], $refer_1hk['low'], $refer_1hk['close'], $refer_1hk['cdr'], time())];
                $remark_main['data']['refer_1hk'] = $refer_1hk;

                $refer_price = $JS->queryUsdtSymbolPrice($opt['strategy']['refer']);
                // print_r($refer_price);
                $remark_main['msg'][] = ['message' => sprintf('「%s」抓價錢資料:最新價(%s),api-time(%s),time(%s)', $opt['strategy']['refer'], $refer_price['price'], $refer_price['time'], time())];
                $remark_main['data']['refer_price'] = $refer_price;

                # 開倉判斷用公式參數計算
                // 2024-05-11 Line 調整新策略第二版本
                // ( 參考幣(BTC)目前價 - 60000 ) / 60000 = A : 取絕對值,介於1-30
                $open_a = abs( ( $refer_price['price'] - $formula['one_sub'] ) / $formula['one_div'] );
                ( $open_a <= $formula['a_min'] )? $open_a = $formula['a_min'] : null;
                ( $open_a >= $formula['a_max'] )? $open_a = $formula['a_max'] : null;
                $remark_main['msg'][] = ['message' => sprintf('「公式」:| ( [%s]最新價(%s) - %s ) / %s ) | = A(%s), A介於%s~%s', $opt['strategy']['refer'], $refer_price['price'], $formula['one_sub'], $formula['one_div'], $open_a, $formula['a_min'], $formula['a_max'] )];

                // A * ( 1.02^A ) = B
                $open_b = $open_a * ( pow( $formula['two_refer'], $open_a ) );
                $remark_main['msg'][] = ['message' => sprintf('「公式」:A(%s) * ( %s^A(%s) ) = B(%s)', $open_a, $formula['two_refer'], $open_a, $open_b)];

                // 2024-05-12 line說公式錯了改
                if ( $refer_price['price'] > $formula['three_add_where'] ) {
                    // [ ( 24H最高 - 24H最低) * (1 + (B / 100)) * 0.5 ] + 24H最低 = C : 參考幣(BTC)目前價 高於[60000] : 1 + (B / 100)
                    // 24C
                    $open_24c = ( ( $refer_hour['day_high'] - $refer_hour['day_low'] ) * ( 1 + ( $open_b / 100 ) ) * $formula['three_refer'] ) + $refer_hour['day_low'];
                    $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 24H最高(%s) - 24H最低(%s) ) * ( 1 + ( B(%s) / 100)) * %s ] + 24H最低(%s) = 24-C(%s)', $refer_hour['day_high'], $refer_hour['day_low'], $open_b, $formula['three_refer'], $refer_hour['day_low'], $open_24c)];
                    // 1C
                    $open_1c = ( ( $refer_1hk['high'] - $refer_1hk['low'] ) * ( 1 + ( $open_b / 100 ) ) * $formula['three_refer'] ) + $refer_1hk['low'];
                    $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 1H最高(%s) - 1H最低(%s) ) * ( 1 + ( B(%s) / 100)) * %s ] + 1H最低(%s) = 1-C(%s)', $refer_1hk['high'], $refer_1hk['low'], $open_b, $formula['three_refer'], $refer_1hk['low'], $open_1c)];
                } else {
                    // [ (24H最高 - 24H最低) * (1 - (B / 100)) * 0.5 ] + 24H最低 = C : 參考幣(BTC)目前價 低於[60000] : 1 - (B / 100)
                    // 24C
                    $open_24c = ( ( $refer_hour['day_high'] - $refer_hour['day_low'] ) * ( 1 - ( $open_b / 100 ) ) * $formula['three_refer'] ) + $refer_hour['day_low'];
                    $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 24H最高(%s) - 24H最低(%s) ) * ( 1 - ( B(%s) / 100)) * %s ] + 24H最低(%s) = 24-C(%s)', $refer_hour['day_high'], $refer_hour['day_low'], $open_b, $formula['three_refer'], $refer_hour['day_low'], $open_24c)];
                    // 1C
                    $open_1c = ( ( $refer_1hk['high'] - $refer_1hk['low'] ) * ( 1 - ( $open_b / 100 ) ) * $formula['three_refer'] ) + $refer_1hk['low'];
                    $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 1H最高(%s) - 1H最低(%s) ) * ( 1 - ( B(%s) / 100)) * %s ] + 1H最低(%s) = 1-C(%s)', $refer_1hk['high'], $refer_1hk['low'], $open_b, $formula['three_refer'], $refer_1hk['low'], $open_1c)];
                }

                $remark_main['msg'][] = ['message' => '使用1H資料跑「開單策略」'];
                $open_c = $open_24c;
                $openXC = $open_1c;
                $cdr = $refer_1hk['cdr'];
                $x_div = 200;

                // 測試用
                if ( $debug ) {
                    // $refer_hour['cdr'] = -5;// 空
                    // $refer_hour['cdr'] = 5;// 多
                    // $cdr = -5;// 空
                    // $cdr = 5;// 多
                    // $refer_price['price'] = 5000;// 多
                    // $refer_price['price'] = 100000;// 空
                }

                # 浮動獲利％公式參數計算
                // 2024-05-13 16:18 酷奇鐵克:Justin.TMC 這個改成/200
                // 2024-05-13 09:07 酷奇鐵克:Justin.TMC (Current BTC - C)/100 = X,X介於1~5
                // 2024-05-13 09:07 酷奇鐵克:Justin.TMC (Current BTC - C)/200 = X,X介於1~5
                // 2024-05-14 13:59 酷奇鐵克:Justin.TMC 一小時的 (Current BTC - C)/100 = X,X介於1~5
                $refer_x = abs(($refer_price['price'] - $openXC) / $x_div);// abs()絕對值,算出來最小1最大5
                // $refer_x = abs($refer_hour['cdr']);// abs()絕對值,算出來最小1最大5
                ( $refer_x <= $formula['x_min'] )? $refer_x = $formula['x_min'] : null;
                ( $refer_x >= $formula['x_max'] )? $refer_x = $formula['x_max'] : null;
                $remark_main['msg'][] = ['message' => sprintf('「公式」:| ( [%s]最新價(%s) - C(%s) ) / %s ) | = X(%s), X介於%s~%s', $opt['strategy']['refer'], $refer_price['price'], $openXC, $x_div, $refer_x, $formula['x_min'], $formula['x_max'])];

                // 浮動獲利%
                // 做多 Y = X * (1.05^X) * 10
                $refer_buy_profit = intval($refer_x * pow($formula['prime_buy'], $refer_x) * 10);// intval()取整數
                $remark_main['msg'][] = ['message' => sprintf('「公式」X(%s) * ( %s^X(%s) ) * 10 = 作多獲利(%s)', $refer_x, $formula['prime_buy'], $refer_x, $refer_buy_profit)];
                // 做空 Y = X * (1.1^X) * 10
                $refer_sell_profit = intval($refer_x * pow($formula['prime_sell'], $refer_x) * 10);// intval()取整數
                $remark_main['msg'][] = ['message' => sprintf('「公式」X(%s) * ( %s^X(%s) ) * 10 = 作空獲利(%s)', $refer_x, $formula['prime_sell'], $refer_x, $refer_sell_profit)];

                // 統計公式結果
                $remark_main['msg'][] = ['message' => sprintf('「統計結果」:A(%s), B(%s), C(%s), X(%s), 作多獲利(%s), 作空獲利(%s)', $open_a, $open_b, $open_c, $refer_x, $refer_buy_profit, $refer_sell_profit)];

                # 2.策略二開單
                $this->message('＃五、策略二流程' . time(), 'line');

                $remark_main['msg'][] = ['message' => '「策略二」:抓全部交易對資訊 & 24Hour, &and; &#8743; , &or; &#8744; '];
                // 幣種資訊 & 24hour資訊
                $symbols = $JS->mergeUsdtSymbols24HourInfo();// 預讀Symbols清單產生緩存
                print_r($symbols);
                $sort_symbols = null;

                // 策略二開單判定
                // 開單判斷
                if ( $refer_price['price'] > $open_24c ) {
                    if ( $refer_1hk['cdr'] < 0) {
                        // C < Btc, Btc CDR < 0 做空後三
                        $this->message('4:C < Btc, Btc CDR < 0 做空後三');
                        $poenUSDT = true;
                        $side = 'SELL';

                        // 逆向關單
                        if ( $envCloseStrategy ) {
                            $this->message('逆向關單');
                            $closeTargets = CryptoTargetLog::where('side', '=', 'BUY')->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                            if ( $closeTargets->isNotEmpty() ) {
                                $this->message('逆勢取消:有資料');
                                foreach ( $closeTargets as $mstK=>$closeTarget ) {
                                    if ( !$debug ) {
                                        $JS->closeUsdtOrder($closeTarget->crypto, $closeTarget->order_id, $closeTarget->profit_id, $closeTarget->stop_id);
                                    }
                                    $closeTarget_remark = json_decode($closeTarget->remark, true);
                                    // print_r($closeTarget_remark);
                                    $closeTarget_remark['msg'][] = ['message' => sprintf('「逆勢取消」:<span class="label label-warning">訂單取消</span>:TW-%s C(%s) 大於 [%s]最新價(%s) & CDR(%s)負向:右下(2):<span class="label label-warning">不動作</span>', $now, $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr)];
                                    $closeTarget->order_status = 'CANCELED';
                                    $closeTarget->profit_status = 'CANCELED';
                                    $closeTarget->stop_status = 'CANCELED';
                                    $closeTarget->remark = json_encode($closeTarget_remark);
                                    $closeTarget->save();
                                }
                            }
                        }

                        $sort_symbols = array_slice($symbols, (0 - $formula['items']));// 取後三個元素
                        $refer_profit = $refer_sell_profit;
                        $remark_main['msg'][] = ['message' => sprintf('<span class="label label-info">「策略二判斷」</span>:C(%s) 小於 [%s]最新價(%s): &#8744; 2 3 & CDR(%s)負向:右上(4):<span class="label label-danger">做空</span>後三:獲利%s％:time(%s)', $open_c, $opt['strategy']['refer'], $refer_price['price'], $cdr, $refer_profit, time())];

                        // 做空後三-反向開單：3C < 現價
                        // (Btc - 1Hopen) - (1C - Btc) > 0, 做多
                        // (($refer_price['price'] - $refer_1hk['open']) - ($open_1c - $refer_price['price'])) > 0
                        $pullWhere = (($refer_price['price'] - $refer_1hk['open']) - ($open_1c - $refer_price['price']));
                        if ( $pullWhere > 0 && $refer_price['price'] >= min($open_1c, $open_24c) && $refer_price['price'] <= max($open_1c, $open_24c) ) {
                            $poenUSDT = true;
                            $side = 'BUY';
                            $sort_symbols = array_slice($symbols, 0, $formula['items']);// 取前三個元素
                            $refer_profit = $refer_buy_profit;
        
                            $judge_1_str = sprintf('<span class="label label-warning">「反向開單」</span>:<span class="label label-success">做多</span>前三:獲利%s％', $refer_profit);
                        } else {
                            $judge_1_str = '不反向-X';
                        }
                        $remark_main['msg'][] = ['message' => sprintf('「反向開單」:((最新價(%s) - 1Hopen(%s)) - (1C(%s) -  最新價(%s))) = (%s) > 0:做多, 最新價(%s) 介於 [1-C(%s) ~ 24-C(%s)]:%s', $refer_price['price'], $refer_1hk['open'], $open_1c, $refer_price['price'], $pullWhere, $refer_price['price'], $open_1c, $open_24c, $judge_1_str)];
                        unset($judge_1_str);
                    } else{
                        // C < Btc, Btc CDR > 0 不動作
                        $this->message('3:C < Btc, Btc CDR > 0 不動作');
                        $poenUSDT = false;

                        // 逆向關單
                        if ( $envCloseStrategy ) {
                            $this->message('逆向關單');
                            $closeTargets = CryptoTargetLog::where('side', '=', 'SELL')->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                            if ( $closeTargets->isNotEmpty() ) {
                                $this->message('逆勢取消:有資料');
                                foreach ( $closeTargets as $mbtK=>$closeTarget ) {
                                    if ( !$debug ) {
                                        $JS->closeUsdtOrder($closeTarget->crypto, $closeTarget->order_id, $closeTarget->profit_id, $closeTarget->stop_id);
                                    }
                                    $closeTarget_remark = json_decode($closeTarget->remark, true);
                                    // print_r($closeTarget_remark);
                                    $closeTarget_remark['msg'][] = ['message' => sprintf('「逆勢取消」:<span class="label label-warning">訂單取消</span>:TW-%s C(%s) 大於 [%s]最新價(%s) & CDR(%s)正向:左上(3):<span class="label label-warning">不動作</span>', $now, $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr)];
                                    $closeTarget->order_status = 'CANCELED';
                                    $closeTarget->profit_status = 'CANCELED';
                                    $closeTarget->stop_status = 'CANCELED';
                                    $closeTarget->remark = json_encode($closeTarget_remark);
                                    $closeTarget->save();
                                }
                            }
                        }

                        $remark_main['msg'][] = ['message' => sprintf('<span class="label label-info">「策略二判斷」</span>:C(%s) 小於 [%s]最新價(%s): &#8744; 1 4 & CDR(%s)正向:左上(3):<span class="label label-warning">不動作</span>:time(%s)', $open_c, $opt['strategy']['refer'], $refer_price['price'], $cdr, time())];
                        $data = [
                            'target_id' => $cron_data->id,
                            'symbol' => $refer_hour['symbol'],
                            'side' => 'PAUSE',
                            'way' => $strategy['no'],// 策略編號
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
                    if ( $refer_1hk['cdr'] > 0) {
                        // C > Btc, Btc CDR > 0 做多前三
                        $this->message('1:C > Btc:&#8743;, Btc CDR > 0 做多前三');
                        $poenUSDT = true;
                        $side = 'BUY';

                        // 逆向關單
                        if ( $envCloseStrategy ) {
                            $this->message('逆向關單');
                            $closeTargets = CryptoTargetLog::where('side', '=', 'SELL')->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                            if ( $closeTargets->isNotEmpty() ) {
                                $this->message('逆勢取消:有資料');
                                foreach ( $closeTargets as $mbtK=>$closeTarget ) {
                                    if ( !$debug ) {
                                        $JS->closeUsdtOrder($closeTarget->crypto, $closeTarget->order_id, $closeTarget->profit_id, $closeTarget->stop_id);
                                    }
                                    $closeTarget_remark = json_decode($closeTarget->remark, true);
                                    // print_r($closeTarget_remark);
                                    $closeTarget_remark['msg'][] = ['message' => sprintf('「逆勢取消」:<span class="label label-warning">訂單取消</span>:TW-%s C(%s) 大於 [%s]最新價(%s) & CDR(%s)正向:左下(1):做多前三', $now, $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr)];
                                    $closeTarget->order_status = 'CANCELED';
                                    $closeTarget->profit_status = 'CANCELED';
                                    $closeTarget->stop_status = 'CANCELED';
                                    $closeTarget->remark = json_encode($closeTarget_remark);
                                    $closeTarget->save();
                                }
                            }
                        }

                        $sort_symbols = array_slice($symbols, 0, $formula['items']);// 取前三個元素
                        $refer_profit = $refer_buy_profit;
                        $remark_main['msg'][] = ['message' => sprintf('<span class="label label-info">「策略二判斷」</span>:C(%s) 大於 [%s]最新價(%s): &#8743; 2 3 & CDR(%s)正向:左下(1):<span class="label label-success">做多</span>前三:獲利%s％:time(%s)', $open_c, $opt['strategy']['refer'], $refer_price['price'], $cdr, $refer_profit, time())];

                        // 做多前三-反向開單：3C > 現價
                        // (Btc - 1Hopen) - (1C - Btc) < 0, 做多
                        // (($refer_price['price'] - $refer_1hk['open']) - ($open_1c - $refer_price['price'])) > 0
                        $pullWhere = (($refer_price['price'] - $refer_1hk['open']) - ($open_1c - $refer_price['price']));
                        if ( $pullWhere < 0 && $refer_price['price'] >= min($open_1c, $open_24c) && $refer_price['price'] <= max($open_1c, $open_24c) ) {
                            $poenUSDT = true;
                            $side = 'SELL';
                            $sort_symbols = array_slice($symbols, (0 - $formula['items']));// 取後三個元素
                            $refer_profit = $refer_sell_profit;
        
                            $judge_1_str = sprintf('<span class="label label-warning">「反向開單」</span>:<span class="label label-danger">做空</span>後三:獲利%s％', $refer_profit);
                        } else {
                            $judge_1_str = '不反向-X';
                        }
                        $remark_main['msg'][] = ['message' => sprintf('「反向開單」:((最新價(%s) - 1Hopen(%s)) - (1C(%s) -  最新價(%s))) = (%s) < 0:做空, 最新價(%s) 介於 [1-C(%s) ~ 24-C(%s)]:%s', $refer_price['price'], $refer_1hk['open'], $open_1c, $refer_price['price'], $pullWhere, $refer_price['price'], $open_1c, $open_24c, $judge_1_str)];
                        unset($judge_1_str);
                    } else{
                        // C > Btc, Btc CDR < 0 不動作
                        $this->message('2:C > Btc, Btc CDR < 0 不動作');
                        $poenUSDT = false;

                        // 逆向關單
                        if ( $envCloseStrategy ) {
                            $this->message('逆向關單');
                            $closeTargets = CryptoTargetLog::where('side', '=', 'BUY')->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                            if ( $closeTargets->isNotEmpty() ) {
                                $this->message('逆勢取消:有資料');
                                foreach ( $closeTargets as $mstK=>$closeTarget ) {
                                    if ( !$debug ) {
                                        $JS->closeUsdtOrder($closeTarget->crypto, $closeTarget->order_id, $closeTarget->profit_id, $closeTarget->stop_id);
                                    }
                                    $closeTarget_remark = json_decode($closeTarget->remark, true);
                                    // print_r($closeTarget_remark);
                                    $closeTarget_remark['msg'][] = ['message' => sprintf('「逆勢取消」:<span class="label label-warning">訂單取消</span>:TW-%s C(%s) 大於 [%s]最新價(%s) & CDR(%s)負向:右下(2):<span class="label label-warning">不動作</span>', $now, $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr)];
                                    $closeTarget->order_status = 'CANCELED';
                                    $closeTarget->profit_status = 'CANCELED';
                                    $closeTarget->stop_status = 'CANCELED';
                                    $closeTarget->remark = json_encode($closeTarget_remark);
                                    $closeTarget->save();
                                }
                            }
                        }

                        $remark_main['msg'][] = ['message' => sprintf('<span class="label label-info">「策略二判斷」</span>:C(%s) 大於 [%s]最新價(%s): &#8743; 1 4 & CDR(%s)負向:右下(2):<span class="label label-warning">不動作</span>:time(%s)', $open_c, $opt['strategy']['refer'], $refer_price['price'], $cdr, time())];
                        $data = [
                            'target_id' => $cron_data->id,
                            'symbol' => $refer_hour['symbol'],
                            'side' => 'PAUSE',
                            'way' => $strategy['no'],// 策略編號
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
                }

                // 逆轉比對條件,放這邊是因為不需要重複計算
                $reverse_where = intval(pow($formula['reverse'], $refer_x) * 28);

                // 目標回圈
                if ( isset($sort_symbols) && count($sort_symbols) >= 1 ) {
                    foreach ($sort_symbols as $key=>$sort) {
                        // print_r($sort);break;
                        $remark = $remark_main;// 主備註延續
                        $remark['refer'] = ['symbol'=> $refer_hour['symbol'], 'cdr' => $refer_hour['cdr'], 'x' => $refer_x];
                        $remark['where'] = ['buy_profit' => $refer_buy_profit, 'sell_profit' => $refer_sell_profit, 'stop' => $cron_data->stop];
                        $remark['msg'][] = ( $side == 'BUY' )? ['message' => sprintf('「策略二」:[%s]前三排名第%d名', $sort['symbol'], $key + 1)] : ['message' => sprintf('[%s]後三排名第%d名', $sort['symbol'], abs($key - 3))];

                        // 開單方向完,再次反轉
                        // 14:45 酷奇鐵克:Justin.TMC 把做多的反轉條件改成這個
                        // 14:46 酷奇鐵克:Justin.TMC (最大值-最小值）/最小值- CDR >5%,則做多反轉
                        // 14:46 酷奇鐵克:Justin.TMC 該幣種(最大值-最小值）/最小值- 該幣種CDR >5%,則做多反轉
                        // 14:46 酷奇鐵克:Justin.TMC 做空造舊
                        // 多空反轉
                        $symbol_side = $side;
                        if ( $side == 'BUY' ) {
                            // 多的反轉條件
                            // | ((該幣24h最大 - 該幣24h最小) / 該幣24h最小) - 該幣CDR |  > 5%
                            $reverse_buy = ( ( $sort['day_high'] - $sort['day_low'] ) / $sort['day_low'] * 100 ) - $sort['cdr'];
                            // $reverse_buy = 1;
                            $reverse_buy_where = 8;// 多單反轉條件
                            if ( $reverse_buy > $reverse_buy_where ) {
                                $symbol_side = 'SELL';
                                $refer_profit = $refer_sell_profit;
                                $judge_2_str = sprintf('反轉:<span class="label label-success">%s</span> to <span class="label label-danger">%s</span>:獲益%s％', $side, $symbol_side, $refer_profit);
                            } else {
                                $judge_2_str = sprintf('不反轉:%s to %s:獲益%s％', $side, $symbol_side, $refer_profit);
                            }
                            $remark['msg'][] = ['message' => sprintf('「策略二」:做多反轉條件:[ ( 該幣24h最大(%s) - 該幣24h最小(%s) ) / 該幣24h最小(%s) * 100 ] - 該幣CDR(%s) = %s％:大於%s％才反轉:%s', $sort['day_high'], $sort['day_low'], $sort['day_low'], $sort['cdr'], $reverse_buy, $reverse_buy_where, $judge_2_str)];
                            unset($judge_2_str);
                        } else {
                            // 空的反轉條件
                            // | 該幣[CDR] - BTC[cdr] | >= 1.1^X * 28 (比對值放到迴圈外算不用一直重算)
                            $reverse_sell = abs($sort['cdr'] - $refer_hour['cdr']);
                            // $reverse_sell = 60;
                            if ( $reverse_sell > $reverse_where ) {
                                $symbol_side = 'BUY';
                                $refer_profit = $refer_buy_profit;
                                $judge_2_str = sprintf('反轉:<span class="label label-danger">%s</span> to <span class="label label-success">%s</span>:獲益%s％', $side, $symbol_side, $refer_profit);
                            } else {
                                $judge_2_str = sprintf('不反轉:%s to %s:獲益%s％', $side, $symbol_side, $refer_profit);
                            }
                            $remark['msg'][] = ['message' => sprintf('「策略二」:做空反轉條件:｜ [該幣]CDR(%s) - [%s]CDR(%s) ｜ = %s％:大於 1.1^%s * 28 = %s％才反轉:%s', $sort['cdr'], $opt['strategy']['refer'], $refer_hour['cdr'], $reverse_sell, $refer_x, $reverse_where, $judge_2_str)];
                            unset($judge_2_str);
                        }

                        // 建立紀錄
                        $data = [
                            'target_id' => $cron_data->id,
                            'symbol' => $sort['symbol'],
                            'side' => $symbol_side,
                            'way' => $strategy['no'],// 策略編號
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

                        // 限定策略二,止盈單計數第二次止盈後12小時才能再開單
                        $redisCountKey = sprintf($redis['profit_count']['key'], $sort['symbol']);
                        $redisTimeKey = sprintf($redis['profit_time']['key'], $sort['symbol']);
                        if ( Cache::has($redisCountKey) && Cache::has($redisTimeKey) ) {
                            // 有直在做比較,沒值就是沒獲益記錄
                            $pCount = Cache::get($redisCountKey);
                            $pTime = Cache::get($redisTimeKey);
                            $pHour = ( time() - $pTime ) / 60 / 60;// /秒/分算差距小時
                            if ( $refer_1hk['cdr'] > 0 ) {
                                // 1H-CDR正：多2次8小,空1次12小
                                if ( $Target->side == 'BUY' ) {
                                    // 多
                                    if ( $pCount >= 2 && $pHour < 8 ) {
                                        $remark['msg'][] = ['message' => sprintf('「策略二」止盈:1H-CDR正：多2次8小,%s小時前止盈%s次:<span class="label label-warning">不開單</span>', $pHour, $pCount)];
                                        $Target->remark = json_encode($remark);
                                        $Target->save();
                                        continue;
                                    }
                                } else {
                                    // 空
                                    if ( $pCount >= 1 && $pHour < 12 ) {
                                        $remark['msg'][] = ['message' => sprintf('「策略二」止盈:1H-CDR正：空1次12小,%s小時前止盈%s次:<span class="label label-warning">不開單</span>', $pHour, $pCount)];
                                        $Target->remark = json_encode($remark);
                                        $Target->save();
                                        continue;
                                    }
                                }
                            } else {
                                // 1H-CDR負：多1次12小,空2次8小
                                if ( $Target->side == 'BUY' ) {
                                    // 多
                                    if ( $pCount >= 1 && $pHour < 12 ) {
                                        $remark['msg'][] = ['message' => sprintf('「策略二」止盈:1H-CDR負：多1次12小,%s小時前止盈%s次:<span class="label label-warning">不開單</span>', $pHour, $pCount)];
                                        $Target->remark = json_encode($remark);
                                        $Target->save();
                                        continue;
                                    }
                                } else {
                                    // 空
                                    if ( $pCount >= 2 && $pHour < 8 ) {
                                        $remark['msg'][] = ['message' => sprintf('「策略二」止盈:1H-CDR負：空2次8小,%s小時前止盈%s次:<span class="label label-warning">不開單</span>', $pHour, $pCount)];
                                        $Target->remark = json_encode($remark);
                                        $Target->save();
                                        continue;
                                    }
                                }
                            }
                        } else {
                            $remark['msg'][] = ['message' => '「策略二」止盈:無止盈紀錄'];
                        }

                        // 判斷多空各三單上限
                        $count = CryptoTargetLog::where('side', '=', $symbol_side)->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->count();
                        if ( $count >= 3 ) {
                            $remark['msg'][] = ['message' => sprintf('線上做(%s)有(%s)單:超出3單<span class="label label-warning">不開單</span>', $symbol_side, $count)];
                            $Target->remark = json_encode($remark);
                            $Target->save();
                            continue;
                        }

                        // 確認交易對:未持單
                        // 改策略,有需要補單的狀態不進策略二需調整這段
                        $modelLog = CryptoTargetLog::where('symbol', '=', $sort['symbol'])->whereIn('way', $strategy)->where('contract', '=', true)->where('order_status', '!=', 'READY')->orderBy('id', 'desc');
                        $logExecuted = $modelLog->exists();//->toSql();
                        // $logExecuted = true;
                        if ( $logExecuted ) {
                            $this->message('[' . $sort['symbol'] . ']查訂單資料:有');

                            $targetStatus = $modelLog->first();
                            // print_r($targetStatus);
                            if ( $targetStatus->profit_status == 'NEW' || $targetStatus->stop_status == 'NEW') {
                                // 線上有單
                                $remark['msg'][] = ['message' => '「策略二」:紀錄上該交易對查到有合約:<span class="label label-warning">不開單</span>'];
                                $Target->remark = json_encode($remark);
                                $Target->save();
                                continue;    
                            }

                            // if ( $targetStatus->profit_status == 'OVER' || $targetStatus->stop_status == 'FILLED') {
                            if ( in_array($targetStatus->stop_status, ['PARTIALLY_FILLED', 'FILLED']) ) {
                                // 止損單
                                $remark['msg'][] = ['message' => '「策略二」:止損單等待補單:<span class="label label-warning">不開單</span>'];
                                $Target->remark = json_encode($remark);
                                $Target->save();
                                continue;    
                            }
                            unset($targetStatus);
                        } else {
                            $this->message('[' . $sort['symbol'] . ']查訂單資料:無', 'warn');
                            $remark['msg'][] = ['message' => '「策略二」:紀錄上該交易對查無合約:能開單'];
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
                            $this->message('[' . $sort['symbol'] . ']成交量未達標:避開幣種');
                            $remark['msg'][] = ['message' => sprintf('「策略二」:「避開幣種」成交量%s,小於%s,大於%s:<span class="label label-warning">不開單</span>', $symbol_Trades['totalAmountQty'], $trade['pass_min'], $trade['pass_max'])];
                            $Target->remark = json_encode($remark);
                            $Target->save();
                            continue;
                        }

                        // 浮動價值
                        // $symbol_Trades['average_amount'] = 500;// 測試數值用
                        $dynValue = $JS->adjustValueDynamically($symbol_Trades['totalAmountQty'], $trade['min'], $trade['max'], $trade['dynamically']);
                        // 2024-05-13 09:15 酷奇鐵克:Justin.TMC 做空倉位,優化倉位成1單位* (1+X*10%),做多倉位,優化倉位成1單位* (1+X*5%)
                        if ( $symbol_side == 'BUY' ) {
                            // 做多倉位,優化倉位成1單位* (1+X*5%)
                            $newValue = (1 + ($refer_x * 0.05)) * $dynValue;
                        } else {
                            // 做空倉位,優化倉位成1單位* (1+X*10%)
                            $newValue = (1 + ($refer_x * 0.1)) * $dynValue;
                        }
                        $JS->setValue($newValue);
                        $Target->value = $newValue;
                        // 浮動價值備註
                        $remark['msg'][] = ['message' => sprintf('「策略二」:[浮動價值]24H成交額:%s,最小平均:%s,最大平均:%s,浮動價值:%s,多空加成後價值:%s,運算區間:%s', $symbol_Trades['totalAmountQty'], $trade['min'], $trade['max'], $dynValue, $newValue, $trade['dynamically'])];
                        $Target->remark = json_encode($remark);

                        // 購買合約設定
                        $symbol_hour = $JS->queryUsdtSymbol24Hour($sort['symbol']);// 查詢價錢整理數量
                        $JS->setSymbol($sort['symbol']);
                        $JS->setSide($symbol_side);
                        $JS->setMarginType($cron_data->margintype)->setLeverage($cron_data->leverage);
                        $m = $JS->sendMarginType();
                        $l = $JS->sendLeverage();
                        $remark['msg'][] = ['message' => sprintf('「策略二」:保證金模式:%s, 槓桿倍數:%s', $cron_data->margintype, $cron_data->leverage)];
                        $Target->remark = json_encode($remark);

                        // 誤差設定
                        $JS->setQuantityMax($sort['maxMoveOrderLimit']);
                        $JS->setQuantityPrecision($sort['quantityPrecision']);
                        $JS->setPricePrecision($sort['pricePrecision']);

                        // $JS->setValue($cron_data->value);// 上面使用掛單平均值換算浮動價值
                        // $JS->setProfit($cron_data->profit)->setStop($cron_data->stop);// 排程的設定止損止盈％
                        $JS->setProfit($refer_profit)->setStop($cron_data->stop);// 參考CDR公式彈性止盈％,止損一樣看排程
                        $tmpQ = $JS->setFPrice($symbol_hour['price']);// 合約版客制設定
                        $Target->quantity = $tmpQ['quantity'];
                        $Target->remark = json_encode($remark);
                        $Target->save();

                        // 建立
                        $order = $JS->CreateUsdtOrderUpdateModel($Target, $sort['symbol']);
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
