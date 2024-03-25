<?php

namespace App\Libraries\USDT;

// 紙飛機
use NotificationChannels\Telegram\TelegramMessage;
// Redis
use Illuminate\Support\Facades\Redis;
// http
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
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
     * 槓桿
     * 
     * @var int
     */
    protected $Leverage = 10;

    /**
     * 交易對（幣種）
     * 
     * @var string
     */
    protected $Symbol = 'BTCUSDT';

    /**
     * 訂單方向
     * BUY:做多
     * SELL:做空
     * 
     * @var string
     */
    protected $Side = 'SELL';

    /**
     * 訂單種類
     * LIMIT:限價單
     * MARKET:市價單
     * STOP:止損限價單
     * STOP_MARKET:止損市價單
     * TAKE_PROFIT:止盈市價單
     * TAKE_PROFIT_MARKET:止盈限價單
     * TRAILING_STOP_MARKET:跟蹤止損單
     * 
     * @var string
     */
    protected $OrderType = 'MARKET';


    /**
     * 交易單位
     * 
     * @var int
     */
    protected $Quantity = 1;

    protected $Profit = 20;
    protected $Stop = 70;
    protected $Unit = 10;

    protected $Price = 0;
    protected $PriceHigh = 0;
    protected $PriceLow = 0;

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

    public function setLeverage($leverage)
    {
        $this->Leverage = $leverage;
        return $this;
    }

    public function setSymbol($symbol)
    {
        $this->Symbol = $symbol;
        return $this;
    }

    public function setSide($side)
    {
        $this->Side = $side;
        return $this;
    }

    public function setOrderType($order_type)
    {
        $this->OrderType = $order_type;
        return $this;
    }

    public function setQuantity($quantity)
    {
        $this->Quantity = $quantity;
        return $this;
    }

    public function setProfit($profit)
    {
        $this->Profit = $profit;
        return $this;
    }

    public function setStop($stop)
    {
        $this->Stop = $stop;
        return $this;
    }

    public function setUnit($unit)
    {
        $this->Unit = $unit;
        return $this;
    }

    public function setPrice($price)
    {
        $this->Price = $price;
        // 價錢＊預期購買數量小於五美元
        // $cost = 5;// 成本10U
        if ( ( $this->Price * $this->Quantity ) < $this->Unit ) {
            // 算五美元ceil()無鑿件近位
            $this->Quantity = ceil( $this->Unit / $this->Price );
        }
        $this->PriceHigh = $price * 1.2;
        $this->PriceLow = $price * 0.2;


        // 小數點長度
        $f = $this->getFloatDigits($avgPrice);
        // 基底1%運算
        $base_1 = $cumQuote * 0.01 / $this->Leverage;// 目標止盈二，止損失七成，(強平0.97)
        // x = (a - b) * q
        $profit_1 = $base_1 / $orderQty;// 每單位需要獲利
        if ($this->Side == 'SELL') {
            // 做空
            $this->PriceHigh = number_format($avgPrice + ( $profit_1 * $this->Stop ), $f);
            $this->PriceLow = number_format($avgPrice - ( $profit_1 * $this->Profit ), $f);
        } else {
            // 做多
            $this->PriceHigh = number_format($avgPrice + ( $profit_1 * $this->Profit ), $f);
            $this->PriceLow = number_format($avgPrice - ( $profit_1 * $this->Stop ), $f);
        }

    }

    // 取得浮點數小數點位數
    function getFloatDigits(float $num)
    {
        if (!is_float($num))
            return 0;

        $numParts = explode('.', (string)$num);
        if (count($numParts) === 2)
            return strlen($numParts[1]);

        return 0; // 如果没有小数点，返回0
    }

    /**
     * 整理[市價合約]ap用資料
     */
    public function tidyMarketOrderApiData()
    {
        $this->ApiData = [
            'symbol' => $this->Symbol,                      // 交易對：幣種
            'side' => $this->Side,                          // BUY：多，SELL：空
            'type' => 'MARKET',                             // MARKET：市價，LIMIT：限價
            'quantity' => $this->Quantity,                  // 訂單數
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->ApiData;
    }

    // 整理[限價合約]ap用資料
    public function tidyLimitOrderApiData()
    {
        $this->ApiData = [
            'symbol' => $this->Symbol,                      // 交易對：幣種
            'side' => $this->Side,                          // BUY：多，SELL：空
            'type' => 'LIMIT',                              // MARKET：市價，LIMIT：限價
            'quantity' => $this->Quantity,                  // 訂單數
            'price' => $this->Price,                        // 訂單價格
            // 'price' => 160,                              // 訂單價格
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->ApiData;
    }

    // 整理 止損 獲利 資料
    public function tidStopProfitData($avgPrice, $orderQty, $cumQuote)
    {
        // 小數點長度
        $f = $this->getFloatDigits($avgPrice);
        // 基底1%運算
        $base_1 = $cumQuote * 0.01 / $this->Leverage;// 目標止盈二，止損失七成，(強平0.97)
        // x = (a - b) * q
        $profit_1 = $base_1 / $orderQty;// 每單位需要獲利
        if ($this->Side == 'SELL') {
            // 做空
            $this->PriceHigh = number_format($avgPrice + ( $profit_1 * $this->Stop ), $f);
            $this->PriceLow = number_format($avgPrice - ( $profit_1 * $this->Profit ), $f);
        } else {
            // 做多
            $this->PriceHigh = number_format($avgPrice + ( $profit_1 * $this->Profit ), $f);
            $this->PriceLow = number_format($avgPrice - ( $profit_1 * $this->Stop ), $f);
        }
    }

    /**
     * 設定貨幣交易對倉位類型
     */
    public function sendMarginType($margin_type = 'ISOLATED')
    {
        $params = [
            'symbol' => $this->Symbol,// 交易對：幣種
            'margintype' => $margin_type,// 蒼類型
            'timestamp' => round(microtime(true) * 1000),
        ];

        $query = http_build_query($params, '', '&');
        $signature = hash_hmac('sha256', $query, $this->SecretKey);
        $params['signature'] = $signature;

        try {
            $response = $this->Client->request('POST', '/fapi/v1/marginType', [
                'headers' => [
                    'X-MBX-APIKEY' => $this->ApiKey,
                ],
                'query' => $params,
            ]);

            $this->ApiResponse = json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            if ($e->hasResponse()) {
                $this->ApiResponse = json_decode($e->getResponse()->getBody()->getContents(), true);
            } else {
                echo $e->getMessage();
            }
        } catch (GuzzleException $e) {
            echo $e->getMessage();
        }

        return $this->ApiResponse;
    }

    /**
     * 設定貨幣交易對槓桿倍數
     */
    public function sendLeverage()
    {
        $params = [
            'symbol' => $this->Symbol,// 交易對：幣種
            'leverage' => $this->Leverage,// 槓桿倍數
            'timestamp' => round(microtime(true) * 1000),
        ];

        $query = http_build_query($params, '', '&');
        $signature = hash_hmac('sha256', $query, $this->SecretKey);
        $params['signature'] = $signature;

        try {
            $response = $this->Client->request('POST', '/fapi/v1/leverage', [
                'headers' => [
                    'X-MBX-APIKEY' => $this->ApiKey,
                ],
                'query' => $params,
            ]);

            $this->ApiResponse = json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            if ($e->hasResponse()) {
                $this->ApiResponse = json_decode($e->getResponse()->getBody()->getContents(), true);
            } else {
                echo $e->getMessage();
            }
        } catch (GuzzleException $e) {
            echo $e->getMessage();
        }

        return $this->ApiResponse;
    }


    public function getOrder($order_id)
    {
        $params = [
            'orderId' => $order_id,
            'symbol' => $this->Symbol,// 交易對：幣種
            'timestamp' => round(microtime(true) * 1000),
        ];

        $query = http_build_query($params, '', '&');
        $signature = hash_hmac('sha256', $query, $this->SecretKey);
        $params['signature'] = $signature;
        
        try {
            $response = $this->Client->request('GET', '/fapi/v1/order', [
                'headers' => [
                    'X-MBX-APIKEY' => $this->ApiKey,
                ],
                'query' => $params,
            ]);
        
            // $this->ApiResponse = $response->getBody();
            $this->ApiResponse = json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            if ($e->hasResponse()) {
                $this->ApiResponse = json_decode($e->getResponse()->getBody()->getContents(), true);
            } else {
                echo $e->getMessage();
            }
        } catch (GuzzleException $e) {
            echo $e->getMessage();
        }

        return $this->ApiResponse;
    }

    // 測試取頂單資料
    public function getOrders()
    {
        $params = [
            // 'orderid' => 43120606773,
            // 'symbol' => $this->Symbol,
            'timestamp' => round(microtime(true) * 1000),
        ];

        $query = http_build_query($params, '', '&');
        $signature = hash_hmac('sha256', $query, $this->SecretKey);
        $params['signature'] = $signature;
        
        try {
            // $response = $this->Client->request('GET', '/fapi/v2/account', [
            //     'headers' => [
            //         'X-MBX-APIKEY' => $this->ApiKey,
            //     ],
            //     'query' => $params,
            // ]);

            // 預約單
            $response = $this->Client->request('GET', '/fapi/v1/openOrders', [
                'headers' => [
                    'X-MBX-APIKEY' => $this->ApiKey,
                ],
                'query' => $params,
            ]);


            // $this->ApiResponse = $response->getBody();
            $this->ApiResponse = json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            if ($e->hasResponse()) {
                $this->ApiResponse = json_decode($e->getResponse()->getBody()->getContents(), true);
            } else {
                echo $e->getMessage();
            }
        } catch (GuzzleException $e) {
            echo $e->getMessage();
        }

        return $this->ApiResponse;
    }

    /**
     * 發送合約Api資料
     */
    public function sendOrderData()
    {
        // $params = [
        //     // 'symbol' => 'SOLUSDT',          // 交易對：幣種
        //     'symbol' => $this->Symbol,     // 交易對：幣種
        //     'side' => 'SELL',                // BUY：多，SELL：空
        //     'type' => 'MARKET',              // LIMIT：限價，MARKET：市價
        //     // 'timeInForce' => 'GTC',         //
        //     'quantity' => 10,                // 訂單數
        //     // 'type' => 'LIMIT',              // LIMIT：限價，MARKET：市價
        //     // 'price' => 0.00082510,          // 訂單價格
        //     'timestamp' => round(microtime(true) * 1000),
        // ];
        $params = $this->ApiData;
        // echo '發送API資料' . "<br/>\n\n";
        // print_r($params);
        // exit();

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
        
            // $this->ApiResponse = $response->getBody();
            $this->ApiResponse = json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            // echo 'A-1';
            // 捕獲 HTTP 錯誤響應
            if ($e->hasResponse()) {
                // echo 'A-2';
                // $errorResponse = $e->getResponse()->getBody()->getContents();
                $this->ApiResponse = json_decode($e->getResponse()->getBody()->getContents(), true);
                // echo $errorResponse;
            } else {
                // echo 'A-3';
                echo $e->getMessage();
            }
        } catch (GuzzleException $e) {
            // echo 'B-1';
            echo $e->getMessage();
            // print_r($e);
            // echo '發生錯誤';
        }

        return $this->ApiResponse;
    }

    // 更新訂單（錯誤）
    public function updataOrderData($order_id)
    {
        $params = [
            'orderId' => $order_id,
            'symbol' => $this->Symbol,// 交易對：幣種
            // 'side' => ($this->Side == 'SELL')? 'BUY' : 'SELL',
            'side' => 'SELL',
            'type' => 'STOP_MARKET', // 市价止损
            'quantity' => 429,
            'price' => 0.0116670,
            'stopPrice' => 0.012667, // 设置止损价格
            'timestamp' => round(microtime(true) * 1000),
        ];
        // $params = $this->ApiData;
        // echo '更新API資料' . "<br/>\n\n";
        // print_r($params);
        // exit();

        $query = http_build_query($params, '', '&');
        $signature = hash_hmac('sha256', $query, $this->SecretKey);
        $params['signature'] = $signature;
        
        try {
            $response = $this->Client->request('PUT', '/fapi/v1/order', [
                'headers' => [
                    'X-MBX-APIKEY' => $this->ApiKey,
                ],
                'query' => $params,
            ]);
        
            // $this->ApiResponse = $response->getBody();
            $this->ApiResponse = json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            // echo 'A-1';
            // 捕獲 HTTP 錯誤響應
            if ($e->hasResponse()) {
                // echo 'A-2';
                // $errorResponse = $e->getResponse()->getBody()->getContents();
                $this->ApiResponse = json_decode($e->getResponse()->getBody()->getContents(), true);
                // echo $errorResponse;
            } else {
                // echo 'A-3';
                echo $e->getMessage();
            }
        } catch (GuzzleException $e) {
            // echo 'B-1';
            echo $e->getMessage();
            // print_r($e);
            // echo '發生錯誤';
        }

        return $this->ApiResponse;
    }

    // 止損
    public function sendOrderStopPrice($order_id)
    {
        $params = [
            'orderId' => $order_id,
            'symbol' => $this->Symbol,// 交易對：幣種
            'side' => ($this->Side == 'SELL')? 'BUY' : 'SELL',
            // 'type' => 'STOP_MARKET', // 市价止损
            'type' => 'STOP_LOSS_LIMIT', // 限价止损
            'quantity' => $this->Quantity, // 与原订单数量相同
            'stopPrice' => ($this->Side == 'SELL')? $this->PriceHigh : $this->PriceLow, // 设置止损价格
            'newOrderRespType' => 'ACK', // 返回 ACK 确认方式
            'timestamp' => round(microtime(true) * 1000),
        ];
        // echo '止損API資料' . "<br/>\n\n";
        // print_r($params);
        // exit();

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

            $this->ApiResponse = json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            if ($e->hasResponse()) {
                $this->ApiResponse = json_decode($e->getResponse()->getBody()->getContents(), true);
            } else {
                echo $e->getMessage();
            }
        } catch (GuzzleException $e) {
            echo $e->getMessage();
        }

        return $this->ApiResponse;
    }

    // 止盈
    public function sendOrderProfitPrice($order_id)
    {
        $params = [
            'orderId' => $order_id,
            'symbol' => $this->Symbol,// 交易對：幣種
            'side' => ($this->Side == 'SELL')? 'BUY' : 'SELL',
            // 'type' => 'TAKE_PROFIT_MARKET', // 市价止盈
            'type' => 'TAKE_PROFIT_LIMIT', // 限价止盈
            'quantity' => $this->Quantity, // 与原订单数量相同
            'stopPrice' => ($this->Side == 'SELL')? $this->PriceLow : $this->PriceHigh, // 设置止损价格
            'newOrderRespType' => 'ACK', // 返回 ACK 确认方式
            'timestamp' => round(microtime(true) * 1000),
        ];
        // echo '止損API資料' . "<br/>\n\n";
        // print_r($params);
        // exit();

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

            $this->ApiResponse = json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            if ($e->hasResponse()) {
                $this->ApiResponse = json_decode($e->getResponse()->getBody()->getContents(), true);
            } else {
                echo $e->getMessage();
            }
        } catch (GuzzleException $e) {
            echo $e->getMessage();
        }

        return $this->ApiResponse;
    }


    public function sendApi($uri, $params)
    {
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

            $this->ApiResponse = json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            if ($e->hasResponse()) {
                $this->ApiResponse = json_decode($e->getResponse()->getBody()->getContents(), true);
            } else {
                echo $e->getMessage();
            }
        } catch (GuzzleException $e) {
            echo $e->getMessage();
        }

        return $this->ApiResponse;
    }
}
