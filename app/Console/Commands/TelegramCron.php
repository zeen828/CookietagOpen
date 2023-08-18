<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// 紙飛機
use App\Libraries\Telegram\TelegramCustom;
// Model
// use App\Models\Telegram\TelegramBot;
// use App\Models\Telegram\TelegramBotProcess;
// use App\Models\Telegram\TelegramChannel;
use App\Models\Telegram\TelegramChannelCron;
// use App\Models\Telegram\TelegramDrama;
// use App\Models\Telegram\TelegramDramaMessage;
// Cache
// use Illuminate\Support\Facades\Cache;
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
        $NowDate = date('Y-m-d');
        $NowTime = date('H-i-s');
        $NowDateTime = date('Y-m-d H-i-s');
        // echo $NowDate, $NowTime;
        $cron = TelegramChannelCron::where('cron_at', '<=', $NowDateTime)->where('cron', '=', true)->where('send', '=', false)->where('status', '=', true)->first();
        // print_r($cron);
        // exit();
        // print_r($cron->rChannel);

        // 是否指令資料
        if (!empty($cron)) {
            // 避免卡住排程任務，取出來的就先標記排除排程外
            $cron->cron = false;
            $cron->save();
            // 使用自創lib，紙非幾自訂規則
            $libTCR = new TelegramCustom();
            $ChatId = $cron->rChannel->chat_id;
            // 呼叫 Telegram Lib 做發送
            $libTCR->SendRouter($Token = '', $cron->output, $ChatId, $cron);
            // 完成後標記
            $cron->cron = true;
            $cron->send = true;
            $cron->save();
        }
    }
}
