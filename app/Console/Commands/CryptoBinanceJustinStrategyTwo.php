<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// Redis
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;
// 自訂幣安api
use App\Libraries\Binance\JustinUSDTStrategy;

class CryptoBinanceJustinStrategyTwo extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance-strategy:justin-two
     *
     * @var string
     */
    protected $signature = 'crypto-binance-strategy:justin-two';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '幣安：策略二';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . '：開始', 'alert');

        // 變數整理
        $debug = env('BINANCE_DEBUG', true);// 除錯
        $redis = [];// 緩存用
        $redis['run'] = ['key' => 'run_9month_two', 'time' => 9,];
        $def = [];// 預設值
        $opt = [];// 設定
        $remark = [];// 寫資料庫備註json用

        # 在策略時段
        $this->message('# 在策略時段', 'question');

        $now = Carbon::now()->tz('Asia/Taipei');
        $time = $now->format('H:i:s');
        $this->message('現在日期時間：' . $now);
        $this->message('現在時間：' . $time);

        $records = CryptoTarget::where('start_time', '<=', $time)->where('end_time', '>', $time)->where('status' , '=', true)->get();
        if ($records->isNotEmpty()) {
            $this->message('時間段是否有任務：有');

            # 間隔十分鐘才能執行一次
            if ($debug) {
                $this->message('DEBUG模式：開啟', 'question');
                Cache::pull($redis['run']['key']);// 清除
            }
            if (Cache::has($redis['run']['key'])) {
                // 未超過9分鍾
                $this->message('時間間隔太短上次建立時間：' . $run_time);
                $run_time = Cache::get($redis['run']['key']);
                exit();
            }
            Cache::put($redis['run']['key'], $time, 60 * $redis['run']['time']);// 更新緩存9分鐘

            // 取資料
            $cron_data = $records->first();
            $opt['strategy'] = $cron_data->strategy;
            // print_r($opt);

            // lib
            $JS = new JustinUSDTStrategy();// Lib創建
            // print_r($JS);
            $symbols = $JS->getUsdtSymbolsInfo();// 預讀Symbols清單產生緩存
            // print_r($symbols);

        # 1.補倉
            $this->message('# 1.補倉' . time(), 'question');
            # 抓止損單
            foreach ( $symbols as $key=>$symbol ) {
                // print_r($symbol);
                // $modelLog = CryptoTargetLog::where('crypto', '=', $symbol)->where('way', '=', '2')->where('contract', '=', true)->orderBy('id', 'desc');
                $modelLog = CryptoTargetLog::where('crypto', '=', $symbol['symbol'])->where('contract', '=', true)->orderBy('id', 'desc');
                $logExecuted = $modelLog->exists();//->toSql();
                if ( $logExecuted ) {
                    $this->message('[' . $symbol['symbol'] . ']查訂單資料：有');
                    $targetLog = $modelLog->first();
                    // print_r($targetLog);

                    if ( $targetLog->stop_status != 'FILLED' ) {
                        $this->message('訂單不是止損單', 'warn');
                        continue;
                    }

            # 是第一次或第二次止損單
                    if ( $targetLog->round == 1 || ($targetLog->round == 2 && $targetLog->stop_status == 'FILLED') ) {
                        $this->message('第' . $targetLog->round . '回');

                # 止損單交易對查詢api價錢
                        $abc = $JS->querySpotSymbol24Hour($targetLog->crypto);
                        print_r($abc);
                        // exit();
                        if ( $targetLog->side == 'BUY' ){
                            $this->message('多單止損');
                # 多單止損：價錢低於止損價
                    # 第一次
                        # 加開2倍單多單，止盈10%止損70%
                    # 第二次
                        # 加開4倍單多單，止盈10%止損70%

                        } else if ( $targetLog->side == 'SELL' ) {
                            $this->message('空單止損');
                # 空單止損：價錢高於止損價
                    # 第一次
                        # 加開2倍單空單，止盈10%止損70%
                    # 第二次
                        # 加開4倍單空單，止盈10%止損70%

                        } else {
                            $this->message('例外單', 'warn');
                        }
                    } else {
                        $this->message('不是補倉回合', 'warn');
                    }
                } else {
                    // $this->message('[' . $symbol['symbol'] . ']查訂單資料：無', 'warn');
                }
            }

        # 2.策略開單
            $this->message('# 2.策略開單' . time(), 'question');
            # BTC查詢api的CRD
            $refer_hour = $JS->querySpotSymbol24Hour($opt['strategy']['refer']);
            echo '參考BTC的CDR：';
            print_r($refer_hour);

            # 查詢api永續合約交易對清單
                # 交易對查詢api的CRD跟價錢
            $symbols = $JS->getUsdtSymbols24HourInfo();// 預讀Symbols清單產生緩存
            // print_r($symbols);

                # 全部交易對做CRD大到小排名，取前3名
            $sort_symbols = array_slice($symbols, 0, 3);// 取前三筆（陣列，開始筆數，取幾筆）
            // print_r($sort_symbols);
            foreach ($sort_symbols as $key=>$sort) {
                echo '前三名：';
                print_r($sort);
                // exit(0);
                # 確認交易對：未持單
                // $modelLog = CryptoTargetLog::where('crypto', '=', $sort['symbol'])->where('way', '=', '2')->where('contract', '=', true)->where('order_status', '=', 'FILLED')->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->orderBy('id', 'desc');
                $modelLog = CryptoTargetLog::where('crypto', '=', $sort['symbol'])->where('contract', '=', true)->where('order_status', '=', 'FILLED')->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->orderBy('id', 'desc');
                $logExecuted = $modelLog->exists();//->toSql();
                // $logExecuted = true;
                if ( $logExecuted ) {
                    $this->message('[' . $sort['symbol'] . ']查訂單資料：有');
                    continue;
                } else {
                    $this->message('[' . $sort['symbol'] . ']查訂單資料：無', 'warn');
                }

                $JS->setWay(2)->setRound(1)->setSymbol($sort['symbol']);
                $JS->setMarginType($cron_data->margintype)->setLeverage($cron_data->leverage);
                $symbol_hour = $JS->querySpotSymbol24Hour($sort['symbol']);
                // print_r($a);
                $m = $JS->sendMarginType();
                // print_r($m);
                $l = $JS->sendLeverage();
                // print_r($l);

                    // BTC CDR漲幅超過5%才做多 以下都是做空 (2024-04-30 line 改策略)
                if ($refer_hour['cdr'] >5 ) {
                    # BTC的CRD正值(5%以上做多)
                    $JS->setSide('BUY');
                        # 1倍單多單，止盈10%止損70%
                    $JS->setValue($cron_data->value);
                    $JS->setQuantityPrecision($sort['quantityPrecision']);
                    $JS->setFPrice($symbol_hour['price']);// 合約版客制
                    $JS->setPricePrecision($sort['pricePrecision']);
                    $JS->setProfit($cron_data->profit)->setStop($cron_data->stop);
                } else {
                    # BTC的CRD負值(5%以下做空)
                    $JS->setSide('SELL');
                        # 1倍單空單，止盈10%止損70%
                    $JS->setValue($cron_data->value);
                    $JS->setQuantityPrecision($sort['quantityPrecision']);
                    $JS->setFPrice($symbol_hour['price']);// 合約版客制
                    $JS->setPricePrecision($sort['pricePrecision']);
                    $JS->setProfit($cron_data->profit)->setStop($cron_data->stop);
                }

                // print_r($JS);
                $o = $JS->tidyLimitOrderApiData();
                print_r($o);
                // $s = $JS->sendUsdtOrder();
                // print_r($s);

                // Array
                // (
                //     [orderId] => 2191206667
                //     [symbol] => JTOUSDT
                //     [status] => NEW
                //     [clientOrderId] => cwgwoBH5N2y1RZEAu5OvGq
                //     [price] => 3.000000
                //     [avgPrice] => 0.00
                //     [origQty] => 3
                //     [executedQty] => 0
                //     [cumQty] => 0
                //     [cumQuote] => 0.000000
                //     [timeInForce] => GTC
                //     [type] => LIMIT
                //     [reduceOnly] => 
                //     [closePosition] => 
                //     [side] => SELL
                //     [positionSide] => BOTH
                //     [stopPrice] => 0.000000
                //     [workingType] => CONTRACT_PRICE
                //     [priceProtect] => 
                //     [origType] => LIMIT
                //     [priceMatch] => NONE
                //     [selfTradePreventionMode] => NONE
                //     [goodTillDate] => 0
                //     [updateTime] => 1714645430628
                // )

                $so = $JS->queryUsdtOrder('JTOUSDT', '2191206667');
                print_r($so);

                break;
            }
        } else {
            $this->message('時間段是否有任務：無', 'error');
        }
        
        $this->message('# 0.結束' . time(), 'question');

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
