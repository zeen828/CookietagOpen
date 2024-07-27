<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
use Illuminate\Support\Facades\DB;
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// Redis
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;
// 自訂幣安api
use App\Libraries\USDT\BinanceJustinRoute;
use App\Libraries\USDT\BinanceApiOrder;
// 策略
use App\Libraries\Binance\JustinUSDTStrategy;
use App\Libraries\Binance\JustinSPOTStrategy;

class CryptoBinanceTest extends Command
{
    protected $RedisKey;

    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:test
     *
     * @var string
     */
    protected $signature = 'crypto-binance:test {no} {symbol?} {orderId?} {value1?} {value2?} {value3?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安:測試區';

    /**
     * @var string
     */
    public static $logo = <<<LOGO
__   ___   __   _    __   __            _____
| | /   | / /  (_)  / /  / /           / ____\
| |/ /| |/ /  __   / /  / /  ______   / /
|   / |   /  / /  / /  / /  /_____/  / /____
|__/  |__/  /_/  /_/  /_/            \_____/ rypto

LOGO;

// Will - Crypto
    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->line(static::$logo);
        Log::info($this->description);

        $this->message($this->description . ':開始');

        // 基礎資料預設
        $app = env('APP_NAME');
        $debug = env('BINANCE_DEBUG', true);// 除錯
        $conf = config('binance');
        $redis = [];// 緩存用
        $redis = $conf['redisKey'];
        // $redis['usdt_symbol'] = ['key' => 'binance_usdt_symbols', 'time'=> 60 * 60,];// 交易對
        // $redis['usdt_24hour_all'] = ['key' => 'binance_usdt_24hour_all', 'time'=> 60 * 3,];
        // $redis['usdt_symbol_24hour'] = ['key' => 'binance_usdt_symbols_24hour', 'time'=> 60 * 6,];// 交易對 & 查CDR
        // $redis['profit_count'] = ['key' => $app . '_%s_PROFIT_COUNT', 'time' => 720,];// 止盈計數，第二次後12小時後才能開單
        // $redis['profit_time'] = ['key' => $app . '_%s_PROFIT_TIME', 'time' => 720,];// 止盈計數
        // $redis['stop_count'] = ['key' => $app . '_%s_STOP_COUNT', 'time' => 720,];// 止損計數
        // $redis['stop_time'] = ['key' => $app . '_%s_STOP_TIME', 'time' => 720,];// 止損計數

        // 接收變數
        // $no = 'USDT_CACHE_CLEAR';
        $no = $this->argument('no');
        $symbol = $this->argument('symbol');
        $orderId = $this->argument('orderId');
        $value1 = $this->argument('value1');
        $value2 = $this->argument('value2');
        $value3 = $this->argument('value3');

        // 老闆策略開始
        // $justinRoute = new BinanceJustinRoute();
        // $binance = new BinanceApiOrder();
        $JSS = new JustinSPOTStrategy();
        // print_r($JSS);
        $JUS = new JustinUSDTStrategy();
        // print_r($JUS);

