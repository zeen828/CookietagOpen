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
    protected $description = '加密貨幣-幣安:Justin-對衝消單(2024-05-29)';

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
        $CronDatas = $JS->QueryHedgingTasks();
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

                // BTC查詢api的CRD
                $refer_hour = $JS->queryUsdtSymbol24Hour($opt['strategy']['refer']);
                // print_r($refer_hour);
                $refer_1hk = $JS->queryUsdtSymbolKlinesHour($opt['strategy']['refer'], 1);
                // print_r($refer_1hk);
                $refer_price = $JS->queryUsdtSymbolPrice($opt['strategy']['refer']);
                // print_r($refer_price);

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

                // 測試用
                if ( $debug ) {
                    // $refer_hour['cdr'] = -5;// 空
                    // $refer_hour['cdr'] = 5;// 多
                    // $cdr = -5;// 空
                    // $cdr = 5;// 多
                    // $refer_price['price'] = 5000;// 多
                    // $refer_price['price'] = 100000;// 空
                }

                // 策略二開單判定
                if ( $refer_price['price'] > $open_24c ) {
                    if ( $refer_1hk['cdr'] < 0) {
                        // C < Btc, Btc CDR < 0 做空後三
                        $this->message('4:C < Btc, Btc CDR < 0 做空後三');
                        // 逆向關單
                        if ( $envCloseStrategy ) {
                            $this->message('逆向關單');
                            $closeTargets = CryptoTargetLog::where('side', '=', 'BUY')->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                            if ( $closeTargets->isNotEmpty() ) {
                                $this->message('逆向關單:有資料');
                                foreach ( $closeTargets as $mstK=>$closeTarget ) {
                                    if ( !$debug ) {
                                        $JS->closeUsdtOrder($closeTarget->crypto, $closeTarget->order_id, $closeTarget->profit_id, $closeTarget->stop_id);
                                    }
                                    $closeTarget_remark = json_decode($closeTarget->remark, true);
                                    // print_r($closeTarget_remark);
                                    $closeTarget_remark['msg'][] = ['message' => sprintf('「逆向關單」:<span class="label label-warning">訂單取消</span>:TW-%s C(%s) 大於 [%s]最新價(%s) & CDR(%s)負向:右下(2):<span class="label label-warning">不動作</span>', $now, $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr)];
                                    $closeTarget->order_status = 'CANCELED';
                                    $closeTarget->profit_status = 'CANCELED';
                                    $closeTarget->stop_status = 'CANCELED';
                                    $closeTarget->remark = json_encode($closeTarget_remark);
                                    $closeTarget->save();
                                }
                            }
                        }
                    } else{
                        // C < Btc, Btc CDR > 0 不動作
                        $this->message('3:C < Btc, Btc CDR > 0 不動作');
                        // 逆向關單
                        if ( $envCloseStrategy ) {
                            $this->message('逆向關單');
                            $closeTargets = CryptoTargetLog::where('side', '=', 'SELL')->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                            if ( $closeTargets->isNotEmpty() ) {
                                $this->message('逆向關單:有資料');
                                foreach ( $closeTargets as $mbtK=>$closeTarget ) {
                                    if ( !$debug ) {
                                        $JS->closeUsdtOrder($closeTarget->crypto, $closeTarget->order_id, $closeTarget->profit_id, $closeTarget->stop_id);
                                    }
                                    $closeTarget_remark = json_decode($closeTarget->remark, true);
                                    // print_r($closeTarget_remark);
                                    $closeTarget_remark['msg'][] = ['message' => sprintf('「逆向關單」:<span class="label label-warning">訂單取消</span>:TW-%s C(%s) 大於 [%s]最新價(%s) & CDR(%s)正向:左上(3):<span class="label label-warning">不動作</span>', $now, $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr)];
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
                    if ( $refer_1hk['cdr'] > 0) {
                        // C > Btc, Btc CDR > 0 做多前三
                        $this->message('1:C > Btc:&#8743;, Btc CDR > 0 做多前三');
                        // 逆向關單
                        if ( $envCloseStrategy ) {
                            $this->message('逆向關單');
                            $closeTargets = CryptoTargetLog::where('side', '=', 'SELL')->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                            if ( $closeTargets->isNotEmpty() ) {
                                $this->message('逆向關單:有資料');
                                foreach ( $closeTargets as $mbtK=>$closeTarget ) {
                                    if ( !$debug ) {
                                        $JS->closeUsdtOrder($closeTarget->crypto, $closeTarget->order_id, $closeTarget->profit_id, $closeTarget->stop_id);
                                    }
                                    $closeTarget_remark = json_decode($closeTarget->remark, true);
                                    // print_r($closeTarget_remark);
                                    $closeTarget_remark['msg'][] = ['message' => sprintf('「逆向關單」:<span class="label label-warning">訂單取消</span>:TW-%s C(%s) 大於 [%s]最新價(%s) & CDR(%s)正向:左下(1):做多前三', $now, $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr)];
                                    $closeTarget->order_status = 'CANCELED';
                                    $closeTarget->profit_status = 'CANCELED';
                                    $closeTarget->stop_status = 'CANCELED';
                                    $closeTarget->remark = json_encode($closeTarget_remark);
                                    $closeTarget->save();
                                }
                            }
                        }
                    } else{
                        // C > Btc, Btc CDR < 0 不動作
                        $this->message('2:C > Btc, Btc CDR < 0 不動作');
                        // 逆向關單
                        if ( $envCloseStrategy ) {
                            $this->message('逆向關單');
                            $closeTargets = CryptoTargetLog::where('side', '=', 'BUY')->where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
                            if ( $closeTargets->isNotEmpty() ) {
                                $this->message('逆向關單:有資料');
                                foreach ( $closeTargets as $mstK=>$closeTarget ) {
                                    if ( !$debug ) {
                                        $JS->closeUsdtOrder($closeTarget->crypto, $closeTarget->order_id, $closeTarget->profit_id, $closeTarget->stop_id);
                                    }
                                    $closeTarget_remark = json_decode($closeTarget->remark, true);
                                    // print_r($closeTarget_remark);
                                    $closeTarget_remark['msg'][] = ['message' => sprintf('「逆向關單」:<span class="label label-warning">訂單取消</span>:TW-%s C(%s) 大於 [%s]最新價(%s) & CDR(%s)負向:右下(2):<span class="label label-warning">不動作</span>', $now, $openC, $opt['strategy']['refer'], $refer_price['price'], $cdr)];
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
