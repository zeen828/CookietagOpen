<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
use App\Models\Crypto\CryptoTargetTwo;
use App\Models\Crypto\CryptoTargetTwoLog;
// Redis
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;
// 自訂幣安api
use App\Libraries\Binance\WillUSDTStrategy;

class CryptoBinanceWillStrategyOne extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:will-strategy-one
     *
     * @var string
     */
    protected $signature = 'crypto-binance:will-strategy-one';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安:Will-策略-One(20240524)';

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
        $conf = config('binance');
        $strategy = $conf['strategy']['1'];
        $remark_main = [];// 主線備註
        $remark_main['remark'] = 'MA策略開單';

        // lib
        $WS = new WillUSDTStrategy();// Lib創建
        $this->message('一、查詢任務資料', 'line');
        $Taks = $WS->QueryStrategyTasks();
        if ( $Taks->isNotEmpty() ) {
            $this->message('[查詢任務資料]:有');
            $remark_main['msg'][] = ['message' => '[查詢任務資料]:有'];
            foreach ( $Taks as $ftk=>$cron_tak ) {
                $this->message('二、處理迴圈資料', 'line');
                $remark = $remark_main;
                $remark['msg'][] = ['message' => sprintf('[查詢任務資料]:資料[%s]', $cron_tak->title)];
                // print_r($cron_tak);
                // $this->message('[查詢任務資料]:策略變數讀取進Class');
                // $WS->loadStrategyData($cron_tak->strategy);

                $this->message('三、取得現在價錢＆取得MA運算值', 'line');
                // 現在價錢
                $symbolPrice = $WS->queryUsdtSymbolPrice($cron_tak->symbol);
                $remark['open'] = $symbolPrice;
                // print_r($symbolPrice);

                $symbol1MKlines = $WS->queryUsdtSymbol1MinuteKlines($cron_tak->symbol, 5);
                $remark['kline1m'] = $symbol1MKlines;
                // print_r($symbol1MKlines);

                // 抓開單判斷資料
                $symbolSma = $WS->getUsdtSymbolSmaData($cron_tak->symbol);
                $remark['ma'] = $symbolSma;
                // print_r($symbolSma);

                // 測試區
                if ( $debug ) {
                    // $cron_tak->symbol = 'SOLUSDT';
                    // $symbolSma = [
                    //     // 漲幅
                    //     'sma' => [
                    //         0.12596,
                    //         0,
                    //         0.10596,
                    //     ],
                    //     'boll_sma' => [
                    //         0.13596,
                    //         0,
                    //         0.09596,
                    //     ],
                    //     // 跌幅
                    //     'sma' => [
                    //         0.12596,
                    //         0,
                    //         0.10596,
                    //     ],
                    //     'boll_sma' => [
                    //         0.10596,
                    //         0,
                    //         0.12596,
                    //     ],
                    // ];
                }

                // SMA判斷職調整
                $firstSma = reset($symbolSma['sma']);// 返回第一個元素
                $lastSma = end($symbolSma['sma']);// 返回最後一個元素
                $firstBsma = reset($symbolSma['boll_sma']);// 返回第一個元素
                $lastBsma = end($symbolSma['boll_sma']);// 返回最後一個元素

                // 算度數(X放價錢,Y放時間)
                $angle = $WS->calculateAngle($firstSma, -1, $lastSma, 0);

                $angle1mOpen = $WS->calculateAngle($symbol1MKlines[0][1], -1, $symbol1MKlines[4][1], 0);
                $angle1mHigh = $WS->calculateAngle($symbol1MKlines[0][2], -1, $symbol1MKlines[4][2], 0);
                $angle1mLow = $WS->calculateAngle($symbol1MKlines[0][3], -1, $symbol1MKlines[4][3], 0);
                $angle1mClose = $WS->calculateAngle($symbol1MKlines[0][4], -1, $symbol1MKlines[4][4], 0);

                $remark['msg'][] = ['message' => sprintf('[角度]:角度%s,<br/>1M開盤角度%s,<br/>1M最高角度%s,<br/>1M最低角度%s,<br/>1M收盤角度%s,<br/>', $angle, $angle1mOpen, $angle1mHigh, $angle1mLow, $angle1mClose)];

                $this->message('四、線上反向單結算，避免蜻蜓點水', 'line');
                // $WS->PriceReverseCloseUsdtOrder($cron_tak->symbol, $symbolPrice['price']);
                if ( $lastSma > $lastBsma ) {
                    // 趨勢在上方，關閉線上反向單
                    $this->message('[反向單結算]:趨勢在上方看多,結算空單');
                    $WS->CloseReverseSymbolUsdtOrder($cron_tak->symbol, 'BUY', $symbolPrice);
                } else {
                    // 趨勢在下方，關閉線上反向單
                    $this->message('[反向單結算]:趨勢在下方看空,結算多單');
                    $WS->CloseReverseSymbolUsdtOrder($cron_tak->symbol, 'SELL', $symbolPrice);
                }

                $this->message('五、MA交叉策略判斷', 'line');
                // 開單判斷
                if ( $firstSma < $firstBsma && $lastSma > $lastBsma ) {
                    // bsma    sma
                    //      /
                    //  sma   bsma
                    $this->message('[開單判斷]:有交叉漲幅-開單');
                    $remark['remark'] = '交叉漲幅-作多';
                    $remark['msg'][] = ['message' => sprintf('[開單判斷]:%s < %s & %s > %s;', $firstSma, $firstBsma, $lastSma, $lastBsma)];
                    $remark['msg'][] = ['message' => sprintf('[開單判斷]:%s有交叉漲幅,角度%s-<span class="label-success">做多</span>', $cron_tak->symbol, $angle)];

                    $side = 'BUY';

                    // if ( $angle < 25 ) {
                    //     $remark['msg'][] = ['message' => sprintf('[開單判斷]:作多,角度%s小於25-<span class="label-warning">不開單</span>', $angle)];

                    //     $side = 'PAUSE';
                    // }
                } else if ( $firstSma > $firstBsma && $lastSma < $lastBsma ) {
                    //  sma   bsma
                    //      \
                    // bsma    sma
                    $this->message('[開單判斷]:有交叉跌幅-開單');
                    $remark['remark'] = '交叉跌幅-做空';
                    $remark['msg'][] = ['message' => sprintf('[開單判斷]:%s > %s & %s < %s:', $firstSma, $firstBsma, $lastSma, $lastBsma)];
                    $remark['msg'][] = ['message' => sprintf('[開單判斷]:%s有交叉跌幅,角度%s-<span class="label-danger">做空</span>', $cron_tak->symbol, $angle)];

                    $side = 'SELL';

                    // if ( $angle > 145 ) {
                    //     $remark['msg'][] = ['message' => sprintf('[開單判斷]:作空,角度%s大於145-<span class="label-warning">不開單</span>', $angle)];

                    //     $side = 'PAUSE';
                    // }
                } else {
                    //  sma    sma
                    //      =
                    // bsma   bsma
                    $this->message('[開單判斷]:沒交集-不開單', 'warn');
                    $remark['remark'] = '沒交集-不開單';
                    $remark['msg'][] = ['message' => sprintf('[開單判斷]:%s != %s & %s != %s:', $firstSma, $firstBsma, $lastSma, $lastBsma)];
                    $remark['msg'][] = ['message' => sprintf('[開單判斷]:%s沒交集,角度%s-<span class="label-warning">不開單</span>', $cron_tak->symbol, $angle)];

                    $side = 'PAUSE';
                }

                $this->message('六、記錄資料', 'line');
                // 做資料
                $data = [
                    'target_id' => $cron_tak->id,
                    'symbol' => $cron_tak->symbol,
                    'side' => 'PAUSE',
                    'way' => $strategy['no'],// 策略編號
                    'round' => 1,
                    'leverage' => $cron_tak->leverage,
                    'value' => $cron_tak->value,
                    'angle' => $angle,
                    'remark' => json_encode($remark),
                ];
                $TargetLog = CryptoTargetTwoLog::create($data);

                $this->message('七、開單程序', 'line');
                // 開單
                if ( $side != 'PAUSE' ) {
                    // 不重複開單
                    $this->message('[線上單檢查]:有在線上執行單?');
                    $modelTargetTwoLog = CryptoTargetTwoLog::where('symbol', '=', $cron_tak->symbol)->where('side', '=', $side)->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW');
                    if ( $modelTargetTwoLog->exists() ) {
                        $this->message('[線上單檢查]:線上有單-不開單', 'warn');
                        $remark['remark'] = '有單-不開單';
                        $remark['msg'][] = ['message' => '[線上單檢查]:線上單有單-<span class="label-warning">不開單</span>'];
                        $TargetLog->remark = json_encode($remark);
                        $TargetLog->save();
                        $this->message('', 'newLine');
                        continue;
                    }

                    // 開單
                    $this->message('開單判定:開單');
                    $TargetLog->side = $side;

                    // $symbols = $WS->mergeUsdtSymbols24HourInfo();
                    // print_r($symbols);

                    // $symbols = $WS->queryUsdtSymbol24Hour($cron_tak->symbol);
                    // print_r($symbols);

                    $symbolsInfo = $WS->queryUsdtSymbolsInfo($cron_tak->symbol);
                    $remark['info'] = $symbolsInfo;
                    // print_r($symbolsInfo);

                    $symbolsHour = $WS->queryUsdtSymbol24Hour($cron_tak->symbol);
                    $remark['hour'] = $symbolsHour;
                    // print_r($symbolsHour);

                    $TargetLog->cdr = $symbolsHour['cdr'];
                    $TargetLog->price = $symbolsHour['price'];
                    $TargetLog->day_high = $symbolsHour['day_high'];
                    $TargetLog->day_low = $symbolsHour['day_low'];

                    $TargetLog->contract = true;
                    $TargetLog->order_status = 'NEW';
                    $TargetLog->profit_status = 'NEW';
                    $TargetLog->stop_status = 'NEW';        
                }

                $TargetLog->remark = json_encode($remark);
                $TargetLog->save();
                $this->message('', 'newLine');
            }
        } else {
            $this->message('[查詢任務資料]:無', 'error');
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