        switch ($no) {
            case 'GET_REDIS_KEYS':
                // php artisan crypto-binance:test GET_REDIS_KEYS
                $this->message('執行[' . $no . ']:取得Redis所有key');
                $keys = Redis::keys('*');
                print_r($keys);
                break;

            case 'CLEAR_USDT_CACHE':
                // php artisan crypto-binance:test CLEAR_USDT_CACHE symbol orderid 4 2
                $this->message('執行[' . $no . ']:清除U本位合約-緩存資料');
                if ( empty($value1) ){
                    $this->message('未設定選項: symbol', 'warn');
                    $this->message('未設定選項: orderId', 'warn');
                    $this->message('未設定選項: value1', 'warn');
                    break;
                }
                // 參考最上面REDIS資料
                switch ($value1) {
                    case '1':
                        Cache::pull(sprintf($redis['run']['key'], $value2));// 清除
                        break;
                    case '2':
                        Cache::pull(sprintf($redis['run_two']['key'], $value2));// 清除
                        break;
                    case '3':
                        Cache::pull(sprintf($redis['run_margin']['key'], $value2));// 清除
                        break;
                    case '4':
                        Cache::pull(sprintf($redis['run_hedging']['key'], $value2));// 清除
                        break;
                    case '5':
                        Cache::pull($redis['usdt_symbols_info']['key']);// 清除
                        break;
                    case '5':
                        Cache::pull($redis['usdt_all_24hour']['key']);// 清除
                        break;
                    case '5':
                        Cache::pull($redis['usdt_symbol_24hour']['key']);// 清除
                        break;
                }
                break;

            case 'CALCULATE_JUSTIN_FORMULA':
                // php artisan crypto-binance:test CALCULATE_JUSTIN_FORMULA
                $this->message('執行[' . $no . ']:計算-老闆-價格區間公式');
                // 算老闆公式換算出來3參數
                // 给定的数据点
                $dataPoints = [
                    [50000, 20],
                    [350000, 20],
                    [4000000, 20]
                ];
                $dataPoints = [
                    [50000, 50],
                    [350000, 50],
                    [4000000, 50]
                ];
                $dataPoints = [
                    [50000, 500],
                    [350000, 500],
                    [4000000, 500]
                ];

                // $dataPoints = [
                //     [50000, 10],
                //     [350000, 15],
                //     [4000000, 20]
                // ];
                // $dataPoints = [
                //     [50000, 20],
                //     [350000, 35],
                //     [4000000, 60]
                // ];
                // $dataPoints = [
                //     [50000, 50],
                //     [350000, 80],
                //     [4000000, 150]
                // ];
                // $dataPoints = [
                //     [50000, 100],
                //     [350000, 225],
                //     [4000000, 425]
                // ];
                // $dataPoints = [
                //     [50000, 200],
                //     [350000, 250],
                //     [4000000, 600]
                // ];
                // $dataPoints = [
                //     [50000, 250],
                //     [350000, 500],
                //     [4000000, 900]
                // ];
                // $dataPoints = [
                //     [60000, 300],
                //     [500000, 800],
                //     [4000000, 1600]
                // ];
                // 拟合二次多项式并计算系数
                list($a, $b, $c) = $this->fitQuadratic($dataPoints);
                echo "拟合的二次多项式为: Y = $a * X^2 + $b * X + $c";
                print_r([
                    $dataPoints[0][1] . '_' . $dataPoints[2][1] => [
                        'a' => $a,
                        'b' => $b,
                        'c' => $c,
                    ]
                ]);
                break;

            case 'VERIFY_JUSTIN_FORMULA':
                // php artisan crypto-binance:test VERIFY_JUSTIN_FORMULA
                $this->message('執行[' . $no . ']:驗證-老闆-價格區間公式');
                // 用來驗算三餐數用
                $cron_data = CryptoTarget::find(1);
                // print_r($cron_data);
                $opt['strategy'] = $cron_data->strategy;// 轉換策略
                $trade = $opt['strategy']['trade'];
                // print_r($trade);
                $X_input = 50000;
                // $X_input = 60000;
                // $X_input = 350000;
                // $X_input = 4000000;
                // $X_input = 40000000.08469;
                // $Y_output = $JUS->adjustValueDynamically($X_input, $trade['min'], $trade['max'], '10_20');
                // $Y_output = $JUS->adjustValueDynamically($X_input, $trade['min'], $trade['max'], '20_60');
                // $Y_output = $JUS->adjustValueDynamically($X_input, $trade['min'], $trade['max'], '50_150');
                // $Y_output = $JUS->adjustValueDynamically($X_input, $trade['min'], $trade['max'], '100_425');
                // $Y_output = $JUS->adjustValueDynamically($X_input, $trade['min'], $trade['max'], '200_600');
                // $Y_output = $JUS->adjustValueDynamically($X_input, $trade['min'], $trade['max'], '250_900');
                // $Y_output = $JUS->adjustValueDynamically($X_input, $trade['min'], $trade['max'], '300_1600');
                $Y_output = $JUS->adjustValueDynamically($X_input, $trade['min'], $trade['max'], '500_500');
                echo "當 X = $X_input 時，對應的 Y = $Y_output";
                break;

/**
 * 現貨
 */
            case 'GET_SPOT_ALL_SYMBOL_INFO':
                // php artisan crypto-binance:test GET_SPOT_ALL_SYMBOL_INFO
                $this->message('執行[' . $no . ']:1-1:取得[現貨]-全部交易對-資訊');
                $datas = $JSS->getSpotSymbolsInfo();
                print_r($datas);
                break;

            case 'QUERY_SPOT_SYMBOL_INFO':
                // php artisan crypto-binance:test QUERY_SPOT_SYMBOL_INFO BTCUSDT
                $this->message('執行[' . $no . ']:1-2:查詢[現貨]-交易對-資訊');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $data = $JSS->querySpotSymbolsInfo($symbol);
                print_r($data);
                break;

            case 'GET_SPOT_ALL_SYMBOL_HOUR':
                // php artisan crypto-binance:test GET_SPOT_ALL_SYMBOL_HOUR
                $this->message('執行[' . $no . ']:1-3:取得[現貨]-全部交易對-24小時資料');
                $datas = $JSS->getSpotSymbols24Hour();
                print_r($datas);
                break;

            case 'QUERY_SPOT_SYMBOL_HOUR':
                // php artisan crypto-binance:test QUERY_SPOT_SYMBOL_HOUR SOL
                $this->message('執行[' . $no . ']:1-4:查詢[現貨]-交易對-24小時資料');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $data = $JSS->querySpotSymbol24Hour($symbol);
                print_r($data);
                break;

            case 'CREATE_SPOT_ORDER':
                // php artisan crypto-binance:test CREATE_SPOT_ORDER
                $this->message('執行[' . $no . ']:3-1:創建[現貨]-頂單');

                // $symbol = 'BTCUSDT';
                $symbol = 'ZKUSDT';

                $symbolPrice = $JSS->querySpotSymbolPrice($symbol);// 查詢價錢整理數量
                print_r($symbolPrice);

                $symbolInfo = $JSS->querySpotSymbolsInfo($symbol);// 查詢價錢整理數量
                print_r($symbolInfo);

                $JSS->setSymbol($symbol);

                // $JUS->setSide('SELL');
                $JSS->setSide('BUY');

                $JSS->setValue(10);

                // $JSS->setMarginType('ISOLATED');
                // $m = $JSS->sendMarginType();

                $JSS->setLeverage(1);
                // $l = $JSS->sendLeverage();

                // $JSS->setQuantityMax($symbolInfo['maxMoveOrderLimit']);
                $JSS->setQuantityPrecision($symbolInfo['quantityPrecision']);
                $JSS->setPricePrecision($symbolInfo['pricePrecision']);

                $JSS->setProfit(10)->setStop(30);
                $tmpQ = $JSS->setAPrice($symbolPrice['price']);

                // $tmpQ = $JSS->setQuantity(100);

                $orderData = $JSS->tidyMarketSpotOrderApiData();
                print_r($orderData);

                $quantity = $JSS->formatPriceTickSize($orderData['quantity'], $symbolInfo['stepSize']);
                var_dump($quantity);
                $JSS->setQuantity($quantity);

                $orderData = $JSS->tidyMarketSpotOrderApiData();
                print_r($orderData);

                // $orderRes = $JSS->sendSpotOrder();// 合約訂單
                $orderRes = $JSS->querySpotOrder($symbol, 15076481);
                print_r($orderRes);

                break;

            case 'QUERY_SPOT_SYMBOL_ORDER':
                // php artisan crypto-binance:test QUERY_SPOT_SYMBOL_ORDER TRUUSDT
                $this->message('執行[' . $no . ']:3-2:查詢[現貨]-交易對-訂單');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $data = $JSS->querySpotOrderSymbol($symbol);
                print_r($data);
                break;

            case 'QUERY_SPOT_ORDER':
                // php artisan crypto-binance:test QUERY_SPOT_ORDER TRUUSDT 673014039
                // php artisan crypto-binance:test QUERY_SPOT_ORDER TRUUSDT 673050182
                $this->message('執行[' . $no . ']:3-3:查詢[現貨]-訂單');
                if ( empty($symbol) || empty($orderId) ){
                    $this->message('未設定選項: symbol', 'warn');
                    $this->message('未設定選項: orderId', 'warn');
                    break;
                }
                $data = $JSS->querySpotOrder($symbol, $orderId);
                print_r($data);
                break;

            case 'QUERY_SPOT_ALL_OPEN_ORDER':
                // php artisan crypto-binance:test QUERY_SPOT_ALL_OPEN_ORDER
                $this->message('執行[' . $no . ']:4-1:查詢[現貨]-全部-委託訂單');
                $datas = $JSS->querySpotOpenOrderAll();
                print_r($datas);
                break;

            case 'QUERY_SPOT_SYMBOL_OPEN_ORDER':
                // php artisan crypto-binance:test QUERY_SPOT_SYMBOL_OPEN_ORDER TRUUSDT
                $this->message('執行[' . $no . ']:4-2:查詢[現貨]-交易對-委託訂單');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $datas = $JSS->querySpotOpenOrderSymbol($symbol);
                print_r($datas);
                break;
    
            case 'TEST_SPOT_ORDER':
                // php artisan crypto-binance:test TEST_SPOT_ORDER
                $this->message('執行[' . $no . ']:測試[現貨]-頂單');
                $JSS->tidyMarketSpotOrderApiData();
                $data = $JSS->sendSpotOrderTest();
                print_r($data);
                break;

/**
* USDT合約
*/
            case 'GET_ACCOUNT_BALANCE':
                // php artisan crypto-binance:test GET_ACCOUNT_BALANCE
                $this->message('執行[' . $no . ']:0:取得-帳號-餘額');
                $datas = $JUS->getUsdtUserBalance();
                print_r($datas);
                break;

            case 'GET_USDT_ALL_SYMBOL_INFO':
                // php artisan crypto-binance:test GET_USDT_ALL_SYMBOL_INFO
                $this->message('執行[' . $no . ']:1-1:取得[Ｕ本位合約]-全部交易對-資訊');
                $datas = $JUS->getUsdtSymbolsInfo();
                print_r($datas);
                break;

            case 'QUERY_USDT_SYMBOL_INFO':
                // php artisan crypto-binance:test QUERY_USDT_SYMBOL_INFO BTCUSDT
                $this->message('執行[' . $no . ']:1-2:查詢[Ｕ本位合約]-交易對-資訊');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $data = $JUS->queryUsdtSymbolsInfo($symbol);
                print_r($data);
                break;

            case 'QUERY_USDT_SYMBOL_PRICE':
                // php artisan crypto-binance:test QUERY_USDT_SYMBOL_PRICE BTCUSDT
                $this->message('執行[' . $no . ']:查詢[Ｕ本位合約]-交易對-價錢');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $data = $JUS->queryUsdtSymbolPrice($symbol);
                print_r($data);
                break;

            case 'GET_USDT_ALL_SYMBOL_HOUR':
                // php artisan crypto-binance:test GET_USDT_ALL_SYMBOL_HOUR
                $this->message('執行[' . $no . ']:1-3:取得[Ｕ本位合約]-全部交易對-24小時資料');
                $datas = $JUS->getUsdtSymbols24Hour();
                print_r($datas);
                break;

            case 'QUERY_USDT_SYMBOL_HOUR':
                // php artisan crypto-binance:test QUERY_USDT_SYMBOL_HOUR BTCUSDT
                $this->message('執行[' . $no . ']:1-4:查詢[Ｕ本位合約]-交易對-24小時資料');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $data = $JUS->queryUsdtSymbol24Hour($symbol);
                print_r($data);
                break;

            case 'QUERY_USDT_ALL_ORDER':
                // php artisan crypto-binance:test QUERY_USDT_ALL_ORDER
                $this->message('執行[' . $no . ']:3-1:查詢[Ｕ本位合約]-全部-訂單');
                $datas = $JUS->queryUsdtOrderAll();
                print_r($datas);
                break;

            case 'QUERY_USDT_ORDER':
                // php artisan crypto-binance:test QUERY_USDT_ORDER BTCUSDT 51128077613
                $this->message('執行[' . $no . ']:3-2:查詢[Ｕ本位合約]-訂單');
                if ( empty($symbol) || empty($orderId) ){
                    $this->message('未設定選項: symbol', 'warn');
                    $this->message('未設定選項: orderId', 'warn');
                    break;
                }
                $data = $JUS->queryUsdtOrder($symbol, $orderId);
                print_r($data);
                break;

            case 'QUERY_USDT_ALL_OPEN_ORDER':
                // php artisan crypto-binance:test QUERY_USDT_ALL_OPEN_ORDER
                $this->message('執行[' . $no . ']:4-1:查詢[Ｕ本位合約]-全部-委託訂單');
                $datas = $JUS->queryUsdtOpenOrderAll();
                print_r($datas);
                break;

            case 'QUERY_USDT_SYMBOL_OPEN_ORDER':
                // php artisan crypto-binance:test QUERY_USDT_SYMBOL_OPEN_ORDER BTCUSDT
                $this->message('執行[' . $no . ']:4-2:查詢[Ｕ本位合約]-交易對-委託訂單');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $datas = $JUS->queryUsdtOpenOrder($symbol);
                print_r($datas);
                break;

            case 'QUERY_USDT_SYMBOL_HOUR_KLINE':
                // php artisan crypto-binance:test QUERY_USDT_SYMBOL_HOUR_KLINE BTCUSDT 0 1
                $this->message('執行[' . $no . ']:查詢[Ｕ本位合約]-取Ｋ線-算' . $value1 . '小時資料');
                if ( empty($symbol) || empty($value1) ){
                    $this->message('未設定選項: symbol', 'warn');
                    $this->message('未設定選項: orderId', 'warn');
                    $this->message('未設定選項: value1', 'warn');
                    break;
                }
                $data = $JUS->queryUsdtSymbolMinuteKlinesHour($symbol, $value1);
                print_r($data);
                break;

            case 'QUERY_USDT_SYMBOL_MINUTE_KLINE':
                // php artisan crypto-binance:test QUERY_USDT_SYMBOL_MINUTE_KLINE BTCUSDT 0 30 48
                $this->message('執行[' . $no . ']:查詢[Ｕ本位合約]-分鐘Ｋ線資料' . $value1 . '幾分鐘線');
                if ( empty($symbol) || empty($value1) || empty($value2) ){
                    $this->message('未設定選項: symbol', 'warn');
                    $this->message('未設定選項: orderId', 'warn');
                    $this->message('未設定選項: value1', 'warn');
                    $this->message('未設定選項: value2', 'warn');
                    break;
                }

                switch ($value1) {
                    case 30:
                        $data = $JUS->queryUsdtSymbol30MinuteKlines($symbol, $value2);
                        break;
                    case 5:
                        $data = $JUS->queryUsdtSymbol5MinuteKlines($symbol, $value2);
                        break;
                    default:
                        $data = $JUS->queryUsdtSymbol1MinuteKlines($symbol, $value2);
                }

                $fData = [];
                foreach ( $data as $k=>$kline ) {
                    $fData[$k]['openDate'] = date('Y-m-d H:i:s', ($kline[0] / 1000) + (8 * 3600));
                    $fData[$k]['open'] = $kline[1];
                    $fData[$k]['high'] = $kline[2];
                    $fData[$k]['low'] = $kline[3];
                    $fData[$k]['close'] = $kline[4];
                    $fData[$k]['closeDate'] = date('Y-m-d H:i:s', ($kline[6] / 1000) + (8 * 3600));

                    $fData[$k]['amplitude'] = abs($kline[2] - $kline[3]);
                    $fData[$k]['where'] = $kline[4] * 0.012;

                }
                print_r($fData);
                break;

            case 'QUERY_USDT_SYMBOL_DEPTH':
                // php artisan crypto-binance:test QUERY_USDT_SYMBOL_DEPTH BTCUSDT
                $this->message('執行[' . $no . ']:查詢[Ｕ本位合約]-交易對-掛單量');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $data = $JUS->queryUsdtSymbolDepth($symbol);
                print_r($data);
                break;

            case 'QUERY_USDT_SYMBOL_TRADES':
                // php artisan crypto-binance:test QUERY_USDT_SYMBOL_TRADES BTCUSDT
                $this->message('執行[' . $no . ']:查詢[Ｕ本位合約]-交易對-交易量');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $data = $JUS->queryUsdtSymbolTrades($symbol);
                print_r($data);
                break;

            case 'QUERY_USDT_SYMBOL_DF_BUY_SELL_RATIO':
                // php artisan crypto-binance:test QUERY_USDT_SYMBOL_DF_BUY_SELL_RATIO BTCUSDT
                $this->message('執行[' . $no . ']:查詢[Ｕ本位合約]-交易對-大戶-多空比');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $data = $JUS->queryUsdtSymbolDFBuySellRatio($symbol);
                print_r($data);
                break;

            case 'QUERY_USDT_SYMBOL_DF_BUY_SELL_OWN':
                // php artisan crypto-binance:test QUERY_USDT_SYMBOL_DF_BUY_SELL_OWN BTCUSDT
                $this->message('執行[' . $no . ']:查詢[Ｕ本位合約]-交易對-大戶-多空持倉比');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $data = $JUS->queryUsdtSymbolDFBuySellOwn($symbol);
                print_r($data);
                break;

/**
 * 走勢
 */

            case 'MERGE_USDT_ALL_INFO_HOUER':
                // php artisan crypto-binance:test MERGE_USDT_ALL_INFO_HOUER
                $this->message('執行[' . $no . ']:組合[Ｕ本位合約]-全部交易對-資訊＆24H資料');
                $datas = $JUS->mergeUsdtSymbols24HourInfo();
                print_r($datas);
                break;

            case 'MERGE_USDT_SYMBOL_INFO_HOUER':
                // php artisan crypto-binance:test MERGE_USDT_SYMBOL_INFO_HOUER BTCUSDT
                $this->message('執行[' . $no . ']:組合[Ｕ本位合約]-交易對-資訊＆24H資料');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $datas = $JUS->mergeQueryUsdtSymbol24HourInfo($symbol);
                print_r($datas);
                // $info = $JUS->queryUsdtSymbolsInfo($symbol);
                // $hour = $JUS->queryUsdtSymbol24Hour($symbol);
                // print_r($info);
                // print_r($hour);
                break;

            case 'SET_USDT_SYMBOL_MARGINTYPE':
                // php artisan crypto-binance:test SET_USDT_SYMBOL_MARGINTYPE BTCUSDT 1 ISOLATED
                $this->message('執行[' . $no . ']:設定[Ｕ本位合約]-交易對-保證金類型');
                if ( empty($symbol) || empty($value1) ){
                    $this->message('未設定選項: symbol', 'warn');
                    $this->message('未設定選項: orderId', 'warn');
                    $this->message('未設定選項: value1', 'warn');
                    break;
                }
                $JUS->setSymbol($symbol);
                $JUS->setMarginType($value1);
                $datas = $JUS->sendMarginType();
                print_r($datas);
                break;

            case 'SET_USDT_SYMBOL_LEVERAGE':
                // php artisan crypto-binance:test SET_USDT_SYMBOL_LEVERAGE BTCUSDT 1 10
                $this->message('執行[' . $no . ']:設定[Ｕ本位合約]-交易對-槓桿倍數');
                if ( empty($symbol) || empty($value1) ){
                    $this->message('未設定選項: symbol', 'warn');
                    $this->message('未設定選項: orderId', 'warn');
                    $this->message('未設定選項: value1', 'warn');
                    break;
                }
                $JUS->setSymbol($symbol);
                $JUS->setLeverage($value1);
                $datas = $JUS->sendLeverage();
                print_r($datas);
                break;

            case 'TEST_USDT_CREATE_ORDER':
                // php artisan crypto-binance:test TEST_USDT_CREATE_ORDER BTCUSDT
                // php artisan crypto-binance:test TEST_USDT_CREATE_ORDER MYROUSDT
                $this->message('執行[' . $no . ']:建立[Ｕ本位合約]-訂單');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }

