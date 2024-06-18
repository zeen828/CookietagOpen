<?php

namespace App\Libraries\Binance;

use App\Libraries\Binance\BinanceApi;
// Model
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// 時間
use Carbon\Carbon;

class JustinSPOTStrategy extends BinanceApi
{
    protected $refer = 'BTCUSDT';// 參考幣
    protected $strategy;

    public function __construct()
    {
        parent::__construct();
        $this->Debug = env('BINANCE_DEBUG', true);
    }
}
