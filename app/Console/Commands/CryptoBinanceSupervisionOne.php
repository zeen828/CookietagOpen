<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// 紙飛機
use NotificationChannels\Telegram\TelegramMessage;
// Model
use App\Models\Crypto\CryptoSupervisionOne;
// Redis
// use Illuminate\Support\Facades\Cache;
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
    protected $description = '加密貨幣-幣安:監控插針-One(1)';

    protected $strategy = '
    1.取設定要運行幣種<br/>
    2.查幣安K棒資料(Lib整理資料)<br/>
    3.計算收盤比例(收盤價/1000*設定值)<br/>
    4-1.插針點數比對<br/>
    4-1-1.BUY走勢且BUY震盪大於插針點數,TG插針通知,有機會做SELL合約<br/>
    4-1-2.SELL走勢且SELL震盪大於插針點數,TG插針通知,有機會做BUY合約<br/>
    4-2.收盤比例比對<br/>
    4-2-1.BUY走勢且BUY震盪大於收盤比例,TG插針通知,有機會做SELL合約<br/>
    4-2-2.SELL走勢且SELL震盪大於收盤比例,TG插針通知,有機會做BUY合約<br/>
    5.Lib:建立有機會做(主體建議方向)合約紀錄<br/>
    6.Lib:15分鐘內插針監控次數第2次才開10X合約單,止盈15％止損25％<br/>';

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
            // 測試TG資料
            $Token = '6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU';// 黑iphone - ZORRO SERVICE BOT @zorro_service_bot:
            $ChatId = '-1002248657408';// 黑iphone - 測試頻
        } else {
            // 正式TG資料
            $Token = '6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU';// 黑iphone - ZORRO SERVICE BOT @zorro_service_bot:
            $ChatId = '-1002245012592';// 黑iphone - 插針頻
        }
        $CountWhere = 2;// 目標插針數

        $SUS = new SupervisionUSDTStrategy();// Lib創建

        // 查要監控幣種
        // $Supervisions = CryptoSupervisionOne::where('status' , '=', true)->get();
        $Supervisions = $SUS->QueryModelSupervision();
        if ( $Supervisions->isNotEmpty() ) {
            $this->message('監控任務：有', 'question');

            $telegram = TelegramMessage::create();
            $telegram->telegram->setToken($Token);// 切換Token
            $telegram->to($ChatId);

            foreach ( $Supervisions as $Skey=>$Supervision ) {
                // break;// 完全跳出
                // continue;// 只跳出一個回合
                $this->message(sprintf('[%s]監控插針是否大於%s％', $Supervision->symbol, $Supervision->scale));
                // print_r($Supervision);

                // 訊息
                $MsgArray = [
                    ['message' => $this->description],
                    ['message' => $this->strategy],
                ];

                $kline = $SUS->GetSwitchReferKlineData($Supervision->k_refer, $Supervision->symbol, $Supervision->k_target);
                // print_r($kline);
                if ( empty($kline['status']) ) {
                    // 沒資料跳過這回合
                    $this->message('沒資料跳出該回合', 'error');
                    continue;
                } else {
                    // $this->message('資料正確做發送準備', 'question');
                    // 有資料做TG發送準備
                    // $telegram = TelegramMessage::create();
                    // $telegram->telegram->setToken($Token);// 切換Token
                    // $telegram->to($ChatId);
                    // $telegram->content($message);
                    // $telegram->send();
                }

                // 測試區域
                if ( $debug ) {
                    // 模擬插針％
                    // $Supervision->goal = 'SCALE';
                    // $Supervision->scale = 24;
                    // 模擬插針數值
                    // $Supervision->goal = 'POINT';
                    // $Supervision->point = 1;
                    // $Supervision->goal = 'FUCK';
                    // Lib購買合約測試
                    // $data = $SUS->CreateModelUsdtOrderOne($Supervision, 'BUY', $CountWhere, $MsgArray);
                }

                // 幣種用比例換算插針價值(防呆計算)
                if ( !empty($kline['price']) && !empty($Supervision->scale)) {
                    $price1 = ( $kline['price'] / 1000 ) * $Supervision->scale;// 收盤價(現價) / 100 * 3 = 3%
                } else {
                    $price1 = 99999;
                }

                $DebugMsg = sprintf("『除錯訊息』\n(%s)%s，收盤價%s走勢%s，設定插針值%s，估%s％插針值%s，\n多頭%s分鍾📈震盪%s，\n空投%s分鍾📉震盪%s", $Supervision->id, $Supervision->symbol, $kline['price'], $kline['side'], $Supervision->point, $Supervision->scale / 10, $price1, $Supervision->k_target, $kline['buy_shock'], $Supervision->k_target, $kline['sell_shock']);
                $this->message($DebugMsg, 'line');
                $MsgArray[] = ['message' => $DebugMsg];

                if ( $Supervision->goal == 'POINT' ) {
                    // 指定點數
                    $GoalMsg = sprintf("『比對規則』指定點數數值，(%s)%s\n收盤價%s走勢%s", $Supervision->id, $Supervision->symbol, $kline['price'], $kline['side']);
                    $this->message($GoalMsg);
                    $MsgArray[] = ['message' => $GoalMsg];

                    if ( $kline['side'] == 'BUY' && $kline['buy_shock'] > $Supervision->point ) {
                        $message = sprintf("『插針通知』(%s)%s，\n現價%s，\n設定插針數值%s，\n多頭%s分鍾📈震盪%s，\n可考慮做SELL單", $Supervision->id, $Supervision->symbol, $kline['price'], $Supervision->point, $Supervision->k_target, $kline['buy_shock']);
                        $this->message($message, 'warn');
                        $MsgArray[] = ['message' => $message];

                        // 發TG訊息
                        $telegram->content($message);
                        $telegram->send();

                        // 建立model跟合約訂單
                        $data = $SUS->CreateModelUsdtOrderOne($Supervision, 'SELL', $CountWhere, $MsgArray);
                    } elseif ( $kline['side'] == 'SELL' && $kline['sell_shock'] > $Supervision->point ) {
                        $message = sprintf("『插針通知』(%s)%s，\n現價%s，\n,設定插針數值%s，\n空投%s分鍾📉震盪%s，\n可考慮做BUY單", $Supervision->id, $Supervision->symbol, $kline['price'], $Supervision->point, $Supervision->k_target, $kline['sell_shock']);
                        $this->message($message, 'warn');
                        $MsgArray[] = ['message' => $message];

                        // 發TG訊息
                        $telegram->content($message);
                        $telegram->send();

                        // 建立model跟合約訂單
                        $data = $SUS->CreateModelUsdtOrderOne($Supervision, 'BUY', $CountWhere, $MsgArray);
                    } else {
                        $message = sprintf("『插針通知』未達到%s通知震盪幅度", $Supervision->point);
                        $this->message($message, 'warn');
                    }
                } else if ( $Supervision->goal == 'SCALE' ) {
                    // 收盤價換算
                    $GoalMsg = sprintf("『比對規則』收盤價比例換算數值，(%s)%s\n收盤價%s走勢%s", $Supervision->id, $Supervision->symbol, $kline['price'], $kline['side']);
                    $this->message($GoalMsg);
                    $MsgArray[] = ['message' => $GoalMsg];

                    // $price1 = ( $kline['price'] / 1000 ) * $Supervision->scale;// 收盤價(現價) / 100 * 3 = 3%

                    if ( $kline['side'] == 'BUY' && $kline['buy_shock'] > $price1 ) {
                        $message = sprintf("『插針通知』(%s)%s，\n現價%s，\n,估%s％插針值%s，\n多頭%s分📈震盪%s，\n可考慮做SELL單", $Supervision->id, $Supervision->symbol, $kline['price'], $Supervision->scale / 10, $price1, $Supervision->k_target, $kline['buy_shock']);
                        $this->message($message, 'warn');
                        $MsgArray[] = ['message' => $message];

                        // 發TG訊息
                        $telegram->content($message);
                        $telegram->send();

                        // 建立model跟合約訂單
                        $data = $SUS->CreateModelUsdtOrderOne($Supervision, 'SELL', $CountWhere, $MsgArray);
                    } elseif ( $kline['side'] == 'SELL' && $kline['sell_shock'] > $price1 ) {
                        $message = sprintf("『插針通知』(%s)%s，\n現價%s，\n估%s％插針值%s，\n空投%s分📉震盪%s，\n可考慮做BUY單", $Supervision->id, $Supervision->symbol, $kline['price'], $Supervision->scale / 10, $price1, $Supervision->k_target, $kline['sell_shock']);
                        $this->message($message, 'warn');
                        $MsgArray[] = ['message' => $message];

                        // 發TG訊息
                        $telegram->content($message);
                        $telegram->send();

                        // 建立model跟合約訂單
                        $data = $SUS->CreateModelUsdtOrderOne($Supervision, 'BUY', $CountWhere, $MsgArray);
                    } else {
                        $message = sprintf("『插針通知』未達到%s收盤價比例換算數值通知震盪幅度", $price1);
                        $this->message($message, 'warn');
                    }
                } else {
                    // 其他,理論上不會到這
                    $this->message('『比對規則』其他(待開發)', 'error');
                }
                unset($Supervision);
            }
        } else {
            $this->message('監控任務：無', 'error');
        }

        $this->message('', 'newLine');
        $this->message($this->description . ':結束', 'alert');
    }

    public function tg_test()
    {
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

        // $telegram = TelegramMessage::create();
        // $telegram->telegram->setToken($Token);// 切換Token
        // $telegram->content($message);
        // $telegram->to($ChatId);
        // $telegram->send();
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
