<?php

namespace App\Libraries\Binance;

use App\Libraries\Binance\BinanceConfig;
// Cache
use Illuminate\Support\Facades\Cache;
// Str;
use Illuminate\Support\Str;
// http
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
// 時間
use Carbon\Carbon;

/**
 * 現貨 - Spot
 * 參考文件 : https://binance-docs.github.io/apidocs/spot/cn/
 */
class BinanceApi extends BinanceConfig
{
    // protected $ApiConf;
    protected $ApiBaseUrl;
    protected $ApiKey;
    protected $ApiSecretKey;
    protected $ApiClient;
    //
    protected $OrderData = [];
    protected $ProfitData = [];

    public function __construct()
    {
        parent::__construct();
        // $this->ApiConf = config('binance');
        $this->ApiBaseUrl = env('BINANCE_API_BASE_URL', 'https://api.binance.com');
        $this->ApiKey = env('BINANCE_ORDER_API_KEY', '');
        $this->ApiSecretKey = env('BINANCE_ORDER_SECRET_KEY', '');
        $this->ApiClient = new Client(['base_uri' => $this->ApiBaseUrl]);
        // $this->RedisKey['spot_symbols_info'] = ['key' => 'binance_spot_symbols_info', 'time'=> 60 * 60,];
        // $this->RedisKey['spot_all_24hour'] = ['key' => 'binance_spot_all_24hour', 'time'=> 60 * 3,];
        $this->RedisKey = $this->Conf['redisKey'];
    }

    // 設定價錢
    public function setAPrice($price)
    {
        // 小數點位數 格式化
        $this->setPrice($price);
        // $priceKey = "%." . $this->PricePrecision . "f";
        // $this->Price = sprintf($priceKey , $price);// 浮點數正規劃，避免資料庫塞不下

        // 要購買單位 = ( 目標價錢 * 槓桿 ) / 交易對價錢
        $this->Quantity = ( $this->Value * $this->Leverage ) / $this->Price;

        // 小數點位數 跟 最大上限 格式化
        $this->setQuantity($this->Quantity);
        // $quantityKey = "%." . $this->QuantityPrecision . "f";
        // $this->Quantity = sprintf($quantityKey , $this->Quantity);// 浮點數正規劃，避免資料庫塞不下

        return [
            'price' => $this->Price,
            'quantity' => $this->Quantity,
        ];
    }

