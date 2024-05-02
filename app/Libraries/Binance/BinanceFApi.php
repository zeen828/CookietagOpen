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

    private function SendRestFApi($method, $uri, $params)
    {
        try {
            if ($method == 'POST') {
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