                $symbolInfo = [];
                $datas = $JUS->getUsdtSymbolsInfo();
                foreach ($datas as $k=>$info) {
                    if ( $symbol == $info['symbol'] ) {
                        // print_r($info);
                        $symbolInfo = $info;
                    }
                }
                $this->message('交易對:資訊');
                print_r($symbolInfo);

                $symbolPrice = $JUS->queryUsdtSymbolPrice($symbol);// 查詢價錢整理數量
                $this->message('交易對:查價錢');
                print_r($symbolPrice);

                $JUS->setSymbol($symbol);

                // $JUS->setSide('SELL');
                $JUS->setSide('BUY');
                $JUS->setValue(10);
                $JUS->setMarginType('ISOLATED');
                $m = $JUS->sendMarginType();
                $this->message('交易對:保證金');
                print_r($m);
                $JUS->setLeverage(10);
                $l = $JUS->sendLeverage();
                $this->message('交易對:槓桿');
                print_r($l);

                $JUS->setQuantityMax($symbolInfo['maxMoveOrderLimit']);
                $JUS->setQuantityPrecision($symbolInfo['quantityPrecision']);
                $JUS->setPricePrecision($symbolInfo['pricePrecision']);

                $JUS->setProfit(10)->setStop(30);
                $tmpQ = $JUS->setFPrice($symbolPrice['price']);
                $this->message('交易對:價錢換算單位');
                print_r($tmpQ);

