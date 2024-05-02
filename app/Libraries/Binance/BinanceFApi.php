<?php

namespace App\Libraries\Binance;

use App\Libraries\Binance\BinanceApi;
// Cache
use Illuminate\Support\Facades\Cache;
// http
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
// 時間
use Carbon\Carbon;

/**
 * Ｕ本位合約 - USDT-Margined Futures 或 USDT Perpetual Contracts
 */
class BinanceFApi extends BinanceApi
{
    // protected $FApiConf;
    protected $FApiBaseUrl;
    protected $FApiKey;
    protected $FApiSecretKey;
    protected $FApiClient;
    //
    protected $FOrderData = [];
    protected $FProfitData = [];
    protected $FStopData = [];

    public function __construct()
    {
        parent::__construct();
        // $this->FApiConf = config('binance');
        $this->FApiBaseUrl = env('BINANCE_FAPI_BASE_URL', 'https://fapi.binance.com');
        $this->FApiKey = env('BINANCE_ORDER_API_KEY', '');
        $this->FApiSecretKey = env('BINANCE_ORDER_SECRET_KEY', '');
        $this->FApiClient = new Client(['base_uri' => $this->FApiBaseUrl]);
        $this->RedisKey['usdt_symbol'] = ['key' => 'binance_usdt_symbols', 'time'=> 60 * 60,];// 交易對
        $this->RedisKey['usdt_symbol_24hour'] = ['key' => 'binance_usdt_symbols_24hour', 'time'=> 60 * 6,];// 交易對 & 查CDR
    }

    public function setFPrice($price)
    {
        $priceKey = "%." . $this->PricePrecision . "f";
        $this->Price = sprintf($priceKey , $this->Price);// 浮點數正規劃，避免資料庫塞不下

        // 價錢＊預期購買數量小於五美元
        // $cost = 5;// 成本10U

        // [價錢 * 1單位(預設)] 小於 [設定價值 / 槓桿倍數]
        if ( ( $this->Price * $this->Quantity ) < ( $this->Value / $this->Leverage ) ) {
            // 0.1 * 1 < 100 / 10
            // 0.1 < 10
            // 100 = 100 / 10 / 0.1
            // 價錢小於1的交易對，幣安api最小訂單價錢要達到5U價值
            // ceil()無鑿件近位
            // $this->Quantity = ceil( ( $this->Value / $this->Leverage ) / $this->Price );
            $this->Quantity = ( $this->Value / $this->Leverage ) / $this->Price;
        } else {
            // 10 * 1 >= 100 / 10 
            // 10 >= 10
            // 1 = 1 / [10 / (100 / 10)]
            // 33.5 * 1 >= 100 / 10
            // 33.5 >= 10
            // 0.29850746 = 1 / [33.5 / (100 / 10)]
            // 大於價值的，要算出來買多少錢
            $this->Quantity = 1 / ( $this->Price / ( $this->Value / $this->Leverage ) );
        }
        // 小數點位數
        $quantityKey = "%." . $this->QuantityPrecision . "f";
        $this->Quantity = sprintf($quantityKey , $this->Quantity);// 浮點數正規劃，避免資料庫塞不下

        // return $this->tidStopProfitData($this->Price, $this->Quantity, ($this->Quantity * $this->Price));
    }

