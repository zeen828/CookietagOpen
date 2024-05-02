<?php

namespace App\Libraries\Binance;

class BinanceConfig
{
    protected $Conf;
    //
    protected $Symbol = 'BTCUSDT';// 交易對(幣種)
    protected $Side = 'SELL';// 訂單方向(BUY:做多,SELL:做空)
    protected $MarginType = 'ISOLATED';// 保證金模式
    protected $Leverage = 10;// 槓桿
    protected $Value = 100;// 價值
    protected $Quantity = 1;// 單位
    protected $Price;// 價錢
    protected $PriceHigh = 0;
    protected $PriceLow = 0;
    protected $Profit = 200;// 止盈
    protected $Stop = 70;// 止損

    public function __construct()
    {
        $this->Conf = config('binance');
    }

    public function setSymbol($val)
    {
        $this->Symbol = $val;
    }

    public function setSide($val)
    {
        $this->Side = $val;
    }

    public function setMarginType($val)
    {
        $this->MarginType = $val;
    }

    public function setLeverage($val)
    {
        $this->Leverage = $val;
    }

    public function setValue($val)
    {
        $this->Value = $val;
    }

    public function setQuantity($val)
    {
        $this->Quantity = $val;
    }

    public function setPrice($val)
    {
        $this->Price = $val;
    }

    public function setPriceHigh($val)
    {
        $this->PriceHigh = $val;
    }

    public function setPriceLow($val)
    {
        $this->PriceLow = $val;
    }

    public function setProfit($val)
    {
        $this->Profit = $val;
    }

    public function setStop($val)
    {
        $this->Stop = $val;
    }
}