                $orderData = $JUS->tidyMarketUsdtOrderApiData();
                $this->message('交易對:訂單發送資料');
                print_r($orderData);

                exit();

                // $orderRes = $JUS->sendUsdtOrder();// 合約訂單
                $orderRes = $JUS->queryUsdtOrder($symbol, 925431820);
                $this->message('交易對:訂單回傳');
                print_r($orderRes);

                if (isset($orderRes['status'])) {
                    $this->message('交易對:訂單回傳');
                    $orderRes = $JUS->queryUsdtOrder($orderRes['symbol'], $orderRes['orderId']);

                    $t = $JUS->tidStopProfitUsdtData($orderRes['avgPrice'], $orderRes['executedQty'], $orderRes['cumQuote']);
                    $this->message('交易對:止盈止損價');
                    print_r($t);

                    $profitData = $JUS->tidyProfitMarketOrderApiData($orderRes['orderId'], $symbolInfo['tickSize']);
                    $this->message('交易對:止盈發送資料');
                    print_r($orderData);
                    // $profitRes = $JUS->sendUsdtProfit();// 止盈合約訂單
                    $profitRes = $JUS->queryUsdtOrder($symbol, 925434455);
                    $this->message('交易對:止盈回傳');
                    print_r($profitRes);

                    $stopData = $JUS->tidyStorMarketOrderApiData($orderRes['orderId'], $symbolInfo['tickSize']);
                    $this->message('交易對:止損發送資料');
                    print_r($orderData);
                    // $stopRes = $JUS->sendUsdtStop();// 止損合約訂單
                    $stopRes = $JUS->queryUsdtOrder($symbol, 925434463);
                    $this->message('交易對:止損回傳');
                    print_r($stopRes);
                }

