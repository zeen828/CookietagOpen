<?php

namespace App\Libraries\Binance;

// Cache
use Illuminate\Support\Facades\Cache;
// http
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
// 時間
use Carbon\Carbon;

/**
 * 現貨 - Spot
 */
class BinanceApi
{
    protected $ApiConf;
    protected $ApiBaseUrl;
    protected $ApiKey;
    protected $ApiSecretKey;
    protected $ApiClient;
    protected $RedisKey;
    //
    protected $DayHigh;
    protected $DayLow;
    protected $MonthHigh;
    protected $MonthLow;
    protected $YearHigh;
    protected $YearLow;

    public function __construct()
    {
        $this->ApiConf = config('binance');
        $this->ApiBaseUrl = env('BINANCE_API_BASE_URL', 'https://api.binance.com');
        $this->ApiKey = env('BINANCE_ORDER_API_KEY', '');
        $this->ApiSecretKey = env('BINANCE_ORDER_SECRET_KEY', '');
        $this->ApiClient = new Client(['base_uri' => $this->ApiBaseUrl]);
        $this->RedisKey['spot_symbol'] = ['key' => 'binance_spot_symbols', 'time'=> 60 * 60,];
        $this->RedisKey['spot_24hour_all'] = ['key' => 'binance_spot_24hour_all', 'time'=> 60 * 2,];
    }

    public function getSpotSymbolsInfo()
    {
        // https://api.binance.com/api/v3/exchangeInfo

        $cacheKey = $this->RedisKey['spot_symbol']['key'];
        $cacheTime = $this->RedisKey['spot_symbol']['time'];
        // Cache::pull($cacheKey);// 清除
        if ( Cache::has($cacheKey) ) {
            // echo '取緩存';
            $spot_symol = Cache::get($cacheKey);
        } else {
            // echo '取Api';
            $response = $this->ApiClient->request('GET', '/api/v3/exchangeInfo');
            $data = json_decode($response->getBody()->getContents(), true);
            $black = [];// 黑名單
            $spot_symol = [];// 資料容器
            if ( isset($data['symbols']) ) {
                foreach ($data['symbols'] as $key=>$symbol) {
                    if ( $symbol['quoteAsset'] == 'USDT' && $symbol['status'] == 'TRADING' && !in_array($symbol['symbol'], $black) ) {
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
                        if ($symbol['symbol'] == 'ICPUSDT') {
                            print_r($symbol);
                            print_r($tmp);
                            exit();
                        }
                        $spot_symol[] = $tmp;
                        unset($tmp);
                    }
                }
            }
            Cache::put($cacheKey, $spot_symol, $cacheTime);// 更新緩存
        }

        return $spot_symol;
    }