    /**
     * 1-1:取得(現貨)交易對資訊
     */
    public function getSpotSymbolsInfo()
    {
        // https://api.binance.com/api/v3/exchangeInfo

        $cacheKey = $this->RedisKey['spot_symbols_info']['key'];
        $cacheTime = $this->RedisKey['spot_symbols_info']['time'];
        Cache::pull($cacheKey);// 清除
        if ( Cache::has($cacheKey) ) {
            // echo '取緩存';
            $spot_symol = Cache::get($cacheKey);
        } else {
            // echo '取Api';
            $method = 'GET';
            $uri = '/api/v3/exchangeInfo';
            $params = [];
            $data = $this->SendGetRestApi($method, $uri, $params);
            // $response = $this->ApiClient->request('GET', '/api/v3/exchangeInfo');
            // $data = json_decode($response->getBody()->getContents(), true);
            // 參考欄位資料
            // (
            //     [symbol] => ZKUSDT                   // 交易對的符號，例如 BOMEUSDC。
            //     [status] => TRADING                  // 交易對的狀態，例如 TRADING 表示正在交易。
            //     [baseAsset] => ZK
            //     [baseAssetPrecision] => 8            // ZK的價錢精度，數量精度
            //     [quoteAsset] => USDT
            //     [quotePrecision] => 8                // USDT的價錢精度，價格精度
            //     [quoteAssetPrecision] => 8           // 顯示價格精度
            //     [baseCommissionPrecision] => 8       // 佣金
            //     [quoteCommissionPrecision] => 8      // 佣金
            //     [icebergAllowed] => 1
            //     [ocoAllowed] => 1
            //     [otoAllowed] => 1
            //     [quoteOrderQtyMarketAllowed] => 1
            //     [allowTrailingStop] => 1
            //     [cancelReplaceAllowed] => 1
            //     [isSpotTradingAllowed] => 1
            //     [isMarginTradingAllowed] => 1
            // )

            // exit();
            $black = [];// 黑名單
            $spot_symol = [];// 資料容器
            if ( isset($data['symbols']) ) {
                foreach ($data['symbols'] as $key=>$symbol) {
                    // print_r($symbol);exit();
                    if ( $symbol['quoteAsset'] == 'USDT' && $symbol['status'] == 'TRADING' && !in_array($symbol['symbol'], $black) ) {
                        $tmp = [
                            'symbol' => $symbol['symbol'],
                            'baseAsset' => $symbol['baseAsset'],
                            'quoteAsset' => $symbol['quoteAsset'],
                            // pricePrecision
                            // 意義: 指的是價格的小數位精度。在您提供的例子中，pricePrecision 為 7，這表示交易對的價格可以精確到小數點後七位。這是價格設置時可以包括的最多小數位數。
                            'pricePrecision' => ( isset($symbol['quotePrecision']) )? $symbol['quotePrecision'] : 0,
                            // quantityPrecision
                            // 意義: 量的小數位精度。在您的例子中，quantityPrecision 為 0，意味著交易數量必須是整數，不能有小數部分。這通常用於那些以整數單位交易的資產或合約。
                            'quantityPrecision' => ( isset($symbol['baseAssetPrecision']) )? $symbol['baseAssetPrecision'] : 0,
                            // 最大移動訂單限制。
                            'maxMoveOrderLimit' => ( isset($symbol['maxMoveOrderLimit']) )? $symbol['maxMoveOrderLimit'] : 0,
                            // 防呆，之前有用之後再刪除
                            'minQty' => 0,
                        ];
                        // 收集幣安最小單位資料,(2024/03/27:算不出來沒必要整理)
                        foreach ( $symbol['filters'] as $kf=>$filter ) {
                            if ($filter['filterType'] === 'PRICE_FILTER') {
                                $tmp['tickSize'] = $filter['tickSize'];
                                continue;
                            }
                            if ($filter['filterType'] === 'LOT_SIZE') {
                                $tmp['stepSize'] = $filter['stepSize'];
                                continue;
                            }
                        }
                        // if ($symbol['symbol'] == 'ICPUSDT') {
                            // print_r($symbol);
                            // print_r($tmp);
                            // exit();
                        // }
                        $spot_symol[] = $tmp;
                        unset($tmp);
                    }
                }
            }
            Cache::put($cacheKey, $spot_symol, $cacheTime);// 更新緩存
        }

        return $spot_symol;
    }

    /**
     * 1-2:查詢(現貨)交易對資訊
     */
    public function querySpotSymbolsInfo($symbol)
    {
        $datas = $this->getSpotSymbolsInfo();
        foreach ($datas as $k=>$data) {
            if ( $symbol == $data['symbol'] ) {
                return $data;
            }
        }

        return null;
    }

    /**
     * 1-3:取得(現貨)交易對24hour資訊
     */
    public function getSpotSymbols24Hour()
    {
        // https://api.binance.com/api/v3/ticker/24hr

        $cacheKey = $this->RedisKey['spot_all_24hour']['key'];
        $cacheTime = $this->RedisKey['spot_all_24hour']['time'];
        // Cache::pull($cacheKey);// 清除
        if ( Cache::has($cacheKey) ) {
            // echo '取緩存';
            $spot_24hour = Cache::get($cacheKey);
        } else {
            // echo '取Api';
            $method = 'GET';
            $uri = '/api/v3/ticker/24hr';
            $params = [];
            $data = $this->SendGetRestApi($method, $uri, $params);
            // $response = $this->ApiClient->request('GET', '/api/v3/ticker/24hr');
            // $data = json_decode($response->getBody()->getContents(), true);
            $black = [];// 黑名單
            $spot_24hour = [];// 資料容器
            if ( count($data) > 1 ) {
                foreach ($data as $key=>$symbol) {
                    $spot_24hour[$symbol['symbol']] = [
                        'symbol' => $symbol['symbol'],
                        'cdr' => $symbol['priceChangePercent'],// priceChangePercent：24小时内的价格变动百分比。
                        'quoteVolume' => $symbol['quoteVolume'],// quoteVolume：24小时成交额
                        'price' => $symbol['lastPrice'],// lastPrice：最新成交价格。
                        'day_high' => $symbol['highPrice'],// highPrice：24小时内的最高价格。
                        'day_low' => $symbol['lowPrice'],// lowPrice：24小时内的最低价格。
                    ];
                }
            }
            Cache::put($cacheKey, $spot_24hour, $cacheTime);// 更新緩存
        }

        return $spot_24hour;
    }

