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

    /**
     * 查詢 策略 任務
     * 
     * @return Model    任務Models
     */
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

    // 價錢反向平倉U本位合約訂單，用最新價格與開單價格比較
    public function PriceReverseCloseUsdtOrder($symbol, $price)
    {
        $now = Carbon::now()->tz('Asia/Taipei');
        $Targets = CryptoTargetTwoLog::where('symbol', '=', $symbol)->where(function ($query) use ($price) {
            $query->where(function ($query) use ($price) {
                $query->where('side', 'BUY')->where('price', '>', $price);
            })->orWhere(function ($query) use ($price) {
                $query->where('side', 'SELL')->where('price', '<', $price);
            });
        })->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();//->toSql();->get();
        if ( $Targets->isNotEmpty() ) {
            foreach ( $Targets as $key=>$target ) {
                // print_r($target);
                $remark = json_decode($target->remark, true);
                $remark['remark'] = '價錢反向結算';// 快速閱讀用

                // 利潤計算
                $profit = ( $target->side == 'BUY' )? $price - $target->price : $target->price - $price;
                $remark['msg'][] = ['message' => sprintf('[價錢反向結算]:開單價錢(%s)新價格(%s)利潤(%s)-TW:%s', $target->price, $price, $profit, $now)];

                $target->profit = $profit;
                $target->order_status = 'CANCELED';
                $target->profit_status = 'CANCELED';
                $target->stop_status = 'CANCELED';
                $target->remark = json_encode($remark);
                $target->save();
            }
        }
    }

    /**
     * 取消反向交易對U本位合約
     * 
     * @param string    $symbol:        交易對
     * @param string    $side:          做單方向(關閉反向的)
     * @param array     $symbolPrice:   交易對價錢資料
     * 
     * @return int      資料筆數
     */
    public function CloseReverseSymbolUsdtOrder($symbol, $side, $symbolPrice)
    {
        $now = Carbon::now()->tz('Asia/Taipei');
        $closeSide = ( $side == 'BUY' ) ? 'SELL' : 'BUY';
        $Targets = CryptoTargetTwoLog::where('symbol', '=', $symbol)->where('side', '=', $closeSide)->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->get();
        // 測試指令
        // UPDATE `crypto_target_two_log` SET `side` = 'BUY', `contract` = '1', `profit_status` = 'NEW', `stop_status` = 'NEW' WHERE `id` >= 1 AND `id` <= 20 ;
        // UPDATE `crypto_target_two_log` SET `side` = 'SELL', `contract` = '1', `profit_status` = 'NEW', `stop_status` = 'NEW' WHERE `id` >= 21 AND `id` <= 40 ;
        $count = $Targets->count();
        // var_dump($count);
        if ( $Targets->isNotEmpty() ) {
            foreach ( $Targets as $key=>$target ) {
                $remark = json_decode($target->remark, true);
                $remark['remark'] = '反向單結算';
                $remark['msg'][] = ['message' => sprintf('[Lib:反向單結算]:%s', $now)];
                // print_r($target);
    
                // $symbolsHour = $this->queryUsdtSymbol24Hour($target->symbol);
                // $remark['close'] = $symbolsHour;
                // $symbolPrice = $WS->queryUsdtSymbolPrice($cron_tak->symbol);
                // $remark['close'] = $symbolPrice;
                // 不重複查詢了,從主要流程帶過來
                $remark['close'] = $symbolPrice;
    
                // 利潤
                $profit = ( $target->side == 'BUY' )? $remark['close']['price'] - $remark['open']['price'] : $remark['open']['price'] - $remark['close']['price'];
                $remark['msg'][] = ['message' => sprintf('[Lib:評估價差]:(%s)買入(%s)賣出(%s),價差(%s),TW:', $target->side, $remark['open']['price'], $remark['close']['price'], $profit, $now)];
    
                // 實現取消單動做
    
                $target->profit = $profit;
                $target->order_status = 'CANCELED';
                $target->profit_status = 'CANCELED';
                $target->stop_status = 'CANCELED';
                $target->remark = json_encode($remark);
                $target->save();    
            }
        }

        return $count;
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
    public function getUsdtSymbolSmaData($symbol)
    {
        $limit = 2;

        // 五單位
        // $kDatas5 = $this->queryUsdtSymbol5MinuteKlines($symbol, $limit + 5);
        $kDatas5 = $this->queryUsdtSymbol1MinuteKlines($symbol, $limit + 5);
        $closePrices5 = [];
        if ( count($kDatas5) >=1 ) {
            foreach ( $kDatas5 as $k=>$kline ) {
                // echo date('Y-m-d H:i:s', $kline[0] / 1000 + (8 * 60 * 60)), "\n";
                $closePrices5[] = $kline[4];
                // $date[] = date('H:i:s', $kline[0] / 1000 + (8 * 60 * 60));
            }
        }
        $sma = $this->calculateSMA($closePrices5, 5);
        unset($k);
        unset($kline);
        unset($closePrices5);
        unset($kDatas5);

        // 布林帶
        // $kDatas20 = $this->queryUsdtSymbol5MinuteKlines($symbol, $limit + 20);
        $kDatas20 = $this->queryUsdtSymbol1MinuteKlines($symbol, $limit + 20);
        $closePrices20 = [];
        if ( count($kDatas20) >=1 ) {
            foreach ( $kDatas20 as $k=>$kline ) {
                // echo date('Y-m-d H:i:s', $kline[0] / 1000 + (8 * 60 * 60)), "\n";
                $closePrices20[] = $kline[4];
                // $date[] = date('H:i:s', $kline[0] / 1000 + (8 * 60 * 60));
            }
        }
        $bollSma = $this->calculateSMA($closePrices20, 20);
        unset($k);
        unset($kline);
        unset($closePrices20);
        unset($kDatas20);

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
        // $kDatas5 = $this->queryUsdtSymbol5MinuteKlines($symbol, $limit + 5);
        $kDatas5 = $this->queryUsdtSymbol1MinuteKlines($symbol, $limit + 5);
        // print_r($kDatas5);
        $date = [];
        $closePrices5 = [];
        if ( count($kDatas5) >=1 ) {
            foreach ( $kDatas5 as $k=>$kline ) {
                // echo date('Y-m-d H:i:s', $kline[0] / 1000 + (8 * 60 * 60)), "\n";
                $closePrices5[] = $kline[4];
                // $date[] = date('H:i:s', $kline[0] / 1000 + (8 * 60 * 60));
                $date[] = date('H:i:s', $kline[0] / 1000);
            }
        }
        // $period = 5;
        // $multiplier = 2;
        // 計算布林通道
        $sma = $this->calculateSMA($closePrices5, 5);
        // list($sma, $upper, $lower) = $this->calculateBollingerBands($closePrices, $period, $multiplier);
        // unset($upper);
        // unset($lower);
        unset($k);
        unset($kline);
        unset($closePrices5);
        unset($kDatas5);

        // 布林帶
        // $kDatas20 = $this->queryUsdtSymbol5MinuteKlines($symbol, $limit + 20);
        $kDatas20 = $this->queryUsdtSymbol1MinuteKlines($symbol, $limit + 20);
        // print_r($kDatas20);
        $closePrices20 = [];
        if ( count($kDatas20) >=1 ) {
            foreach ( $kDatas20 as $k=>$kline ) {
                // echo date('Y-m-d H:i:s', $kline[0] / 1000 + (8 * 60 * 60)), "\n";
                $closePrices20[] = $kline[4];
            }
        }
        $period = 20;
        $multiplier = 2;
        // 計算布林通道
        list($bollSma, $bollUpper, $bollLower) = $this->calculateBollingerBands($closePrices20, $period, $multiplier);
        unset($k);
        unset($kline);
        unset($closePrices20);
        unset($kDatas20);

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

    /**
     * 算二點作為直角三角形的斜邊角度
     * 
     * @param string    $x1:    第一個點X座標
     * @param string    $y1:    第一個點Y座標
     * @param string    $x2:    第二個點X座標
     * @param string    $y2:    第二個點Y座標
     * 
     * @return string   兩點的角度
     */
    public function calculateAngle($x1, $y1, $x2, $y2)
    {
        $dx = $x2 - $x1;
        $dy = $y2 - $y1;
        // 計算角度，轉換為度數
        // $angle = atan2($dy, $dx) * (180 / pi());
        // return $angle;
        $angle = atan2($dy, $dx);
        // return $angle;
        $degrees = rad2deg($angle);
        return $degrees;

    }
}