    public function getSpot24HourAll()
    {
        // https://api.binance.com/api/v3/ticker/24hr

        $cacheKey = $this->RedisKey['spot_24hour_all']['key'];
        $cacheTime = $this->RedisKey['spot_24hour_all']['time'];
        // Cache::pull($cacheKey);// 清除
        if ( Cache::has($cacheKey) ) {
            // echo '取緩存';
            $spot_24hour = Cache::get($cacheKey);
        } else {
            // echo '取Api';
            $response = $this->ApiClient->request('GET', '/api/v3/ticker/24hr');
            $data = json_decode($response->getBody()->getContents(), true);
            $black = [];// 黑名單
            $spot_24hour = [];// 資料容器
            if ( count($data) > 1 ) {
                foreach ($data as $key=>$symbol) {
                    $spot_24hour[$symbol['symbol']] = [
                        'cdr' => $symbol['priceChangePercent'],// priceChangePercent：24小时内的价格变动百分比。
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

    public function querySpot24Hour($symbol)
    {
        // https://api.binance.com/api/v3/ticker/24hr?symbol=BTCUSDT

        $method = 'GET';
        $uri = '/api/v3/ticker/24hr';
        $params = [
            'symbol' => $symbol,
        ];

        return $this->SendRestApi($method, $uri, $params);


        $response = $this->ApiClient->request('GET', '/api/v3/ticker/24hr', [
            'query' => [
                'symbol' => $symbol,
            ],
        ]);
    
        $data = json_decode($response->getBody()->getContents(), true);
        // print_r($data);

        // (
        //     [symbol] => RLCUSDT
        //     [priceChange] => -0.15500000
        //     [priceChangePercent] => -5.418
        //     [weightedAvgPrice] => 2.76502101
        //     [prevClosePrice] => 2.86400000
        //     [lastPrice] => 2.70600000
        //     [lastQty] => 40.80000000
        //     [bidPrice] => 2.70500000
        //     [bidQty] => 1.90000000
        //     [askPrice] => 2.70600000
        //     [askQty] => 33.90000000
        //     [openPrice] => 2.86100000
        //     [highPrice] => 2.86400000
        //     [lowPrice] => 2.69400000
        //     [volume] => 766729.10000000
        //     [quoteVolume] => 2120022.07360000
        //     [openTime] => 1714298960316
        //     [closeTime] => 1714385360316
        //     [firstId] => 46653001
        //     [lastId] => 46667972
        //     [count] => 14972
        // )

        $this->CDR = $data['priceChangePercent'];// priceChangePercent：24小时内的价格变动百分比。
        $this->Price = $data['lastPrice'];// lastPrice：最新成交价格。
        $this->DayHigh = $data['highPrice'];// highPrice：24小时内的最高价格。
        $this->DayLow = $data['lowPrice'];// lowPrice：24小时内的最低价格。

        return [
            'cdr' => $this->CDR,
            'price' => $this->Price,
            'day_high' => $this->DayHigh,
            'day_low' => $this->DayLow,
        ];
    }

    public function querySpot3Month($symbol)
    {
        // https://api.binance.com/api/v3/klines?symbol=SOLUSDT&interval=1w&limit=12

        $response = $this->ApiClient->request('GET', '/api/v3/klines', [
            'query' => [
                'symbol' => $symbol,
                // 週
                'interval' => '1w',
                'limit' => 12,
            ]
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        foreach ($data as $kLine) {
            if ( $this->MonthHigh < $kLine[2] ) {
                $this->MonthHigh = $kLine[2];// 高點
            }
            if ( $this->MonthLow > $kLine[3] ) {
                $this->MonthLow = $kLine[3];// 低點
            }
        }
    
        // return true;
        return [
            'month_high' => $this->MonthHigh,
            'month_low' => $this->MonthLow,
        ];
    }

    public function querySpotYear($symbol)
    {
        // https://api.binance.com/api/v3/klines?symbol=BTCUSDT&interval=3m&limit=4
        // *想用1個月的去跑但是1M會被誤會成1分鐘1m，只能用天或周去處理
        // https://api.binance.com/api/v3/klines?symbol=SOLUSDT&interval=1d&limit=365
        // https://api.binance.com/api/v3/klines?symbol=SOLUSDT&interval=1w&limit=52

        $response = $this->ApiClient->request('GET', '/api/v3/klines', [
            'query' => [
                'symbol' => $symbol,
                // 天
                // 'interval' => '1d',
                // 'limit' => 365,
                // 週
                'interval' => '1w',
                'limit' => 52,
                // 月
                // 'interval' => '1M',
                // 'limit' => 4,
            ]
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        foreach ($data as $kLine) {
            if ( $this->YearHigh < $kLine[2] ) {
                $this->YearHigh = $kLine[2];// 高點
            }
            if ( $this->YearLow > $kLine[3] ) {
                $this->YearLow = $kLine[3];// 低點
            }
        }

        // return true;
        return [
            'year_high' => $this->YearHigh,
            'year_low' => $this->YearLow,
        ];
    }

    private function SendRestApi($method, $uri, $params)
    {
        try {
            if ($method == 'POST') {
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
