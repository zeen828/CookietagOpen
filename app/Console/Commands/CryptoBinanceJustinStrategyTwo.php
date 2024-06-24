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
     * php artisan crypto-binance:justin-strategy-two
     *
     * @var string
     */
    protected $signature = 'crypto-binance:justin-strategy-two';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安:Justin-策略-Two(2024-05-14)';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . ':開始', 'alert');

        // 變數整理
        $debug = env('BINANCE_DEBUG', true);// 除錯
        $app = env('APP_NAME');
        $envOpenStrategy = env('BINANCE_STRATEGY_TWO_OPEN_DATA', '24HOUR');
        $envCloseStrategy = env('BINANCE_STRATEGY_TWO_CLOSE_DATA', false);
        $redis = [];// 緩存用
        $conf = config('binance');
        $redis = $conf['redisKey'];
        // $redis['run'] = ['key' => $app . '_run_two_9month_%s', 'time' => 60 * 9,];
        // $redis['profit_count'] = ['key' => $app . '_%s_PROFIT_COUNT', 'time' => 60 * 720,];// 止盈計數，第二次後12小時後才能開單
        // $redis['profit_time'] = ['key' => $app . '_%s_PROFIT_TIME', 'time' => 60 * 720,];// 止盈計數
        // $redis['stop_count'] = ['key' => $app . '_%s_STOP_COUNT', 'time' => 60 * 720,];// 止損計數
        // $redis['stop_time'] = ['key' => $app . '_%s_STOP_TIME', 'time' => 60 * 720,];// 止損計數
        $strategy = $conf['strategy']['2'];// 策略編號,看設定檔
        // $strategy = [
        //     'no' => 2,// 策略編號
        //     'replenish' => 4,// 策略補單編號
        // ];
        $def = [];// 預設值
        $opt = [];// 設定
        $formula = [];// 公式用變數
        $trade = [];// 交易量
        $poenUSDT = false;// 可否單(true:開單,false:不開單)
        $remark_main = [];// 主線備註
        $remark = [];// 備註,寫資料庫備註json用

        # 在策略時段
        $this->message('＃一、獲取策略時段設定資料', 'line');

        $now = Carbon::now()->tz('Asia/Taipei');
        $time = $now->format('H:i:s');
        $this->message('現在日期時間:' . $now);
        $this->message('現在時間:' . $time);

        # 任務時段
        $records = CryptoTarget::where('ty', '=', '2')->where('start_time', '<=', $time)->where('end_time', '>', $time)->where('status' , '=', true)->get();
        if ( $records->isNotEmpty() ) {
            $this->message('＃時間段是否有任務:有', 'line');

            // 排程資料
            // foreach ( $records as $kr=>$cron_data ) {
            //     print_r($cron_data);
            // }
            // 取排程設定資料, 取第一筆
            $cron_data = $records->first();

            # 間隔十分鐘才能執行一次
            $runKey = sprintf($redis['run']['key'],  $cron_data->id);
            $runKeyTime = $redis['run']['time'];
            $this->message('間隔十分鐘Key: ' . $runKey);
            if ( $debug ) {
                $this->message('DEBUG模式:開啟', 'question');
                Cache::pull($runKey);// 清除
            }
            if ( Cache::has($runKey) ) {
                // 未超過9分鍾
                $time = Cache::get($runKey);
                $this->message('時間間隔太短上次建立時間:' . $time, 'error');
                exit();
            }
            Cache::put($runKey, $time, $runKeyTime);// 更新緩存9分鐘

            // lib
            $JS = new JustinUSDTStrategy();// Lib創建
            // print_r($JS);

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

            $this->message('＃二、開單策略', 'line');

            // BTC查詢api的CRD
            $refer_hour = $JS->queryUsdtSymbol24Hour($opt['strategy']['refer']);
            // print_r($refer_hour);
            $remark_main['msg'][] = ['message' => sprintf('「%s」抓24H資料:24H開盤(X),24H最高(%s),24H最低(%s),24H收盤(X),24H-CDR(%s),最新成交價(%s),time(%s)', $opt['strategy']['refer'], $refer_hour['day_high'], $refer_hour['day_low'], $refer_hour['cdr'], $refer_hour['price'], time())];
            $remark_main['data']['refer_hour'] = $refer_hour;

            // $refer_6hk = $JS->queryUsdtSymbolMinuteKlinesHour($opt['strategy']['refer'], 6);
            // print_r($refer_6hk);
            // $remark_main['msg'][] = ['message' => sprintf('「%s」抓 6H資料: 6H開盤(%s), 6H最高(%s), 6H最低(%s), 6H收盤(%s), 6H-CDR(%s),time(%s)', $opt['strategy']['refer'], $refer_6hk['open'], $refer_6hk['high'], $refer_6hk['low'], $refer_6hk['close'], $refer_6hk['cdr'], time())];
            // $remark_main['data']['refer_6hk'] = $refer_6hk;

            $refer_3hk = $JS->queryUsdtSymbolMinuteKlinesHour($opt['strategy']['refer'], 3);
            // print_r($refer_3hk);
            $remark_main['msg'][] = ['message' => sprintf('「%s」抓 3H資料: 3H開盤(%s), 3H最高(%s), 3H最低(%s), 3H收盤(%s), 3H-CDR(%s),time(%s)', $opt['strategy']['refer'], $refer_3hk['open'], $refer_3hk['high'], $refer_3hk['low'], $refer_3hk['close'], $refer_3hk['cdr'], time())];
            $remark_main['data']['refer_3hk'] = $refer_3hk;

            $refer_1hk = $JS->queryUsdtSymbolMinuteKlinesHour($opt['strategy']['refer'], 1);
            // print_r($refer_1hk);
            $remark_main['msg'][] = ['message' => sprintf('「%s」抓 1H資料: 1H開盤(%s), 1H最高(%s), 1H最低(%s), 1H收盤(%s), 1H-CDR(%s),time(%s)', $opt['strategy']['refer'], $refer_1hk['open'], $refer_1hk['high'], $refer_1hk['low'], $refer_1hk['close'], $refer_1hk['cdr'], time())];
            $remark_main['data']['refer_1hk'] = $refer_1hk;

            $refer_price = $JS->queryUsdtSymbolPrice($opt['strategy']['refer']);
            // print_r($refer_price);
            $remark_main['msg'][] = ['message' => sprintf('「%s」抓價錢資料:最新價(%s),api-time(%s),time(%s)', $opt['strategy']['refer'], $refer_price['price'], $refer_price['time'], time())];
            $remark_main['data']['refer_price'] = $refer_price;

            // $remark_main['msg'][] = ['message' => '<span class="label label-warning">暫停</span><span class="label label-success">做多</span><span class="label label-danger">做空</span>'];

            # 開倉判斷用公式參數計算
            // 2024-05-11 Line 調整新策略第二版本
            // ( 參考幣(BTC)目前價 - 60000 ) / 60000 = A : 取絕對值,介於1-30
            $openA = abs( ( $refer_price['price'] - $formula['one_sub'] ) / $formula['one_div'] );
            ( $openA <= $formula['a_min'] )? $openA = $formula['a_min'] : null;
            ( $openA >= $formula['a_max'] )? $openA = $formula['a_max'] : null;
            $remark_main['msg'][] = ['message' => sprintf('「公式」:| ( [%s]最新價(%s) - %s ) / %s ) | = A(%s), A介於%s~%s', $opt['strategy']['refer'], $refer_price['price'], $formula['one_sub'], $formula['one_div'], $openA, $formula['a_min'], $formula['a_max'] )];

            // A * ( 1.02^A ) = B
            $openB = $openA * ( pow( $formula['two_refer'], $openA ) );
            $remark_main['msg'][] = ['message' => sprintf('「公式」:A(%s) * ( %s^A(%s) ) = B(%s)', $openA, $formula['two_refer'], $openA, $openB)];

            // 2024-05-12 line說公式錯了改
            if ( $refer_price['price'] > $formula['three_add_where'] ) {
                // [ ( 24H最高 - 24H最低) * (1 + (B / 100)) * 0.5 ] + 24H最低 = C : 參考幣(BTC)目前價 高於[60000] : 1 + (B / 100)
                // 24C
                $open24C = ( ( $refer_hour['day_high'] - $refer_hour['day_low'] ) * ( 1 + ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_hour['day_low'];
                $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 24H最高(%s) - 24H最低(%s) ) * ( 1 + ( B(%s) / 100)) * %s ] + 24H最低(%s) = 24-C(%s)', $refer_hour['day_high'], $refer_hour['day_low'], $openB, $formula['three_refer'], $refer_hour['day_low'], $open24C)];
                // 6C
                // $open6C = ( ( $refer_6hk['high'] - $refer_6hk['low'] ) * ( 1 + ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_6hk['low'];
                // $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 6H最高(%s) - 6H最低(%s) ) * ( 1 + ( B(%s) / 100)) * %s ] + 6H最低(%s) = 6-C(%s)', $refer_6hk['high'], $refer_6hk['low'], $openB, $formula['three_refer'], $refer_6hk['low'], $open6C)];

                // 3C
                $open3C = ( ( $refer_3hk['high'] - $refer_3hk['low'] ) * ( 1 + ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_3hk['low'];
                $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 3H最高(%s) - 3H最低(%s) ) * ( 1 + ( B(%s) / 100)) * %s ] + 3H最低(%s) = 3-C(%s)', $refer_3hk['high'], $refer_3hk['low'], $openB, $formula['three_refer'], $refer_3hk['low'], $open3C)];

                // 1C
                $open1C = ( ( $refer_1hk['high'] - $refer_1hk['low'] ) * ( 1 + ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_1hk['low'];
                $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 1H最高(%s) - 1H最低(%s) ) * ( 1 + ( B(%s) / 100)) * %s ] + 1H最低(%s) = 1-C(%s)', $refer_1hk['high'], $refer_1hk['low'], $openB, $formula['three_refer'], $refer_1hk['low'], $open1C)];
            } else {
                // [ (24H最高 - 24H最低) * (1 - (B / 100)) * 0.5 ] + 24H最低 = C : 參考幣(BTC)目前價 低於[60000] : 1 - (B / 100)
                // 24C
                $open24C = ( ( $refer_hour['day_high'] - $refer_hour['day_low'] ) * ( 1 - ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_hour['day_low'];
                $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 24H最高(%s) - 24H最低(%s) ) * ( 1 - ( B(%s) / 100)) * %s ] + 24H最低(%s) = 24-C(%s)', $refer_hour['day_high'], $refer_hour['day_low'], $openB, $formula['three_refer'], $refer_hour['day_low'], $open24C)];
                // 6C
                // $open6C = ( ( $refer_6hk['high'] - $refer_6hk['low'] ) * ( 1 - ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_6hk['low'];
                // $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 6H最高(%s) - 6H最低(%s) ) * ( 1 - ( B(%s) / 100)) * %s ] + 6H最低(%s) = 6-C(%s)', $refer_6hk['high'], $refer_6hk['low'], $openB, $formula['three_refer'], $refer_6hk['low'], $open6C)];

                // 3C
                $open3C = ( ( $refer_3hk['high'] - $refer_3hk['low'] ) * ( 1 - ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_3hk['low'];
                $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 6H最高(%s) - 6H最低(%s) ) * ( 1 - ( B(%s) / 100)) * %s ] + 6H最低(%s) = 6-C(%s)', $refer_3hk['high'], $refer_3hk['low'], $openB, $formula['three_refer'], $refer_3hk['low'], $open3C)];

                // 1C
                $open1C = ( ( $refer_1hk['high'] - $refer_1hk['low'] ) * ( 1 - ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_1hk['low'];
                $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 1H最高(%s) - 1H最低(%s) ) * ( 1 - ( B(%s) / 100)) * %s ] + 1H最低(%s) = 1-C(%s)', $refer_1hk['high'], $refer_1hk['low'], $openB, $formula['three_refer'], $refer_1hk['low'], $open1C)];
            }

            if ( $envOpenStrategy == '1HOUR' ) {
                // 使用一小時資料運行
                $remark_main['msg'][] = ['message' => '使用1H資料跑「開單策略」'];
                // $refer_hour['day_high'] = $refer_1hk['high'];
                // $refer_hour['day_low'] = $refer_1hk['low'];
                // $refer_hour['cdr'] = $refer_1hk['cdr'];

                $openC = $open24C;
                $openXC = $open1C;
                $cdr = $refer_1hk['cdr'];
                $x_div = 200;
            } else {
                // 使用24小時資料運行
                $remark_main['msg'][] = ['message' => '使用24H資料跑「開單策略」'];

                // 回測假資料
                // $refer_hour['day_high'] = 63450.00000000;
                // $refer_hour['day_low'] = 61404.34000000;
                // $refer_hour['cdr'] = 0.835;
                // $refer_price['price'] = 62014.60;

                $openC = $open24C;
                $openXC = $open24C;
                $cdr = $refer_hour['cdr'];
                $x_div = 200;
            }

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
            $remark_main['msg'][] = ['message' => sprintf('「統計結果」:A(%s), B(%s), C(%s), X(%s), 作多獲利(%s), 作空獲利(%s)', $openA, $openB, $openC, $refer_x, $refer_buy_profit, $refer_sell_profit)];

            $this->message('＃三、開單判斷', 'line');

// 開單判定
            if ( $openC > $refer_price['price'] ) {
                if ( $cdr > 0) {
                    // C > Btc, Btc CDR > 0 做多前三
                    $this->message('1:C > Btc, Btc CDR > 0 做多前三');
                    $openSide = 'BUY';// 開單方向
                    $poenUSDT = true;// 是否開單
                    $remark_main['msg'][] = ['message' => sprintf('<span class="label label-info">「開單判斷」</span>:C(%s) 大於 [%s]最新價(%s) & CDR(%s)正向:左下(1):做多前三:獲利%s％:time(%s)', $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr, '?', time())];

                    // 關逆向單
                    if ( $envCloseStrategy ) {
                        $this->message('逆勢取消');
                        $closeTargets = CryptoTargetLog::where('side', '=', 'SELL')->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                        if ( $closeTargets->isNotEmpty() ) {
                            $this->message('逆勢取消:有資料');
                            foreach ( $closeTargets as $mbtK=>$closeTarget ) {
                                if ( !$debug ) {
                                    $JS->closeUsdtOrder($closeTarget->symbol, $closeTarget->order_id, $closeTarget->profit_id, $closeTarget->stop_id);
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
                } else {
                    // C > Btc, Btc CDR < 0 不動作
                    $this->message('2:C > Btc, Btc CDR < 0 不動作');
                    $openSide = '';
                    $poenUSDT = false;
                    $remark_main['msg'][] = ['message' => sprintf('<span class="label label-info">「開單判斷」</span>:C(%s) 大於 [%s]最新價(%s) & CDR(%s)負向:右下(2):<span class="label label-warning">不動作</span>:time(%s)', $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr, time())];

                    // 關逆向單
                    if ( $envCloseStrategy ) {
                        $this->message('逆勢取消');
                        $closeTargets = CryptoTargetLog::where('side', '=', 'BUY')->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                        if ( $closeTargets->isNotEmpty() ) {
                            $this->message('逆勢取消:有資料');
                            foreach ( $closeTargets as $mstK=>$closeTarget ) {
                                if ( !$debug ) {
                                    $JS->closeUsdtOrder($closeTarget->symbol, $closeTarget->order_id, $closeTarget->profit_id, $closeTarget->stop_id);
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
                }
            } else {
                if ( $cdr > 0) {
                    // C < Btc, Btc CDR > 0 不動作
                    $this->message('3:C < Btc, Btc CDR > 0 不動作');
                    $openSide = '';
                    $poenUSDT = false;
                    $remark_main['msg'][] = ['message' => sprintf('<span class="label label-info">「開單判斷」</span>:C(%s) 小於 [%s]最新價(%s) & CDR(%s)正向:左上(3):<span class="label label-warning">不動作</span>:time(%s)', $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr, time())];

                    // 關逆向單
                    if ( $envCloseStrategy ) {
                        $this->message('逆勢取消');
                        $closeTargets = CryptoTargetLog::where('side', '=', 'SELL')->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                        if ( $closeTargets->isNotEmpty() ) {
                            $this->message('逆勢取消:有資料');
                            foreach ( $closeTargets as $mbtK=>$closeTarget ) {
                                if ( !$debug ) {
                                    $JS->closeUsdtOrder($closeTarget->symbol, $closeTarget->order_id, $closeTarget->profit_id, $closeTarget->stop_id);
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
                } else {
                    // C < Btc, Btc CDR < 0 做空後三
                    $this->message('4:C < Btc, Btc CDR < 0 做空後三');
                    $openSide = 'SELL';
                    $poenUSDT = true;
                    $remark_main['msg'][] = ['message' => sprintf('<span class="label label-info">「開單判斷」</span>:C(%s) 小於 [%s]最新價(%s) & CDR(%s)負向:右上(4):做空後三:獲利%s％:time(%s)', $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr, '?', time())];

                    // 關逆向單
                    if ( $envCloseStrategy ) {
                        $this->message('逆勢取消');
                        $closeTargets = CryptoTargetLog::where('side', '=', 'BUY')->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                        if ( $closeTargets->isNotEmpty() ) {
                            $this->message('逆勢取消:有資料');
                            foreach ( $closeTargets as $mstK=>$closeTarget ) {
                                if ( !$debug ) {
                                    $JS->closeUsdtOrder($closeTarget->symbol, $closeTarget->order_id, $closeTarget->profit_id, $closeTarget->stop_id);
                                }
                                $closeTarget_remark = json_decode($closeTarget->remark, true);
                                // print_r($closeTarget_remark);
                                $closeTarget_remark['msg'][] = ['message' => sprintf('「逆勢取消」:<span class="label label-warning">訂單取消</span>:TW-%s C(%s) 大於 [%s]最新價(%s) & CDR(%s)負向:右上(4):做空後三', $now, $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr)];
                                $closeTarget->order_status = 'CANCELED';
                                $closeTarget->profit_status = 'CANCELED';
                                $closeTarget->stop_status = 'CANCELED';
                                $closeTarget->remark = json_encode($closeTarget_remark);
                                $closeTarget->save();
                            }
                        }
                    }
                }
            }
// exit();
        # 1.補倉
            $this->message('＃四、補倉流程' . time(), 'line');

            $remark_main['msg'][] = ['message' => '「補倉」:抓全部交易對資訊'];
            // 預讀Symbols清單產生緩存
            $symbols = $JS->getUsdtSymbolsInfo();
            // print_r($symbols);

            # 抓止損單
            foreach ( $symbols as $key=>$symbol ) {
                // break;
                // print_r($sort);break;
                $remark = $remark_main;// 主備註延續
                $remark['where'] = ['buy_profit' => $cron_data->profit, 'sell_profit' => $cron_data->profit, 'stop' => $cron_data->stop];

                // 開單策略判斷
                if ( $poenUSDT == false ) {
                    // 不能開單
                    $remark_main['msg'][] = ['message' => '「補倉」:開單判斷:<span class="label label-warning">不開單</span>-X'];
                    $remark['msg'][] = ['message' => '「補倉」:開單判斷:<span class="label label-warning">不開單</span>-X'];
                    // 不開倉就直接跳掉全部，不要用跳出回合
                    break; 
                } else {
                    $remark['msg'][] = ['message' => '「補倉」:開單判斷:開單-O'];
                }

                // 查詢交易對的最後一筆成立訂單
                $modelLog = CryptoTargetLog::where('symbol', '=', $symbol['symbol'])->whereIn('way', $strategy)->where('contract', '=', true)->orderBy('id', 'desc');
                $logExecuted = $modelLog->exists();//->toSql();
                if ( $logExecuted ) {
                    $this->message('「補倉」:[' . $symbol['symbol'] . ']查訂單資料:有');
                    $targetLog = $modelLog->first();
                    // print_r($targetLog);

                    $remark['msg'][] = ['message' => sprintf('「補倉」:補倉檢查,第(%s)回合,[stop_status]是不是FILLED(%s)要補倉的回合&種類型', $targetLog->round, $targetLog->stop_status)];
                    // 非止損單紀錄排除
                    // $targetLog->stop_status = 'FILLED';
                    if ( $targetLog->round >= 3 || $targetLog->stop_status != 'FILLED' ) {
                        $this->message('「補倉」:不是需要補單的回合｜訂單不是止損單', 'warn');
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

                    $data = [
                        'target_id' => $cron_data->id,
                        'symbol' => $symbol['symbol'],
                        'side' => $targetLog->side,
                        'way' => $strategy['replenish'],// 補單號碼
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

                    // 順勢補單檢查
                    if ( $targetLog->side != $openSide ) {
                        $this->message('「補倉」:不是順勢補單:不開單', 'warn');
                        $remark['msg'][] = ['message' => '「補倉」:不是順勢補單:<span class="label label-warning">不開單</span>-X'];
                        $Target->remark = json_encode($remark);
                        $Target->save();
                        break;
                    }    

                    // 確認交易對:未持單
                    $modelLog = CryptoTargetLog::where('symbol', '=', $symbol['symbol'])->whereIn('way', $strategy)->where('contract', '=', true)->where('order_status', '!=', 'READY')->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->orderBy('id', 'desc');
                    $logExecuted = $modelLog->exists();//->toSql();
                    // $logExecuted = true;
                    if ( $logExecuted ) {
                        $this->message('[' . $symbol['symbol'] . ']查訂單資料:有');
                        $remark['msg'][] = ['message' => '「補倉」:紀錄上該交易對查到有合約:<span class="label label-warning">不開單</span>-X'];
                        $Target->remark = json_encode($remark);
                        $Target->save();
                        continue;
                    } else {
                        $this->message('[' . $symbol['symbol'] . ']查訂單資料:無', 'warn');
                        $remark['msg'][] = ['message' => '「補倉」:紀錄上該交易對查無合約:開單-O'];
                        $Target->remark = json_encode($remark);
                    }

                    // print_r($symbol);
                    // print_r($symbol_hour);
                    // $symbol_hour['cdr'] = -900;
                    // $Target->side = 'BUY';
                    if ( $Target->side == 'BUY' ) {
                        $old_side = $Target->side;
                        // 多的反轉條件
                        // | ((該幣24h最大 - 該幣24h最小) / 該幣24h最小) - 該幣CDR |  > 5%
                        $reverse_buy = ( ( $symbol_hour['day_high'] - $symbol_hour['day_low'] ) / $symbol_hour['day_low'] * 100 ) - $symbol_hour['cdr'];
                        // $reverse_buy = 1;
                        $reverse_buy_where = 8;// 多單反轉條件
                        $remark['msg'][] = ['message' => sprintf('「補倉」:做多反轉條件:[ ( 該幣24h最大(%s) - 該幣24h最小(%s) ) / 該幣24h最小(%s) * 100 ] - 該幣CDR(%s) = %s％:大於%s％才反轉', $symbol_hour['day_high'], $symbol_hour['day_low'], $symbol_hour['day_low'], $symbol_hour['cdr'], $reverse_buy, $reverse_buy_where)];
                        if ( $reverse_buy > $reverse_buy_where ) {
                            $Target->side = 'SELL';
                            $remark['msg'][] = ['message' => sprintf('「補倉」:反轉:<span class="label label-success">%s</span> to <span class="label label-danger">%s</span>', $old_side, $Target->side)];
                        } else {
                            $remark['msg'][] = ['message' => sprintf('「補倉」:不反轉:%s to %s', $old_side, $Target->side)];
                        }
                    }

                    // 補單價錢比對
                    // $Target->side = 'BUY';
                    if ( $Target->side == 'BUY' ) {
                        # 多單止損:價錢低於止損價
                        if ( isset($old_stop['stopPrice']) && $symbol_hour['price'] > $old_stop['stopPrice'] ) {
                            $this->message('補倉:多單止損:價錢低於止損價:[高於]', 'warn');
                            $remark['msg'][] = ['message' => sprintf('「補倉」:[%s]最新價(%s) 低於 多單止損(%s)才開單:[高於]<span class="label label-warning">不開單</span>-X', $opt['strategy']['refer'], $symbol_hour['price'], $old_stop['stopPrice'])];
                            $Target->remark = json_encode($remark);
                            $Target->save();
                            continue;
                        } else {
                            // 為了測試順利加的
                            if ( !isset($old_stop['stopPrice']) ) {
                                $old_stop['stopPrice'] = '0 測試無舊價錢 0';
                            }
                            $remark['msg'][] = ['message' => sprintf('「補倉」:[%s]最新價(%s) 低於 多單止損(%s)才開單:開單-O', $opt['strategy']['refer'], $symbol_hour['price'], $old_stop['stopPrice'])];
                            $Target->remark = json_encode($remark);
                        }
                        // $JS->setSide('BUY');

                    } else {
                        # 空單止損:價錢高於止損價
                        if ( isset($old_stop['stopPrice']) && $symbol_hour['price'] < $old_stop['stopPrice'] ) {
                            $this->message('補倉:空單止損:價錢高於止損價:[低於]', 'warn');
                            $remark['msg'][] = ['message' => sprintf('「補倉」:[%s]最新價(%s) 高於 空單止損(%s)才開單:[低於]<span class="label label-warning">不開單</span>-X', $opt['strategy']['refer'], $symbol_hour['price'], $old_stop['stopPrice'])];
                            $Target->remark = json_encode($remark);
                            $Target->save();
                            continue;
                        } else {
                            // 為了測試順利加的
                            if ( !isset($old_stop['stopPrice']) ) {
                                $old_stop['stopPrice'] = '0 測試無舊價錢 0';
                            }
                            $remark['msg'][] = ['message' => sprintf('「補倉」:[%s]最新價(%s) 高於 空單止損(%s)才開單:開單-O', $opt['strategy']['refer'], $symbol_hour['price'], $old_stop['stopPrice'])];
                            $Target->remark = json_encode($remark);
                        }
                        // $JS->setSide('SELL');
                    }
                    $JS->setSide($Target->side);

                    // 第一次補倉算價值
                    if ( $targetLog->round == 1 ) {
                        $Target->value = $targetLog->value * 1;
                        $JS->setValue($Target->value);// 跟前單
                        // $remark['msg'][] = ['message' => sprintf('「補倉」:第%d次,價值變為%d', $targetLog->round, $cron_data->value * 2)];
                        // $JS->setValue($cron_data->value * 2);// 排成的
                        $remark['msg'][] = ['message' => sprintf('「補倉」:第(%d)次,價值變為(%d)', $targetLog->round, $targetLog->value * 1)];
                        $Target->remark = json_encode($remark);
                    }
                    // 第二次補倉算價值
                    if ( $targetLog->round == 2 ) {
                        $Target->value = $targetLog->value * 2;
                        $JS->setValue($Target->value);// 跟前單
                        // $remark['msg'][] = ['message' => sprintf('「補倉」:第%d次,價值變為%d', $targetLog->round, $cron_data->value * 4)];
                        // $JS->setValue($cron_data->value * 4);// 排成的
                        $remark['msg'][] = ['message' => sprintf('「補倉」:第(%d)次,價值變為(%d)', $targetLog->round, $targetLog->value * 2)];
                        $Target->remark = json_encode($remark);
                    }

                    // 購買合約設定
                    $symbol_hour = $JS->queryUsdtSymbol24Hour($symbol['symbol']);// 查詢價錢整理數量
                    $JS->setSymbol($symbol['symbol']);
                    // $JS->setSide();// 拉去樓上執行,反轉那邊
                    // $opt['strategy']['remedy']['leverage'] = 10;
                    if ( isset($opt['strategy']['remedy']['leverage']) ) {
                        $Target->leverage = $opt['strategy']['remedy']['leverage'];// 排程上規則的json
                    } else {
                        $Target->leverage = $cron_data->leverage;// 跟排成一樣倍數
                    }
                    $JS->setMarginType($cron_data->margintype)->setLeverage($Target->leverage);// 改變補倉槓桿倍數
                    $m = $JS->sendMarginType();
                    $l = $JS->sendLeverage();
                    $remark['msg'][] = ['message' => sprintf('「補倉」:保證金模式:%s, 槓桿倍數:%s', $cron_data->margintype, $Target->leverage)];
                    $Target->remark = json_encode($remark);

                    // 誤差設定
                    $JS->setQuantityMax($symbol['maxMoveOrderLimit']);
                    $JS->setQuantityPrecision($symbol['quantityPrecision']);
                    $JS->setPricePrecision($symbol['pricePrecision']);

                    // $JS->setValue($cron_data->value);// 拉去樓上執行,補倉倍數那邊
                    $JS->setProfit($cron_data->profit)->setStop($cron_data->stop);// 排程的設定止損止盈％
                    $tmpQ = $JS->setFPrice($symbol_hour['price']);// 合約版客制設定
                    $Target->quantity = $tmpQ['quantity'];

                    $order_data = $JS->tidyMarketUsdtOrderApiData();// 市價整理
                    // $order_data = $JS->tidyLimitUsdtOrderApiData();// 最新價整理
                    // print_r($order_data);
                    $Target->order_data = $order_data;

                    // 價錢精度紀錄
                    $remark['msg'][] = ['message' => sprintf('「補倉」:目標幣種最大交易量:%s(要乘槓桿),單位精度:%s,價錢精度:%s,開倉估價:%s,開倉單位:%s,預估價值:%s', $symbol['maxMoveOrderLimit'], $symbol['quantityPrecision'], $symbol['pricePrecision'], $symbol_hour['price'], $order_data['quantity'], $symbol_hour['price'] * $order_data['quantity'])];
                    $Target->remark = json_encode($remark);
                    // 除錯標記到購買合約跳離
                    if ($debug) {
                        $this->message('DEBUG模式:只跑過程不做訂單處理', 'question');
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
                        $remark['msg'][] = ['message' => sprintf('「補倉」:送API發生錯誤:%s', $order_res['msg'])];
                        $Target->remark = json_encode($remark);

                        // 改10X倍署重送一次
                        $Target->leverage = $cron_data->leverage;// 跟排成一樣倍數
                        $JS->setLeverage($Target->leverage);// 跟排成一樣倍數
                        $l = $JS->sendLeverage();
                        $remark['msg'][] = ['message' => sprintf('「補倉」:[重新10X補倉]保證金模式:%s, 槓桿倍數:%s', $cron_data->margintype, $Target->leverage)];
                        $Target->remark = json_encode($remark);

                        if ( $targetLog->round == 1 ) {
                            $Target->value = $targetLog->value * 2;
                            $JS->setValue($Target->value);// 跟前單
                            $remark['msg'][] = ['message' => sprintf('「補倉」:[重新10X補倉]第%d次,價值變為%d', $targetLog->round, $targetLog->value * 2)];
                            $Target->remark = json_encode($remark);
                        }
                        if ( $targetLog->round == 2 ) {
                            $Target->value = $targetLog->value * 4;
                            $JS->setValue($Target->value);// 跟前單
                            $remark['msg'][] = ['message' => sprintf('「補倉」:[重新10X補倉]第%d次,價值變為%d', $targetLog->round, $targetLog->value * 4)];
                            $Target->remark = json_encode($remark);
                        }

                        $tmpQ = $JS->setFPrice($symbol_hour['price']);// 合約版客制設定
                        $Target->quantity = $tmpQ['quantity'];
    
                        $order_data = $JS->tidyMarketUsdtOrderApiData();// 市價整理
                        // $order_data = $JS->tidyLimitUsdtOrderApiData();// 最新價整理
                        // print_r($order_data);
                        $Target->order_data = $order_data;
    
                        // 價錢精度紀錄
                        $remark['msg'][] = ['message' => sprintf('「補倉」:[重新10X補倉]目標幣種最大交易量:%s(要乘槓桿),單位精度:%s,價錢精度:%s,開倉估價:%s,開倉單位:%s,預估價值:%s', $symbol['maxMoveOrderLimit'], $symbol['quantityPrecision'], $symbol['pricePrecision'], $symbol_hour['price'], $order_data['quantity'], $symbol_hour['price'] * $order_data['quantity'])];
                        $Target->remark = json_encode($remark);
                        // 除錯標記到購買合約跳離
                        if ($debug) {
                            $this->message('DEBUG模式:[重新10X補倉]只跑過程不做訂單處理', 'question');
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
                            $remark['msg'][] = ['message' => sprintf('「補倉」:[重新10X補倉]送API發生錯誤:%s', $order_res['msg'])];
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
                        $t = $JS->tidStopProfitUsdtData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);

                        $profit_data = $JS->tidyProfitMarketOrderApiData($order_res['orderId'], $symbol['tickSize']);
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

                        $stop_data = $JS->tidyStorMarketOrderApiData($order_res['orderId'], $symbol['tickSize']);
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
                    // $this->message('[' . $symbol['symbol'] . ']查訂單資料:無', 'warn');
                }
                // continue;
                // break;
            }
            // exit();

        # 2.策略二開單
            $this->message('＃五、策略二流程' . time(), 'line');

            $remark_main['msg'][] = ['message' => '「策略二」:抓全部交易對資訊 & 24Hour'];
            // 幣種資訊 & 24hour資訊
            $symbols = $JS->mergeUsdtSymbols24HourInfo();// 預讀Symbols清單產生緩存
            // print_r($symbols);
            $sort_symbols = null;

// 策略二開單判定
            // 開單判斷
            if ( $openC > $refer_price['price'] ) {
                if ( $cdr > 0) {
                    // C > Btc, Btc CDR > 0 做多前三
                    $this->message('1:C > Btc:&#8743;, Btc CDR > 0 做多前三');
                    $poenUSDT = true;
                    $side = 'BUY';
                    $sort_symbols = array_slice($symbols, 0, $formula['items']);// 取前三個元素
                    $refer_profit = $refer_buy_profit;

                    $remark_main['msg'][] = ['message' => sprintf('<span class="label label-info">「策略二判斷」</span>:C(%s) 大於 [%s]最新價(%s): &#8743; 2 3 & CDR(%s)正向:左下(1):<span class="label label-success">做多</span>前三:獲利%s％:time(%s)', $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr, $refer_profit, time())];

                    // 反像開單
                    // 做多前三-反向開單：3C > 現價
                    if ( $envOpenStrategy == '1HOUR' ) {
                        // (Btc - 1Hopen) - (1C - Btc) < 0, 做多
                        // (($refer_price['price'] - $refer_1hk['open']) - ($open1C - $refer_price['price'])) > 0

                        // if ( $open1C > $refer_price['price'] && $refer_price['price'] >= min($open1C, $open24C) && $refer_price['price'] <= max($open1C, $open24C) ) {
                        $pullWhere = (($refer_price['price'] - $refer_1hk['open']) - ($open1C - $refer_price['price']));
                        if ( $pullWhere < 0 && $refer_price['price'] >= min($open1C, $open24C) && $refer_price['price'] <= max($open1C, $open24C) ) {
                            $poenUSDT = true;
                            $side = 'SELL';
                            $sort_symbols = array_slice($symbols, (0 - $formula['items']));// 取後三個元素
                            $refer_profit = $refer_sell_profit;
        
                            $judge_1_str = sprintf('<span class="label label-warning">「反向開單」</span>:<span class="label label-danger">做空</span>後三:獲利%s％', $refer_profit);
                        } else {
                            $judge_1_str = '不反向-X';
                        }
                        // $remark_main['msg'][] = ['message' => sprintf('「反向開單」:1C(%s) > 最新價(%s), 最新價(%s) 介於 [1-C(%s) ~ 24-C(%s)]:%s', $open1C, $refer_price['price'], $refer_price['price'], $open1C, $open24C, $judge_1_str)];
                        $remark_main['msg'][] = ['message' => sprintf('「反向開單」:((最新價(%s) - 1Hopen(%s)) - (1C(%s) -  最新價(%s))) = (%s) < 0:做空, 最新價(%s) 介於 [1-C(%s) ~ 24-C(%s)]:%s', $refer_price['price'], $refer_1hk['open'], $open1C, $refer_price['price'], $pullWhere, $refer_price['price'], $open1C, $open24C, $judge_1_str)];
                        unset($judge_1_str);
                        // // 參考-6C測試
                        // if( $open1C >= $refer_price['price'] && $refer_price['price'] <= $open6C ) {
                        //     $remark_main['msg'][] = ['message' => sprintf('「參考資料」:最新價(%s) 介於 [1-C(%s) ~ 6-C(%s)]:反向-O', $refer_price['price'], $open1C, $open6C)];
                        // } else {
                        //     $remark_main['msg'][] = ['message' => sprintf('「參考資料」:最新價(%s) 介於 [1-C(%s) ~ 6-C(%s)]:不反向-X', $refer_price['price'], $open1C, $open6C)];
                        // }
                    }
                } else {
                    // C > Btc, Btc CDR < 0 不動作
                    $this->message('2:C > Btc, Btc CDR < 0 不動作');
                    $poenUSDT = false;

                    $remark_main['msg'][] = ['message' => sprintf('<span class="label label-info">「策略二判斷」</span>:C(%s) 大於 [%s]最新價(%s): &#8743; 1 4 & CDR(%s)負向:右下(2):<span class="label label-warning">不動作</span>:time(%s)', $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr, time())];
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
                if ( $cdr > 0) {
                    // C < Btc, Btc CDR > 0 不動作
                    $this->message('3:C < Btc, Btc CDR > 0 不動作');
                    $poenUSDT = false;

                    $remark_main['msg'][] = ['message' => sprintf('<span class="label label-info">「策略二判斷」</span>:C(%s) 小於 [%s]最新價(%s): &#8744; 1 4 & CDR(%s)正向:左上(3):<span class="label label-warning">不動作</span>:time(%s)', $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr, time())];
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
                } else {
                    // C < Btc, Btc CDR < 0 做空後三
                    $this->message('4:C < Btc, Btc CDR < 0 做空後三');
                    $poenUSDT = true;
                    $side = 'SELL';
                    $sort_symbols = array_slice($symbols, (0 - $formula['items']));// 取後三個元素
                    $refer_profit = $refer_sell_profit;

                    $remark_main['msg'][] = ['message' => sprintf('<span class="label label-info">「策略二判斷」</span>:C(%s) 小於 [%s]最新價(%s): &#8744; 2 3 & CDR(%s)負向:右上(4):<span class="label label-danger">做空</span>後三:獲利%s％:time(%s)', $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr, $refer_profit, time())];

                    // 反像開單
                    // 做空後三-反向開單：3C < 現價
                    if ( $envOpenStrategy == '1HOUR' ) {
                        // (Btc - 1Hopen) - (1C - Btc) > 0, 做多
                        // (($refer_price['price'] - $refer_1hk['open']) - ($open1C - $refer_price['price'])) > 0

                        // if ( $open1C < $refer_price['price'] && $refer_price['price'] >= min($open1C, $open24C) && $refer_price['price'] <= max($open1C, $open24C) ) {
                        $pullWhere = (($refer_price['price'] - $refer_1hk['open']) - ($open1C - $refer_price['price']));
                        if ( $pullWhere > 0 && $refer_price['price'] >= min($open1C, $open24C) && $refer_price['price'] <= max($open1C, $open24C) ) {
                            $poenUSDT = true;
                            $side = 'BUY';
                            $sort_symbols = array_slice($symbols, 0, $formula['items']);// 取前三個元素
                            $refer_profit = $refer_buy_profit;
        
                            $judge_1_str = sprintf('<span class="label label-warning">「反向開單」</span>:<span class="label label-success">做多</span>前三:獲利%s％', $refer_profit);
                        } else {
                            $judge_1_str = '不反向-X';
                        }
                        // $remark_main['msg'][] = ['message' => sprintf('「反向開單」:1C(%s) < 最新價(%s), 最新價(%s) 介於 [1-C(%s) ~ 24-C(%s)]:%s', $open1C, $refer_price['price'], $refer_price['price'], $open1C, $open24C, $judge_1_str)];
                        $remark_main['msg'][] = ['message' => sprintf('「反向開單」:((最新價(%s) - 1Hopen(%s)) - (1C(%s) -  最新價(%s))) = (%s) > 0:做多, 最新價(%s) 介於 [1-C(%s) ~ 24-C(%s)]:%s', $refer_price['price'], $refer_1hk['open'], $open1C, $refer_price['price'], $pullWhere, $refer_price['price'], $open1C, $open24C, $judge_1_str)];
                        unset($judge_1_str);
                        // 參考-6C測試
                        // if( $open1C >= $refer_price['price'] && $refer_price['price'] <= $open6C ) {
                        //     $remark_main['msg'][] = ['message' => sprintf('「參考資料」:最新價(%s) 介於 [1-C(%s) ~ 6-C(%s)]:反向-O', $refer_price['price'], $open1C, $open6C)];
                        // } else {
                        //     $remark_main['msg'][] = ['message' => sprintf('「參考資料」:最新價(%s) 介於 [1-C(%s) ~ 6-C(%s)]:不反向-X', $refer_price['price'], $open1C, $open6C)];
                        // }
                    }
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

                    $order_data = $JS->tidyMarketUsdtOrderApiData();// 市價整理
                    // $order_data = $JS->tidyLimitUsdtOrderApiData();// 最新價整理
                    // print_r($order_data);
                    $Target->order_data = $order_data;

                    // 價錢精度紀錄做備註
                    $remark['msg'][] = ['message' => sprintf('「策略二」:[開單精準度]目標幣種最大交易量:%s(要乘槓桿),單位精度:%s,價錢精度:%s,開倉估價:%s,開倉單位:%s,預估價值:%s', $sort['maxMoveOrderLimit'], $sort['quantityPrecision'], $sort['pricePrecision'], $symbol_hour['price'], $order_data['quantity'], $symbol_hour['price'] * $order_data['quantity'])];
                    $Target->remark = json_encode($remark);
                    // 除錯標記到購買合約跳離
                    if ($debug) {
                        $this->message('DEBUG模式:只跑過程不做訂單處理', 'question');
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
                        $remark['msg'][] = ['message' => sprintf('「策略二」:送API發生錯誤:%s', $order_res['msg'])];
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
                        $t = $JS->tidStopProfitUsdtData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);

                        $profit_data = $JS->tidyProfitMarketOrderApiData($order_res['orderId'], $sort['tickSize']);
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

                        $stop_data = $JS->tidyStorMarketOrderApiData($order_res['orderId'], $sort['tickSize']);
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
            $this->message('＃時間段是否有任務:無', 'error');
        }
        
        $this->message('# 0.結束' . time(), 'question');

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
