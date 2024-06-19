<?php

namespace App\Libraries\USDT;

// Redis
use Illuminate\Support\Facades\Redis;
// use Illuminate\Support\Facades\Cache;
// http
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
// 時間
use Carbon\Carbon;

class BinanceApiOrder
{
    // 判斷用設定
    protected $Conf = [];
    // 幣安Api網址
    protected $BaseUri = 'https://fapi.binance.com';

    /**
     * GuzzleHttp用戶端
     * 
     * @var Object
     */
    protected $Client;

    // 幣安ApiKey
    protected $ApiKey;
    // 幣安SecretKey
    protected $SecretKey;
    // 交易對（幣種）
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
     * TAKE_PROFIT:止盈限價單
     * TAKE_PROFIT_MARKET:止盈市價單
     * TRAILING_STOP_MARKET:跟蹤止損單
     * 
     * @var string
     */
    protected $OrderType = 'MARKET';

    // 保證金模式
    protected $MarginType = 'ISOLATED';
    // 槓桿
    protected $Leverage = 10;
    // 止盈
    protected $Profit = 200;
    // 止損
    protected $Stop = 70;
    // 價值
    protected $Value = 100;
    // 交易單位
    protected $Quantity = 1;

    protected $Price = 0;
    protected $PriceHigh = 0;
    protected $PriceLow = 0;

