<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// 紙飛機
// use NotificationChannels\Telegram\TelegramMessage;
// Model
// use App\Models\Crypto\CryptoSupervisionOne;
// Redis
// use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;
// 自訂幣安api
// use App\Libraries\Binance\SupervisionUSDTStrategy;

class CryptoBinanceScrollOne extends Command
{
    /**
     * The name and signature of the console command.
     * 指令: php artisan crypto-binance:scroll-one
     *
     * @var string
     */
    protected $signature = 'crypto-binance:scroll-one';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安:滾動開倉-One';

    protected $strategy = '
    1.取設定要運行幣種<br/>
      幣種、滾動次數、開單價、結束價、倍數、每回倍數衰退、每回判斷獲利％、價錢誤差值
    2.幣種是否有運行次數？查詢開單紀錄該幣種最新一筆0或次數
      開單價
    3.開單價錢是否有達到
    ';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . ':開始', 'alert');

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
