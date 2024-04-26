<?php

namespace App\Libraries\Binance;

// Cache
use Illuminate\Support\Facades\Cache;
// http
use GuzzleHttp\Client;
// 時間
use Carbon\Carbon;

class BinanceFApi
{
    protected $BaseUri = 'https://fapi.binance.com';
    protected $Client;
    protected $ApiKey;
    protected $SecretKey;

    public function __construct()
    {
        $this->conf = config('binance');
        $this->ApiKey = env('BINANCE_ORDER_API_KEY', '');
        $this->SecretKey = env('BINANCE_ORDER_SECRET_KEY', '');
        $this->Client = new Client(['base_uri' => $this->BaseUri]);
    }

    public function getUsdtSymbolsInfo()
    {
        // https://fapi.binance.com/fapi/v1/exchangeInfo

        $redis_key = 'binance_usdt_symbols_info';
        Cache::pull($redis_key);// 清除
        if (Cache::has($redis_key)) {
            // echo '取緩存';
            $binance_symbols = Cache::get($redis_key);
        } else {
            // echo '取Api';
            $response = $this->Client->request('GET', '/fapi/v1/exchangeInfo');

            $data = json_decode($response->getBody()->getContents(), true);
            // print_r($data);
            echo count($data['symbols']);// 312
            exit();

            // 黑名單
            $blacklist = [];

            $usdtPairs = [];
            foreach ($data['symbols'] as $symbol) {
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
            $binance_symbols = $usdtPairs;
        }

        return $binance_symbols;
    }
}
