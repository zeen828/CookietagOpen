<?php

namespace App\Libraries\Binance;

use App\Libraries\Binance\BinanceFApi;
// Model
use App\Models\Crypto\CryptoTargetTwo;
use App\Models\Crypto\CryptoTargetTwoLog;
// 時間
use Carbon\Carbon;

class WillUSDTStrategy extends BinanceFApi
{
    protected $refer = 'BTCUSDT';// 參考幣
    protected $strategy;

    public function __construct()
    {
        parent::__construct();
    }

    // 查詢 策略 任務
    public function QueryStrategyTasks()
    {
        $now = Carbon::now()->tz('Asia/Taipei');
        $time = $now->format('H:i:s');

        $tasks = CryptoTargetTwo::where('start_time', '<=', $time)->where('end_time', '>', $time)->where('status' , '=', true)->get();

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

    public function closeUsdtSymbolOrder($symbol, $side)
    {
        $now = Carbon::now()->tz('Asia/Taipei');
        $closeSide = ( $side == 'BUY' ) ? 'SELL' : 'BUY';
        $modelTargetTwoLog = CryptoTargetTwoLog::where('symbol', '=', $symbol)->where('side', '=', $closeSide)->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW');
        if ( $modelTargetTwoLog->exists() ) {
            $TargetTwoLog = $modelTargetTwoLog->first();
            $remark = json_decode($TargetTwoLog->remark, true);
            $remark['remark'] = '反向結算';
            $remark['msg'][] = ['message' => sprintf('[反向結算]:%s', $now)];
            // print_r($TargetTwoLog);

            $symbolsHour = $this->queryUsdtSymbol24Hour($TargetTwoLog->symbol);
            $remark['close'] = $symbolsHour;

            // 利潤
            $profit = ( $TargetTwoLog->side == 'BUY' )? $remark['close']['price'] - $remark['hour']['price'] : $remark['hour']['price'] - $remark['close']['price'];
            $remark['msg'][] = ['message' => sprintf('[評估價差]:做(%s)買入(%s)賣出(%s)價差(%s)', $TargetTwoLog->side, $remark['hour']['price'], $remark['close']['price'], $profit)];

            // 實現取消單動做

            $TargetTwoLog->profit = $profit;
            $TargetTwoLog->order_status = 'CANCELED';
            $TargetTwoLog->profit_status = 'CANCELED';
            $TargetTwoLog->stop_status = 'CANCELED';
            $TargetTwoLog->remark = json_encode($remark);
            $TargetTwoLog->save();
        }

        return [];
    }

    public function openUsdtSymbolOrder($symbol, $side)
    {
        return [
            'order_id' => 123456,
            'order_status' => 'NEW',
            'profit_status' => 'NEW',
            'stop_id' => 123456,
            'stop_status' => 'NEW',
        ];
    }

    // MA線通常指的是移動平均線（Moving Average Line）
    public function getUsdtSymbolEmaData($symbol)
    {
        $limit = 2;

        // 五單位
        $kDatas = $this->queryUsdtSymbol5MinuteKlines($symbol, $limit + 5);
        $closePrices = [];
        if ( count($kDatas) >=1 ) {
            foreach ( $kDatas as $k=>$kline ) {
                // echo date('Y-m-d H:i:s', $kline[0] / 1000 + (8 * 60 * 60)), "\n";
                $closePrices[] = $kline[4];
                // $date[] = date('H:i:s', $kline[0] / 1000 + (8 * 60 * 60));
            }
        }
        $sma = $this->calculateSMA($closePrices, 5);

        // 布林帶
        $kDatas = $this->queryUsdtSymbol5MinuteKlines($symbol, $limit + 20);
        $closePrices = [];
        if ( count($kDatas) >=1 ) {
            foreach ( $kDatas as $k=>$kline ) {
                // echo date('Y-m-d H:i:s', $kline[0] / 1000 + (8 * 60 * 60)), "\n";
                $closePrices[] = $kline[4];
                // $date[] = date('H:i:s', $kline[0] / 1000 + (8 * 60 * 60));
            }
        }
        $bollSma = $this->calculateSMA($closePrices, 20);

        return [
            'sma' => array_slice($sma, -$limit),
            'boll_sma' => array_slice($bollSma, -$limit),
        ];
    }

    // 布林通道
    public function getUsdtSymbolBollingerData($symbol)
    {
        $limit = 120;

        // 五單位
        $kDatas = $this->queryUsdtSymbol5MinuteKlines($symbol, $limit + 5);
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
        // $period = 5;
        // $multiplier = 2;
        // 計算布林通道
        $sma = $this->calculateSMA($closePrices, 5);
        // list($sma, $upper, $lower) = $this->calculateBollingerBands($closePrices, $period, $multiplier);
        // unset($upper);
        // unset($lower);

        // 布林帶
        $kDatas = $this->queryUsdtSymbol5MinuteKlines($symbol, $limit + 20);
        // print_r($kDatas);
        $closePrices = [];
        if ( count($kDatas) >=1 ) {
            foreach ( $kDatas as $k=>$kline ) {
                // echo date('Y-m-d H:i:s', $kline[0] / 1000 + (8 * 60 * 60)), "\n";
                $closePrices[] = $kline[4];
            }
        }
        $period = 20;
        $multiplier = 2;
        // 計算布林通道
        list($bollSma, $bollUpper, $bollLower) = $this->calculateBollingerBands($closePrices, $period, $multiplier);

        return [
            'date' => array_slice($date, -$limit),
            'sma' => array_slice($sma, -$limit),
            'boll_up' => array_slice($bollUpper, -$limit),
            'boll_sma' => array_slice($bollSma, -$limit),
            'boll_lo' => array_slice($bollLower, -$limit),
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

    // 算二點作為直角三角形的斜邊角度
    public function calculateAngle($x1, $y1, $x2, $y2)
    {
        $dx = $x2 - $x1;
        $dy = $y2 - $y1;
        // 計算角度，轉換為度數
        $angle = atan2($dy, $dx) * (180 / pi());
        return $angle;
    }
}