    /**
     * Api傳遞資料
     * 
     * @var array
     */
    protected $ApiData = [];
    protected $OrderData = [];
    protected $ProfitData = [];
    protected $StopData = [];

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
        return $this;
    }

    public function setSide($side)
    {
        $this->Side = $side;
        return $this;
    }

    public function setMarginType($margin_type)
    {
        $this->MarginType = $margin_type;
        return $this;
    }

    public function setLeverage($leverage)
    {
        $this->Leverage = $leverage;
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

    public function setValue($value)
    {
        $this->Value = $value;
        return $this;
    }

    public function setQuantity($quantity)
    {
        $this->Quantity = $quantity;
        return $this;
    }

    public function setPrice($price)
    {
        $this->Price = $price;
        // 價錢＊預期購買數量小於五美元
        // $cost = 5;// 成本10U

        // [價錢 * 1單位(預設)] 小於 [設定價值 / 槓桿倍數]
        if ( ( $this->Price * $this->Quantity ) < ( $this->Value / $this->Leverage ) ) {
            // 價錢小於1的交易對，幣安api最小訂單價錢要達到5U價值
            // ceil()無鑿件近位
            $this->Quantity = ceil( ( $this->Value / $this->Leverage ) / $this->Price );
        } else {
            // 大於價值的，要算出來買多少錢
            $this->Quantity = 1 / ( $this->Price / ( $this->Value / $this->Leverage ) );
            $this->Quantity = sprintf("%.4f" , $this->Quantity);// 浮點數正規劃，避免資料庫塞不下
        }

        return $this->tidStopProfitUsdtData($this->Price, $this->Quantity, ($this->Quantity * $this->Price));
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
    public function tidyMarketUsdtOrderApiData()
    {
        $this->OrderData = [
            'symbol' => $this->Symbol,                      // 交易對：幣種
            'side' => $this->Side,                          // BUY：多，SELL：空
            'type' => 'MARKET',                             // MARKET：市價，LIMIT：限價
            'quantity' => $this->Quantity,                  // 訂單數
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->OrderData;
    }

    /**
     * 整理[限價合約]api用資料
     */
    public function tidyLimitUsdtOrderApiData()
    {
        $this->OrderData = [
            'symbol' => $this->Symbol,                      // 交易對：幣種
            'side' => $this->Side,                          // BUY：多，SELL：空
            'type' => 'LIMIT',                              // MARKET：市價，LIMIT：限價
            'quantity' => $this->Quantity,                  // 訂單數
            'price' => $this->Price,                        // 訂單價格
            // 'price' => 160,                              // 訂單價格
            'timeinforce' => 'GTC',                         // GTC，IOC，FOK，GTX，GTD 參考：https://binance-docs.github.io/apidocs/futures/cn/#api
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->OrderData;
    }

    //  * BUY:做多
    //  * SELL:做空

    // * LIMIT:限價單
    // * MARKET:市價單
    // * STOP:止損限價單
    // * STOP_MARKET:止損市價單
    // * TAKE_PROFIT:止盈限價單
    // * TAKE_PROFIT_MARKET:止盈市價單
    // * TRAILING_STOP_MARKET:跟蹤止損單

    public function tidyProfitMarketOrderApiData()
    {
        $this->ProfitData = [
            'symbol' => $this->Symbol,                          // 交易對：幣種
            'side' => ($this->Side == 'SELL')? 'BUY' : 'SELL',  // BUY：多，SELL：空
            'type' => 'TAKE_PROFIT_MARKET',                     // TAKE_PROFIT_MARKET：止盈市價單
            'quantity' => $this->Quantity,                      // 訂單數
            'stopPrice' => ($this->Side == 'SELL')? $this->PriceLow : $this->PriceHigh,// 设置止损价格
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->ProfitData;
    }

    public function tidyStorMarketOrderApiData()
    {
        $this->StopData = [
            'symbol' => $this->Symbol,                          // 交易對：幣種
            'side' => ($this->Side == 'SELL')? 'BUY' : 'SELL',  // BUY：多，SELL：空
            'type' => 'STOP_MARKET',                            // STOP_MARKET：止損市價單
            'quantity' => $this->Quantity,                      // 訂單數
            'stopPrice' => ($this->Side == 'SELL')? $this->PriceHigh : $this->PriceLow,// 设置止损价格
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->StopData;
    }


    // 整理 止損 獲利 資料
    public function tidStopProfitUsdtData($avgPrice, $orderQty, $cumQuote)
    {
        // 小數點長度
        $f = $this->getFloatDigits($avgPrice);
        // 基底1%運算
        $base_1 = ( $cumQuote * 0.01 )  / $this->Leverage;// 目標止盈二，止損失七成，(強平0.97)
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

        return [
            'Price' => $this->Price,
            'Quantity' => $this->Quantity,
            'f' => $f,

            'Base_1' => $base_1,
            'Profit_1' => $profit_1,
            'Stop' => $this->Stop,
            'Profit' => $this->Profit,
            'PriceHigh' => $this->PriceHigh,
            'PriceLow' => $this->PriceLow,
        ];
    }

    /**
     * 私有函式
     * 發送幣安RESTful API
     */
    private function SendRestApi($method, $uri, $params)
    {
        $query = http_build_query($params, '', '&');
        $signature = hash_hmac('sha256', $query, $this->SecretKey);
        $params['signature'] = $signature;

        try {
            $response = $this->Client->request($method, $uri, [
                'headers' => [
                    'X-MBX-APIKEY' => $this->ApiKey,
                ],
                'query' => $params,
            ]);

            // $this->ApiResponse = $response->getBody();
            return json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            // echo 'A-1';
            // 捕獲 HTTP 錯誤響應
            if ($e->hasResponse()) {
                // echo 'A-2';
                // $errorResponse = $e->getResponse()->getBody()->getContents();
                return json_decode($e->getResponse()->getBody()->getContents(), true);
            } else {
                // echo 'A-3';
                return $e->getMessage();
            }
        } catch (GuzzleException $e) {
            // echo 'B-1';
            return $e->getMessage();
        }
    }

    /**
     * 設定貨幣交易對倉位保證金模式
     * 
     * 逐倉：ISOLATED
     * 全倉：CROSSED
     */
    public function sendMarginType()
    {
        $method = 'POST';
        $uri = '/fapi/v1/marginType';
        $params = [
            'symbol' => $this->Symbol,// 交易對：幣種
            'margintype' => $this->MarginType,// 蒼類型
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestApi($method, $uri, $params);
    }

    /**
     * 設定貨幣交易對槓桿倍數
     */
    public function sendLeverage()
    {
        $method = 'POST';
        $uri = '/fapi/v1/leverage';
        $params = [
            'symbol' => $this->Symbol,// 交易對：幣種
            'leverage' => $this->Leverage,// 槓桿倍數
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestApi($method, $uri, $params);
    }

    public function getOrder($order_id)
    {
        $method = 'GET';
        $uri = '/fapi/v1/order';
        $params = [
            'orderId' => $order_id,
            'symbol' => $this->Symbol,// 交易對：幣種
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestApi($method, $uri, $params);
    }

    // 測試取頂單資料
    public function getOrders()
    {
        $method = 'GET';
        $uri = '/fapi/v1/openOrders';
        $params = [
            // 'orderid' => 43120606773,
            // 'symbol' => $this->Symbol,
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestApi($method, $uri, $params);
    }

    /**
     * 發送合約Api資料
     */
    public function sendOrderData()
    {
        $method = 'POST';
        $uri = '/fapi/v1/order';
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
        $params = $this->OrderData;
        // echo '發送API資料' . "<br/>\n\n";
        // print_r($params);
        // exit();

        return $this->SendRestApi($method, $uri, $params);
    }

    public function sendOrderDataTest()
    {
        $method = 'POST';
        $uri = '/fapi/v1/order/test';
        $params = $this->OrderData;

        return $this->SendRestApi($method, $uri, $params);
    }

    // 更新訂單（錯誤）
    public function updataOrderData($order_id)
    {
        $method = 'PUT';
        $uri = '/fapi/v1/order';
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
        // $params = $this->OrderData;
        // echo '更新API資料' . "<br/>\n\n";
        // print_r($params);
        // exit();

        return $this->SendRestApi($method, $uri, $params);
    }

    // 測銷訂單
    public function deleteOrderData($orderId)
    {
        $method = 'DELETE';
        $uri = '/fapi/v1/order';
        $params = [
            'symbol' => $this->Symbol,     // 交易對：幣種
            'orderId' => $orderId,
            'timestamp' => round(microtime(true) * 1000),
        ];
        // echo '發送API資料' . "<br/>\n\n";
        // print_r($params);
        // exit();

        return $this->SendRestApi($method, $uri, $params);
    }


    public function sendProfitOrderData()
    {
        $method = 'POST';
        $uri = '/fapi/v1/order';
        $params = $this->ProfitData;

        return $this->SendRestApi($method, $uri, $params);
    }

    public function sendStopOrderData()
    {
        $method = 'POST';
        $uri = '/fapi/v1/order';
        $params = $this->StopData;

        return $this->SendRestApi($method, $uri, $params);
    }

    // 止損
    public function sendOrderStopPrice($order_id)
    {
        $method = 'POST';
        $uri = '/fapi/v1/order';
        $params = [
            'orderId' => $order_id,
            'symbol' => $this->Symbol,// 交易對：幣種
            'side' => ($this->Side == 'SELL')? 'BUY' : 'SELL',
            'type' => 'STOP_MARKET', // 市价止损
            // 'type' => 'STOP_LOSS_LIMIT', // 限价止损
            'quantity' => $this->Quantity, // 与原订单数量相同
            'stopPrice' => ($this->Side == 'SELL')? $this->PriceHigh : $this->PriceLow,// 设置止损价格
            'newOrderRespType' => 'ACK', // 返回 ACK 确认方式
            'timestamp' => round(microtime(true) * 1000),
        ];
        // echo '止損API資料' . "<br/>\n\n";
        // print_r($params);
        // exit();

        return $this->SendRestApi($method, $uri, $params);
    }

    // 止盈
    public function sendOrderProfitPrice($order_id)
    {
        $method = 'POST';
        $uri = '/fapi/v1/order';
        $params = [
            'orderId' => $order_id,
            'symbol' => $this->Symbol,// 交易對：幣種
            'side' => ($this->Side == 'SELL')? 'BUY' : 'SELL',
            'type' => 'TAKE_PROFIT_MARKET', // 市价止盈
            // 'type' => 'TAKE_PROFIT_LIMIT', // 限价止盈
            'quantity' => $this->Quantity, // 与原订单数量相同
            'stopPrice' => ($this->Side == 'SELL')? $this->PriceLow : $this->PriceHigh,// 设置止损价格
            'newOrderRespType' => 'ACK', // 返回 ACK 确认方式
            'timestamp' => round(microtime(true) * 1000),
        ];
        // echo '止損API資料' . "<br/>\n\n";
        // print_r($params);
        // exit();

        return $this->SendRestApi($method, $uri, $params);
    }


    // OCO測試失敗,V3不知道為啥串接null
    // public function createOcoOrder($symbol, $quantity, $price, $stopPrice, $stopLimitPrice)
    public function createOcoOrder()
    {
        $method = 'POST';
        // $uri = 'https://api.binance.com/api/v3/order/oco';
        $uri = '/api/v3/order/oco';
        $params = [
            // 'orderId' => $order_id,
            'symbol' => $this->Symbol,// 交易對：幣種
            // 'side' => ($this->Side == 'SELL')? 'BUY' : 'SELL',
            'side' => ($this->Side == 'SELL')? 'SELL' : 'BUY',
            // 'type' => 'TAKE_PROFIT_MARKET', // 市价止盈
            // 'type' => 'TAKE_PROFIT_LIMIT', // 限价止盈
            'quantity' => $this->Quantity, // 与原订单数量相同
            'price' => $this->Price, // 止盈價格
            'stopPrice' => ($this->Side == 'SELL')? $this->PriceLow : $this->PriceHigh, // 设置止损价格
            'stopLimitPrice' => ($this->Side == 'SELL')? $this->PriceLow : $this->PriceHigh, // 设置止损价格
            'stopLimitTimeInForce' => 'GTC',
            'timestamp' => round(microtime(true) * 1000),
        ];
        // return $params;

        // return $this->SendRestApi($method, $uri, $params);

        $query = http_build_query($params, '', '&');
        $signature = hash_hmac('sha256', $query, $this->SecretKey);
        $params['signature'] = $signature;

        try {
            $response = $this->Client->request($method, $uri, [
                'headers' => [
                    'X-MBX-APIKEY' => $this->ApiKey,
                ],
                'query' => $params,
            ]);

            // $this->ApiResponse = $response->getBody();
            return json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            // echo 'A-1';
            // 捕獲 HTTP 錯誤響應
            if ($e->hasResponse()) {
                // echo 'A-2';
                // $errorResponse = $e->getResponse()->getBody()->getContents();
                return json_decode($e->getResponse()->getBody()->getContents(), true);
            } else {
                // echo 'A-3';
                return $e->getMessage();
            }
        } catch (GuzzleException $e) {
            // echo 'B-1';
            return $e->getMessage();
        }
    }
}
