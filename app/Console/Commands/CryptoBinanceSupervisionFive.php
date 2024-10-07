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

class CryptoBinanceSupervisionFive extends Command
{
    /**
     * The name and signature of the console command.
     * 指令: php artisan crypto-binance:supervision-five
     *
     * @var string
     */
    protected $signature = 'crypto-binance:supervision-five';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安:監控插針-Five(5)';

    protected $strategy = '
    1.取設定要運行幣種<br/>
    3.查幣安3H資料求平均值(Lib整理資料)<br/>
    4.查幣安15M資料cdr(Lib整理資料)<br/>
    5.查幣安K棒資料(Lib整理資料)<br/>
    8.計算收盤比例(收盤價/1000*設定值)<br/>
    9-1.插針點數比對<br/>
    9-1-1.BUY,震盪大於插針點數,平均以上,TG插針通知,有機會做BUY合約<br/>
    9-1-2.SELL,震盪大於插針點數,平均以下,TG插針通知,有機會做SELL合約<br/>
    9-2.收盤比例比對<br/>
    9-2-1.BUY,震盪大於收盤比例,平均以上,TG插針通知,有機會做BUY合約<br/>
    9-2-2.SELL,震盪大於收盤比例,平均以下,TG插針通知,有機會做SELL合約<br/>
    10.逆向開單,設定逆向開單<br/>
    11.Lib:建立有機會做(主體建議方向)合約紀錄<br/>
    12.Lib:15分鐘內插針監控次數第1次開10X合約單做順勢,止盈15％止損25％(Lib整理資料)<br/>';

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
        $CountWhere = 1;// 目標插針數
        $TrendSide = [// 反向用
            'PAUSE' => 'PAUSE',
            'BUY' => 'SELL',
            'SELL' => 'BUY',
        ];

        $SUS = new SupervisionUSDTStrategy();// Lib創建

        // 1.查要監控幣種
        // $Supervisions = CryptoSupervisionOne::where('status' , '=', true)->get();
        $Supervisions = $SUS->QueryModelSupervision();
        if ( $Supervisions->isNotEmpty() ) {
            $this->message('監控任務：有', 'question');

            // 紙飛機前導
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
                    // ['message' => $MsgBTC],
                ];
                $remarkTitle = '幣種順向';

                // 3.3h平均,後面可以考慮用1HK去算平均
                $symbol_3h = $SUS->GetSwitchReferKlineAverageFormatData('5m', $Supervision->symbol, 36);
                // print_r($symbol_3h);
                if ( empty($symbol_3h['status']) ) {
                    // 沒資料跳過這回合
                    $this->message('4.交易對3小時平均沒資料,跳出該回合', 'error');
                    continue;
                }

                // 4.計算目標開單方向
                $symbol_15m = $SUS->GetSwitchReferKlineCDRFormatData('5m', $Supervision->symbol, 3);
                // print_r($symbol_15m);
                if ( empty($symbol_15m['status']) ) {
                    // 沒資料跳過這回合
                    $this->message('5.交易對15分CDR沒資料,跳出該回合', 'error');
                    continue;
                }

                // 5.取K線資料
                // $kline = $SUS->GetSwitchReferKlineData($Supervision->k_refer, $Supervision->symbol, $Supervision->k_target);
                $kline = $SUS->GetSwitchReferKlineDataTwo($Supervision->k_refer, $Supervision->symbol, $Supervision->k_target);
                // print_r($kline);
                // 沒資料防呆
                if ( empty($kline['status']) ) {
                    // 沒資料跳過這回合
                    $this->message('2.K線沒資料跳出該回合', 'error');
                    continue;
                }
                $MsgKline = sprintf("『k棒走勢』使用走勢(%s),舊v1走勢(%s),t2最高最低走勢(%s),t3開盤收盤走勢(%s)", $kline['side'], $kline['old_side'], $kline['k_side'], $kline['oc_side']);
                $this->message($MsgKline);
                $MsgArray[] = ['message' => $MsgKline];
                $MsgArray[] = ['message' => json_encode($kline)];

                // 8.幣種用比例換算插針價值(防呆計算)
                if ( !empty($kline['price']) && !empty($Supervision->scale)) {
                    // 分開買跟賣
                    $PinBuy = ( $kline['price'] / 1000 ) * $Supervision->scale_buy;// 收盤價(現價) / 100 * 3 = 3%
                    $PinSell = ( $kline['price'] / 1000 ) * $Supervision->scale_sell;// 收盤價(現價) / 100 * 3 = 3%
                } else {
                    // 分開買跟賣
                    $PinBuy = 99999;
                    $PinSell = 99999;
                }

