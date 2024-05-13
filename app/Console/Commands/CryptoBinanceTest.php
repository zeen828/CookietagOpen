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
use App\Libraries\USDT\BinanceJustinRoute;
use App\Libraries\USDT\BinanceApiOrder;
use App\Libraries\Binance\JustinUSDTStrategy;

class CryptoBinanceTest extends Command
{
    protected $RedisKey;

    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:test
     *
     * @var string
     */
    protected $signature = 'crypto-binance:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安：測試區';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);

        $this->message($this->description . '：開始');

        // 基礎資料預設
        $debug = env('BINANCE_DEBUG', true);// 除錯
        $app = env('APP_NAME');

        // 老闆策略開始
        // $justinRoute = new BinanceJustinRoute();
        // $binance = new BinanceApiOrder();
        $JS = new JustinUSDTStrategy();

        $no = 'USDT_CACHE_CLEAR';

        switch ($no) {
            case 'USDT_CACHE_CLEAR':
                $this->message('執行[' . $no . ']：清除USDT合約緩存資料');
                $this->RedisKey['usdt_symbol'] = ['key' => 'binance_usdt_symbols', 'time'=> 60 * 60,];// 交易對
                $this->RedisKey['usdt_24hour_all'] = ['key' => 'binance_usdt_24hour_all', 'time'=> 60 * 3,];
                $this->RedisKey['usdt_symbol_24hour'] = ['key' => 'binance_usdt_symbols_24hour', 'time'=> 60 * 6,];// 交易對 & 查CDR
                Cache::pull($this->RedisKey['usdt_symbol']['key']);// 清除
                Cache::pull($this->RedisKey['usdt_24hour_all']['key']);// 清除
                Cache::pull($this->RedisKey['usdt_symbol_24hour']['key']);// 清除
                break;
            case '1':
                $this->message('執行[' . $no . ']：算止盈止損');
                $symbol = 'POWRUSDT';
                $side = 'BUY';
                $leverage = 10;// 槓桿
                $value = 649;// 目標價值
                $price = 0.3234;// 預估價
                $profit = 10;// 10%(浮動)
                $stop = 70;// 70%
                $quantity = 20068;// 數量
                $order_price = 0.3233384;// 訂單價格

                $JS->setSymbol($symbol);
                $JS->setSide($side);
                $JS->setLeverage($leverage);

                $JS->setQuantityMax(10000);
                $JS->setQuantityPrecision(0);
                $JS->setPricePrecision(7);

                $JS->setValue($value);

                $JS->setProfit($profit)->setStop($stop);
                $tmpQ = $JS->setFPrice($price);// 合約版客制設定
                print_r($tmpQ);
                $order_data = $JS->tidyMarketOrderApiData();// 市價整理
                print_r($order_data);

                // $order_res = [
                //     'symbol' => 'POWRUSDT',
                //     'orderId' => 986558300,
                // ];
                // $usdtOrder = $JS->queryUsdtOrder($order_res['symbol'], $order_res['orderId']);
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
                // $JS->setSymbol($usdtOrder['symbol'])->setSide($usdtOrder['side']);
                // $JS->setPrice($usdtOrder['avgPrice'])->setQuantity($usdtOrder['executedQty']);
                $t = $JS->tidStopProfitData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);
                print_r($t);

                $profit_data = $JS->tidyProfitMarketOrderApiData();
                print_r($profit_data);

                $stop_data = $JS->tidyStorMarketOrderApiData();
                print_r($stop_data);

                break;
            case '2':
                $this->message('執行[' . $no . ']：測試發送止損訂單');
                // POWRUSDT	SELL	STOP_MARKET	15589	0.3004830	1715568303410
                $method = 'POST';
                $uri = '/fapi/v1/order';
                $params = [
                    'symbol' => 'POWRUSDT',
                    'side' => 'SELL',
                    'type' => 'STOP_MARKET',                            // STOP_MARKET：止損市價單
                    'quantity' => 15589,
                    'stopPrice' => 0.3004830,
                    'timestamp' => round(microtime(true) * 1000),
                ];
        
                // 要測試要把lib的私有改成公開
                $data = $JS->SendRestFApi($method, $uri, $params);

                print_r($data);
                break;
            case '3':
                $this->message('執行[' . $no . ']：獲利2次後12小時內不購買');
                $redis = [];// 緩存用
                $redis['stop_count'] = ['key' => $app . '_%s_STOP_COUNT', 'time' => 720,];// 止盈第二次後12小時後才能開單
                $symbol = 'POWRUSDT';
                $redisKey = sprintf($redis['stop_count']['key'], $symbol);
                $count = 2;
                Cache::put($redisKey, $count, 60 * $redis['stop_count']['time']);
                break;
            case '4':
                $this->message('執行[' . $no . ']：模擬獲利2次後12小時內不購買');
                $data = $JS->queryUsdtOrderAll();
                print_r($data);
                break;
            case '5':
                $this->message('執行[' . $no . ']：購買合約');

                $symbols = $JS->mergeUsdtSymbols24HourInfo();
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
                        $JS->setSymbol($symbol['symbol'])->setSide($side);

                        $value = 10;// 10 = 10U價值
                        $profit = 15;// 止盈15%
                        $stop = 30;// 止損30%
                        $JS->setValue($value)->setProfit($profit)->setStop($stop);

                        $marginType = 'ISOLATED';// ISOLATED:逐倉
                        // $marginType = 'CROSSED';// CROSSED:全倉
                        $leverage = 10;
                        $JS->setMarginType($marginType)->sendLeverage($leverage);
                        $m = $JS->sendMarginType();
                        $JS->sendLeverage($leverage);

                        $JS->setQuantityMax($symbol['maxMoveOrderLimit']);
                        $JS->setQuantityPrecision($symbol['quantityPrecision']);
                        $JS->setPricePrecision($symbol['pricePrecision']);

                        $tmpQ = $JS->setFPrice($symbol['price']);// 合約版客制設定
                        $order_data = $JS->tidyMarketOrderApiData();// 市價整理
                        print_r($order_data);

                        $order_res = $JS->sendUsdtOrder();// 合約訂單
                        // $order_res = [
                        //     'symbol' => $symbol['symbol'],
                        //     'orderId' => '51118226017'
                        // ];
                        // print_r($order_res);
                        if ( isset($order_res['orderId']) && !empty($order_res['orderId']) ) {
                            // $usdtOrder = $JS->queryUsdtOrder($symbol['symbol'], '51118226017');
                            $usdtOrder = $JS->queryUsdtOrder($order_res['symbol'], $order_res['orderId']);
                            print_r($usdtOrder);
    
                            $t = $JS->tidStopProfitData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);
                            print_r($t);
    
                            $profit_data = $JS->tidyProfitMarketOrderApiData($symbol['tickSize']);
                            print_r($profit_data);
                            $profit_res = $JS->sendUsdtProfit();// 止盈合約訂單
                            print_r($profit_res);
    
                            $stop_data = $JS->tidyStorMarketOrderApiData($symbol['tickSize']);
                            print_r($stop_data);
                            $stop_res = $JS->sendUsdtStop();// 止損合約訂單
                            print_r($stop_res);
                        }



                        break;
                    } else {
                        continue;
                    }
                }
                break;    
            default:
                $this->message('執行[default]：');
        }

        // 拉交易量
        // $sort['symbol'] = 'BTCUSDT';
        // $symbol_Trades = $JS->queryUsdtSymbolTrades($sort['symbol']);// 查詢掛單價錢
        // print_r($symbol_Trades);
        // $sort['symbol'] = 'TWTUSDT';
        // $symbol_Trades = $JS->queryUsdtSymbolTrades($sort['symbol']);// 查詢掛單價錢
        // print_r($symbol_Trades);
        // $sort['symbol'] = 'ORDIUSDT';
        // $symbol_Trades = $JS->queryUsdtSymbolTrades($sort['symbol']);// 查詢掛單價錢
        // print_r($symbol_Trades);
        // $sort['symbol'] = 'PHBUSDT';
        // $symbol_Trades = $JS->queryUsdtSymbolTrades($sort['symbol']);// 查詢掛單價錢
        // print_r($symbol_Trades);
        // $sort['symbol'] = 'TRUUSDT';
        // $symbol_Trades = $JS->queryUsdtSymbolTrades($sort['symbol']);// 查詢掛單價錢
        // print_r($symbol_Trades);


        // 拉掛單量
        // $sort['symbol'] = 'BTCUSDT';
        // $sort['symbol'] = 'USTCUSDT';
        // $sort['symbol'] = 'ARUSDT';
        // $symbol_depth = $JS->queryUsdtSymbolDepth($sort['symbol']);// 查詢掛單價錢
        // print_r($symbol_depth);
        // $value = $symbol_depth['average_amount'];

        // 第一版浮動價值
        // $minInput = 1000;  // 输入范围最小值
        // $maxInput = 25000;  // 输入范围最大值
        // $minOutput = 300;  // 输出范围最小值
        // $maxOutput = 500;  // 输出范围最大值
        // // $value = 15000;  // 待映射的输入值
        // $a = $JS->mapExponential($value, $minInput, $maxInput, $minOutput, $maxOutput);
        // print_r($a);

        // 查24Hour
        // $symbol = 'BTCUSDT';
        // $data = $JS->queryUsdtSymbol24Hour($symbol);
        // print_r($data);

        // 取得合約交易對交易金額＆數量
        // $symbol = 'BTCUSDT';
        // $symbol = 'USTCUSDT';
        // $symbol = 'ARUSDT';
        // $depth = $JS->queryUsdtSymbolDepth($symbol);
        // print_r($depth);

        // 浮動獲利
        // $refer_hour['cdr'] = 1.207;
        // $cdr_x = abs($refer_hour['cdr']);
        // if ( $cdr_x < 1 ) {
        //     $cdr_x = 1;
        // } else if ( $cdr_x > 5 ) {
        //     $cdr_x = 5;
        // }
        // $btc_a = $cdr_x * pow(1.1, $cdr_x);
        // $btc_profit = intval($btc_a * 10);
        // var_dump($btc_profit);
        // echo sprintf("BTC:%s， X:%s， 次方後:%s， 百分比:%s", $refer_hour['cdr'], $cdr_x, $btc_a, $btc_profit);

        // 反轉
        // $refer_hour['cdr'] = -0.4;
        // $cdr_x = abs($refer_hour['cdr']);
        // if ( $cdr_x < 1 ) {
        //     $cdr_x = 1;
        // } else if ( $cdr_x > 5 ) {
        //     $cdr_x = 5;
        // }
        // $btc_profit = intval(pow(1.1, $cdr_x) * 28);
        // echo sprintf("Btc:%s, X:%s, 1.1^X * 28 = %s", $refer_hour['cdr'], $cdr_x, $btc_profit);

        // 查合約訂單
        // $orders = $JS->queryUsdtOrderAll();
        // print_r($orders);

        // 查合約訂單
        // $symbol = 'GLMUSDT';
        // $symbol = 'IDEXUSDT';
        // $orderId = '288683741';
        // $JS->setSymbol($symbol);
        // $order = $JS->queryUsdtOrder($symbol, $orderId);
        // print_r($order);

        // 保證金模式
        // $marginType = 'ISOLATED';// ISOLATED:逐倉
        // $marginType = 'CROSSED';// CROSSED:全倉
        // $JS->setMarginType($marginType);
        // $m = $JS->sendMarginType();
        // print_r($m);

        // 槓桿
        // $leverage = 10;
        // $JS->sendLeverage($leverage);
        // $l = $JS->sendLeverage();
        // print_r($l);

        // 取的所有CDR
        // $a = $JS->getSpot24HourAll();
        // print_r($a);

        // 查ＣＤＲ
        // $a = $JS->querySpotSymbol24Hour('ETHFIUSDT');
        // print_r($a);

        // 幣安交易對
        // $SpotPairs = $JS->getSpotSymbolsInfo();
        // print_r($SpotPairs);

        // 合約交易對
        // $UsdtPairs = $JS->getUsdtSymbolsInfo();
        // print_r($UsdtPairs);

        // 合約交易對 & CDR資料
        // $UsdtPairs = $JS->mergeUsdtSymbols24HourInfo();
        // print_r($UsdtPairs);

        // 算老闆公式換算出來3參數
        // 给定的数据点
        // $dataPoints = [
        //     [50000, 20],
        //     [350000, 20],
        //     [4000000, 20]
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
        // list($a, $b, $c) = $this->fitQuadratic($dataPoints);        
        // echo "拟合的二次多项式为: Y = $a * X^2 + $b * X + $c";

        // 用來驗算三餐數用
        // $cron_data = CryptoTarget::find(1);
        // print_r($cron_data);
        // $opt['strategy'] = $cron_data->strategy;// 轉換策略
        // $trade = $opt['strategy']['trade'];
        // print_r($trade);
        // $X_input = 50000;
        // $X_input = 60000;
        // $X_input = 350000;
        // $X_input = 4000000;
        // $X_input = 40000000.08469;
        // $Y_output = $JS->adjustValueDynamically($X_input, $trade['min'], $trade['max'], '20_20');
        // $Y_output = $JS->adjustValueDynamically($X_input, $trade['min'], $trade['max'], '250_900');
        // $Y_output = $JS->adjustValueDynamically($X_input, $trade['min'], $trade['max'], '300_1600');
        // echo "當 X = $X_input 時，對應的 Y = $Y_output";

        $this->message($this->description . '：結束');
    }

    // 自訂輸出，為了在Controller跑時不用刪除輸出
    protected function message($message)
    {
        $this->info(sprintf('[UTC:%s]%s', date('Y-m-d H:i:s'), $message));
    }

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
}
