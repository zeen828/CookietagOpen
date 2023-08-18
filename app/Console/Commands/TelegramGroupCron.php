<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// OpenAi
use OpenAI\Laravel\Facades\OpenAI;
// 紙飛機
use App\Libraries\Telegram\TelegramCustom;
// Model
use App\Models\Telegram\TelegramBot;
use App\Models\Telegram\TelegramBotProcess;
use App\Models\Telegram\TelegramChannel;
use App\Models\Telegram\TelegramChannelCron;
// Cache
use Illuminate\Support\Facades\Cache;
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
        $r = random_int(0, 5);
        $Bots = TelegramBot::inRandomOrder()->where('actor', true)->where('status', true)->limit($r)->get();
        // $Messages = TelegramBotMessage::inRandomOrder()->limit($r)->get();
        if ($Bots->count() > 0) {
            foreach ($Bots as $key=>$bot) {
                echo $bot->nick;
                echo $key;
                
                // print_r($Messages[$key]);

                // $result = OpenAI::completions()->create([
                //     'model' => 'text-davinci-003',
                //     'prompt' => '用正體中文回應我:網格交易的介紹',
                //     'stop' => ['Human:', 'AI:'],
        
                //     //     "model": "text-davinci-003",
                //     //     "prompt": "用正體中文回應我:$r->text",
                //     //     "temperature": 0.9,
                //     //     "max_tokens": 150,
                //     //     "top_p": 1,
                //     //     "frequency_penalty": 0.0,
                //     //     "presence_penalty": 0.6,
                //     //     "stop": [" Human:", " AI:"]
                // ]);
                // print_r($result);

                // if (!empty($Messages[$key])) {
                //     $cron = $Messages[$key];
                //     // 使用自創lib，紙非幾自訂規則
                //     $libTCR = new TelegramCustom();
                //     $ChatId = '-930240671';
                //     $Token = $bot->token;
                //     // 呼叫 Telegram Lib 做發送
                //     $libTCR->SendRouter($Token, $cron->output, $ChatId, $cron);
                //     // 完成後標記
                // }
            }
        } else {
            echo "此次排程不安排內線講話。";
        }


    }
}