    /**
     * 1-4:查詢(現貨)交易對24hour資訊
     */
    public function querySpotSymbol24Hour($symbol)
    {
        // https://api.binance.com/api/v3/ticker/24hr?symbol=BTCUSDT

        $method = 'GET';
        $uri = '/api/v3/ticker/24hr';
        $params = [
            'symbol' => $symbol,
        ];

        $data = $this->SendGetRestApi($method, $uri, $params);
        if ( isset($data['code']) ) {
            return $data;
        }
        // print_r($data);

        $this->CDR = $data['priceChangePercent'];// priceChangePercent：24小时内的价格变动百分比。
        // $this->quoteVolume = $data['quoteVolume'];// quoteVolume：24小时成交额
        $this->Price = $data['lastPrice'];// lastPrice：最新成交价格。
        $this->DayHigh = $data['highPrice'];// highPrice：24小时内的最高价格。
        $this->DayLow = $data['lowPrice'];// lowPrice：24小时内的最低价格。

        return [
            'symbol' => $data['symbol'],
            'cdr' => $this->CDR,
            'quoteVolume' => $data['quoteVolume'],
            'price' => $this->Price,
            'day_high' => $this->DayHigh,
            'day_low' => $this->DayLow,
        ];
    }

    /**
     * 查詢現貨交易對價錢
     */
    public function querySpotSymbolPrice($symbol)
    {
        // https://api.binance.com/api/v3/ticker/price?symbol=BTCUSDT

        $method = 'GET';
        $uri = '/api/v3/ticker/price';
        $params = [
            'symbol' => $symbol,
        ];

        $data = $this->SendGetRestApi($method, $uri, $params);
        if ( isset($data['code']) ) {
            return $data;
        }

        // {
        //     "symbol": "BTCUSDT",
        //     "price": "61546.70",
        //     "time": 1715558576697
        // }

        return $data;
    }

