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
    protected $description = '加密貨幣-幣安:Will-策略一-20240524';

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

        // lib
        $WS = new WillUSDTStrategy();// Lib創建
        $this->message('一、查詢任務資料', 'line');
        $Taks = $WS->QueryStrategyTasks();
        if ( $Taks->isNotEmpty() ) {
            $this->message('[查詢任務資料]:有');
            $remark_main['msg'][] = ['message' => '[查詢任務資料]:有'];
            foreach ( $Taks as $ftk=>$cron_tak ) {
                $this->message('[查詢任務資料]:資料');
                $remark = $remark_main;
                $remark['msg'][] = ['message' => sprintf('[查詢任務資料]:資料[%s]', $cron_tak->title)];
                // print_r($cron_tak);
                $this->message('[查詢任務資料]:策略變數讀取進Class');
                $WS->loadStrategyData($cron_tak->strategy);

                // 測試區
                if ( $debug ) {
                    // $cron_tak->symbol = 'SOLUSDT';
                }
                // 做資料
                $data = [
                    'target_id' => $cron_tak->id,
                    'symbol' => $cron_tak->symbol,
                    'side' => 'PAUSE',
                    'way' => $strategy['no'],// 策略編號
                    'round' => 1,
                    'leverage' => $cron_tak->leverage,
                    'value' => $cron_tak->value,
                    'remark' => json_encode($remark),
                ];
                $TargetLog = CryptoTargetTwoLog::create($data);

                // 抓開單判斷資料
                $this->message('[查幣安api]:5分K算5單位移動平均線、布林通道移動平均線');
                $symbolMa = $WS->getUsdtSymbolEmaData($cron_tak->symbol);
                // print_r($symbolMa);

                // 開單判斷
                if ( $symbolMa['sma'][0] < $symbolMa['boll_sma'][0] && $symbolMa['sma'][2] > $symbolMa['boll_sma'][2] ) {
                    $this->message('移動平均線:有交叉-漲幅');
                    $remark['msg'][] = ['message' => sprintf('[開單判斷]:%s有交叉-漲幅', $cron_tak->symbol)];

                    $TargetLog->side = 'BUY';
                } else if ( $symbolMa['sma'][0] > $symbolMa['boll_sma'][0] && $symbolMa['sma'][2] < $symbolMa['boll_sma'][2] ) {
                    $this->message('移動平均線:有交叉-跌幅');
                    $remark['msg'][] = ['message' => sprintf('[開單判斷]:%s有交叉-跌幅', $cron_tak->symbol)];

                    $TargetLog->side = 'SELL';
                } else {
                    $this->message('移動平均線:沒交集');
                    $remark['msg'][] = ['message' => sprintf('[開單判斷]:%s沒交集', $cron_tak->symbol)];
                }

                // 開單
                if ( $TargetLog->side != 'PAUSE' ) {
                    // 反向的強平
                    $this->message('開單判定:反向的單強平');

                    

                    // 開單
                    $this->message('開單判定:開單');


                }

                $TargetLog->remark = json_encode($remark);
                $TargetLog->save();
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
