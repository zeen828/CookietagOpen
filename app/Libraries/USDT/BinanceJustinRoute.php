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

class BinanceJustinRoute
{
    /**
     * 判斷用設定
     * 
     * @var array
     */
    protected $Conf;

    /**
     * 幣安Api網址
     *
     * @var string
     */
    protected $BaseUri = 'https://api.binance.com';

    /**
     * 目標ID
     * 
     * @var string
     */
    protected $TargetId;

    /**
     * 交易對（幣種）
     * 
     * @var string
     */
    protected $Symbol = 'BTCUSDT';

    protected $CDR = 0;
    protected $Price = 0;
    protected $DayHigh = 0;
    protected $DayLow = 0;
    protected $YearHigh = 0;
    protected $YearLow = 99999999.9;

    protected $one_val = 0;
    protected $one_term = false;
    protected $two_val = 0;
    protected $two_term = false;
    protected $three_val = 0;
    protected $three_term = false;
    
    protected $contract = false;// 購買合約

    public function __construct()
    {
        // $this->conf = config('binance');
    }

    public function setBinanceBaseUri($baseUri)
    {
        $this->BaseUri = $baseUri;
    }

    public function setTargetId($target_id)
    {
        $this->TargetId = $target_id;
    }

    public function setSymbol($symbol)
    {
        $this->Symbol = $symbol;
    }

    // 1.取得交易對
    public function getData()
    {
        return true;
    }

    // 2.交易對年最高最低
    public function runYear()
    {
        // https://api.binance.com/api/v3/klines?symbol=BTCUSDT&interval=3m&limit=4
        $client = new Client(['base_uri' => $this->BaseUri]);
        $response = $client->request('GET', '/api/v3/klines', [
            'query' => [
                'symbol' => $this->Symbol,
                'interval' => '3m',
                'limit' => 4,
            ]
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        foreach ($data as $kLine) {
            if( $this->YearHigh < $kLine[2] )
                $this->YearHigh = $kLine[2];// 高點
            if( $this->YearLow > $kLine[3] )
                $this->YearLow = $kLine[3];// 低點
        }

        // return true;
        return [
            'year_high' => $this->YearHigh,
            'year_low' => $this->YearLow,
        ];
    }

    // 3.交易對日最高最低
    public function runDay()
    {
        // https://api.binance.com/api/v3/ticker/24hr?symbol=BTCUSDT
        $client = new Client(['base_uri' => $this->BaseUri]);
        $response = $client->request('GET', '/api/v3/ticker/24hr', [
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

    // 4.條件是否滿足
    public function routeJustin()
    {
        // 條件一：CDR(現階段漲幅)>40%
        if( $this->CDR > 40 )
            $one = true;
        else
            $one = false;

        // 條件二：DH(24小時最大值)/ DL(24小時最小值)>50%
        if( ($this->DayHigh / $this->DayLow) > 50 )
            $two = true;
        else
            $two = false;
        
        // 條件三：YH(一年內最大值)/ CN(現階段數值)> 90%
        if( ($this->YearHigh / $this->Price) > 90 )
            $three = true;
        else
            $three = false;
        
        if( $one == true && $two == true && $three == true )
            return true;
        else
            return false;
    }

    /**
     * 合約購買
     */
}
