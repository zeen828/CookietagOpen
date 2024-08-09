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
use App\Libraries\Binance\SupervisionUSDTStrategy;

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
            $Token = '6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU';// 黑iphone - ZORRO SERVICE BOT @zorro_service_bot:
            $ChatId = '-1002248657408';// 黑iphone - 測試頻
        } else {
            // 正式
            $Token = '6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU';// 黑iphone - ZORRO SERVICE BOT @zorro_service_bot:
            $ChatId = '-1002245012592';// 黑iphone - 插針頻
        }

        $SUS = new SupervisionUSDTStrategy();// Lib創建

        // 查要監控幣種
        // $Supervisions = CryptoSupervisionOne::where('status' , '=', true)->get();
        $Supervisions = $SUS->QueryModelSupervision();
        if ( $Supervisions->isNotEmpty() ) {
            $this->message('監控任務：有', 'question');
            foreach ( $Supervisions as $Skey=>$Supervision ) {
                $this->message(sprintf('[%s]間空插針是否大於%s％', $Supervision->symbol, $Supervision->scale));
                // print_r($Supervision);



                // 幣種K線查詢
                // switch ( $Supervision->k_refer ) {
                //     case '1d':
                //         $this->message('使用一日K資料');
                //         $klines = $SUS->queryUsdtSymbol1DayKlines($Supervision->symbol, $Supervision->k_target);
                //         break;
                //     case '1h':
                //         $this->message('使用一小時K資料');
                //         $klines = $SUS->queryUsdtSymbol1HourKlines($Supervision->symbol, $Supervision->k_target);
                //         break;
                //     case '10m':
                //         $this->message('使用三十分鐘K資料');
                //         $klines = $SUS->queryUsdtSymbol30MinuteKlines($Supervision->symbol, $Supervision->k_target);
                //         break;
                //     case '5m':
                //         $this->message('使用五分鐘K資料');
                //         $klines = $SUS->queryUsdtSymbol5MinuteKlines($Supervision->symbol, $Supervision->k_target);
                //         break;
                //     case '1m':
                //     default:
                //         $this->message('使用一分鐘K資料');
                //         $klines = $SUS->queryUsdtSymbol1MinuteKlines($Supervision->symbol, $Supervision->k_target);
                //         break;
                // }
                $klines = $SUS->GetSwitchReferKlines($Supervision->k_refer, $Supervision->symbol, $Supervision->k_target);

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

                if ( $Supervision->goal == 'POINT' ) {
                    // 指定點數
                    $this->message('使用點數比對');

                    $message = sprintf("『插針通知-%s』\n收盤價%s(現價)，\n設定插針值%s，\n多頭五分📈價差%s，\n空投五分📉價差%s", $Supervision->symbol, $price, $Supervision->point, $buy, $sell);
                    $this->message($message);

                    if ( $buy > $Supervision->point || $sell > $Supervision->point ) {
                        $this->message('插針了', 'warn');

                        $telegram = TelegramMessage::create();
                        $telegram->telegram->setToken($Token);// 切換Token
                        $telegram->content($message);
                        $telegram->to($ChatId);
                        $telegram->send();
                    } else {
                        $this->message('沒插針跡象');
                    }
                } else if ( $Supervision->goal == 'SCALE' ) {
                    // 收盤價換算
                    $this->message('使用收盤比例比對');
                    $price1 = ( $lastK[4] / 100 ) * $Supervision->scale;// 收盤價(現價) / 100 * 3 = 3%

                    $message = sprintf("『插針通知-%s』\n收盤價%s(現價)，\n估%s％插針值%s，\n多頭五分📈價差%s，\n空投五分📉價差%s", $Supervision->symbol, $price, $Supervision->scale, $price1, $buy, $sell);
                    $this->message($message);
    
                    if ( $buy > $price1 || $sell > $price1 ) {
                        $this->message('插針了', 'warn');

                        $telegram = TelegramMessage::create();
                        $telegram->telegram->setToken($Token);// 切換Token
                        $telegram->content($message);
                        $telegram->to($ChatId);
                        $telegram->send();    
                    } else {
                        $this->message('沒插針跡象');
                    }
                } else {
                    // 其他,理論上不會到這
                    $this->message('不比對');
                }

                // https://api.telegram.org/bot6341581604:AAHNXaqExkOVpQAkqzmpBE-9T2d-N19c9qQ/getUpdates
                // $Token = '6341581604:AAHNXaqExkOVpQAkqzmpBE-9T2d-N19c9qQ';// 黑iphone - Kerry Wang @KerryWangBot:

                // https://api.telegram.org/bot/getUpdates
                // $Token = '6399156503:AAEV1kYQam0mbGYDs4h3fvAGe29touZypyA';// 黑iphone - Kin Lo @Kin_LoBot:

                // https://api.telegram.org/bot/getUpdates
                // $Token = '6294234443:AAGyljT7DFbROFZVYeXt1Emoj-yQN8Wj9oA';// 黑iphone - Noriko Wu @NorikoWuBot:

                // https://api.telegram.org/bot/getUpdates
                // $Token = '6365256009:AAGOQsWqWpxiqlNoGgJOJ6K9_8xjsuoZA3U';// 黑iphone - Zi Kan @Zi_KanBot:

                // https://api.telegram.org/bot/getUpdates
                // $Token = '6314679478:AAE6c_C7wKkTofI8pm3pT3SIxxZVFZccgOo';// 黑iphone - YoC @liYoCBot:

                // https://api.telegram.org/bot/getUpdates
                // $Token = '6646743419:AAE0jI_ap_bLwZ8NI9I4xU8mHMNJYmxHVaY';// 黑iphone - Haolun @LiHaolun0828Bot:

                // https://api.telegram.org/bot/getUpdates
                // $Token = '6534627521:AAF7HvmGnplYM3sIZuWi9RvwFjsWZsrTTyQ';// 黑iphone - Lin Wei Tong @LinWeiTongBot:

                // https://api.telegram.org/bot/getUpdates
                // $Token = '6633289167:AAFJzUDA2qXxLysBm9Dx_ep5nZIbcYPtfHg';// 黑iphone - Adam @LiAdamBot:

                // https://api.telegram.org/bot/getUpdates
                // $Token = '6179771104:AAHJPIx7veTRjNqtSmoHIDcpdMwq6q7pOvM';// 黑iphone - Haolun @HaolunBot:

                // https://api.telegram.org/bot/getUpdates
                // $Token = '6583717041:AAHf5b_5yqVBbMHqyd2ovTAaBh9yu4xLc0g';// 黑iphone - Parcat @ParcatBot:

                // https://api.telegram.org/bot6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU/getUpdates
                // https://api.telegram.org/bot6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU/setWebhook?url=https://ts-openai.ddiudiu.com/api/telegram/webhook
                // https://api.telegram.org/bot6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU/getWebhookInfo
                // $Token = '6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU';// 黑iphone - ZORRO SERVICE BOT @zorro_service_bot:

                // $ChatId = '-4254709209';// 黑iphone - 測試群
                // $ChatId = '-1002248657408';// 黑iphone - 測試頻
                // $ChatId = '-1002245012592';// 黑iphone - 插針頻

                // https://api.telegram.org/bot6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU/getUpdates
                // $Token = '6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU';// 黑iphone - ZORRO SERVICE BOT @zorro_service_bot

                // https://api.telegram.org/bot6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU/setWebhook?url=https://ts-openai.ddiudiu.com/api/telegram/webhook
                // https://api.telegram.org/bot6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU/getWebhookInfo

                // https://api.telegram.org/bot6733008320:AAFn9rDLMxMQHr7Iu5XDcGkcAN3hAf3YQkA/getUpdates
                // $Token = '6733008320:AAFn9rDLMxMQHr7Iu5XDcGkcAN3hAf3YQkA';// BTCUSDT

                // https://api.telegram.org/bot6770419176:AAGx2-hB6ZO11XVKYa2A__iJGjIU0xMFacY/getUpdates
                // $Token = '6770419176:AAGx2-hB6ZO11XVKYa2A__iJGjIU0xMFacY';// ETHUSDT

                // https://api.telegram.org/bot6794762154:AAFkwUt30ZoTzT3NB6l2UhJ1lv8S41a2l-Q/getUpdates
                // $Token = '6794762154:AAFkwUt30ZoTzT3NB6l2UhJ1lv8S41a2l-Q';// SOLUSDT

                // $ChatId = '-4006142272';// 以太練-測試-Group
                // $ChatId = '-4027599430';// 開發-測試-Group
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