    /**
     * 取得USDT合約交易對(貨幣)資訊
     */
    public function getUsdtSymbolsInfo()
    {
        // https://fapi.binance.com/fapi/v1/exchangeInfo
        $cacheKey = $this->RedisKey['usdt_symbol']['key'];
        $cacheTime = $this->RedisKey['usdt_symbol']['time'];
        // Cache::pull($cacheKey);// 清除
        if ( Cache::has($cacheKey) ) {
            // echo '取緩存';
            $usdt_symol = Cache::get($cacheKey);
        } else {
            // echo '取Api';
            $response = $this->FApiClient->request('GET', '/fapi/v1/exchangeInfo');
            $data = json_decode($response->getBody()->getContents(), true);
            // print_r($data);
            // exit();
            $black = [
                'DEFIUSDT', '1000SHIBUSDT', 'BTCDOMUSDT', '1000XECUSDT', '1000LUNCUSDT',
                'LUNA2USDT', '1000PEPEUSDT', '1000FLOKIUSDT', 'DODOXUSDT', 'BIGTIMEUSDT',
                'ORBSUSDT', 'BSVUSDT', 'TOKENUSDT', 'KASUSDT', '1000BONKUSDT',
                'ETHWUSDT', '1000RATSUSDT', 'ONDOUSDT', 'ZETAUSDT', 'MAVIAUSDT',
                'TONUSDT', 'MYROUSDT',
                // 抓不到CDR
            ];// 黑名單
            $black = [];
            $usdt_symol = [];// 資料容器
            if ( isset($data['symbols']) ) {
                foreach ($data['symbols'] as $symbol) {
                    if ( $symbol['contractType'] == 'PERPETUAL' && $symbol['quoteAsset'] == 'USDT' && $symbol['status'] == 'TRADING' && !in_array($symbol['symbol'], $black) ) {
                        $tmp = [
                            'symbol' => $symbol['symbol'],
                            'baseAsset' => $symbol['baseAsset'],
                            // pricePrecision
                            // 意義: 指的是價格的小數位精度。在您提供的例子中，pricePrecision 為 7，這表示交易對的價格可以精確到小數點後七位。這是價格設置時可以包括的最多小數位數。
                            'pricePrecision' => ( isset($symbol['pricePrecision']) )? $symbol['pricePrecision'] : 0,
                            // quantityPrecision
                            // 意義: 量的小數位精度。在您的例子中，quantityPrecision 為 0，意味著交易數量必須是整數，不能有小數部分。這通常用於那些以整數單位交易的資產或合約。
                            'quantityPrecision' => ( isset($symbol['quantityPrecision']) )? $symbol['quantityPrecision'] : 0,
                            // 防呆，之前有用之後再刪除
                            'minQty' => 0,
                        ];
                        // 額外找某一個交易對
                        // if ( $symbol['symbol'] == 'ATAUSDT' ) {
                        // if ( $symbol['symbol'] == 'ETHFIUSDT' ) {
                        //     print_r($tmp);
                        //     exit();
                        // }
                        $usdt_symol[] = $tmp;
                        unset($tmp);
                    }
                }
            }
            Cache::put($cacheKey, $usdt_symol, $cacheTime);// 更新緩存
        }

        return $usdt_symol;
    }

    /**
     * 取得USDT合約交易對 & 24H資料取CDR
     */
    public function getUsdtSymbols24HourInfo()
    {
        $cacheKey = $this->RedisKey['usdt_symbol_24hour']['key'];
        $cacheTime = $this->RedisKey['usdt_symbol_24hour']['time'];
        // Cache::pull($cacheKey);// 清除
        if ( Cache::has($cacheKey) ) {
            // echo '取緩存';
            $usdt_symol_hour = Cache::get($cacheKey);
        } else {
            // echo '取Api';
            $usdt_symol_hour = [];
            $usdt_symols = $this->getUsdtSymbolsInfo();// 取合約交易對資訊清單
            $usdt_24hour = $this->getSpotSymbols24Hour();// 取現貨24小時走勢全部資料
            if ( count($usdt_symols) > 0 ) {
                foreach ($usdt_symols as $key=>$symol) {
                    // echo 'key:'. $key;
                    // print_r($symol);
                    if ( isset($usdt_24hour[$symol['symbol']]) ) {
                        // 之前整理的全部資料比對
                        $usdt_symol_hour[] = array_merge($symol, $usdt_24hour[$symol['symbol']]);// 合併陣列
                    } else {
                        // 之前處理資料不存在重抓試試
                        $hour = $this->querySpotSymbol24Hour($symol['symbol']);
                        // print_r($hour);
                        if ( isset($hour['code']) ) {
                            // 錯誤code跳過該次回圈
                            continue;
                        }
                        $usdt_symol_hour[] = array_merge($symol, $hour);// 合併陣列
                    }
                }    
            }
            // 二維陣列排序
            usort($usdt_symol_hour, function($a, $b) {
                if ($a['cdr'] == $b['cdr']) {
                    return 0;
                }
                return ($a['cdr'] > $b['cdr']) ? -1 : 1;
            });

            Cache::put($cacheKey, $usdt_symol_hour, $cacheTime);// 更新緩存
        }

        return $usdt_symol_hour;
    }

