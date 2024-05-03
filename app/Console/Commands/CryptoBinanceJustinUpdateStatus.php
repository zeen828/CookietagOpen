<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CryptoBinanceJustinUpdateStatus extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:justin-update-status
     *
     * @var string
     */
    protected $signature = 'crypto-binance:justin-update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安：Justin-更新訂單狀態';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        //
    }
}
