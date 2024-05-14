<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
// use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// Redis
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;
// 自訂幣安api
use App\Libraries\Binance\JustinUSDTStrategy;

class CryptoBinanceJustinProfitStop extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:justin-profit-stop
     *
     * @var string
     */
    protected $signature = 'crypto-binance:justin-profit-stop';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安：Justin-補止盈止損單';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Log::info($this->description);
        $this->message($this->description . '：開始', 'alert');

        // 變數整理
        $app = env('APP_NAME');
        $redis = [];// 緩存用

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
