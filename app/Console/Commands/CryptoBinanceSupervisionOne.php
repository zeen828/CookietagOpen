<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// 紙飛機
use NotificationChannels\Telegram\TelegramMessage;
// Model
use App\Models\Crypto\CryptoSupervisionOne;
// Redis
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;
// 自訂幣安api
use App\Libraries\Binance\JustinUSDTStrategy;

class CryptoBinanceSupervisionOne extends Command
{
    /**
     * The name and signature of the console command.
     * 指令: php artisan crypto-binance:supervision-one
     *
     * @var string
     */
    protected $signature = 'crypto-binance:supervision-one';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安:監控插針-One';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . ':開始', 'alert');

        // 變數整理
        $debug = env('BINANCE_DEBUG', true);// 除錯
        if ( $debug ) {
            // 測試
            echo 'O';

        } else {
            // 正式
            echo 'X';

        }

        $JUS = new JustinUSDTStrategy();// Lib創建

        // 查要監控幣種
        $Supervisions = CryptoSupervisionOne::where('status' , '=', true)->get();
        if ( $Supervisions->isNotEmpty() ) {
            $this->message('監控任務：有', 'question');
            foreach ( $Supervisions as $Skey=>$Supervision ) {
                $this->message(sprintf('[%s]間空插針是否大於%s％', $Supervision->symbol, $Supervision->undulation));
                // print_r($Supervision);

                // 幣種K線查詢
                $klines = $JUS->queryUsdtSymbol1MinuteKlines($Supervision->symbol, $Supervision->k_target);

                // 取得第一筆資料(最高/最低)
                $firstK = reset($klines);
                // print_r($firstK);
                $s_high = $firstK[2];// 最高價
                $s_low = $firstK[3];// 最低價

                // 取得最後一筆資料(最低/最高｜收盤)
                $lastK = end($klines);
                // print_r($lastK);
                $e_high = $lastK[2];// 最高價
                $e_low = $lastK[3];// 最低價
                $price = $lastK[4];// 收盤價(現價)

                $buy = $e_high - $s_low;// 插針多
                $sell = $s_high - $e_low;// 插針空
                $price1 = ( $lastK[4] / 100 ) * $Supervision->undulation;// 收盤價(現價) / 100 * 3 = 3%

                $message = sprintf("『插針通知-%s』\n收盤價%s(現價)，\n估%s％插針值%s，\n多頭五分📈價差%s，\n空投五分📉價差%s", $Supervision->symbol, $price, $Supervision->undulation, $price1, $buy, $sell);
                $this->message($message);

                // 通知條件
                if ( $buy > $price1 || $sell > $price1 || true ) {
                    $this->message('插針了', 'warn');

                    // https://api.telegram.org/bot6733008320:AAFn9rDLMxMQHr7Iu5XDcGkcAN3hAf3YQkA/getUpdates
                    $Token = '6733008320:AAFn9rDLMxMQHr7Iu5XDcGkcAN3hAf3YQkA';// BTCUSDT

                    // https://api.telegram.org/bot6770419176:AAGx2-hB6ZO11XVKYa2A__iJGjIU0xMFacY/getUpdates
                    // $Token = '6770419176:AAGx2-hB6ZO11XVKYa2A__iJGjIU0xMFacY';// ETHUSDT

                    // https://api.telegram.org/bot6794762154:AAFkwUt30ZoTzT3NB6l2UhJ1lv8S41a2l-Q/getUpdates
                    // $Token = '6794762154:AAFkwUt30ZoTzT3NB6l2UhJ1lv8S41a2l-Q';// SOLUSDT

                    $ChatId = '-4006142272';// 以太練-測試-Group
                    // $ChatId = '-4027599430';// 開發-測試-Group

                    $telegram = TelegramMessage::create();
                    $telegram->telegram->setToken($Token);// 切換Token
                    $telegram->content($message);
                    $telegram->to($ChatId);
                    $telegram->send();
                } else {
                    $this->message('沒插針跡象');
                }
            }
        } else {
            $this->message('監控任務：無', 'error');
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