                // 做資料記錄
                $DebugMsg = sprintf("『除錯訊息』\n(%s)%s，收盤價%s走勢%s，設定插針值%s，\n多頭%s％插針值%s，多頭%s分鍾📈震盪%s，\n空頭%s％插針值%s，空頭%s分鍾📉震盪%s", $Supervision->id, $Supervision->symbol, $kline['price'], $kline['side'], $Supervision->point, $Supervision->scale_buy / 10, $PinBuy, $Supervision->k_target, $kline['buy_shock'], $Supervision->scale_sell / 10, $PinSell, $Supervision->k_target, $kline['sell_shock']);
                $this->message($DebugMsg, 'line');
                $MsgArray[] = ['message' => $DebugMsg];

                $openSide = 'PAUSE';// 預設不開單
                if ( $Supervision->goal == 'POINT' ) {
                    // 9-1.指定點數
                    $MsgGoal = sprintf("『比對規則』指定點數數值，(%s)%s\n收盤價%s走勢%s", $Supervision->id, $Supervision->symbol, $kline['price'], $kline['side']);
                    $this->message($MsgGoal);
                    $MsgArray[] = ['message' => $MsgGoal];

                    if ( $kline['side'] == 'BUY' && $kline['buy_shock'] > $Supervision->point && $kline['price'] > $symbol_3h['average'] ) {
                        $openSide = 'BUY';
                        // $CountWhere = 1;
                        $CountWhere = 0;
                        $MsgRoute = sprintf("『插針走勢』現在走勢%s,現價%s 大於 平均價%s<span class=\"label-warning\">目標</span>做(%s)", $kline['side'], $kline['price'], $symbol_3h['average'], $openSide);
                        $this->message($MsgRoute);
                        $MsgArray[] = ['message' => $MsgRoute];

                        // 10.開單趨勢(逆向開單)
                        if ( $Supervision->trend == false ) {
                            // ai教學反向做法,參考上面變數
                            $openSide = $TrendSide[$openSide];
                            $MsgArray[] = ['message' => sprintf("『幣種設定』<span class=\"label-warning\">逆向</span>開單(%s)", $openSide)];
                            $remarkTitle = '幣種逆向';
                        }

                        $message = sprintf("『插針通知-V5』(%s)%s，\n現價%s，\n設定插針數值%s，\n多頭%s分鍾📈震盪%s，\n可考慮做%s單", $Supervision->id, $Supervision->symbol, $kline['price'], $Supervision->point, $Supervision->k_target, $kline['buy_shock'], $openSide);
                        $this->message($message, 'warn');
                        $MsgArray[] = ['message' => $message];

                        // 發TG訊息
                        $telegram->content($message);
                        $telegram->send();

                        // 11.建立model跟合約訂單
                        $data = $SUS->CreateModelUsdtOrderOne($Supervision, $openSide, $CountWhere, $MsgArray, $remarkTitle);
                    } else if ( $kline['side'] == 'SELL' && $kline['sell_shock'] > $Supervision->point && $kline['price'] < $symbol_3h['average'] ) {
                        $openSide = 'SELL';
                        // $CountWhere = 1;
                        $CountWhere = 0;
                        $MsgRoute = sprintf("『插針走勢』現在走勢%s,現價%s 小於 平均價%s<span class=\"label-warning\">目標</span>做(%s)", $kline['side'], $kline['price'], $symbol_3h['average'], $openSide);
                        $this->message($MsgRoute);
                        $MsgArray[] = ['message' => $MsgRoute];

                        // 10.開單趨勢(逆向開單)
                        if ( $Supervision->trend == false ) {
                            // ai教學反向做法,參考上面變數
                            $openSide = $TrendSide[$openSide];
                            $MsgArray[] = ['message' => sprintf("『幣種設定』<span class=\"label-warning\">逆向</span>開單(%s)", $openSide)];
                            $remarkTitle = '幣種逆向';
                        }

                        $message = sprintf("『插針通知-V5』(%s)%s，\n現價%s，\n設定插針數值%s，\n多頭%s分鍾📈震盪%s，\n可考慮做%s單", $Supervision->id, $Supervision->symbol, $kline['price'], $Supervision->point, $Supervision->k_target, $kline['buy_shock'], $openSide);
                        $this->message($message, 'warn');
                        $MsgArray[] = ['message' => $message];

                        // 發TG訊息
                        $telegram->content($message);
                        $telegram->send();

                        // 11.建立model跟合約訂單
                        $data = $SUS->CreateModelUsdtOrderOne($Supervision, $openSide, $CountWhere, $MsgArray, $remarkTitle);
                    } else {
                        $MsgRoute = sprintf("『插針走勢』未達到%s通知震盪幅度", $Supervision->point);
                        $this->message($MsgRoute, 'warn');
                    }
                } else if ( $Supervision->goal == 'SCALE' ) {
                    // 9-2.收盤價換算
                    $MsgGoal = sprintf("『比對規則』收盤價比例換算數值，(%s)%s\n收盤價%s走勢%s", $Supervision->id, $Supervision->symbol, $kline['price'], $kline['side']);
                    $this->message($MsgGoal);
                    $MsgArray[] = ['message' => $MsgGoal];

                    if ( $kline['side'] == 'BUY' && $kline['buy_shock'] > $PinBuy && $kline['price'] > $symbol_3h['average'] ) {
                        $openSide = 'BUY';
                        // $CountWhere = 1;
                        $CountWhere = 0;
                        $MsgRoute = sprintf("『插針走勢』現在走勢%s,現價%s 大於 平均價%s<span class=\"label-warning\">目標</span>做(%s)", $kline['side'], $kline['price'], $symbol_3h['average'], $openSide);
                        $this->message($MsgRoute);
                        $MsgArray[] = ['message' => $MsgRoute];

                        // 10.開單趨勢(逆向開單)
                        if ( $Supervision->trend == false ) {
                            // ai教學反向做法,參考上面變數
                            $openSide = $TrendSide[$openSide];
                            $MsgArray[] = ['message' => sprintf("『幣種設定』<span class=\"label-warning\">逆向</span>開單(%s)", $openSide)];
                            $remarkTitle = '幣種逆向';
                        }

                        $message = sprintf("『插針通知-V5』(%s)%s現價%s，\n估%s％插針值%s，\n多頭%s分📈震盪%s，\n估%s％插針值%s，\n多頭%s分📈震盪%s，\n可考慮做%s單", $Supervision->id, $Supervision->symbol, $kline['price'], $Supervision->scale_buy / 10, $PinBuy, $Supervision->k_target, $kline['buy_shock'], $Supervision->scale_sell / 10, $PinSell, $Supervision->k_target, $kline['buy_shock'], $openSide);
                        $this->message($message, 'warn');
                        $MsgArray[] = ['message' => $message];

                        // 發TG訊息
                        $telegram->content($message);
                        $telegram->send();

                        // 11.建立model跟合約訂單
                        $data = $SUS->CreateModelUsdtOrderOne($Supervision, $openSide, $CountWhere, $MsgArray, $remarkTitle);
                    } else if ( $kline['side'] == 'SELL' && $kline['sell_shock'] > $PinSell && $kline['price'] < $symbol_3h['average'] ) {
                        $openSide = 'SELL';
                        // $CountWhere = 1;
                        $CountWhere = 0;
                        $MsgRoute = sprintf("『插針走勢』現在走勢%s,現價%s 小於 平均價%s<span class=\"label-warning\">目標</span>做(%s)", $kline['side'], $kline['price'], $symbol_3h['average'], $openSide);
                        $this->message($MsgRoute);
                        $MsgArray[] = ['message' => $MsgRoute];

                        // 10.開單趨勢(逆向開單)
                        if ( $Supervision->trend == false ) {
                            // ai教學反向做法,參考上面變數
                            $openSide = $TrendSide[$openSide];
                            $MsgArray[] = ['message' => sprintf("『幣種設定』<span class=\"label-warning\">逆向</span>開單(%s)", $openSide)];
                            $remarkTitle = '幣種逆向';
                        }

                        $message = sprintf("『插針通知-V5』(%s)%s現價%s，\n估%s％插針值%s，\n多頭%s分📈震盪%s，\n估%s％插針值%s，\n多頭%s分📈震盪%s，\n可考慮做%s單", $Supervision->id, $Supervision->symbol, $kline['price'], $Supervision->scale_buy / 10, $PinBuy, $Supervision->k_target, $kline['buy_shock'], $Supervision->scale_sell / 10, $PinSell, $Supervision->k_target, $kline['buy_shock'], $openSide);
                        $this->message($message, 'warn');
                        $MsgArray[] = ['message' => $message];

                        // 發TG訊息
                        $telegram->content($message);
                        $telegram->send();

                        // 11.建立model跟合約訂單
                        $data = $SUS->CreateModelUsdtOrderOne($Supervision, $openSide, $CountWhere, $MsgArray, $remarkTitle);
                    } else {
                        $MsgRoute = sprintf("『插針走勢』未達到(多%s,空%s)收盤價比例換算數值通知震盪幅度", $PinBuy, $PinSell);
                        $this->message($MsgRoute, 'warn');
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