    /**
     * 設定「保證金模式」
     */
    public function sendMarginType()
    {
        // https://fapi.binance.com/fapi/v1/marginType
        $method = 'POST';
        $uri = '/fapi/v1/marginType';
        $params = [
            'symbol' => $this->Symbol,// 交易對：幣種
            'margintype' => $this->MarginType,// 蒼類型
            'timestamp' => round(microtime(true) * 1000),
        ];
        print_r($params);

        return $this->SendRestFApi($method, $uri, $params);
    }

    /**
     * 設定「槓桿」倍數
     */
    public function sendLeverage()
    {
        // https://fapi.binance.com/fapi/v1/leverage
        $method = 'POST';
        $uri = '/fapi/v1/leverage';
        $params = [
            'symbol' => $this->Symbol,// 交易對：幣種
            'leverage' => $this->Leverage,// 槓桿倍數
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestFApi($method, $uri, $params);
    }

    public function tidyLimitOrderApiData()
    {
        $this->OrderData = [
            'symbol' => $this->Symbol,                      // 交易對：幣種
            'side' => $this->Side,                          // BUY：多，SELL：空
            'type' => 'LIMIT',                              // MARKET：市價，LIMIT：限價
            'quantity' => $this->Quantity,                  // 訂單數
            'price' => $this->Price,                        // 訂單價格
            'timeinforce' => 'GTC',                         // GTC，IOC，FOK，GTX，GTD 參考：https://binance-docs.github.io/apidocs/futures/cn/#api
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->OrderData;
    }

    /**
     * 設定(下單)「合約訂單」
     */
    public function sendUsdtOrder()
    {
        // https://fapi.binance.com/fapi/v1/order
        $method = 'POST';
        $uri = '/fapi/v1/order';
        $params = $this->OrderData;

        return $this->SendRestFApi($method, $uri, $params);
    }

    /**
     * 設定(下單)「止盈合約訂單」
     */
    public function sendUsdtProfit()
    {
        // https://fapi.binance.com/fapi/v1/order
        $method = 'POST';
        $uri = '/fapi/v1/order';
        $params = $this->OrderData;

        return $this->SendRestFApi($method, $uri, $params);
    }

    /**
     * 設定(下單)「止損合約訂單」
     */
    public function sendUsdtStop()
    {
        // https://fapi.binance.com/fapi/v1/order
        $method = 'POST';
        $uri = '/fapi/v1/order';
        $params = $this->OrderData;

        return $this->SendRestFApi($method, $uri, $params);
    }

    /**
     * 查詢「合約訂單」
     */
    public function queryUsdtOrder($symbol, $orderId)
    {
        // https://fapi.binance.com/fapi/v1/order
        $method = 'GET';
        $uri = '/fapi/v1/order';
        $params = [
            'orderid' => $orderId,
            'symbol' => $symbol,
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestFApi($method, $uri, $params);
    }

    /**
     * 刪除「合約訂單」
     */
    public function deleteUsdtOrder($symbol, $orderId)
    {
        // https://fapi.binance.com/fapi/v1/order
        $method = 'DELETE';
        $uri = '/fapi/v1/order';
        $params = [
            'orderid' => $orderId,
            'symbol' => $symbol,
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestFApi($method, $uri, $params);
    }

    /**
     * 發送「合約Rest Api」
     */
    private function SendRestFApi($method, $uri, $params)
    {
        try {
            if ($method == 'GET') {
                echo 'GET';
                $query = http_build_query($params, '', '&');
                $signature = hash_hmac('sha256', $query, $this->FApiSecretKey);
                $params['signature'] = $signature;
            } else {
                echo 'POST';
                $query = http_build_query($params, '', '&');
                $signature = hash_hmac('sha256', $query, $this->FApiSecretKey);
                $params['signature'] = $signature;
            }
            $response = $this->FApiClient->request($method, $uri, [
                'headers' => [
                    'X-MBX-APIKEY' => $this->FApiKey,
                ],
                'query' => $params,
            ]);
            // $this->ApiResponse = $response->getBody();
            return json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            // echo "ExcFApi-A-1\n";
            // 捕獲 HTTP 錯誤響應
            if ($e->hasResponse()) {
                // echo "ExcFApi-A-2\n";
                // $errorResponse = $e->getResponse()->getBody()->getContents();
                return json_decode($e->getResponse()->getBody()->getContents(), true);
            } else {
                // echo "ExcFApi-A-3\n";
                return $e->getMessage();
            }
        } catch (GuzzleException $e) {
            // echo "ExcFApi-B-1\n";
            return $e->getMessage();
        }
    }
}
