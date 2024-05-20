<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Log
use Illuminate\Support\Facades\Log;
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
    protected $description = '加密貨幣-幣安:Justin-策略三';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        // 變數整理
        $debug = env('BINANCE_DEBUG', true);// 除錯

        Log::info($this->description);
        $this->message($this->description . ':開始', 'alert');

        // 變數整理
        $debug = env('BINANCE_DEBUG', true);// 除錯
        $app = env('APP_NAME');

        // lib
        $JS = new JustinUSDTStrategy();// Lib創建

        $Tasks = $JS->QueryStrategyTasks();
        // print_r($Tasks);
        if ( $Tasks->isNotEmpty() ) {
            $this->message('有任務', 'line');
            foreach ( $Tasks as $tk=>$task ) {
                print_r($task);
                // $

            }
        } else {
            $this->message('沒任務', 'warn');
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
