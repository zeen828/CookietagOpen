<?php

namespace App\Http\Controllers\Btcs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
//
use GuzzleHttp\Client;

class BinanceController extends Controller
{
    //
    public function ApiBtcUsdt(Request $request)
    {
        $data = [];
        $data['title'] = 'Binance Api';
        $data['message'] = 'Api Btc';
        $data['code'] = $request->get('code', env('BANK_CODE', 'will'));

        // $client = new Client(['base_uri' => 'https://api.binance.com']);

        // $response = $client->get('/api/v3/klines', [
        //     'query' => [
        //         'symbol' => 'BTCUSDT',
        //         'interval' => '1d',  // 1天的 K 線數據
        //         'limit' => 30  // 只取得最近一天的數據
        //     ]
        // ]);


        // $data['api'] = json_decode($response->getBody(), true);

        // 回傳資料
        // (
        //     [0] => 1694908800000         // 開盤時間
        //     [1] => 26559.67000000        // 開盤價
        //     [2] => 26623.25000000        // 高價
        //     [3] => 26399.00000000        // 低價
        //     [4] => 26527.51000000        // 收盤價
        //     [5] => 12998.10277000        // 音量
        //     [6] => 1694995199999         // 收盤時間
        //     [7] => 344703727.56010710    // 報假資產量
        //     [8] => 476775                // 交易數量
        //     [9] => 6359.89459000         // Taker 買入基礎資產數量
        //     [10] => 168675580.01646300   // Taker 買入報價資產量
        //     [11] => 0                    // 未使用
        // )

        // print_r($data);
        return view('vue.btc.binance.api_btcusdt', $data);
        // return view('openai.list', compact('data'));
    }
}
