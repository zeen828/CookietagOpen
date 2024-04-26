<?php

namespace App\Libraries\Binance;

// Cache
use Illuminate\Support\Facades\Cache;
// http
use GuzzleHttp\Client;
// 時間
use Carbon\Carbon;

class BinanceApi
{
    protected $BaseUri = 'https://api.binance.com';
    protected $Client;
    protected $ApiKey;
    protected $SecretKey;

    public function __construct()
    {
        $this->conf = config('binance');
        $this->ApiKey = env('BINANCE_ORDER_API_KEY', '');
        $this->SecretKey = env('BINANCE_ORDER_SECRET_KEY', '');
        $this->Client = new Client(['base_uri' => $this->BaseUri]);
    }
}
