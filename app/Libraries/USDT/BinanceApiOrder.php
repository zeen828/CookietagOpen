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

class BinanceApiOrder
{
    /**
     * 判斷用設定
     * 
     * @var array
     */
    protected $conf;

    /**
     * 幣安ApiKey
     *
     * @var string
     */
    protected $apiKey;

    /**
     * 幣安SecretKey
     *
     * @var string
     */
    protected $secretKey;

    /**
     * 幣安Api網址
     *
     * @var string
     */
    protected $baseUri = 'https://fapi.binance.com';

    public function __construct()
    {
        // $this->conf = config('binance');
        $this->apiKey = env('BINANCE_ORDER_API_KEY', '');
        $this->secretKey = env('BINANCE_ORDER_SECRET_KEY', '');
    }

    public function setBinanceApiKey($apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function setBinanceSecretKey($secretKey)
    {
        $this->secretKey = $secretKey;
    }

    public function setBinanceBaseUri($baseUri)
    {
        $this->baseUri = $baseUri;
    }

    /**
     * 合約購買
     */
    public function postOrderTest()
    {
        $client = new Client(['base_uri' => $this->baseUri]);

        $params = [
            'symbol' => 'SOLUSDT',          // 交易對：幣種
            'side' => 'BUY',                // BUY：多，SELL：空
            'type' => 'LIMIT',              // LIMIT：限價，MARKET：市價
            'timeInForce' => 'GTC',         //
            'quantity' => 1,                // 訂單數
            'price' => 95,                  // 訂單價格
            'timestamp' => round(microtime(true) * 1000),
        ];
        
        $query = http_build_query($params, '', '&');
        $signature = hash_hmac('sha256', $query, $this->secretKey);
        $params['signature'] = $signature;
        
        try {
            $response = $client->request('POST', '/fapi/v1/order', [
                'headers' => [
                    'X-MBX-APIKEY' => $this->apiKey,
                ],
                'query' => $params,
            ]);
        
            echo $response->getBody();
        } catch (GuzzleException $e) {
            echo $e->getMessage();
        }
    }
}
