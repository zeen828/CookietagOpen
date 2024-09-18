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

    protected $strategyA = '
    1.設定要運行幣種
      幣種、滾動次數、開單方向、開單價錢、結束價錢、誤差價錢、開單倍數、滾動衰退倍數、滾動止盈％、滾動止損％

    2.查詢幣種是否在任務列表，查詢幣種任務紀錄是否有開單

    2-1.未開過單：
        開單價 = 開單價 ± 誤差價錢
        倍數 = 開單倍數
        止盈止損%用計算後的開單價去算

    2-2.開過單：
        查詢滾倉次數
        開單價 = 開單價＋(開單價＊開單次數＊止盈%) ± 誤差價錢
        倍數 = 開單倍數-(開單次數＊滾動衰退倍數)
        止盈止損%用計算後的開單價去算

    3.幣安幣種價錢查詢，達到開倉價錢即開單
    ';

    protected $strategyB = '
    1.設定要運行幣種
      幣種、滾動次數、開單方向、開單價錢、結束價錢、誤差價錢、開單倍數、滾動衰退倍數、滾動止盈％、滾動止損％

    2.查詢幣種是否在任務列表，查詢幣種任務紀錄是否未開第一倉，查詢幣安價錢
        開單價 = 開單價 ± 誤差價錢
        倍數 = 開單倍數

    3.止盈：查詢開單次數是否還需要開單
        開單價 = 當下現價
        倍數 = 開單倍數-(開單次數＊滾動衰退倍數)

    4.止損：滾倉失敗該任務關閉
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
