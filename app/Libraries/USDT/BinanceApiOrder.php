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
    protected $Conf = [];

    /**
     * 幣安Api網址
     *
     * @var string
     */
    protected $BaseUri = 'https://fapi.binance.com';

    /**
     * GuzzleHttp用戶端
     * 
     * @var Object
     */
    protected $Client;

    /**
     * 幣安ApiKey
     *
     * @var string
     */
    protected $ApiKey;

    /**
     * 幣安SecretKey
     *
     * @var string
     */
    protected $SecretKey;

    /**
     * 交易對（幣種）
     * 
     * @var string
     */
    protected $Symbol = 'BTCUSDT';

    /**
     * 交易單位
     * 
     * @var int
     */
    protected $Quantity = 1;

    /**
     * Api傳遞資料
     * 
     * @var array
     */
    protected $ApiData = [];

    /**
     * Api回傳資料
     * 
     * @var array
     */
    protected $ApiResponse = [];

    public function __construct()
    {
        // $this->conf = config('binance');
        $this->ApiKey = env('BINANCE_ORDER_API_KEY', '');
        $this->SecretKey = env('BINANCE_ORDER_SECRET_KEY', '');
        $this->Client = new Client(['base_uri' => $this->BaseUri]);
    }

    public function setBinanceBaseUri($base_uri)
    {
        $this->BaseUri = $base_uri;
        $this->Client = new Client(['base_uri' => $this->BaseUri]);
    }

    public function setBinanceApiKey($api_key)
    {
        $this->ApiKey = $api_key;
    }

    public function setBinanceSecretKey($secret_key)
    {
        $this->SecretKey = $secret_key;
    }

    public function setSymbol($symbol)
    {
        $this->Symbol = $symbol;
    }

    public function setQuantity($quantity)
    {
        $this->Quantity = $quantity;
    }

    // 市價買多
    public function sendOrderBuy()
    {
        $client = new Client(['base_uri' => $this->BaseUri]);

        $params = [
            'symbol' => $this->Symbol,      // 交易對：幣種
            'side' => 'BUY',                // BUY：多，SELL：空
            'type' => 'MARKET',             // LIMIT：限價，MARKET：市價
            'quantity' => $this->Quantity,  // 訂單數
            'timestamp' => round(microtime(true) * 1000),
        ];
        
        $query = http_build_query($params, '', '&');
        $signature = hash_hmac('sha256', $query, $this->SecretKey);
        $params['signature'] = $signature;
        
        try {
            $response = $this->Client->request('POST', '/fapi/v1/order', [
                'headers' => [
                    'X-MBX-APIKEY' => $this->ApiKey,
                ],
                'query' => $params,
            ]);
        
            echo $response->getBody();
        } catch (GuzzleException $e) {
            echo $e->getMessage();
        }
    }

    // 市價買空
    public function sendOrderSell()
    {
        $client = new Client(['base_uri' => $this->BaseUri]);

        $params = [
            // 'symbol' => 'SOLUSDT',          // 交易對：幣種
            'symbol' => $this->Symbol,     // 交易對：幣種
            'side' => 'SELL',                // BUY：多，SELL：空
            'type' => 'MARKET',              // LIMIT：限價，MARKET：市價
            // 'timeInForce' => 'GTC',         //
            'quantity' => $this->Quantity,                // 訂單數
            // 'type' => 'LIMIT',              // LIMIT：限價，MARKET：市價
            // 'price' => 0.00082510,          // 訂單價格
            'timestamp' => round(microtime(true) * 1000),
        ];
        
        $query = http_build_query($params, '', '&');
        $signature = hash_hmac('sha256', $query, $this->SecretKey);
        $params['signature'] = $signature;
        
        try {
            $response = $this->Client->request('POST', '/fapi/v1/order', [
                'headers' => [
                    'X-MBX-APIKEY' => $this->ApiKey,
                ],
                'query' => $params,
            ]);
        
            echo $response->getBody();
        } catch (GuzzleException $e) {
            echo $e->getMessage();
        }
    }

    /**
     * 合約購買
     */
    public function postOrderTest()
    {
        $client = new Client(['base_uri' => $this->BaseUri]);

        $params = [
            // 'symbol' => 'SOLUSDT',          // 交易對：幣種
            'symbol' => $this->Symbol,     // 交易對：幣種
            'side' => 'SELL',                // BUY：多，SELL：空
            'type' => 'MARKET',              // LIMIT：限價，MARKET：市價
            // 'timeInForce' => 'GTC',         //
            'quantity' => 10,                // 訂單數
            // 'type' => 'LIMIT',              // LIMIT：限價，MARKET：市價
            // 'price' => 0.00082510,          // 訂單價格
            'timestamp' => round(microtime(true) * 1000),
        ];
        
        $query = http_build_query($params, '', '&');
        $signature = hash_hmac('sha256', $query, $this->SecretKey);
        $params['signature'] = $signature;
        
        try {
            $response = $this->Client->request('POST', '/fapi/v1/order', [
                'headers' => [
                    'X-MBX-APIKEY' => $this->ApiKey,
                ],
                'query' => $params,
            ]);
        
            echo $response->getBody();
        } catch (GuzzleException $e) {
            echo $e->getMessage();
        }
    }
}
