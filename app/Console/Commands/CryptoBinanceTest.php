<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// Redis
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;
// 自訂幣安api
use App\Libraries\USDT\BinanceJustinRoute;
use App\Libraries\USDT\BinanceApiOrder;
use App\Libraries\Binance\JustinStrategy;

class CryptoBinanceTest extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:test
     *
     * @var string
     */
    protected $signature = 'crypto-binance:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安：測試區';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);

        $this->message($this->description . '：開始');

        // 基礎資料預設
        $debug = env('BINANCE_DEBUG', true);// 除錯

        // 老闆策略開始
        $justinRoute = new BinanceJustinRoute();
        $binance = new BinanceApiOrder();
        $justinStrategy = new JustinStrategy();

        // $a = $justinStrategy->getSpot24HourAll();
        // print_r($a);

        // 查ＣＤＲ
        // $a = $justinStrategy->querySpot24Hour('ETHFIUSDT');
        // print_r($a);
        // exit();

        // $SpotPairs = $justinStrategy->getSpotSymbolsInfo();
        // print_r($SpotPairs);
        // $UsdtPairs = $justinStrategy->getUsdtSymbolsInfo();
        // print_r($UsdtPairs);
        $UsdtPairs = $justinStrategy->getUsdtSymbols24HourInfo();
        print_r($UsdtPairs);
        exit();

        $this->message($this->description . '：結束');
    }

    // 自訂輸出，為了在Controller跑時不用刪除輸出
    protected function message($message)
    {
        $this->info(sprintf('[UTC:%s]%s', date('Y-m-d H:i:s'), $message));
    }
}