    /**
     * 整理「市價現貨訂單」資料
     */
    public function tidyMarketSpotOrderApiData()
    {
        $this->OrderData = [
            'symbol' => $this->Symbol,                      // 交易對：幣種
            'side' => $this->Side,                          // BUY：多，SELL：空
            'type' => 'MARKET',                             // MARKET：市價，LIMIT：限價
            'quantity' => $this->Quantity,                  // 訂單數
            // 'price' => $this->Price,                        // 訂單價格
            // 'timeinforce' => 'GTC',                         // GTC，IOC，FOK，GTX，GTD 參考：https://binance-docs.github.io/apidocs/futures/cn/#api
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->OrderData;
    }

    /**
     * 整理「限價現貨訂單」資料
     */
    public function tidyLimitSpotOrderApiData()
    {
        $this->OrderData = [
            'symbol' => $this->Symbol,                      // 交易對：幣種
            'side' => $this->Side,                          // BUY：多，SELL：空
            'type' => 'LIMIT',                             // MARKET：市價，LIMIT：限價
            'quantity' => $this->Quantity,                  // 訂單數
            'price' => $this->Price,                        // 訂單價格
            'timeinforce' => 'GTC',                         // GTC，IOC，FOK，GTX，GTD 參考：https://binance-docs.github.io/apidocs/futures/cn/#api
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->OrderData;
    }

    /**
     * 設定(下單)「現貨訂單」
     */
    public function sendSpotOrder()
    {
        // https://api.binance.com/api/v3/order';
        $method = 'POST';
        $uri = '/api/v3/order';
        $params = $this->OrderData;

        return $this->SendRestApi($method, $uri, $params);
    }

    // 幣安止損止盈的價錢規則，要參考交易對info filters 中 PRICE_FILTER 的 tickSize
    public function formatPriceTickSize($price, $tickSize)
    {
        $price = floatval($price);
        // var_dump($price);
        $tickSize = floatval($tickSize);
        // var_dump($tickSize);
        
        if( empty($tickSize) ) {
            return $price;
        } else {
            // 计算价格与tickSize的倍数
            $multiplier = 1 / $tickSize;
            // 四舍五入价格到最近的tickSize
            $adjustedPrice = round($price * $multiplier) / $multiplier;
            return $adjustedPrice;
        }
    }

    /**
     * 3-2:查詢交易對「現貨訂單」
     */
    public function querySpotOrderSymbol($symbol)
    {
        // https://api.binance.com/api/v3/allOrders
        $method = 'GET';
        $uri = '/api/v3/allOrders';
        $params = [
            'symbol' => $symbol,
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestApi($method, $uri, $params);
    }

    /**
     * 3-3:查詢「現貨訂單」
     */
    public function querySpotOrder($symbol, $orderId)
    {
        // https://api.binance.com/api/v3/order
        $method = 'GET';
        $uri = '/api/v3/order';
        $params = [
            'symbol' => $symbol,
            'orderId' => $orderId,
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestApi($method, $uri, $params);
    }

    /**
     * 4-1:查詢全部「現貨委託單」
     */
    public function querySpotOpenOrderAll()
    {
        // https://api.binance.com/api/v3/openOrders
        $method = 'GET';
        $uri = '/api/v3/openOrders';
        $params = [
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestApi($method, $uri, $params);
    }

    /**
     * 4-2:查詢交易對「現貨委託單」
     */
    public function querySpotOpenOrderSymbol($symbol)
    {
        // https://api.binance.com/api/v3/openOrders
        $method = 'GET';
        $uri = '/api/v3/openOrders';
        $params = [
            'symbol' => $symbol,
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestApi($method, $uri, $params);
    }

    /**
     * 發送「現貨Rest Api」
     */
    protected function SendGetRestApi($method, $uri, $params)
    {
        try {
            $response = $this->ApiClient->request($method, $uri, [
                'query' => $params,
            ]);
            // $this->ApiResponse = $response->getBody();
            return json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            // echo "ExcApi-A-1\n";
            // 捕獲 HTTP 錯誤響應
            if ($e->hasResponse()) {
                // echo "ExcApi-A-2\n";
                // $errorResponse = $e->getResponse()->getBody()->getContents();
                return json_decode($e->getResponse()->getBody()->getContents(), true);
            } else {
                // echo "ExcApi-A-3\n";
                return $e->getMessage();
            }
        } catch (GuzzleException $e) {
            // echo "ExcApi-B-1\n";
            return $e->getMessage();
        }
    }

    /**
     * 發送「現貨Rest Api」
     */
    protected function SendRestApi($method, $uri, $params)
    {
        try {
            if ($method == 'GET') {
                $query = http_build_query($params, '', '&');
                $signature = hash_hmac('sha256', $query, $this->ApiSecretKey);
                $params['signature'] = $signature;
            } else {
                $query = http_build_query($params, '', '&');
                $signature = hash_hmac('sha256', $query, $this->ApiSecretKey);
                $params['signature'] = $signature;
            }
            $response = $this->ApiClient->request($method, $uri, [
                'headers' => [
                    'X-MBX-APIKEY' => $this->ApiKey,
                ],
                'query' => $params,
            ]);
            // $this->ApiResponse = $response->getBody();
            return json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            // echo "ExcApi-A-1\n";
            // 捕獲 HTTP 錯誤響應
            if ($e->hasResponse()) {
                // echo "ExcApi-A-2\n";
                // $errorResponse = $e->getResponse()->getBody()->getContents();
                return json_decode($e->getResponse()->getBody()->getContents(), true);
            } else {
                // echo "ExcApi-A-3\n";
                return $e->getMessage();
            }
        } catch (GuzzleException $e) {
            // echo "ExcApi-B-1\n";
            return $e->getMessage();
        }
    }
}
