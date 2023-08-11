<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Log
use Illuminate\Support\Facades\Log;

class TelegramCron extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan telegram:cron
     *
     * @var string
     */
    protected $signature = 'telegram:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '紙飛機排程發送訊息用';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        //
        Log::info($this->description);
    }
}