                // $delRes = $JUS->closeUsdtOrder($symbol, 925431820, 925434455, 925434463);
                // print_r($delRes);
                break;


            case 'QUERY_USDT_ALL_RISK_ORDER':
                // php artisan crypto-binance:test QUERY_USDT_ALL_RISK_ORDER
                $this->message('執行[' . $no . ']:查詢[Ｕ本位合約]-全部-風險持倉訂單');
                $datas = $JUS->queryUsdtRiskOrderAll();
                print_r($datas);
                break;

            case 'QUERY_USDT_SYMBOL_RISK_ORDER':
                // php artisan crypto-binance:test QUERY_USDT_SYMBOL_RISK_ORDER BTCUSDT
                $this->message('執行[' . $no . ']:查詢[Ｕ本位合約]-交易對-風險持倉訂單');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $datas = $JUS->queryUsdtRiskOrder($symbol);
                print_r($datas);
                break;
//
            case 'QUERY_USDT_USER_TRADES':
                // php artisan crypto-binance:test QUERY_USDT_USER_TRADES BTCUSDT
                $this->message('執行[' . $no . ']:查詢[Ｕ本位合約]-交易對-交易訂單');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                $data = $JUS->queryUsdtUserTrades($symbol);
                print_r($data);
                break;

            case 'QUERY_PROFIT_COUNT':
                // php artisan crypto-binance:test QUERY_PROFIT_COUNT BTCUSDT
                $this->message(sprintf('執行[%s]:查詢交易對[%s]-止盈統計數', $no, $symbol));
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                // 參考最上面REDIS資料
                $redisCountKey = sprintf($redis['profit_count']['key'], $symbol);
                $redisTimeKey = sprintf($redis['profit_time']['key'], $symbol);
                $data['count'] = Cache::get($redisCountKey);
                $data['time'] = Cache::get($redisTimeKey);
                var_dump($data);
                break;

            case 'SET_PROFIT_COUNT':
                // php artisan crypto-binance:test SET_PROFIT_COUNT BTCUSDT oderid 2
                $this->message(sprintf('執行[%s]:設定交易對[%s]-止盈統計數:%s', $no, $symbol, $value1));
                if ( empty($symbol) || empty($value1) ){
                    $this->message('未設定選項: symbol', 'warn');
                    $this->message('未設定選項: orderId', 'warn');
                    $this->message('未設定選項: value1', 'warn');
                    break;
                }
                // 參考最上面REDIS資料
                $redisCountKey = sprintf($redis['profit_count']['key'], $symbol);
                $redisTimeKey = sprintf($redis['profit_time']['key'], $symbol);
                $time = $redis['profit_count']['time'];
                Cache::put($redisCountKey, $value1, 60 * $time);
                Cache::put($redisTimeKey, time(), 60 * $time);
                break;

            case 'QUERY_STOP_COUNT':
                // php artisan crypto-binance:test QUERY_STOP_COUNT BTCUSDT
                $this->message('執行[' . $no . ']:查詢交易對-止盈統計數');
                if ( empty($symbol) ){
                    $this->message('未設定選項: symbol', 'warn');
                    break;
                }
                // 參考最上面REDIS資料
                $redisCountKey = sprintf($redis['stop_count']['key'], $symbol);
                $redisTimeKey = sprintf($redis['stop_time']['key'], $symbol);
                $data['count'] = Cache::get($redisCountKey);
                $data['time'] = Cache::get($redisTimeKey);
                var_dump($data);
                break;

            case 'SET_STOP_COUNT':
                // php artisan crypto-binance:test SET_STOP_COUNT BTCUSDT oderid 2
                $this->message(sprintf('執行[%s]:設定交易對[%s]-止損統計數:%s', $no, $symbol, $value1));
                if ( empty($symbol) || empty($value1) ){
                    $this->message('未設定選項: symbol', 'warn');
                    $this->message('未設定選項: orderId', 'warn');
                    $this->message('未設定選項: value1', 'warn');
                    break;
                }
                // 參考最上面REDIS資料
                $redisCountKey = sprintf($redis['stop_count']['key'], $symbol);
                $redisTimeKey = sprintf($redis['stop_time']['key'], $symbol);
                $time = $redis['profit_count']['time'];
                Cache::put($redisCountKey, $value1, 60 * $time);
                Cache::put($redisTimeKey, time(), 60 * $time);
                break;

