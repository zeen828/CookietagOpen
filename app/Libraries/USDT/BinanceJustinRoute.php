<?php

namespace App\Libraries\USDT;

// 紙飛機
use NotificationChannels\Telegram\TelegramMessage;
// Redis
use Illuminate\Support\Facades\Redis;
// http
use GuzzleHttp\Client;
// 時間
use Carbon\Carbon;

class BinanceJustinRoute
{
    /**
     * 判斷用設定
     * 
     * @var array
     */
    protected $conf;

    /**
     * 交易對（幣種）
     * 
     * @var string
     */
    protected $symbol = 'BTCUSDT';

    /**
     * 幣安Api網址
     *
     * @var string
     */
    protected $baseUri = 'https://fapi.binance.com';

    public function __construct()
    {
        // $this->conf = config('binance');
    }

    public function setSymbol($symbol)
    {
        $this->symbol = $symbol;
    }

    public function setBinanceBaseUri($baseUri)
    {
        $this->baseUri = $baseUri;
    }

    // 1.取得交易對
    // 2.交易對年最高最低
    public function runYear()
    {
        // https://api.binance.com/api/v3/klines?symbol=BTCUSDT&interval=3m&limit=4
        $client = new Client();
        $response = $client->request('GET', "https://api.binance.com/api/v3/klines", [
            'query' => [
                'symbol' => $this->symbol,
                'interval' => '3m',
                'limit' => 4,
            ]
        ]);
        $data = json_decode($response->getBody()->getContents(), true);

        foreach ($data as $kLine) {
            $high = $kLine[2];// 高點
            $low = $kLine[3];// 低點
        }

    }

    // 3.交易對日最高最低
    public function runDay()
    {
        // https://api.binance.com/api/v3/klines?symbol=BTCUSDT&interval=3m&limit=4
        $client = new Client();
        $response = $client->request('GET', "https://api.binance.com/api/v3/klines", [
            'query' => [
                'symbol' => $this->symbol,
                'interval' => '3m',
                'limit' => 4,
            ]
        ]);
        $data = json_decode($response->getBody()->getContents(), true);

        foreach ($data as $kLine) {
            $high = $kLine[2];// 高點
            $low = $kLine[3];// 低點
        }

    }

    // 4.條件是否滿足
    /**
     * 合約購買
     */
}
