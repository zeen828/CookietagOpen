<?php

namespace App\Libraries\Binance;

/**
 * 設定檔
 */
class BinanceConfig
{
    protected $Debug;
    protected $Conf;
    protected $RedisKey;
    //
    protected $Way;// 策略
    protected $Round;// 回合
    protected $Symbol = 'BTCUSDT';// 交易對(幣種)
    protected $Side = 'SELL';// 訂單方向(BUY:做多,SELL:做空)
    static $MarginTypeArray = ['ISOLATED', 'CROSSED'];// 保證金模式 ISOLATED(逐倉), CROSSED(全倉)
    protected $MarginType = 'ISOLATED';// 保證金模式 ISOLATED(逐倉), CROSSED(全倉)
    protected $Leverage = 10;// 槓桿
    protected $Value = 100;// 價值
    protected $Quantity = 1;// 單位
    protected $QuantityPrecision = 0;
    protected $QuantityMax = 10000;// 最大單位數量
    protected $TickSize = 0;// U本位合約
    protected $StepSize = 0;// 現貨
    protected $Price;// 價錢
    protected $PricePrecision = 0;
    protected $Profit = 200;// 止盈%
    protected $Stop = 70;// 止損%
    //
    protected $CDR;
    protected $PriceHigh = 0;
    protected $PriceLow = 0;
    protected $DayHigh = 0;
    protected $DayLow = 0;
    protected $MonthHigh = 0;
    protected $MonthLow = 99999999.9;
    protected $YearHigh = 0;
    protected $YearLow = 99999999.9;

    public function __construct()
    {
        $this->Conf = config('binance');
    }

    public function setWay($val)
    {
        $this->Way = $val;

        return $this;
    }

    public function setRound($val)
    {
        $this->Round = $val;

        return $this;
    }

    public function setSymbol($val)
    {
        $this->Symbol = $val;

        return $this;
    }

    public function setSide($val)
    {
        $this->Side = $val;

        return $this;
    }

    public function setMarginType($val)
    {
        // 使用靜態變數,可呼叫function使用
        if ( in_array($val, self::$MarginTypeArray) ) {
            // 是指定項目的,改對應值
            $this->MarginType = $val;    
        } else {
            // 亂打的就改成逐倉,防呆
            $this->MarginType = 'ISOLATED';
        }

        return $this;
    }

    public function setLeverage($val)
    {
        $this->Leverage = $val;

        return $this;
    }

    public function setValue($val)
    {
        $this->Value = $val;

        return $this;
    }

    public function setQuantity($val)
    {
        $quantityKey = "%." . $this->QuantityPrecision . "f";
        // var_dump($quantityKey);
        $this->Quantity = sprintf($quantityKey , $val);// 浮點數正規劃，避免資料庫塞不下
        // $this->Quantity = ( $this->Quantity > ($this->QuantityMax * $this->Leverage) )? $this->QuantityMax * $this->Leverage : $this->Quantity;// 最大訂單限制10000單位

        return $this;
    }

    public function setQuantityPrecision($val)
    {
        $this->QuantityPrecision = $val;

        return $this;
    }

    public function setQuantityMax($val)
    {
        $this->QuantityMax = $val;

        return $this;
    }

    public function setTickSize($val)
    {
        $this->TickSize = $val;

        return $this;
    }

    public function setStepSize($val)
    {
        $this->StepSize = $val;

        return $this;
    }

    public function setPrice($val)
    {
        $priceKey = "%." . $this->PricePrecision . "f";
        // var_dump($priceKey);
        $this->Price = sprintf($priceKey , $val);// 浮點數正規劃，避免資料庫塞不下

        return $this;
    }

    public function setPricePrecision($val)
    {
        $this->PricePrecision = $val;

        return $this;
    }

    public function setProfit($val)
    {
        $this->Profit = $val;

        return $this;
    }

    public function setStop($val)
    {
        $this->Stop = $val;

        return $this;
    }
}
