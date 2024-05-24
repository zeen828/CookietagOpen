<?php

namespace App\Libraries\Binance;

use App\Libraries\Binance\BinanceFApi;
// Model
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// 時間
use Carbon\Carbon;

class JustinUSDTStrategy extends BinanceFApi
{
    protected $refer = 'BTCUSDT';// 參考幣
    protected $strategy;

    public function __construct()
    {
        parent::__construct();
    }

    // 浮動價值換算
    public function mapExponential($value, $minInput, $maxInput, $minOutput, $maxOutput)
    {
        // 11:21 酷奇鐵克：Justin.TMC 1000以下就以1000計
        // 11:21 酷奇鐵克：Justin.TMC 25000以上就以25000計
        if ($value <= $minInput) {
            $value = $minInput;
        } else if ($value >= $maxInput) {
            $value = $maxInput;
        }

        // 计算输入值在输入范围内的百分比
        $percentage = ($value - $minInput) / ($maxInput - $minInput);
        // 计算指数映射
        $mappedValue = $minOutput + ($maxOutput - $minOutput) * log(1 + $percentage * (exp(1) - 1));
        return intval($mappedValue);
    }

    // 動態調整價值
    public function adjustValueDynamically($value, $minInput, $maxInput, $dynamically = '250_900')
    {
        if ($value <= $minInput) {
            $value = $minInput;
        } else if ($value >= $maxInput) {
            $value = $maxInput;
        }
        $mappedValue = $this->polynomial_func($value, $dynamically);

        return intval($mappedValue);
    }

    // 浮動價值公式
    public function polynomial_func($X, $dynamically = '250_900') {
        // 二次多项式的系数
        $formula = [
            // 固定
            '20_20' => [
                'a' => 1.4217166778255E-25,
                'b' => 5.4210108624275E-20,
                'c' => 20,
            ],
            '50_50' => [
                'a' => 2.5849394142282E-26,
                'b' => -1.0842021724855E-19,
                'c' => 50,
            ],

            // 浮動
            '10_20' => [
                'a' => -3.8726085197388E-12,
                'b' => 1.8215710074562E-5,
                'c' => 9.09889601757,
            ],
            '20_60' => [
                'a' => -1.0924224033293E-11,
                'b' => 5.4369689613318E-5,
                'c' => 17.308826079417,
            ],
            '50_150' => [
                'a' => -2.0461245014739E-11,
                'b' => 0.0001081844980059,
                'c' => 44.641928212242,
            ],
            '100_425' => [
                'a' => -9.1613201549044E-11,
                'b' => 0.00045331194728629,
                'c' => 77.563435639557,
            ],
            '200_600' => [
                'a' => -1.7918039419686E-11,
                'b' => 0.00017383388243455,
                'c' => 191.35310097682,
            ],
            '250_900' => [
                'a' => -1.8322640309809E-10,
                'b' => 0.00090662389457257,
                'c' => 205.12687127911,
            ],
            '300_1600' => [
                'a' => -2.3040411365285E-10,
                'b' => 0.0012653899400092,
                'c' => 224.9060584086,        
            ],
        ];

        // 计算 Y 值
        $Y = $formula[$dynamically]['a'] * pow($X, 2) + $formula[$dynamically]['b'] * $X + $formula[$dynamically]['c'];

        return $Y;
    }



    // 查詢 策略 任務
    public function QueryStrategyTasks()
    {
        $now = Carbon::now()->tz('Asia/Taipei');
        $time = $now->format('H:i:s');

        $tasks = CryptoTarget::where('start_time', '<=', $time)->where('end_time', '>', $time)->where('status' , '=', true)->get();

        return $tasks;
    }

    public function loadStrategyJson($json = '[]')
    {
        $this->strategy = json_decode($json, true);
        // print_r($this->strategy);
        if ( isset($this->strategy['refer']) ) {
            $this->refer = $this->strategy['refer'];
        }
        // print_r($this->refer);
    }

    public function loadStrategyData($data = [])
    {
        $this->strategy = $data;
        // print_r($this->strategy);
        if ( isset($data['refer']) ) {
            $this->refer = $this->strategy['refer'];
        }
        // print_r($this->refer);
    }