            case 'TEST_MODEL_CLOSE':
                // php artisan crypto-binance:test TEST_MODEL_CLOSE BTCUSDT 1439
                $this->message('測試 Model 取消');
                if ( empty($symbol) || empty($orderId) ){
                    $this->message('未設定選項: symbol', 'warn');
                    $this->message('未設定選項: orderId', 'warn');
                    break;
                }

                $ModelTarget = CryptoTargetLog::find($orderId);
                // print_r($ModelTarget);

                $remark = [];
                $remark['msg'][] = ['message' => '補對沖漏單'];
        
                $datas = $JUS->CloseUsdtOrderUpdateModel($ModelTarget, $remark['msg']);

                break;

            case 'TEST_PROFIT_ROUTE':
                // php artisan crypto-binance:test TEST_PROFIT_ROUTE BTCUSDT 1 BUY 5.1
                $this->message(sprintf('執行[%s]:測試交易對[%s]-止盈統計數判斷:做%s,小時CDR%s', $no, $symbol, $value1, $value2));
                if ( empty($symbol) || empty($value1) || empty($value2) ){
                    $this->message('未設定選項: symbol', 'warn');
                    $this->message('未設定選項: orderId', 'warn');
                    $this->message('未設定選項: value1', 'warn');
                    $this->message('未設定選項: value2', 'warn');
                    break;
                }
                $redis['profit_count'] = ['key' => $app . '_%s_PROFIT_COUNT', 'time' => 720,];// 止盈計數，第二次後12小時後才能開單
                $redis['profit_time'] = ['key' => $app . '_%s_PROFIT_TIME', 'time' => 720,];// 止盈計數
                $redis['stop_count'] = ['key' => $app . '_%s_STOP_COUNT', 'time' => 720,];// 止損計數
                $redis['stop_time'] = ['key' => $app . '_%s_STOP_TIME', 'time' => 720,];// 止損計數
                $redisCountKey = sprintf($redis['profit_count']['key'], $symbol);
                $redisTimeKey = sprintf($redis['profit_time']['key'], $symbol);

                $side = $value1;// 做單方向
                $cdr = $value2;// 1小時CDR

                // 限定策略二,止盈單計數第二次止盈後12小時才能再開單
                if ( Cache::has($redisCountKey) && Cache::has($redisTimeKey) ) {
                    $this->message('有資料：要判斷開單');
                    // 有直在做比較,沒值就是沒獲益記錄
                    $pCount = Cache::get($redisCountKey);
                    $pTime = Cache::get($redisTimeKey);
                    $pHour = ( time() - $pTime ) / 60 / 60;// /秒/分算差距小時
                    var_dump(['pCount' => $pCount, 'pTime' => $pTime, 'pHour' => $pHour]);
                    if ( $cdr > 0 ) {
                        $this->message('cdr 正');
                        // 1H-CDR正：多2次8小,空1次12小
                        if ( $side == 'BUY' ) {
                            $this->message('做多');
                            // 多
                            if ( $pCount >= 2 && $pHour < 8 ) {
                                $this->message('條件：$pCount >= 2 && $pHour < 8：O');
                            } else {
                                $this->message('條件：$pCount >= 2 && $pHour < 8：X');
                            }
                        } else {
                            $this->message('做空');
                            // 空
                            if ( $pCount >= 1 && $pHour < 12 ) {
                                $this->message('條件：$pCount >= 1 && $pHour < 12：O');
                            } else {
                                $this->message('條件：$pCount >= 1 && $pHour < 12：X');
                            }
                        }
                    } else {
                        $this->message('cdr 負');
                        // 1H-CDR負：多1次12小,空2次8小
                        if ( $side == 'BUY' ) {
                            $this->message('做多');
                            // 多
                            if ( $pCount >= 1 && $pHour < 12 ) {
                                $this->message('條件：$pCount >= 1 && $pHour < 12：O');
                            } else {
                                $this->message('條件：$pCount >= 1 && $pHour < 12：X');
                            }
                        } else {
                            $this->message('做空');
                            // 空
                            if ( $pCount >= 2 && $pHour < 8 ) {
                                $this->message('條件：$pCount >= 2 && $pHour < 8：O');
                            } else {
                                $this->message('條件：$pCount >= 2 && $pHour < 8：X');
                            }
                        }
                    }
                } else {
                    $this->message('沒資料：不用阻擋開單');
                }
                break;

