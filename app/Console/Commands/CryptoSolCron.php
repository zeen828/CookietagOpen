<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Log
use Illuminate\Support\Facades\Log;
// 自訂幣安api
use App\Libraries\USDT\BinanceApi;

class CryptoSolCron extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto:sol-1h-cron
     *
     * @var string
     */
    protected $signature = 'crypto:sol-1h-cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣[Sol]十字星偵測';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->info($this->description);

        $binance = new BinanceApi();
        // print_r($binance);

        $binance->setTelegramToken('6794762154:AAFkwUt30ZoTzT3NB6l2UhJ1lv8S41a2l-Q');// SOLUSDT BOT
        // $binance->setTelegramToken('6770419176:AAGx2-hB6ZO11XVKYa2A__iJGjIU0xMFacY');// ETHUSDT BOT
        // $binance->setTelegramToken('6733008320:AAFn9rDLMxMQHr7Iu5XDcGkcAN3hAf3YQkA');// BTCUSDT BOT

        if (env('APP_CRYPTO_TELEGRAM_GROUP', false)) {
            Log::info('正式群');
            $this->info('正式群');
            $binance->setTelegramChatId('-4006142272');// 以太練-測試-Group
        } else {
            Log::info('測試群');
            $this->info('測試群');
            $binance->setTelegramChatId('-4027599430');// 開發-測試-Group
        }

        $binance->setBinanceApiSymbol('SOLUSDT');

        $binance->getBinanceApiKLineData();

        $this->info('結束.');
    }
}
