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

        // 老闆策略開始
        // $justinRoute = new BinanceJustinRoute();
        // $binance = new BinanceApiOrder();
        $justinStrategy = new JustinUSDTStrategy();


        // $sort['symbol'] = 'BTCUSDT';
        // $symbol_Trades = $justinStrategy->queryUsdtSymbolTrades($sort['symbol']);// 查詢掛單價錢
        // print_r($symbol_Trades);
        // $sort['symbol'] = 'TWTUSDT';
        // $symbol_Trades = $justinStrategy->queryUsdtSymbolTrades($sort['symbol']);// 查詢掛單價錢
        // print_r($symbol_Trades);
        // $sort['symbol'] = 'ORDIUSDT';
        // $symbol_Trades = $justinStrategy->queryUsdtSymbolTrades($sort['symbol']);// 查詢掛單價錢
        // print_r($symbol_Trades);
        // $sort['symbol'] = 'PHBUSDT';
        // $symbol_Trades = $justinStrategy->queryUsdtSymbolTrades($sort['symbol']);// 查詢掛單價錢
        // print_r($symbol_Trades);
        // $sort['symbol'] = 'TRUUSDT';
        // $symbol_Trades = $justinStrategy->queryUsdtSymbolTrades($sort['symbol']);// 查詢掛單價錢
        // print_r($symbol_Trades);


        // $sort['symbol'] = 'BTCUSDT';
        // $sort['symbol'] = 'USTCUSDT';
        // $sort['symbol'] = 'ARUSDT';
        // $symbol_depth = $justinStrategy->queryUsdtSymbolDepth($sort['symbol']);// 查詢掛單價錢
        // print_r($symbol_depth);
        // $value = $symbol_depth['average_amount'];

        // $minInput = 1000;  // 输入范围最小值
        // $maxInput = 25000;  // 输入范围最大值
        // $minOutput = 300;  // 输出范围最小值
        // $maxOutput = 500;  // 输出范围最大值
        // // $value = 15000;  // 待映射的输入值
        
        // $a = $justinStrategy->mapExponential($value, $minInput, $maxInput, $minOutput, $maxOutput);
        // print_r($a);

        // 查24Hour
        // $symbol = 'BTCUSDT';
        // $data = $justinStrategy->queryUsdtSymbol24Hour($symbol);
        // print_r($data);

        // 取得合約交易對交易金額＆數量
        // $symbol = 'BTCUSDT';
        // $symbol = 'USTCUSDT';
        // $symbol = 'ARUSDT';
        // $depth = $justinStrategy->queryUsdtSymbolDepth($symbol);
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
        // $orders = $justinStrategy->queryUsdtOrderAll();
        // print_r($orders);

        // 查合約訂單
        // $symbol = 'GLMUSDT';
        // $symbol = 'IDEXUSDT';
        // $orderId = '288683741';
        // $justinStrategy->setSymbol($symbol);
        // $order = $justinStrategy->queryUsdtOrder($symbol, $orderId);
        // print_r($order);

        // 保證金模式
        // $marginType = 'ISOLATED';// ISOLATED:逐倉
        // $marginType = 'CROSSED';// CROSSED:全倉
        // $justinStrategy->setMarginType($marginType);
        // $m = $justinStrategy->sendMarginType();
        // print_r($m);

        // 槓桿
        // $leverage = 10;
        // $justinStrategy->sendLeverage($leverage);
        // $l = $justinStrategy->sendLeverage();
        // print_r($l);

        // 取的所有CDR
        // $a = $justinStrategy->getSpot24HourAll();
        // print_r($a);

        // 查ＣＤＲ
        // $a = $justinStrategy->querySpotSymbol24Hour('ETHFIUSDT');
        // print_r($a);

        // 幣安交易對
        // $SpotPairs = $justinStrategy->getSpotSymbolsInfo();
        // print_r($SpotPairs);

        // 合約交易對
        // $UsdtPairs = $justinStrategy->getUsdtSymbolsInfo();
        // print_r($UsdtPairs);

        // 合約交易對 & CDR資料
        // $UsdtPairs = $justinStrategy->mergeUsdtSymbols24HourInfo();
        // print_r($UsdtPairs);

        // 算老闆公式換算出來3參數
        // 给定的数据点
        $dataPoints = [
            [50000, 20],
            [350000, 20],
            [4000000, 20]
        ];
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
        $Y_output = $justinStrategy->adjustValueDynamically($X_input, $trade['min'], $trade['max'], '20_20');
        // $Y_output = $justinStrategy->adjustValueDynamically($X_input, $trade['min'], $trade['max'], '250_900');
        // $Y_output = $justinStrategy->adjustValueDynamically($X_input, $trade['min'], $trade['max'], '300_1600');
        echo "當 X = $X_input 時，對應的 Y = $Y_output";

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
