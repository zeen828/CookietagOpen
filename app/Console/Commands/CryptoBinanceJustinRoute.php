<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// 時間
use Carbon\Carbon;
// 自訂幣安api
use App\Libraries\USDT\BinanceJustinRoute;

class CryptoBinanceJustinRoute extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:justin-route
     *
     * @var string
     */
    protected $signature = 'crypto-binance:justin-route';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安：Justin策略';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info($this->description . '：開始');

        $now = Carbon::now()->tz('Asia/Taipei');
        $time = $now->format('H:i:s');
        $this->info($now);
        $this->info($time);

        // 取得目標貨幣
        $records = CryptoTarget::where('start_time', '<=', $time)->where('end_time', '>', $time)->where('status' , '=', true)->get();
        // print_r($records);
        if ($records->isNotEmpty()) {
            echo '有資料';
            // 老闆策略開始
            $justinRoute = new BinanceJustinRoute();
            foreach ($records as $key=>$target) {
                // print_r($target);
                $justinRoute->setTargetId($target->id);
                $justinRoute->setSymbol($target->crypto);
                $year = $justinRoute->runYear();
                print_r($year);
                $day = $justinRoute->runDay();
                print_r($day);
                // $justinRoute->routeJustin();
                print_r($justinRoute);

            }
        }

        $this->info($this->description . '：結束');
    }
}
