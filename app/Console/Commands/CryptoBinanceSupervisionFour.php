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

class CryptoBinanceSupervisionFour extends Command
{
    /**
     * The name and signature of the console command.
     * 指令: php artisan crypto-binance:supervision-four
     *
     * @var string
     */
    protected $signature = 'crypto-binance:supervision-four';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安:監控插針-Four(4)';

    protected $strategy = '
    1.取設定要運行幣種<br/>
    <del>2.查BTC震盪1小時走勢有無800(10/02電話討論移除)</del><br/>
    3.查幣安3H資料求平均值(Lib整理資料)<br/>
    4.查幣安15M資料cdr(Lib整理資料)<br/>
    5.查幣安K棒資料(Lib整理資料)<br/>
    6-1.算象限開單目標方向跟針數<br/>
    <del>(象限1-做空-第2針,象限2-做空-第1針,象限3-做多-第1針,象限4-做多-第2針)</del><br/>
    (象限1-做多-第1針,象限2-不做,象限3-做空-第1針,象限4-不做)(10/01電話討論改)<br/>
    6-2.逆向開單,設定逆向開單<br/>
    <del>7.BTC震盪1小時小於800反向操單-第2針(在2那邊做判定)</del><br/>
    <del>7.BTC震盪1小時小於800不開單(在2那邊做判定)(10/02電話討論改)</del><br/>
    8.計算收盤比例(收盤價/1000*設定值)<br/>
    9-1.插針點數比對<br/>
    9-1-1.震盪大於插針點數,TG插針通知,有機會做合約<br/>
    9-2.收盤比例比對<br/>
    9-2-1.震盪大於收盤比例,TG插針通知,有機會做合約<br/>
    10.Lib:建立有機會做(主體建議方向)合約紀錄<br/>
    11.Lib:15分鐘內插針監控次數第1次開10X合約單做順勢,止盈15％止損25％(Lib整理資料)<br/>';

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

            // 2.查比特幣24H波動
            // $btc_24h = $SUS->GetSwitchReferKlineFormatData('1h', 'BTCUSDT', 24);
            // $btc_24h = $SUS->GetSwitchReferKlineFormatData('5m', 'BTCUSDT', 12);
            // print_r($btc_24h);
            // $btc_24h['high'] = 60500;
            // $btc_24h['low'] = 60000;
            // BTC有沒有大於1000震盪,沒有的話反向操單
            // $btc_where = 800;
            // if ( ( $btc_24h['high'] - $btc_24h['low'] ) >= $btc_where) {
            //     // 有達到1000,正常開單
            //     $btc_trend = false;
            //     $MsgBTC = sprintf("『BTC震盪』1小時內(%s - %s)<span class=\"label-success\">達%s</span>", $btc_24h['high'], $btc_24h['low'], $btc_where);
            // } else {
            //     // 未達1000,反向操單
            //     $btc_trend = true;
            //     $MsgBTC = sprintf("『BTC震盪』1小時內(%s - %s)<span class=\"label-danger\">未達%s</span>", $btc_24h['high'], $btc_24h['low'], $btc_where);
            // }
            // $this->message($MsgBTC);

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
                $kline = $SUS->GetSwitchReferKlineData($Supervision->k_refer, $Supervision->symbol, $Supervision->k_target);
                // print_r($kline);
                // 沒資料防呆
                if ( empty($kline['status']) ) {
                    // 沒資料跳過這回合
                    $this->message('2.K線沒資料跳出該回合', 'error');
                    continue;
                }

