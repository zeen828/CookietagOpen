<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// 自訂幣安api
use App\Libraries\USDT\BinanceApi;

class TestCron extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan test:cron
     *
     * @var string
     */
    protected $signature = 'test:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '測試排程';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info($this->description);

        $binance = new BinanceApi();
        // print_r($binance);

        $binance->setBinanceApiSymbol('BTCUSDT');

        $binance->getBinanceApiKLineData();

        $this->info('結束.');
    }
}
