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
// Cache
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;

class TelegramController extends Controller
{
    // tail -f storage/logs/laravel.log
    public function webhook(Request $request)
    {
        $UserChatId = '';
        $update = $request->all();
        $tmp = json_encode($update);
        Log::info("Webhook : Val : $tmp");

        if (isset($update['message'])) {
            // 用戶發送訊息的處理邏輯
            Log::info("Webhook : 發訊息");

            if (isset($update['message']['text'])) {
                // telegram_chat_id
                if (isset($update['message']['chat']['id'])) {
                    $UserChatId = $update['message']['chat']['id'];
                } else {
                    // 沒ID中斷報錯
                    return response()->json(['status' => 'error: not telegram chat id']);
                }

                // 訊息
                $messageText = $update['message']['text'];

                // 指令緩存
                $key = sprintf('Telegram:Command:%s', $messageText);
                $minutes = '60';// 緩存分鐘
                // Cache::forget($key);// 清除緩存
                $proces = Cache::remember($key, $minutes, function () {
                    // echo '查詢';
                    return TelegramBotProcess::where('type', '=', 'message')->where('command', '=', $messageText)->where('status', '=', true)->first();
                });

                // 有指令資料
                if (!empty($proces)) {
                    $telegram = TelegramMessage::create()
                        // Optional recipient user id.
                        ->to($UserChatId)
                        // Markdown supported.
                        // ->content('點了開始!')
                        ->content($proces->desc)
                        // ->line('要做啥1')
                        // ->line('要做啥2!')
                        // (Optional) Blade template for the content.
                        // ->view('notification', ['url' => $url])
                        // (Optional) Inline Buttons
                        // ->button('按鈕動作1', $url)
                        // ->button('按鈕動作2', $url)
                        // (Optional) Inline Button with callback. You can handle callback in your bot instance
                        // ->buttonWithCallback('Confirm', 'confirm_invoice ' . $UserChatId)
                        ->send();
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
