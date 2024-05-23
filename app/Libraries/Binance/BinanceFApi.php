<?php

namespace App\Libraries\Binance;

use App\Libraries\Binance\BinanceApi;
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
        // $this->RedisKey['usdt_symbols_info'] = ['key' => 'binance_usdt_symbols_info', 'time'=> 60 * 60,];// 交易對
        // $this->RedisKey['usdt_all_24hour'] = ['key' => 'binance_usdt_all_24hour', 'time'=> 60 * 3,];
        // $this->RedisKey['usdt_symbol_24hour'] = ['key' => 'binance_usdt_symbol_24hour', 'time'=> 60 * 3,];// 交易對 & 查CDR
        $this->RedisKey = $this->Conf['redisKey'];
    }

    public function setFPrice($price)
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

    // 浮動價值換算
    public function mapExponential($value, $minInput, $maxInput, $minOutput, $maxOutput)
    {
        // 11:21 酷奇鐵克：Justin.TMC 1000以下就以1000計
        // 11:21 酷奇鐵克：Justin.TMC 25000以上就以25000計
        if ($value <= $minInput) {
            $value = $minInput;
        } else if ($value >= $maxInput) {
            $value = $maxInput;
        }

        // 计算输入值在输入范围内的百分比
        $percentage = ($value - $minInput) / ($maxInput - $minInput);
        // 计算指数映射
        $mappedValue = $minOutput + ($maxOutput - $minOutput) * log(1 + $percentage * (exp(1) - 1));
        return intval($mappedValue);
    }

    // 動態調整價值
    public function adjustValueDynamically($value, $minInput, $maxInput, $dynamically = '250_900')
    {
        if ($value <= $minInput) {
            $value = $minInput;
        } else if ($value >= $maxInput) {
            $value = $maxInput;
        }
        $mappedValue = $this->polynomial_func($value, $dynamically);

        return intval($mappedValue);
    }

    // 浮動價值公式
    public function polynomial_func($X, $dynamically = '250_900') {
        // 二次多项式的系数
        $formula = [
            // 固定
            '20_20' => [
                'a' => 1.4217166778255E-25,
                'b' => 5.4210108624275E-20,
                'c' => 20,
            ],
            '50_50' => [
                'a' => 2.5849394142282E-26,
                'b' => -1.0842021724855E-19,
                'c' => 50,
            ],

            // 浮動
            '10_20' => [
                'a' => -3.8726085197388E-12,
                'b' => 1.8215710074562E-5,
                'c' => 9.09889601757,
            ],
            '20_60' => [
                'a' => -1.0924224033293E-11,
                'b' => 5.4369689613318E-5,
                'c' => 17.308826079417,
            ],
            '50_150' => [
                'a' => -2.0461245014739E-11,
                'b' => 0.0001081844980059,
                'c' => 44.641928212242,
            ],
            '100_425' => [
                'a' => -9.1613201549044E-11,
                'b' => 0.00045331194728629,
                'c' => 77.563435639557,
            ],
            '200_600' => [
                'a' => -1.7918039419686E-11,
                'b' => 0.00017383388243455,
                'c' => 191.35310097682,
            ],
            '250_900' => [
                'a' => -1.8322640309809E-10,
                'b' => 0.00090662389457257,
                'c' => 205.12687127911,
            ],
            '300_1600' => [
                'a' => -2.3040411365285E-10,
                'b' => 0.0012653899400092,
                'c' => 224.9060584086,        
            ],
        ];

        // 计算 Y 值
        $Y = $formula[$dynamically]['a'] * pow($X, 2) + $formula[$dynamically]['b'] * $X + $formula[$dynamically]['c'];

        return $Y;
    }

    /**
     * 取得USDT合約交易對(貨幣)資訊
     */
    public function getUsdtSymbolsInfo()
    {
        // https://fapi.binance.com/fapi/v1/exchangeInfo
        $cacheKey = $this->RedisKey['usdt_symbols_info']['key'];
        $cacheTime = $this->RedisKey['usdt_symbols_info']['time'];
        // Cache::pull($cacheKey);// 清除
        if ( Cache::has($cacheKey) ) {
            // echo '取緩存';
            $usdt_symol = Cache::get($cacheKey);
        } else {
            // echo '取Api';
            $response = $this->FApiClient->request('GET', '/fapi/v1/exchangeInfo');
            $data = json_decode($response->getBody()->getContents(), true);
            // print_r($data);
            // 參考欄位資料
            // (
            //     [symbol] => BOMEUSDC                // 交易對的符號，例如 BOMEUSDC。
            //     [pair] => BOMEUSDC                  // 交易對的匹配對，通常與 symbol 相同。
            //     [contractType] => PERPETUAL         // 合約類型，例如 PERPETUAL 表示永續合約。
            //     [deliveryDate] => 4133404800000
            //     [onboardDate] => 1714028400000
            //     [status] => TRADING                 // 交易對的狀態，例如 TRADING 表示正在交易。
            //     [maintMarginPercent] => 2.5000      // 維持保證金百分比。
            //     [requiredMarginPercent] => 5.0000   // 所需保證金百分比。
            //     [baseAsset] => BOME
            //     [quoteAsset] => USDC
            //     [marginAsset] => USDC
            //     [pricePrecision] => 7               // 價格精度，即小數點後的位數。
            //     [quantityPrecision] => 0            // 數量精度，即小數點後的位數。
            //     [baseAssetPrecision] => 8
            //     [quotePrecision] => 8
            //     [underlyingType] => COIN
            //     [underlyingSubType] => Array
            //     [settlePlan] => 0
            //     [triggerProtect] => 0.1500
            //     [liquidationFee] => 0.015000
            //     [marketTakeBound] => 0.15
            //     [maxMoveOrderLimit] => 10000        // 最大移動訂單限制。
            // )

            // exit();
            $black = [
                // 'DEFIUSDT', '1000SHIBUSDT', 'BTCDOMUSDT', '1000XECUSDT', '1000LUNCUSDT',
                // 'LUNA2USDT', '1000PEPEUSDT', '1000FLOKIUSDT', 'DODOXUSDT', 'BIGTIMEUSDT',
                // 'ORBSUSDT', 'BSVUSDT', 'TOKENUSDT', 'KASUSDT', '1000BONKUSDT',
                // 'ETHWUSDT', '1000RATSUSDT', 'ONDOUSDT', 'ZETAUSDT', 'MAVIAUSDT',
                // 'TONUSDT', 'MYROUSDT',
                // 抓不到CDR
            ];// 黑名單
            $black = [];
            $usdt_symol = [];// 資料容器
            if ( isset($data['symbols']) ) {
                foreach ($data['symbols'] as $symbol) {
                    // print_r($symbol);exit();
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
                        }
                        // 額外找某一個交易對
                        // if ( $symbol['symbol'] == 'ATAUSDT' ) {
                        // if ( $symbol['symbol'] == 'TRBUSDT' ) {
                        //     print_r($symbol);
                        //     print_r($tmp);
                        //     exit();
                        // }
                        // $usdt_symol[] = $symbol;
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
     * 查詢USDT合約交易對(貨幣)資訊
     */
    public function queryUsdtSymbolsInfo($symbol)
    {
        $datas = $this->getUsdtSymbolsInfo();
        foreach ($datas as $k=>$data) {
            if ( $symbol == $data['symbol'] ) {
                return $data;
            }
        }

        return null;
    }

    /**
     * 取得USDT合約交易對24hour資訊
     */
    public function getUsdtSymbols24Hour()
    {
        // https://fapi.binance.com/fapi/v1/ticker/24hr

        $cacheKey = $this->RedisKey['usdt_all_24hour']['key'];
        $cacheTime = $this->RedisKey['usdt_all_24hour']['time'];
        // Cache::pull($cacheKey);// 清除
        if ( Cache::has($cacheKey) ) {
            // echo '取緩存';
            $spot_24hour = Cache::get($cacheKey);
        } else {
            // echo '取Api';
            $method = 'GET';
            $uri = '/fapi/v1/ticker/24hr';
            $params = [];
            $data = $this->SendGetRestFApi($method, $uri, $params);
            // $response = $this->FApiClient->request('GET', '/fapi/v1/ticker/24hr');
            // $data = json_decode($response->getBody()->getContents(), true);
            // 參考欄位資料
            // (
            //     [symbol] => BTCUSDT              // 交易對的符號。
            //     [priceChange] => -1099.70        // 價格變動，表示從上一個計算的價格到當前價格的變動量。
            //     [priceChangePercent] => -1.731   // 價格變動百分比，表示價格變動的百分比。在這個例子中是 -1.731%，表示價格下跌了 1.731%。
            //     [weightedAvgPrice] => 63278.02   // 加權平均價格，是指從開始到現在的交易加權平均價格。
            //     [lastPrice] => 62424.60          // 最後成交價格，表示最後一筆成交的價格。
            //     [lastQty] => 0.002               // 最後成交數量，表示最後一筆成交的數量。
            //     [openPrice] => 63524.30          // 開盤價格，表示當日的開盤價格。
            //     [highPrice] => 64392.20          // 最高價格，表示當日的最高價格。
            //     [lowPrice] => 62055.00           // 最低價格，表示當日的最低價格。
            //     [volume] => 229668.849           // 成交量，表示當日的總成交量。
            //     [quoteVolume] => 14532989952.59  // 報價成交量，表示以報價貨幣計價的總成交量。
            //     [openTime] => 1715062680000      // 開盤時間，表示開始記錄數據的時間。
            //     [closeTime] => 1715149097294     // 收盤時間，表示停止記錄數據的時間。
            //     [firstId] => 4982035492          // 第一筆交易的 ID。
            //     [lastId] => 4985483741           // 最後一筆交易的 ID。
            //     [count] => 3448221               // 交易數量，表示當日的總交易數量。
            // )

            // exit();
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
     * 查詢USDT合約交易對24hour資訊
     */
    public function queryUsdtSymbol24Hour($symbol)
    {
        // https://fapi.binance.com/fapi/v1/ticker/24hr?symbol=BTCUSDT

        $method = 'GET';
        $uri = '/fapi/v1/ticker/24hr';
        $params = [
            'symbol' => $symbol,
        ];

        $data = $this->SendGetRestFApi($method, $uri, $params);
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
     * 合併 USDT合約交易對 & 24H資料取CDR
     */
    public function mergeUsdtSymbols24HourInfo()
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
            // echo count($usdt_symols) , "：筆資訊\n";
            $usdt_24hour = $this->getUsdtSymbols24Hour();// 取現貨24小時走勢全部資料
            // echo count($usdt_24hour) , "：筆CDR\n";
            if ( count($usdt_symols) > 0 ) {
                foreach ($usdt_symols as $key=>$symol) {
                    // echo 'key:'. $key;
                    // print_r($symol);
                    if ( isset($usdt_24hour[$symol['symbol']]) ) {
                        // 之前整理的全部資料比對
                        $usdt_symol_hour[] = array_merge($symol, $usdt_24hour[$symol['symbol']]);// 合併陣列
                    } else {
                        // 之前處理資料不存在重抓試試
                        $hour = $this->queryUsdtSymbol24Hour($symol['symbol']);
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
     * 查詢個人合約資產
     */
    public function getUsdtUserBalance()
    {
        // https://fapi.binance.com/fapi/v2/balance

        $method = 'GET';
        $uri = '/fapi/v2/balance';
        $params = [
            'timestamp' => round(microtime(true) * 1000),
        ];

        $data = $this->SendRestFApi($method, $uri, $params);
        if ( isset($data['code']) ) {
            return $data;
        }

        if ( count($data) >=1 ) {
            foreach ( $data as $k=>$balance ) {
                if ( $balance['asset'] == 'USDT' ) {
                    return $balance;
                }
            }
        }

        return $data;
    }

    public function queryUsdtSymbolKlines24Hour($symbol)
    {
        // https://fapi.binance.com/fapi/v1/klines?symbol=BTCUSDT&interval=1h&limit=2

        $method = 'GET';
        $uri = '/fapi/v1/klines';
        $params = [
            'symbol' => $symbol,
            'interval' => '1m',
            'limit' => (60 * 24) + 1,
        ];

        $datas = $this->SendGetRestFApi($method, $uri, $params);
        if ( isset($data['code']) ) {
            return $data;
        }

        $klinesData = [];
        $klinesData['24hk'] = $this->formatKlinesDatas(array_slice($datas, 0, 1441));
        $klinesData['3hk'] = $this->formatKlinesDatas(array_slice($datas, 0, 181));
        $klinesData['1hk'] = $this->formatKlinesDatas(array_slice($datas, 0, 61));

        return $klinesData;
    }

    public function formatKlinesDatas($datas)
    {
        echo '筆數', count($datas), "\n";
        $hour = [];
        // $hour['symbol'] = $symbol;
        $hour['openDate'] = '';
        $hour['open'] = 0;
        $hour['high'] = 0;
        $hour['high_k'] = 0;
        $hour['low'] = 0;
        $hour['low_k'] = 0;
        $hour['close'] = 0;
        $hour['closeDate'] = '';
        $hour['cdr'] = 0;
        if ( count($datas) >=1 ) {
            $hour['openDate'] = date('Y-m-d H:i:s', $datas[0][0] / 1000);
            $hour['open'] = $datas[0][1];
            $hour['high'] = $datas[0][2];
            $hour['low'] = $datas[0][3];    
            foreach ( $datas as $k=>$kline ) {
                // echo date('Y-m-d H:i:s', $kline[0] / 1000) . "\n";
                // $kline['openDate'] = date('Y-m-d H:i:s', $kline[0] / 1000);
                // $kline['open'] = $kline[2];
                // $kline['high'] = $kline[2];
                // $kline['low'] = $kline[3];
                // print_r($kline);
                if ( $kline[2] > $hour['high'] ){
                    $hour['high'] = $kline[2];
                    $hour['high_k'] = $k;
                }
                    
                if ( $kline[3] < $hour['low'] ){
                    $hour['low'] = $kline[3];
                    $hour['low_k'] = $k;
                }
                $hour['close'] = $kline[4];
                $hour['closeDate'] = date('Y-m-d H:i:s', $kline[0] / 1000);
            }
            // 2024-05-14 J的公式 CDR = (收盤 - 開盤) / 開盤
            $hour['cdr'] = ($hour['close'] - $hour['open']) / $hour['open'] * 100;
            // // CDR = (High - Low) / Open
            // if ($hour['open'] < $hour['close']) {
            //     // 漲幅
            //     // 涨幅CDR = ( High − Open ) / Open
            //     $hour['cdr'] = ($hour['high'] - $hour['open']) / $hour['open'];
            // } else {
            //     // 跌幅
            //     // 跌幅CDR= ( Open − Low ) / Open
            //     $hour['cdr'] = - ($hour['open'] - $hour['low']) / $hour['open'];
            // }
        }

        return $hour;
    }

    public function queryUsdtSymbolKlinesHour($symbol, $hour=1)
    {
        // https://fapi.binance.com/fapi/v1/klines?symbol=BTCUSDT&interval=1h&limit=2

        $method = 'GET';
        $uri = '/fapi/v1/klines';
        $params = [
            'symbol' => $symbol,
            'interval' => '1m',
            'limit' => (60 * $hour) + 1,
        ];

        $data = $this->SendGetRestFApi($method, $uri, $params);
        if ( isset($data['code']) ) {
            return $data;
        }
        // [
        //     [
        //       1499040000000,      // 开盘时间
        //       "0.01634790",       // 开盘价
        //       "0.80000000",       // 最高价
        //       "0.01575800",       // 最低价
        //       "0.01577100",       // 收盘价(当前K线未结束的即为最新价)
        //       "148976.11427815",  // 成交量
        //       1499644799999,      // 收盘时间
        //       "2434.19055334",    // 成交额
        //       308,                // 成交笔数
        //       "1756.87402397",    // 主动买入成交量
        //       "28.46694368",      // 主动买入成交额
        //       "17928899.62484339" // 请忽略该参数
        //     ]
        //   ]

        $hour = [];
        $hour['symbol'] = $symbol;
        $hour['openDate'] = '';
        $hour['open'] = 0;
        $hour['high'] = 0;
        $hour['high_k'] = 0;
        $hour['low'] = 0;
        $hour['low_k'] = 0;
        $hour['close'] = 0;
        $hour['closeDate'] = '';
        $hour['cdr'] = 0;
        if ( count($data) >=1 ) {
            $hour['openDate'] = date('Y-m-d H:i:s', $data[0][0] / 1000);
            $hour['open'] = $data[0][1];
            $hour['high'] = $data[0][2];
            $hour['low'] = $data[0][3];    
            foreach ( $data as $k=>$kline ) {
                // $kline['openDate'] = date('Y-m-d H:i:s', $kline[0] / 1000);
                // $kline['open'] = $kline[2];
                // $kline['high'] = $kline[2];
                // $kline['low'] = $kline[3];
                // print_r($kline);
                if ( $kline[2] > $hour['high'] ){
                    $hour['high'] = $kline[2];
                    $hour['high_k'] = $k;
                }
                    
                if ( $kline[3] < $hour['low'] ){
                    $hour['low'] = $kline[3];
                    $hour['low_k'] = $k;
                }
                $hour['close'] = $kline[4];
                $hour['closeDate'] = date('Y-m-d H:i:s', $kline[0] / 1000);
            }
            // 2024-05-14 J的公式 CDR = (收盤 - 開盤) / 開盤
            $hour['cdr'] = ($hour['close'] - $hour['open']) / $hour['open'] * 100;
            // // CDR = (High - Low) / Open
            // if ($hour['open'] < $hour['close']) {
            //     // 漲幅
            //     // 涨幅CDR = ( High − Open ) / Open
            //     $hour['cdr'] = ($hour['high'] - $hour['open']) / $hour['open'];
            // } else {
            //     // 跌幅
            //     // 跌幅CDR= ( Open − Low ) / Open
            //     $hour['cdr'] = - ($hour['open'] - $hour['low']) / $hour['open'];
            // }
        }

        return $hour;
    }

    public function queryUsdtSymbolKlines($symbol)
    {
        // https://fapi.binance.com/fapi/v1/klines?symbol=BTCUSDT&interval=5m&limit=2

        $method = 'GET';
        $uri = '/fapi/v1/klines';
        $params = [
            'symbol' => $symbol,
            'interval' => '5m',
            'limit' => 20 + 1,
        ];

        $data = $this->SendGetRestFApi($method, $uri, $params);
        if ( isset($data['code']) ) {
            return $data;
        }

        $closePrices = [];
        if ( count($data) >=1 ) {
            foreach ( $data as $k=>$kline ) {
                echo date('Y-m-d H:i:s', $kline[0] / 1000 + (8 * 60 * 60)), "\n";
                $closePrices[] = $kline[4];
            }
        }


        return $closePrices;
    }

    /**
     * 查詢USDT合約交易對價錢
     */
    public function queryUsdtSymbolPrice($symbol)
    {
        // https://fapi.binance.com/fapi/v1/ticker/price?symbol=BTCUSDT

        $method = 'GET';
        $uri = '/fapi/v1/ticker/price';
        $params = [
            'symbol' => $symbol,
        ];

        $data = $this->SendGetRestFApi($method, $uri, $params);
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
     * 查詢交易對掛單量
     */
    public function queryUsdtSymbolDepth($symbol)
    {
        // https://fapi.binance.com/fapi/v1/depth?symbol=BTCUSDT&limit=100

        $method = 'GET';
        $uri = '/fapi/v1/depth';
        $params = [
            'symbol' => $symbol,
            'limit' => 10,
        ];

        $data = $this->SendGetRestFApi($method, $uri, $params);
        if ( isset($data['code']) ) {
            return $data;
        }

        // print_r($data);
        $totalAmount = 0;
        $totalCount = 0;
        $averageAmount = 0;
        // bids,買單
        $bidsAmount = 0;
        $bidsCount = 0;
        $bidsAverageAmount = 0;
        if ( isset($data['bids']) ) {
            $bidsCount = count($data['bids']);
            foreach ($data['bids'] as $k=>$bids ) {
                $bidsAmount += $bids[0] * $bids[1];
                $totalAmount += $bids[0] * $bids[1];
            }
            $bidsAverageAmount = $bidsCount > 0 ? $bidsAmount / $bidsCount : 0;
        }

        // asks,賣單
        $asksAmount = 0;
        $asksCount = 0;
        $askAverageAmount = 0;
        if ( isset($data['asks']) ) {
            $asksCount = count($data['asks']);
            foreach ($data['asks'] as $k=>$asks ) {
                $asksAmount += $asks[0] * $asks[1];
                $totalAmount += $asks[0] * $asks[1];
            }
            $askAverageAmount = $asksCount > 0 ? $asksAmount / $asksCount : 0;
        }
        $totalCount = $bidsCount + $asksCount;
        $averageAmount = $totalCount > 0 ? $totalAmount / $totalCount : 0;

        return [
            'symbol' => $symbol,
            'bids_average_amount' => $bidsAverageAmount,
            'asks_average_amount' => $askAverageAmount,
            'average_amount' => $averageAmount,
        ];
    }

    /**
     * 查詢交易對掛成交單
     */
    public function queryUsdtSymbolTrades($symbol)
    {
        // https://fapi.binance.com/fapi/v1/trades?symbol=PHBUSDT&limit=100

        $method = 'GET';
        $uri = '/fapi/v1/trades';
        $params = [
            'symbol' => $symbol,
            'limit' => 1000,
        ];

        $data = $this->SendGetRestFApi($method, $uri, $params);
        if ( isset($data['code']) ) {
            return $data;
        }
        // print_r($data);

        $amount = 0;
        $totalAmount = 0;
        $totalQty = 0;
        $totalAmountQty = 0;
        $totalCount = 0;
        $averageAmount = 0;
        $averageQty = 0;
        $averageAmountQty = 0;
        if ( count($data) >= 1 ) {
            $totalCount = count($data);
            // $amount = $data['0']['price'];//
            foreach ($data as $k=>$trade ) {
                // $totalAmount += $trade['price'];
                // $totalQty += $trade['qty'];
                $totalAmountQty += $trade['quoteQty'];
            }
            // $averageAmount = $totalAmount / $totalCount;
            // $averageQty = $totalQty / $totalCount;
            // $averageAmountQty = $totalQty / $totalCount;
        }

        return [
            'symbol' => $symbol,
            'totalCount' => $totalCount,
            // 'average_amount' => $averageAmount,
            // 'totalAmount' => $totalAmount,
            // 'totalQty' => $totalQty,
            'totalAmountQty' => $totalAmountQty,
            // 'averageAmount' => $averageAmount,
            // 'averageQty' => $averageQty,
            // 'averageAmountQty' => $averageAmountQty,
        ];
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

    /**
     * 整理「市價合約訂單」資料
     */
    public function tidyMarketOrderApiData()
    {
        $this->FOrderData = [
            'symbol' => $this->Symbol,                      // 交易對：幣種
            'side' => $this->Side,                          // BUY：多，SELL：空
            'type' => 'MARKET',                             // MARKET：市價，LIMIT：限價
            'quantity' => $this->Quantity,                  // 訂單數
            // 'price' => $this->Price,                        // 訂單價格
            // 'timeinforce' => 'GTC',                         // GTC，IOC，FOK，GTX，GTD 參考：https://binance-docs.github.io/apidocs/futures/cn/#api
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->FOrderData;
    }

    /**
     * 整理「限價合約訂單」資料
     */
    public function tidyLimitOrderApiData()
    {
        $this->FOrderData = [
            'symbol' => $this->Symbol,                      // 交易對：幣種
            'side' => $this->Side,                          // BUY：多，SELL：空
            'type' => 'LIMIT',                             // MARKET：市價，LIMIT：限價
            'quantity' => $this->Quantity,                  // 訂單數
            'price' => $this->Price,                        // 訂單價格
            'timeinforce' => 'GTC',                         // GTC，IOC，FOK，GTX，GTD 參考：https://binance-docs.github.io/apidocs/futures/cn/#api
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->FOrderData;
    }

    /**
     * 設定(下單)「合約訂單」
     */
    public function sendUsdtOrder()
    {
        // https://fapi.binance.com/fapi/v1/order
        $method = 'POST';
        $uri = '/fapi/v1/order';
        $params = $this->FOrderData;

        return $this->SendRestFApi($method, $uri, $params);
    }

    /**
     * 
     * float $avgPrice=平均價錢
     * float $executedQty=成交數量
     * float $cumQuote=訂單價值
     */
    public function tidStopProfitData($avgPrice, $executedQty, $cumQuote)
    {
        $this->setQuantity($executedQty);
        // 基底1%運算
        $base_1 = $cumQuote / $this->Leverage / 100;// 1%獲利 = 訂單總價值 / 槓桿 / 100(取1%)
        // x = (a - b) * q
        $profit_1 = $base_1 / $executedQty;// 每單位需要獲利
        if ($this->Side == 'SELL') {
            // 做空     
            $this->PriceHigh = $avgPrice + ( $profit_1 * $this->Stop );
            $this->PriceLow = $avgPrice - ( $profit_1 * $this->Profit );
        } else {
            // 做多
            $this->PriceHigh = $avgPrice + ( $profit_1 * $this->Profit );
            $this->PriceLow = $avgPrice - ( $profit_1 * $this->Stop );
        }

        return [
            'Price' => $this->Price,
            'Quantity' => $this->Quantity,
            'MarginType' => $this->MarginType,
            'Leverage' => $this->Leverage,
            'Value' => $this->Value,

            'Base_1' => $base_1,
            'Profit_1' => $profit_1,
            'Stop' => $this->Stop,
            'Profit' => $this->Profit,
            'PriceHigh' => $this->PriceHigh,
            'PriceLow' => $this->PriceLow,
        ];
    }

    // 幣安止損止盈的價錢規則，要參考交易對info filters 中 PRICE_FILTER 的 tickSize
    public function formatPriceTickSize($price, $tickSize)
    {
        // 计算价格与tickSize的倍数
        $multiplier = 1 / $tickSize;
        // 四舍五入价格到最近的tickSize
        $adjustedPrice = round($price * $multiplier) / $multiplier;

        return $adjustedPrice;
    }

    public function tidyProfitMarketOrderApiData($orderId, $tickSize)
    {
        // {
        //     "symbol": "SOLUSDT",
        //     "side": "SELL",
        //     "type": "TAKE_PROFIT",
        //     "quantity": 1,
        //     "stopPrice": "188.3206",  // 止盈触发价格
        //     "price": "188.3206",  // 止盈执行价格
        //     "timestamp": <current_timestamp>
        //   }
        $strId = sprintf('ProfitForId%s_', $orderId);
        $str = Str::random(36 - strlen($strId));

        $this->FProfitData = [
            'newClientOrderId' => $strId . $str,
            'symbol' => $this->Symbol,                          // 交易對：幣種
            'side' => ($this->Side == 'SELL')? 'BUY' : 'SELL',  // BUY：多，SELL：空
            'type' => 'TAKE_PROFIT',                            // TAKE_PROFIT: 止盈限價單, TAKE_PROFIT_MARKET: 止盈市價單
            // 'type' => 'TAKE_PROFIT_MARKET',                     // TAKE_PROFIT: 止盈限價單, TAKE_PROFIT_MARKET: 止盈市價單
            'quantity' => $this->Quantity,                      // 訂單數
            'price' => ($this->Side == 'SELL')? $this->PriceLow : $this->PriceHigh,// 设置止损价格
            'stopPrice' => ($this->Side == 'SELL')? $this->PriceLow : $this->PriceHigh,// 设置止损价格
            // 'reduceOnly' => false,// true, false; 非双开模式下默认false；双开模式下不接受此参数； 使用closePosition不支持此参数。
            // 'closeposition' => 1,// true, false；触发后全部平仓，仅支持STOP_MARKET和TAKE_PROFIT_MARKET；不与quantity合用；自带只平仓效果，不与reduceOnly 合用
            // 'workingType' => 'MARK_PRICE',
            // 'timeInForce' => 'GTE_GTC',
            'timeInForce' => 'GTC',
            'timestamp' => round(microtime(true) * 1000),
        ];
        // 小數點線位處理
        // $priceKey = "%0." . $this->PricePrecision . "f";
        // $this->FProfitData['price'] = sprintf($priceKey, $this->FProfitData['price']);// 浮點數正規劃，避免資料庫塞不下
        // $this->FProfitData['stopPrice'] = sprintf($priceKey, $this->FProfitData['stopPrice']);// 浮點數正規劃，避免資料庫塞不下
        // 格式化
        $this->FProfitData['price'] = $this->formatPriceTickSize($this->FProfitData['price'], $tickSize);
        $this->FProfitData['stopPrice'] = $this->formatPriceTickSize($this->FProfitData['stopPrice'], $tickSize);
        // 數量小數點
        $quantityKey = "%0." . $this->QuantityPrecision . "f";
        $this->FProfitData['quantity'] = sprintf($quantityKey, $this->FProfitData['quantity']);// 浮點數正規劃，避免資料庫塞不下

        return $this->FProfitData;
    }

    /**
     * 設定(下單)「止盈合約訂單」
     */
    public function sendUsdtProfit()
    {
        // https://fapi.binance.com/fapi/v1/order
        $method = 'POST';
        $uri = '/fapi/v1/order';
        $params = $this->FProfitData;

        return $this->SendRestFApi($method, $uri, $params);
    }

    public function tidyStorMarketOrderApiData($orderId, $tickSize)
    {
        $strId = sprintf('StorForId%s_', $orderId);
        $str = Str::random(36 - strlen($strId));

        $this->FStopData = [
            'newClientOrderId' => $strId . $str,
            'symbol' => $this->Symbol,                          // 交易對：幣種
            'side' => ($this->Side == 'SELL')? 'BUY' : 'SELL',  // BUY：多，SELL：空
            'type' => 'STOP',                                   // STOP: 止損限價單, STOP_MARKET: 止損市價單
            // 'type' => 'STOP_MARKET',                            // STOP: 止損限價單, STOP_MARKET: 止損市價單
            'quantity' => $this->Quantity,                      // 訂單數
            'price' => ($this->Side == 'SELL')? $this->PriceHigh : $this->PriceLow,// 设置止损价格
            'stopPrice' => ($this->Side == 'SELL')? $this->PriceHigh : $this->PriceLow,// 设置止损价格
            // 'reduceOnly' => false,// true, false; 非双开模式下默认false；双开模式下不接受此参数； 使用closePosition不支持此参数。
            // 'closeposition' => true,// true, false；触发后全部平仓，仅支持STOP_MARKET和TAKE_PROFIT_MARKET；不与quantity合用；自带只平仓效果，不与reduceOnly 合用
            // 'workingType' => 'MARK_PRICE',
            // 'timeInForce' => 'GTE_GTC',
            'timeInForce' => 'GTC',
            'timestamp' => round(microtime(true) * 1000),
        ];
        // 小數點線位處理
        // $priceKey = "%0." . $this->PricePrecision . "f";
        // $this->FStopData['price'] = sprintf($priceKey, $this->FStopData['price']);// 浮點數正規劃，避免資料庫塞不下
        // $this->FStopData['stopPrice'] = sprintf($priceKey, $this->FStopData['stopPrice']);// 浮點數正規劃，避免資料庫塞不下
        // 格式化
        $this->FStopData['price'] = $this->formatPriceTickSize($this->FStopData['price'], $tickSize);
        $this->FStopData['stopPrice'] = $this->formatPriceTickSize($this->FStopData['stopPrice'], $tickSize);
        // 數量小數點
        $quantityKey = "%0." . $this->QuantityPrecision . "f";
        $this->FStopData['quantity'] = sprintf($quantityKey, $this->FStopData['quantity']);// 浮點數正規劃，避免資料庫塞不下

        return $this->FStopData;
    }

    /**
     * 設定(下單)「止損合約訂單」
     */
    public function sendUsdtStop()
    {
        // https://fapi.binance.com/fapi/v1/order
        $method = 'POST';
        $uri = '/fapi/v1/order';
        $params = $this->FStopData;

        return $this->SendRestFApi($method, $uri, $params);
    }

    /**
     * 查詢全部「合約訂單」
     */
    public function queryUsdtOrderAll()
    {
        // https://fapi.binance.com/fapi/v1/allOrders
        $method = 'GET';
        $uri = '/fapi/v1/allOrders';
        $params = [
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestFApi($method, $uri, $params);
    }

    public function queryUsdtOpenOrderAll()
    {
        // https://fapi.binance.com/fapi/v1/openOrders
        $method = 'GET';
        $uri = '/fapi/v1/openOrders';
        $params = [
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestFApi($method, $uri, $params);
    }

    public function queryUsdtOpenOrder($symbol)
    {
        // https://fapi.binance.com/fapi/v1/openOrders
        $method = 'GET';
        $uri = '/fapi/v1/openOrders';
        $params = [
            'symbol' => $symbol,
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestFApi($method, $uri, $params);
    }

    public function queryUsdtRiskOrderAll()
    {
        // https://fapi.binance.com/fapi/v2/positionRisk
        $method = 'GET';
        $uri = '/fapi/v2/positionRisk';
        $params = [
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestFApi($method, $uri, $params);
    }

    public function queryUsdtRiskOrder($symbol)
    {
        // https://fapi.binance.com/fapi/v2/positionRisk
        $method = 'GET';
        $uri = '/fapi/v2/positionRisk';
        $params = [
            'symbol' => $symbol,
            'timestamp' => round(microtime(true) * 1000),
        ];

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
            'symbol' => $symbol,
            'orderid' => $orderId,
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestFApi($method, $uri, $params);
    }

    /**
     * 反向取消成立訂單
     */
    public function closeUsdtOrder($symbol, $orderId, $profitId, $stopId)
    {
        $order = $this->queryUsdtOrder($symbol, $orderId);
        $profit = $this->queryUsdtOrder($symbol, $profitId);
        $stop = $this->queryUsdtOrder($symbol, $stopId);
        if (
            isset($order['status']) && $order['status'] == 'FILLED' &&
            isset($profit['status']) && $profit['status'] == 'NEW' &&
            isset($stop['status']) && $stop['status'] == 'NEW'
        ) {
            $delProfit = $this->deleteUsdtOrder($profit['symbol'], $profit['orderId']);
            $delStop = $this->deleteUsdtOrder($stop['symbol'], $stop['orderId']);
            // https://fapi.binance.com/fapi/v1/order
            $method = 'POST';
            $uri = '/fapi/v1/order';
            $params = [
                'symbol' => $order['symbol'],
                'side' => ( $order['side'] == 'BUY' )? 'SELL' : 'BUY',
                'type' => 'MARKET',
                'quantity' => $order['executedQty'],
                'timestamp' => round(microtime(true) * 1000),
            ];

            unset($stop);
            unset($profit);
            unset($order);
            
            $closeOrder = $this->SendRestFApi($method, $uri, $params);

            return [
                'order' => $closeOrder,
                'profit' => $delProfit,
                'stop' => $delStop,
            ];
        }

        return $order;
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

    public function queryUsdtUserTrades($symbol)
    {
        // https://fapi.binance.com/fapi/v1/userTrades
        $method = 'GET';
        $uri = '/fapi/v1/userTrades';
        $params = [
            'symbol' => $symbol,
            'timestamp' => round(microtime(true) * 1000),
        ];

        return $this->SendRestFApi($method, $uri, $params);
    }

    /**
     * 發送「合約Rest Api」
     */
    private function SendGetRestFApi($method, $uri, $params)
    {
        try {
            $response = $this->FApiClient->request($method, $uri, [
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

    /**
     * 發送「合約Rest Api」
     */
    private function SendRestFApi($method, $uri, $params)
    {
        try {
            if ($method == 'GET') {
                $query = http_build_query($params, '', '&');
                $signature = hash_hmac('sha256', $query, $this->FApiSecretKey);
                $params['signature'] = $signature;
            } else {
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
