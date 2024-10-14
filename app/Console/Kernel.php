<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
// Log
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();

        // $schedule->command('telegram:cron')->everyMinute();// zoo社群

        // $schedule->command('crypto:sol-1h-cron')->hourlyAt(1);// SOL十字星

        // $schedule->command('crypto:btc-1h-cron')->hourlyAt(2);// BTC十字星

        // $schedule->command('crypto:eth-1h-cron')->hourlyAt(3);// ETH十字星

        $ServiceName = env('APP_NAME', 'TEST');
        Log::info('服務器名稱' . $ServiceName);
        switch ($ServiceName) {
            case 'OpenAi-0519':// 測試機
                // 插針通知/下單
                // $schedule->command('crypto-binance:supervision-one')->everyMinute();// 第二次插針做回彈訂單
                // $schedule->command('crypto-binance:supervision-two')->everyMinute();// 第一次插針做順勢訂單
                $schedule->command('crypto-binance:supervision-three')->everyMinute();// 第一次插針做逆勢訂單
                // $schedule->command('crypto-binance:supervision-six')->everyMinute();// 第一次插針做逆勢訂單(做走勢紀錄)
                // 插針更新
                $schedule->command('crypto-binance:supervision-update-status-one')->everyMinute();
                // 插針補止盈止損漏單
                $schedule->command('crypto-binance:supervision-profit-stop-one')->everyMinute();
                break;
            case 'Crypto-0519':// 老闆
                // 插針通知/下單
                // $schedule->command('crypto-binance:supervision-one')->everyMinute();// 第二次插針做回彈訂單
                // $schedule->command('crypto-binance:supervision-two')->everyMinute();// 第一次插針做順勢訂單
                $schedule->command('crypto-binance:supervision-three')->everyMinute();// 第一次插針做逆勢訂單
                // $schedule->command('crypto-binance:supervision-four')->everyMinute();// 四象限版本
                // $schedule->command('crypto-binance:supervision-five')->everyMinute();// 插針平均價
                // 插針更新
                $schedule->command('crypto-binance:supervision-update-status-one')->everyMinute();
                // 插針補止盈止損漏單
                $schedule->command('crypto-binance:supervision-profit-stop-one')->everyMinute();
                break;
            default:
                break;
        }

        $strategyNo = env('APP_RUN_STRATEGY_NO', 0);
        Log::info('運行策略編號：' . $strategyNo);
        switch ($strategyNo) {
            case 1:
                // 每五分鐘執行加密貨幣(策略一)
                # $schedule->command('crypto-binance:justin-strategy-one')->everyFiveMinutes();
                break;
            case 2:
                // 每五分鐘執行加密貨幣(策略二)
                # $schedule->command('crypto-binance:justin-strategy-two')->everyFiveMinutes();
                break;
            case 3:
                // 每五分鐘執行加密貨幣(策略-對沖)
                # $schedule->command('crypto-binance:justin-hedging-one')->everyFiveMinutes();
                // 每五分鐘執行加密貨幣(策略-補倉)
                // $schedule->command('crypto-binance:justin-margin-call-one')->everyFiveMinutes();
                # $schedule->command('crypto-binance:justin-margin-call-two')->everyFiveMinutes();
                // 每五分鐘執行加密貨幣(策略三)
                # $schedule->command('crypto-binance:justin-strategy-three')->everyFiveMinutes();
                break;
            case 4:
                // 每五分鐘執行加密貨幣(策略-對沖)
                // $schedule->command('crypto-binance:justin-hedging-one')->everyFiveMinutes();
                // 每五分鐘執行加密貨幣(策略-補倉)
                # $schedule->command('crypto-binance:justin-one-margin-call')->everyFiveMinutes();
                // 每五分鐘執行加密貨幣(策略三)
                # $schedule->command('crypto-binance:justin-strategy-three')->everyFiveMinutes();
                break;
            case 5:
                // 每五分鐘執行加密貨幣(策略-對沖)
                // $schedule->command('crypto-binance:justin-hedging-one')->everyFiveMinutes();
                # $schedule->command('crypto-binance:justin-hedging-one')->everyThirtyMinutes();// 半小時
                // 每五分鐘執行加密貨幣(策略-補倉)
                // $schedule->command('crypto-binance:justin-margin-call-one')->everyFiveMinutes();
                // 每五分鐘執行加密貨幣(策略三)
                # $schedule->command('crypto-binance:justin-strategy-three')->everyFiveMinutes();
                break;
            case 6:
                // 每五分鐘執行加密貨幣(策略-對沖)
                // $schedule->command('crypto-binance:justin-hedging-one')->everyFiveMinutes();
                // 每五分鐘執行加密貨幣(策略-補倉)
                // $schedule->command('crypto-binance:justin-margin-call-one')->everyFiveMinutes();
                // 每五分鐘執行加密貨幣(策略三)
                # $schedule->command('crypto-binance:justin-strategy-three')->everyFiveMinutes();
                break;

            default:
                break;
        }

        $strategyTest = env('APP_RUN_STRATEGY_TEST', false);
        Log::info('運行策略測試：' . $strategyTest);
        if ( $strategyTest ) {
            // 每五分鐘執行加密貨幣策略二
            $schedule->command('crypto-binance:will-strategy-one')->everyFiveMinutes();
        }

        // 每分鐘執行加密貨幣更新開單訂單狀態
        // $schedule->command('crypto-binance:justin-check')->everyMinute();// 舊版
        // $schedule->command('crypto-binance:justin-update-status-one')->everyMinute();// 新版
        # $schedule->command('crypto-binance:justin-update-status-two')->everyMinute();// 新版
        // 每分鐘執行加密貨幣更新對沖漏單
        # $schedule->command('crypto-binance:justin-update-canceled-one')->everyMinute();
        // 每分鐘執行加密貨幣開單後如果沒開到止盈止損補開
        # $schedule->command('crypto-binance:justin-profit-stop-one')->everyMinute();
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
