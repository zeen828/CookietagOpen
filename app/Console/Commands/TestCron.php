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
        $string = 'test string';
        $verbositys = [
            '0' => null,
            '1' => 'VERBOSITY_NORMAL',
            '2' => 'VERBOSITY_VERBOSE',
            '3' => 'VERBOSITY_VERY_VERBOSE',
            '4' => 'VERBOSITY_DEBUG',
        ];
        $this->info($string, $verbositys['1']);// 深綠字
        $this->line($string, $style = null, $verbosity = null);// 亮綠字
        $this->comment($string, $verbosity = null);// 黃字
        $this->question($string, $verbosity = null);// 藍底黑字
        $this->error($string, $verbosity = null);// 紅底白字
        $this->warn($string, $verbosity = null);// 黃字
        $this->alert($string, $verbosity = null);// 圖文字
        $this->newLine($count = 1);// 空一行
        exit();

        $this->info($this->description);

        $binance = new BinanceApi();
        // print_r($binance);

        $binance->setBinanceApiSymbol('BTCUSDT');

        $binance->getBinanceApiKLineData();

        $this->info('結束.');
    }
}
