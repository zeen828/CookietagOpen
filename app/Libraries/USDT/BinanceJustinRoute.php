<?php

namespace App\Libraries\USDT;

// Redis
// use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;
// http
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
// 時間
use Carbon\Carbon;

class BinanceJustinRoute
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
    protected $BaseUri = 'https://api.binance.com';

    /**
     * GuzzleHttp用戶端
     * 
     * @var Object
     */
    protected $Client;

    /**
     * 目標ID
     * 
     * @var int
     */
    protected $TargetId;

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

    protected $MinQty = 1;// 最小單位

    protected $ReferCDR = 0;
    protected $CDR = 0;
    protected $Price = 0;
    protected $DayHigh = 0;
    protected $DayLow = 0;
    protected $MonthHigh = 0;
    protected $MonthLow = 99999999.9;
    protected $YearHigh = 0;
    protected $YearLow = 99999999.9;

    protected $One = 40;    
    protected $OneVal = 0;
    protected $OneTerm = false;
    protected $Two = 50;
    protected $TwoVal = 0;
    protected $TwoTerm = false;
    protected $Three = 90;
    protected $ThreeVal = 0;
    protected $ThreeTerm = false;
    protected $Four = 30;
    protected $FourVal = 0;
    protected $FourTerm = false;
    
    protected $Contract = false;// 購買合約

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
        $this->Client = new Client(['base_uri' => $this->BaseUri]);
    }

    public function setBinanceBaseUri($base_uri)
    {
        $this->BaseUri = $base_uri;
        $this->Client = new Client(['base_uri' => $this->BaseUri]);
    }

    public function setTargetId($target_id)
    {
        $this->TargetId = $target_id;
    }

    public function setSymbol($symbol)
    {
        $this->Symbol = $symbol;
    }

    public function setQuantity($quantity)
    {
        $this->Quantity = $quantity;
    }

    public function setMinQty($min_qty)
    {
        $this->MinQty = $min_qty;
    }

    public function setOne($one)
    {
        $this->One = $one;
    }

    public function setTwo($two)
    {
        $this->Two = $two;
    }

    public function setThree($three)
    {
        $this->Three = $three;
    }

    public function setFour($Four)
    {
        $this->Four = $Four;
    }

    /**
     * 獲取參考幣的24H的資料
     */
    public function getReferCdr($crypto)
    {
        // https://api.binance.com/api/v3/ticker/24hr?symbol=BTCUSDT
        // $client = new Client(['base_uri' => $this->BaseUri]);
        $response = $this->Client->request('GET', '/api/v3/ticker/24hr', [
            'query' => [
                'symbol' => $crypto,
            ],
        ]);
    
        $data = json_decode($response->getBody()->getContents(), true);
        // print_r($data);

        $this->ReferCDR = $data['priceChangePercent'];// priceChangePercent：24小时内的价格变动百分比。

        // return true;
        return [
            'crypto' => $crypto,
            'refer_cdr' => $this->ReferCDR,
        ];
    }

    /**
     * 特殊處理，獲取所有交易對資訊
     */
    public function getApiUsdtInfo()
    {
        // https://api.binance.com/api/v3/exchangeInfo
        // $client = new Client(['base_uri' => $this->BaseUri]);

        $redis_key = 'binance_exchange_info';
        // Cache::pull($redis_key);// 清除
        if (Cache::has($redis_key)) {
            // echo '取緩存';
            $binanceData = Cache::get($redis_key);
        } else {
            // echo '取Api';
            // 串幣安Api
            $response = $this->Client->request('GET', '/api/v3/exchangeInfo');

            $data = json_decode($response->getBody()->getContents(), true);
            // print_r($data);

            // $usdtPairs = collect($data['symbols'])->where('quoteAsset', 'USDT')->pluck('symbol')->all();
            // print_r($usdtPairs);

            // 黑名單
            $blacklist = ['AMPUSDT', 'AKROUSDT', 'ETHFIUSDT', 'REIUSDT', 'MOBUSDT'];

            $usdtPairs = [];
            foreach ($data['symbols'] as $symbol) {
                // 只收集USDT相關的，並且有在交易的
                // if ( $symbol['symbol'] == 'SOLUSDT' ) {
                    // print_r($symbol);
                    // exit();
                if ( $symbol['quoteAsset'] == 'USDT' && $symbol['status'] == 'TRADING' && !in_array($symbol['symbol'], $blacklist) ) {
                    $tmp = [
                        'symbol' => $symbol['symbol'],
                        'baseAsset' => $symbol['baseAsset'],
                        'minQty' => $this->MinQty,
                    ];
                    // 收集幣安最小單位資料,(2024/03/27:算不出來沒必要整理)
                    // foreach ($symbol['filters'] as $filter) {
                    //     if ($filter['filterType'] === 'LOT_SIZE') {
                    //         $tmp['minQty'] = $filter['minQty'];
                    //         continue;
                    //     }
                    // }
                    $usdtPairs[] = $tmp;
                }
            }
            // print_r($usdtPairs);
    
            Cache::put($redis_key, $usdtPairs, 60 * 60);// 更新緩存一小時
            $binanceData = $usdtPairs;
        }

        return $binanceData;
    }

    /**
     * 獲取的24H的資料
     */
    public function runDay()
    {
        // https://api.binance.com/api/v3/ticker/24hr?symbol=BTCUSDT
        // $client = new Client(['base_uri' => $this->BaseUri]);
        $response = $this->Client->request('GET', '/api/v3/ticker/24hr', [
            'query' => [
                'symbol' => $this->Symbol,
            ],
        ]);
    
        $data = json_decode($response->getBody()->getContents(), true);
        // print_r($data);

        $this->CDR = $data['priceChangePercent'];// priceChangePercent：24小时内的价格变动百分比。
        $this->Price = $data['lastPrice'];// lastPrice：最新成交价格。
        $this->DayHigh = $data['highPrice'];// highPrice：24小时内的最高价格。
        $this->DayLow = $data['lowPrice'];// lowPrice：24小时内的最低价格。

        // return true;
        return [
            'cdr' => $this->CDR,
            'price' => $this->Price,
            'day_high' => $this->DayHigh,
            'day_low' => $this->DayLow,
        ];
    }

    /**
     * 獲取三個月資料(copy年的)
     */
    public function run3Month()
    {
        // https://api.binance.com/api/v3/klines?symbol=BTCUSDT&interval=3m&limit=4
        // *想用1個月的去跑但是1M會被誤會成1分鐘1m，只能用天或周去處理
        // https://api.binance.com/api/v3/klines?symbol=SOLUSDT&interval=1d&limit=365
        // https://api.binance.com/api/v3/klines?symbol=SOLUSDT&interval=1w&limit=52
        // $client = new Client(['base_uri' => $this->BaseUri]);
        $response = $this->Client->request('GET', '/api/v3/klines', [
            'query' => [
                'symbol' => $this->Symbol,
                // 週
                'interval' => '1w',
                'limit' => 12,
            ]
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        foreach ($data as $kLine) {
            if ( $this->MonthHigh < $kLine[2] ) {
                $this->MonthHigh = $kLine[2];// 高點
                $this->YearHigh = $kLine[2];// 高點
            }
            if ( $this->MonthLow > $kLine[3] ) {
                $this->MonthLow = $kLine[3];// 低點
                $this->YearLow = $kLine[3];// 低點
            }
        }
    
        // return true;
        return [
            'month_high' => $this->MonthHigh,
            'month_low' => $this->MonthLow,

            'year_high' => $this->YearHigh,
            'year_low' => $this->YearLow,
        ];
    }

    /**
     * 獲取年份資料
     */
    public function runYear()
    {
        // https://api.binance.com/api/v3/klines?symbol=BTCUSDT&interval=3m&limit=4
        // *想用1個月的去跑但是1M會被誤會成1分鐘1m，只能用天或周去處理
        // https://api.binance.com/api/v3/klines?symbol=SOLUSDT&interval=1d&limit=365
        // https://api.binance.com/api/v3/klines?symbol=SOLUSDT&interval=1w&limit=52
        // $client = new Client(['base_uri' => $this->BaseUri]);
        $response = $this->Client->request('GET', '/api/v3/klines', [
            'query' => [
                'symbol' => $this->Symbol,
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

    /**
     * Justin策略資料運算
     */
    public function runJustin()
    {
        // 條件一：CDR(現階段漲幅)>40%
        $this->OneVal = $this->CDR;
        $this->OneTerm = $this->OneVal > $this->One;

        // 條件二：DH(24小時最大值) / DL(24小時最小值) > 50%
        // $this->TwoVal = ( ($this->DayHigh / $this->DayLow) -1 ) * 100;
        $this->TwoVal = ( ( $this->DayHigh - $this->DayLow ) / $this->DayLow ) * 100;// 轉換％不用-1公式跟舊的不一樣
        $this->TwoVal = sprintf("%.3f" , $this->TwoVal);// 浮點數正規劃，避免資料庫塞不下
        $this->TwoTerm = $this->TwoVal > $this->Two;

        // 條件三：YH(一年內最大值) / CN(現階段數值) > 90%
        // $this->ThreeVal = ( ($this->YearHigh / $this->Price) -1 ) * 100;
        $this->ThreeVal = ( $this->Price / $this->YearHigh ) * 100;// 轉換％不用-1公式跟舊的不一樣
        $this->ThreeVal = sprintf("%.3f" , $this->ThreeVal);// 浮點數正規劃，避免資料庫塞不下
        $this->ThreeTerm = $this->ThreeVal > $this->Three;

        return [
            'one_val' => $this->OneVal,
            'one_term' => $this->OneTerm,
            'two_val' => $this->TwoVal,
            'two_term' => $this->TwoTerm,
            'three_val' => $this->ThreeVal,
            'three_term' => $this->ThreeTerm,
        ];
    }

    public function runJustinFour()
    {
        $response = $this->Client->request('GET', '/api/v3/klines', [
            'query' => [
                'symbol' => $this->Symbol,
                // 小時，三天
                'interval' => '1h',
                'limit' => 24 * 3,
            ]
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        foreach ($data as $kLine) {
            print_r($kLine);
            // if( $this->YearHigh < $kLine[2] )
            //     $this->YearHigh = $kLine[2];// 高點
            // if( $this->YearLow > $kLine[3] )
            //     $this->YearLow = $kLine[3];// 低點
        }

        return [];
    }
}
