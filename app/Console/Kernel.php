<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();

        $schedule->command('telegram:cron')->everyMinute();

        // $schedule->command('crypto:sol-1h-cron')->hourlyAt(1);

        // $schedule->command('crypto:btc-1h-cron')->hourlyAt(2);

        // $schedule->command('crypto:eth-1h-cron')->hourlyAt(3);

        // 每五分鐘執行加密貨幣策略一
        // $schedule->command('crypto-binance:justin-route')->everyFiveMinutes();
        // 每五分鐘執行加密貨幣策略二
        $schedule->command('crypto-binance:justin-strategy-two-new')->everyFiveMinutes();
        // 每分鐘執行加密貨幣策略
        $schedule->command('crypto-binance:justin-check')->everyMinute();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
