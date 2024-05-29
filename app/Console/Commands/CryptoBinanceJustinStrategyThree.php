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
                    // 1C
                    $open1C = ( ( $refer_1hk['high'] - $refer_1hk['low'] ) * ( 1 + ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_1hk['low'];
                    $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 1H最高(%s) - 1H最低(%s) ) * ( 1 + ( B(%s) / 100)) * %s ] + 1H最低(%s) = 1-C(%s)', $refer_1hk['high'], $refer_1hk['low'], $openB, $formula['three_refer'], $refer_1hk['low'], $open1C)];
                } else {
                    // [ (24H最高 - 24H最低) * (1 - (B / 100)) * 0.5 ] + 24H最低 = C : 參考幣(BTC)目前價 低於[60000] : 1 - (B / 100)
                    // 24C
                    $open24C = ( ( $refer_hour['day_high'] - $refer_hour['day_low'] ) * ( 1 - ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_hour['day_low'];
                    $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 24H最高(%s) - 24H最低(%s) ) * ( 1 - ( B(%s) / 100)) * %s ] + 24H最低(%s) = 24-C(%s)', $refer_hour['day_high'], $refer_hour['day_low'], $openB, $formula['three_refer'], $refer_hour['day_low'], $open24C)];
                    // 1C
                    $open1C = ( ( $refer_1hk['high'] - $refer_1hk['low'] ) * ( 1 - ( $openB / 100 ) ) * $formula['three_refer'] ) + $refer_1hk['low'];
                    $remark_main['msg'][] = ['message' => sprintf('「公式」:[ ( 1H最高(%s) - 1H最低(%s) ) * ( 1 - ( B(%s) / 100)) * %s ] + 1H最低(%s) = 1-C(%s)', $refer_1hk['high'], $refer_1hk['low'], $openB, $formula['three_refer'], $refer_1hk['low'], $open1C)];
                }

                $remark_main['msg'][] = ['message' => '使用1H資料跑「開單策略」'];
                $openC = $open24C;
                $openXC = $open1C;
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
                $remark_main['msg'][] = ['message' => sprintf('「統計結果」:A(%s), B(%s), C(%s), X(%s), 作多獲利(%s), 作空獲利(%s)', $openA, $openB, $openC, $refer_x, $refer_buy_profit, $refer_sell_profit)];

                print_r($opt);
                print_r($formula);
                print_r($remark_main);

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