    // 取得 U本位 參考 資料
    public function QueryUsdtReferDatas()
    {
        // $refer = [];
        $refer['all'] = $this->queryUsdtSymbolKlines24Hour($this->refer);
        $refer['hour'] = $this->queryUsdtSymbol24Hour($this->refer);
        $refer['24hk'] = $this->queryUsdtSymbolKlinesHour($this->refer, 24);
        $refer['3hk'] = $this->queryUsdtSymbolKlinesHour($this->refer, 3);
        $refer['1hk'] = $this->queryUsdtSymbolKlinesHour($this->refer, 1);

        return $refer;
    }




    public function GetUsdtBollingerDatas($symbol)
    {
        $x = 120;

        // 布林帶
        $kDatas = $this->queryUsdtSymbol5MinuteKlines($symbol, 5 + $x);
        // print_r($kDatas);

        $date = [];
        $closePrices = [];
        if ( count($kDatas) >=1 ) {
            foreach ( $kDatas as $k=>$kline ) {
                // echo date('Y-m-d H:i:s', $kline[0] / 1000 + (8 * 60 * 60)), "\n";
                $closePrices[] = $kline[4];
                $date[] = date('H:i:s', $kline[0] / 1000 + (8 * 60 * 60));
            }
        }
        // $closePrices = [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24];

        $period = 5;
        $multiplier = 2;
        
        // 計算布林通道
        list($AAsma, $AAupperBand, $AAlowerBand) = $this->calculateBollingerBands($closePrices, $period, $multiplier);
        unset($AAupperBand);
        unset($AAlowerBand);

        // 布林帶
        $kDatas = $this->queryUsdtSymbol5MinuteKlines($symbol, 20 + $x);
        // print_r($kDatas);

        $closePrices = [];
        if ( count($kDatas) >=1 ) {
            foreach ( $kDatas as $k=>$kline ) {
                // echo date('Y-m-d H:i:s', $kline[0] / 1000 + (8 * 60 * 60)), "\n";
                $closePrices[] = $kline[4];
            }
        }
        // $closePrices = [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24];

        $period = 20;
        $multiplier = 2;
        
        // 計算布林通道
        list($sma, $upperBand, $lowerBand) = $this->calculateBollingerBands($closePrices, $period, $multiplier);

        return [
            'date' => array_slice($date, -$x),
            'ma' => array_slice($AAsma, -$x),
            'upperBand' => array_slice($upperBand, -$x),
            'sma' => array_slice($sma, -$x),
            'lowerBand' => array_slice($lowerBand, -$x),
        ];
    }

    // 計算布林通道
    public function calculateBollingerBands($prices, $period, $multiplier)
    {
        $sma = $this->calculateSMA($prices, $period);
        $std = $this->calculateSTD($prices, $sma, $period);

        $upperBand = [];
        $lowerBand = [];

        for ($i = 0; $i < count($sma); $i++) {
            if ($sma[$i] !== null && $std[$i] !== null) {
                $upperBand[] = $sma[$i] + ($multiplier * $std[$i]);
                $lowerBand[] = $sma[$i] - ($multiplier * $std[$i]);
            } else {
                $upperBand[] = null;
                $lowerBand[] = null;
            }
        }

        return [$sma, $upperBand, $lowerBand];
    }

    // 計算移動平均線
    public function calculateSMA($prices, $period)
    {
        $sma = [];
        for ($i = 0; $i < count($prices); $i++) {
            if ($i + 1 >= $period) {
                $sum = 0;
                for ($j = 0; $j < $period; $j++) {
                    $sum += $prices[$i - $j];
                }
                $sma[] = $sum / $period;
            } else {
                $sma[] = null;
            }
        }
        return $sma;
    }

    // 計算標準差
    public function calculateSTD($prices, $sma, $period)
    {
        $std = [];
        for ($i = 0; $i < count($prices); $i++) {
            if ($i + 1 >= $period) {
                $sum = 0;
                for ($j = 0; $j < $period; $j++) {
                    $sum += pow($prices[$i - $j] - $sma[$i], 2);
                }
                $std[] = sqrt($sum / $period);
            } else {
                $std[] = null;
            }
        }
        return $std;
    }
}