            case 'TEST_QUERY_SYMBOL_STOP':
                // php artisan crypto-binance:test TEST_QUERY_SYMBOL_STOP
                $this->message('執行[%s]:測試-查詢交易對-止損');
                $stop = [];
                $targets = CryptoTargetLog::where('id', '>=', '2040')->where('way', '=', '2')->where('contract', '=', '1')->where('stop_status', '=', 'FILLED')->get();
                if ( $targets->isNotEmpty() ) {
                    $count = $targets->count();
                    echo '有資料', $count;
                    $time_now = time();
                    foreach ( $targets as $k=>$target ) {
                        // print_r($target);

                        if ( isset($stop[$target->symbol]) ) {
                            // 重複
                            $stop[$target->symbol]['avgPrices'][] = $order['avgPrice'];
                            $stop[$target->symbol]['count']++;

                        } else {
                            // 第一次    
                            $order = json_decode($target->order_response, true);
                            // print_r($order);
                            // exit();
                            $time_open = $order['time'] / 1000;// 時間
                            $qty = $order['origQty'];// 單位
                            $valux = $order['cumQuote'];// 價值

                            $price_open = (isset($order['avgPrice']))? $order['avgPrice'] : $target->price;
                            // print_r($price_open);

                            // $t = ceil( abs($time_now - $time_open) / 60 );// 1分鐘

                            // $t = ceil( abs($time_now - $time_open) / 300 );// 5分鐘
                            // $klines = $JUS->queryUsdtSymbol5MinuteKlines($target->symbol, $t);

                            $t = ceil( abs($time_now - $time_open) / 1800 );// 30分鐘
                            $t = 48;
                            $klines = $JUS->queryUsdtSymbol30MinuteKlines($target->symbol, $t, $time_open);
                            // exit();

                            // $open_time = date('Y-m-d H:i:s', (($order['time'] / 1000) + 28800));
                            $open_time = date('Y-m-d H:i:s', ($order['time'] / 1000));

                            // $t = ceil( abs($time_now - $time_open) / 3600 );// 1小時
                            // $klines = $JUS->queryUsdtSymbol1HourKlines($target->symbol, $t);
                            // print_r($klines);

                            $klin = [];
                            foreach ( $klines as $kk=>$kline ) {

                                $a = $kline['4'] - $price_open;
                                $b = $a / $price_open;
                                $c = $b * 100;


                                if ( $target->side == 'BUY' ) {
                                    $x = $kline['4'] - $price_open;
                                    $y = $x * $qty;
                                    $z = ( $y / ( $valux / 10 ) ) * 100;
                                } else {
                                    $x = $price_open - $kline['4'];
                                    $y = $x * $qty;
                                    $z = ($y / ( $valux / 10 ) ) * 100;
                                }

                                // $h = date('H', (($kline[6] / 1000) + 28800));
                                // $h = date('H:i', (($kline[6] / 1000) + 28800));
                                $h = date('H:i', ($kline[6] / 1000));
                                $klin[$h] = [
                                    // 'open' => $kline[1],
                                    // 'high' => $kline[2],
                                    // 'low' => $kline[3],
                                    'close' => $kline[4],
                                    // 'price_open' => $price_open,
                                    // 'a' => $a,
                                    // 'b' => $b,
                                    // 'c' => $c,
                                    'c' => sprintf('成長比：%3.2f％', $c),
                                    // 'x' => $x,
                                    // 'y' => $y,
                                    // 'z' => $z,
                                    'y' => sprintf('盈虧：%3.2fＵ', $y),
                                    'z' => sprintf('盈虧比：%3.2f％', $z),
                                ];
                            }

                            $stop[$target->symbol] = [
                                'symbol' => $target->symbol,
                                'side' => $target->side,
                                // 'avgPrice' => $order['avgPrice'],
                                'open_price' => $order['avgPrice'],
                                'open_time' => $open_time,
                                // 'avgPrices' => [$order['avgPrice']],
                                // 'kine' => $klines,
                                'klines' => $klin,
                                'count' => 1,
                                // 'created_at' => $target->created_at,
                            ];
                        }
                    }
                } else {
                    echo '沒資料';
                }

                print_r($stop);

                break;

            case 'TEST_ORM_DB_DATE':
                // php artisan crypto-binance:test TEST_ORM_DB_DATE
                $this->message(sprintf('執行[%s]:測試交易對[%s]-止盈統計數判斷:做%s,小時CDR%s', $no, $symbol, $value1, $value2));

                $conf = config('binance');
                $strategy = $conf['strategy']['2'];// 策略編號,看設定檔
                $now = Carbon::now()->tz('Asia/Taipei');
                $threeHoursAgo = $now->copy()->subHours(3);

                $this->message(sprintf('當前時前 : %s', $now));
                $this->message(sprintf('三小時前 : %s', $threeHoursAgo));

                // $closeTargets = CryptoTargetLog::where('way', '=', $strategy['no'])->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->where('created_at', '<=', $threeHoursAgo)->get();
                // if ( $closeTargets->isNotEmpty() ) {
                //     foreach ( $closeTargets as $mbtK=>$closeTarget ) {
                //         print_r($closeTarget);
                //     }
                // }

                $currentDateTime = DB::select("SELECT @@global.time_zone as globalTimezone, @@session.time_zone as sessionTimezone, NOW() as now, DATE_SUB(NOW(), INTERVAL 3 HOUR) as 3h");
                print_r($currentDateTime);

                // 1小時CDR為正，做多盈利兩次8小時鎖，做空盈利一次12小時鎖
                // 1小時CDR為負，做多盈利一次12小時鎖，做空盈利兩次8小時鎖

                break;
    
            case 'TEST1':
                // php artisan crypto-binance:test TEST1
                $this->message('執行[' . $no . ']:算止盈止損');
                $symbol = 'POWRUSDT';
                $side = 'BUY';
                $leverage = 10;// 槓桿
                $value1 = 649;// 目標價值
                $price = 0.3234;// 預估價
                $profit = 10;// 10%(浮動)
                $stop = 70;// 70%
                $quantity = 20068;// 數量
                $order_price = 0.3233384;// 訂單價格

                $JUS->setSymbol($symbol);
                $JUS->setSide($side);
                $JUS->setLeverage($leverage);

                $JUS->setQuantityMax(10000);
                $JUS->setQuantityPrecision(0);
                $JUS->setPricePrecision(7);

                $JUS->setValue($value1);

                $JUS->setProfit($profit)->setStop($stop);
                $tmpQ = $JUS->setFPrice($price);// 合約版客制設定
                print_r($tmpQ);
                $order_data = $JUS->tidyMarketUsdtOrderApiData();// 市價整理
                print_r($order_data);

                // $order_res = [
                //     'symbol' => 'POWRUSDT',
                //     'orderId' => 986558300,
                // ];
                // $usdtOrder = $JUS->queryUsdtOrder($order_res['symbol'], $order_res['orderId']);
                // print_r($usdtOrder);
                // (
                //     [orderId] => 986558300
                //     [symbol] => POWRUSDT
                //     [status] => FILLED
                //     [clientOrderId] => HBWja3t1XJ2oPUiGxUgqYB
                //     [price] => 0.0000000
                //     [avgPrice] => 0.3231000
                //     [origQty] => 15589
                //     [executedQty] => 15589
                //     [cumQuote] => 5036.8059000
                //     [timeInForce] => GTC
                //     [type] => MARKET
                //     [reduceOnly] => 
                //     [closePosition] => 
                //     [side] => BUY
                //     [positionSide] => BOTH
                //     [stopPrice] => 0.0000000
                //     [workingType] => CONTRACT_PRICE
                //     [priceProtect] => 
                //     [origType] => MARKET
                //     [priceMatch] => NONE
                //     [selfTradePreventionMode] => NONE
                //     [goodTillDate] => 0
                //     [time] => 1715568303299
                //     [updateTime] => 1715568303299
                // )

