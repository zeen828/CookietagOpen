<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Log
use Illuminate\Support\Facades\Log;

class CryptoBinanceJustinStrategyOne extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance-strategy:justin-one
     *
     * @var string
     */
    protected $signature = 'crypto-binance-strategy:justin-one';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '幣安：策略一';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . '：開始');
        $this->message($this->description . '：結束');
    }

    // 自訂輸出，為了在Controller跑時不用刪除輸出
    protected function message($message)
    {
        $this->info(sprintf('[UTC:%s]%s', date('Y-m-d H:i:s'), $message));
    }
}