                // 6-1.象限判斷,做單目標跟做單針數
                $openSide = 'PAUSE';// 預設不開單
                if ( $kline['price'] > $symbol_3h['average'] ) {
                    if ( $symbol_15m['cdr'] > 0 ) {
                        // echo '象限1';
                        $quadrant = 1;// 象限
                        $remarkTitle = '象限1多';
                        $openSide = 'BUY';
                        $CountWhere = 1;
                        $MsgQuadrant = sprintf("『象限%s』現價(%s),3小時平均值(%s),15分鐘CDR(%s),<span class=\"label-warning\">目標</span>做%s,在第%s針開單", $quadrant, $kline['price'], $symbol_3h['average'], $symbol_15m['cdr'], $openSide, $CountWhere);
                    } else {
                        // echo '象限2';
                        $quadrant = 2;// 象限
                        $remarkTitle = '象限2不做';
                        $openSide = 'PAUSE';
                        $CountWhere = 1;
                        $MsgQuadrant = sprintf("『象限%s』現價(%s),3小時平均值(%s),15分鐘CDR(%s),<span class=\"label-warning\">目標</span>%s不開單", $quadrant, $kline['price'], $symbol_3h['average'], $symbol_15m['cdr'], $openSide);
                    }
                } else {
                    if ( $symbol_15m['cdr'] > 0 ) {
                        // echo '象限4';
                        $quadrant = 4;// 象限
                        $remarkTitle = '象限4不做';
                        $openSide = 'PAUSE';
                        $CountWhere = 1;
                        $MsgQuadrant = sprintf("『象限%s』現價(%s),3小時平均值(%s),15分鐘CDR(%s),<span class=\"label-warning\">目標</span>%s不開單", $quadrant, $kline['price'], $symbol_3h['average'], $symbol_15m['cdr'], $openSide);
                    } else {
                        // echo '象限3';
                        $quadrant = 3;// 象限
                        $remarkTitle = '象限3空';
                        $openSide = 'SELL';
                        $CountWhere = 1;
                        $MsgQuadrant = sprintf("『象限%s』現價(%s),3小時平均值(%s),15分鐘CDR(%s),<span class=\"label-warning\">目標</span>做%s,在第%s針開單", $quadrant, $kline['price'], $symbol_3h['average'], $symbol_15m['cdr'], $openSide, $CountWhere);
                    }
                }
                $this->message($MsgQuadrant);
                $MsgArray[] = ['message' => $MsgQuadrant];

                // 6-2.開單趨勢(逆向開單)
                if ( $Supervision->trend == false ) {
                    // ai教學反向做法,參考上面變數
                    $openSide = $TrendSide[$openSide];
                    $MsgArray[] = ['message' => sprintf("『幣種設定』<span class=\"label-warning\">逆向</span>開單(%s)", $openSide)];
                    $remarkTitle = '幣種逆向';
                }

                // 7.BTC不做單
                // if ( $btc_trend == true ) {
                //     // ai教學反向做法,參考上面變數
                //     // $openSide = $TrendSide[$openSide];
                //     // $MsgArray[] = ['message' => sprintf("『BTC震盪』1小時內未達%s,<span class=\"label-warning\">反向</span>操單(%s),第2針", $btc_where, $openSide)];
                //     // $remarkTitle = 'BTC反向';
                //     // $CountWhere = 2;

                //     $openSide = 'PAUSE';
                //     $MsgArray[] = ['message' => sprintf("『BTC震盪』1小時內未達%s,<span class=\"label-warning\">不做</span>單(%s)", $btc_where, $openSide)];
                //     $remarkTitle = 'BTC不做';
                // }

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

                if ( $Supervision->goal == 'POINT' ) {
                    // 9-1.指定點數
                    $MsgGoal = sprintf("『比對規則』指定點數數值，(%s)%s\n收盤價%s走勢%s", $Supervision->id, $Supervision->symbol, $kline['price'], $kline['side']);
                    $this->message($MsgGoal);
                    $MsgArray[] = ['message' => $MsgGoal];

                    if ( $kline['buy_shock'] > $Supervision->point || $kline['sell_shock'] > $Supervision->point ) {
                        $message = sprintf("『插針通知-V4』(%s)%s，\n現價%s，\n設定插針數值%s，\n多頭%s分鍾📈震盪%s，\n可考慮做%s單", $Supervision->id, $Supervision->symbol, $kline['price'], $Supervision->point, $Supervision->k_target, $kline['buy_shock'], $openSide);
                        $this->message($message, 'warn');
                        $MsgArray[] = ['message' => $message];

                        // 發TG訊息
                        $telegram->content($message);
                        $telegram->send();

                        // 10.建立model跟合約訂單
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

                    if ( $kline['buy_shock'] > $PinBuy || $kline['sell_shock'] > $PinSell ) {
                        $message = sprintf("『插針通知-V4』(%s)%s現價%s，\n估%s％插針值%s，\n多頭%s分📈震盪%s，\n估%s％插針值%s，\n多頭%s分📈震盪%s，\n可考慮做%s單", $Supervision->id, $Supervision->symbol, $kline['price'], $Supervision->scale_buy / 10, $PinBuy, $Supervision->k_target, $kline['buy_shock'], $Supervision->scale_sell / 10, $PinSell, $Supervision->k_target, $kline['buy_shock'], $openSide);
                        $this->message($message, 'warn');
                        $MsgArray[] = ['message' => $message];

                        // 發TG訊息
                        $telegram->content($message);
                        $telegram->send();

                        // 10.建立model跟合約訂單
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