                $usdtOrder = [
                    'avgPrice' => 0.3233385,
                    'executedQty' => 20068,
                    'cumQuote' => 6488.7562000,
                ];
                // $JUS->setSymbol($usdtOrder['symbol'])->setSide($usdtOrder['side']);
                // $JUS->setPrice($usdtOrder['avgPrice'])->setQuantity($usdtOrder['executedQty']);
                $t = $JUS->tidStopProfitUsdtData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);
                print_r($t);

                // $profit_data = $JUS->tidyProfitMarketOrderApiData();// 有改版
                print_r($profit_data);

                // $stop_data = $JUS->tidyStorMarketOrderApiData();// 有改版
                print_r($stop_data);
                break;

            case '5':
                $this->message('執行[' . $no . ']:購買合約');

                $symbols = $JUS->mergeUsdtSymbols24HourInfo();
                // (
                //     [symbol] => SOLUSDT
                //     [baseAsset] => SOL
                //     [pricePrecision] => 4
                //     [quantityPrecision] => 0
                //     [maxMoveOrderLimit] => 10000
                //     [minQty] => 0
                //     [cdr] => 0.078
                //     [quoteVolume] => 2147629348.4180
                //     [price] => 145.3570
                //     [day_high] => 147.4440
                //     [day_low] => 137.7800
                // )
                foreach ($symbols as $key=>$symbol) {
                    if ( $symbol['symbol'] == 'SOLUSDT') {

                        print_r($symbol);exit();

                        $side = 'BUY';
                        $JUS->setSymbol($symbol['symbol'])->setSide($side);

                        $value1 = 10;// 10 = 10U價值
                        $profit = 15;// 止盈15%
                        $stop = 30;// 止損30%
                        $JUS->setValue($value1)->setProfit($profit)->setStop($stop);

                        $marginType = 'ISOLATED';// ISOLATED:逐倉
                        // $marginType = 'CROSSED';// CROSSED:全倉
                        $leverage = 10;
                        $JUS->setMarginType($marginType)->sendLeverage($leverage);
                        $m = $JUS->sendMarginType();
                        $JUS->sendLeverage($leverage);

                        $JUS->setQuantityMax($symbol['maxMoveOrderLimit']);
                        $JUS->setQuantityPrecision($symbol['quantityPrecision']);
                        $JUS->setPricePrecision($symbol['pricePrecision']);

                        $tmpQ = $JUS->setFPrice($symbol['price']);// 合約版客制設定
                        $order_data = $JUS->tidyMarketUsdtOrderApiData();// 市價整理
                        print_r($order_data);

                        $order_res = $JUS->sendUsdtOrder();// 合約訂單
                        // $order_res = [
                        //     'symbol' => $symbol['symbol'],
                        //     'orderId' => '51118226017'
                        // ];
                        // print_r($order_res);
                        if ( isset($order_res['orderId']) && !empty($order_res['orderId']) ) {
                            // $usdtOrder = $JUS->queryUsdtOrder($symbol['symbol'], '51118226017');
                            $usdtOrder = $JUS->queryUsdtOrder($order_res['symbol'], $order_res['orderId']);
                            print_r($usdtOrder);
    
                            $t = $JUS->tidStopProfitUsdtData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);
                            print_r($t);
    
                            // $profit_data = $JUS->tidyProfitMarketOrderApiData($symbol['tickSize']);// 有改版
                            print_r($profit_data);
                            $profit_res = $JUS->sendUsdtProfit();// 止盈合約訂單
                            print_r($profit_res);
    
                            // $stop_data = $JUS->tidyStorMarketOrderApiData($symbol['tickSize']);// 有改版
                            print_r($stop_data);
                            $stop_res = $JUS->sendUsdtStop();// 止損合約訂單
                            print_r($stop_res);
                        }

                        break;
                    } else {
                        continue;
                    }
                }
                break;
            default:
                $this->message('執行[default]:');
        }

        $this->message($this->description . ':結束');
    }

    // 老闆算浮動產生公式參數
    function fitQuadratic($dataPoints) {
        $n = count($dataPoints);
    
        // 构造矩阵 X 和 Y
        $X = [];
        $Y = [];
        foreach ($dataPoints as $point) {
            list($x, $y) = $point;
            $X[] = [$x * $x, $x, 1];
            $Y[] = [$y];
        }
    
        // 将矩阵转置
        $X = array_map(null, ...$X);
        $Y = array_map(null, ...$Y);
    
        // 计算系数 (a, b, c) 使用最小二乘法
        $coefficients = [];
        for ($i = 0; $i < count($X); $i++) {
            $coefficients[] = [array_sum(array_map(function($x, $y) {
                return $x * $y;
            }, $X[$i], $Y[0]))];
        }
    
        $XTX = [];
        foreach ($X as $row) {
            $XTXRow = [];
            foreach ($X as $col) {
                $XTXRow[] = array_sum(array_map(function($x1, $x2) {
                    return $x1 * $x2;
                }, $row, $col));
            }
            $XTX[] = $XTXRow;
        }
    
        $XTXInverse = $this->inverseMatrix($XTX);
    
        $ABC = $this->multiplyMatrices($XTXInverse, $coefficients);
    
        return [$ABC[0][0], $ABC[1][0], $ABC[2][0]];
    }
    
    // 老闆算浮動產生公式參數
    function inverseMatrix($matrix) {
        $n = count($matrix);
        $augmentedMatrix = array_map(null, ...$matrix);
    
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $augmentedMatrix[$i][$j + $n] = ($i == $j) ? 1 : 0;
            }
        }
    
        for ($i = 0; $i < $n; $i++) {
            $divider = $augmentedMatrix[$i][$i];
            for ($j = 0; $j < 2 * $n; $j++) {
                $augmentedMatrix[$i][$j] /= $divider;
            }
            for ($j = 0; $j < $n; $j++) {
                if ($i != $j) {
                    $factor = $augmentedMatrix[$j][$i];
                    for ($k = 0; $k < 2 * $n; $k++) {
                        $augmentedMatrix[$j][$k] -= $factor * $augmentedMatrix[$i][$k];
                    }
                }
            }
        }
    
        return array_map(function($row) use ($n) {
            return array_slice($row, $n);
        }, $augmentedMatrix);
    }
    
    function multiplyMatrices($mat1, $mat2) {
        $result = [];
        $rowCount = count($mat1);
        $colCount = count($mat2[0]);
        $innerLength = count($mat2);
    
        for ($i = 0; $i < $rowCount; $i++) {
            $resultRow = [];
            for ($j = 0; $j < $colCount; $j++) {
                $sum = 0;
                for ($k = 0; $k < $innerLength; $k++) {
                    $sum += $mat1[$i][$k] * $mat2[$k][$j];
                }
                $resultRow[] = $sum;
            }
            $result[] = $resultRow;
        }
    
        return $result;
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
