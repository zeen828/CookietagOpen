<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// OpenAi
use OpenAI\Laravel\Facades\OpenAI;
// 紙飛機
use App\Libraries\Telegram\TelegramCustom;
// Model
use App\Models\Telegram\TelegramBot;
// use App\Models\Telegram\TelegramBotProcess;
// use App\Models\Telegram\TelegramChannel;
// use App\Models\Telegram\TelegramChannelCron;
use App\Models\Telegram\TelegramDrama;
use App\Models\Telegram\TelegramDramaMessage;
// Cache
// use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;

class TelegramGroupCron extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan telegram:group-cron
     *
     * @var string
     */
    protected $signature = 'telegram:group-cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '紙飛機Group排程，模擬用戶互動發送訊息用';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        //
        Log::info($this->description);
        $ChatId = '-930240671';// Zorro群ID
        // $ChatId = '-984830424';// will群ID
        // 隨機抓劇本
        $drama = TelegramDrama::where('trigger', '=', 'time')->where('status', true)->inRandomOrder()->first();
        // print_r($drama);
        if (empty($drama)) {
            Log::info('沒適合劇本，無法演出！');
            exit();
        }

        // 依據劇本需求隨機抓演員
        $bots = TelegramBot::where('actor', '=', true)->where('status', '=', true)->inRandomOrder()->limit($drama->actor_count)->get();//->toArray();
        // print_r($bots);
        // print_r($bots->count());
        // if (count($bots) < $drama->actor_count) {
        if ($bots->count() < $drama->actor_count) {
            Log::info('演員數量不足，無法演出！');
            exit();
        }
        $messages = TelegramDramaMessage::where('drama_id', '=', $drama->id)->where('status', '=', true)->orderBy('sort', 'asc')->get();
        // print_r($messages);
        if ($messages->count() == 0) {
            Log::info('不存在臺詞，無法演出！');
            exit();
        }
        $libTCR = new TelegramCustom();
        foreach ($messages as $key=>$message) {
            $randomSeconds = rand(1, 5); // 隨機生成1到10之間的秒數
            sleep($randomSeconds);
            $actor = $message->actor - 1;
            $bot = $bots[$actor];
            // print_r($bot);
            $Token = $bot->token;
            // 呼叫 Telegram Lib 做發送
            $libTCR->SendRouter($Token, $message->output, $ChatId, $message);
        }
    }
}
