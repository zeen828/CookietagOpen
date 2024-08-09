<?php

namespace App\Libraries\Binance;

use App\Libraries\Binance\BinanceFApi;
// Model
use App\Models\Crypto\CryptoSupervisionOne;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;

class SupervisionUSDTStrategy extends BinanceFApi
{
    public function __construct()
    {
        parent::__construct();
        $this->Debug = env('BINANCE_DEBUG', true);
    }

    // 查詢Model監控條件
    public function QueryModelSupervision()
    {
        $Models = CryptoSupervisionOne::where('status' , '=', true)->get();

        return $Models;
    }

    // 獲得選折目標K線資料
    public function GetSwitchReferKlineData($refer, $symbol, $target)
    {
        $data = [
            'price' => 0,
            'buy_' => 0,
            'sell_' => 0,
        ];

        // 幣種K線查詢
        switch ( $refer ) {
            case '1d':
                // 使用一日K資料
                $klines = $this->queryUsdtSymbol1DayKlines($symbol, $target);
                break;
            case '1h':
                // 使用一小時K資料
                $klines = $this->queryUsdtSymbol1HourKlines($symbol, $target);
                break;
            case '10m':
                // 使用三十分鐘K資料
                $klines = $this->queryUsdtSymbol30MinuteKlines($symbol, $target);
                break;
            case '5m':
                // 使用五分鐘K資料
                $klines = $this->queryUsdtSymbol5MinuteKlines($symbol, $target);
                break;
            case '1m':
            default:
                // 使用一分鐘K資料
                $klines = $this->queryUsdtSymbol1MinuteKlines($symbol, $target);
                break;
        }

        // 整理資料
        if ( count($klines) > 0) {

                // 取得第一筆資料(最高/最低)
                $firstK = reset($klines);
                // print_r($firstK);
                $s_high = $firstK[2];// 最高價
                $s_low = $firstK[3];// 最低價

                // 取得最後一筆資料(最低/最高｜收盤)
                $lastK = end($klines);
                // print_r($lastK);
                $e_high = $lastK[2];// 最高價
                $e_low = $lastK[3];// 最低價
                $price = $lastK[4];// 收盤價(現價)

                $buy = $e_high - $s_low;// 插針多
                $sell = $s_high - $e_low;// 插針空

        }

        return $klines;
    }
}
