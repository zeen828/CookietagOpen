<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// 紙飛機
use NotificationChannels\Telegram\TelegramMessage;
// Model
use App\Models\Telegram\TelegramBot;
use App\Models\Telegram\TelegramBotProcess;
use App\Models\Telegram\TelegramBotMessage;
// 打外部API用
use Illuminate\Support\Facades\Http;
// Cache
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;

class TelegramController extends Controller
{
    // tail -f storage/logs/laravel.log
    public function webhook(Request $request)
    {
        $FromId = '';// 發送者ID
        $ChatId = '';// 聊天ID
        $update = $request->all();
        $tmp = json_encode($update);
        Log::info("Webhook : Val : $tmp");

        if (isset($update['message'])) {
            // 用戶發送訊息的處理邏輯
            Log::info("Webhook : 發訊息");

            if (isset($update['message']['text'])) {
                // telegram_chat_id
                if (isset($update['message']['chat']['id'])) {
                    $ChatId = $update['message']['chat']['id'];
                } else {
                    // 沒ID中斷報錯
                    return response()->json(['status' => 'error: not telegram chat id']);
                }

                // 訊息
                $messageText = $update['message']['text'];

                // 指令緩存
                $key = sprintf('Telegram:Command:%s', $messageText);
                $minutes = '60';// 緩存分鐘
                Cache::forget($key);// 清除緩存
                $proces = Cache::remember($key, $minutes, function () use ($messageText) {
                    // echo '查詢';
                    return TelegramBotProcess::where('type', '=', 'message')->where('command', '=', $messageText)->where('status', '=', true)->first();
                });

                // 是否指令資料
                if (!empty($proces)) {
                    // 屬於指令
                    // 發送訊息
                    $telegram = TelegramMessage::create()->to($ChatId);
                    // 訊息
                    $telegram->content($proces->message);
                    // $telegram->content("我們提供的幫助有\n/start\n/help");
                    $slave = json_decode($proces->slave, true);
                    if (isset($slave['line']) && count($slave['line']) >= 1) {
                        // echo '有Line';
                    }
                    if (isset($slave['button']) && count($slave['button']) >= 1) {
                        foreach ($slave['button'] as $key=>$button) {
                            if (!empty($button['title']) && !empty($button['url'])) {
                                $telegram->button($button['title'], $button['url']);
                            }
                        }
                    }
                    // $telegram->line('要做啥1');
                    // $telegram->view('notification', ['url' => $url]);
                    // $telegram->button('ZORRO', 'https://www.zorrogrid.com/');
                    // $telegram->buttonWithCallback('Confirm', 'confirm_invoice ' . $ChatId);
                    $telegram->send();
                } else {
                    // 非指令的
                    $bot = TelegramBot::where('actor', '=', true)->where('status', '=', true)->inRandomOrder()->first();
                    // print_r($bot);
                    $message = TelegramBotMessage::where('type', '=', 'user')->where('status', '=', true)->inRandomOrder()->first();
                    // print_r($message);

                    $telegram = TelegramMessage::create();
                    $telegram->telegram->setToken($bot->token);
                    $telegram->to($ChatId)->content($message->message)->send();
                    // print_r($telegram->telegram->getToken());
                    // $telegram->telegram->setToken('7997979779:ssssss');
                    // print_r($telegram->telegram->getToken());

                    // $telegramBotToken = $bot->token;
                    // $chatId = $ChatId; // 將 chat_id 替換為你希望發送訊息的聊天 ID
                    // $message = $message->message;
                    // $response = Http::post("https://api.telegram.org/bot$telegramBotToken/sendMessage", [
                    //     'chat_id' => $chatId,
                    //     'text' => $message,
                    // ]);
                
                }
            }
        } elseif (isset($update['callback_query'])) {
            // 按鈕回調的處理邏輯
            Log::info("Webhook : 回調");
        } elseif (isset($update['left_chat_member'])) {
            // 用戶離開聊天的處理邏輯
            Log::info("Webhook : 離開");
        }

        return response()->json(['status' => 'success']);
    }
}
