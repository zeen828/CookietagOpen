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

        // lib
        $WS = new WillUSDTStrategy();// Lib創建
        $this->message('一、查詢任務資料', 'line');
        $Taks = $WS->QueryStrategyTasks();
        if ( $Taks->isNotEmpty() ) {
            $this->message('[查詢任務資料]:有');
            foreach ( $Taks as $ftk=>$tak ) {
                $this->message('[查詢任務資料]:資料');
                // print_r($tak);
                $this->message('[查詢任務資料]:策略變數讀取進Class');
                $WS->loadStrategyData($tak->strategy);

                $symbol = 'SOLUSDT';
                $tak->symbol = 'SOLUSDT';

                $symbolMa = $WS->getUsdtSymbolEmaData($tak->symbol);
                print_r($symbolMa);

                if ( $symbolMa['sma'][0] > $symbolMa['boll_sma'][0] && $symbolMa['sma'][2] < $symbolMa['boll_sma'][2] ) {
                    $this->message('移動平均線:跌幅交叉');
                } else {
                    $this->message('移動平均線:跌幅平行');
                }

                if ( $symbolMa['sma'][0] < $symbolMa['boll_sma'][0] && $symbolMa['sma'][2] > $symbolMa['boll_sma'][2] ) {
                    $this->message('移動平均線:漲幅交叉');
                } else {
                    $this->message('移動平均線:漲幅平行');
                }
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
