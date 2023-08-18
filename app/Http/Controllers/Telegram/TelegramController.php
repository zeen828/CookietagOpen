<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// 紙飛機
use App\Libraries\Telegram\TelegramCustom;
// Model
use App\Models\Telegram\TelegramBot;
use App\Models\Telegram\TelegramBotProcess;
use App\Models\Telegram\TelegramDrama;
use App\Models\Telegram\TelegramDramaMessage;
// Cache
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;

class TelegramController extends Controller
{
    // tail -f storage/logs/laravel.log
    public function Webhook(Request $request)
    {
        $FromId = '';// 發送者ID
        $GroupId = '';// 群組ID
        $ChatId = '';// 頻道ID
        $update = $request->all();
        $tmp = json_encode($update);
        Log::info(get_class() . ' > ' . __FUNCTION__ . ' > Val : ' . $tmp);

        // 使用自創lib，紙非幾自訂規則
        $libTCR = new TelegramCustom();

        if (isset($update['message'])) {
            // 用戶發送訊息的處理邏輯
            Log::info(get_class() . ' > ' . __FUNCTION__ . ' : 訊息');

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
                    return TelegramBotProcess::where('input', '=', 'message')->where('command', '=', $messageText)->where('status', '=', true)->first();
                });

                // 是否指令資料
                if (!empty($proces)) {
                    // 呼叫 Telegram Lib 做發送
                    $libTCR->SendRouter($Token = '', $proces->output, $ChatId, $proces);
                }
            }
        } elseif (isset($update['channel_post'])) {
            // 頻道PO文
            Log::info(get_class() . ' > ' . __FUNCTION__ . ' : 頻道');

            if (isset($update['channel_post']['text'])) {
                // telegram_chat_id
                if (isset($update['channel_post']['chat']['id'])) {
                    $ChatId = $update['channel_post']['chat']['id'];
                } else {
                    // 沒ID中斷報錯
                    return response()->json(['status' => 'error: not telegram chat id']);
                }

                // 訊息
                $messageText = $update['channel_post']['text'];

                // 指令緩存
                $key = sprintf('Telegram:Command:%s', $messageText);
                $minutes = '60';// 緩存分鐘
                Cache::forget($key);// 清除緩存
                $proces = Cache::remember($key, $minutes, function () use ($messageText) {
                    // echo '查詢';
                    return TelegramBotProcess::where('input', '=', 'message')->where('command', '=', $messageText)->where('status', '=', true)->first();
                });

                // 是否指令資料
                if (!empty($proces)) {
                    // $ChatId = '-1001958844970';// 頻道
                    // 呼叫 Telegram Lib 做發送
                    $libTCR->SendRouter($Token = '', $proces->output, $ChatId, $proces);
                }
            }
        } elseif (isset($update['callback_query'])) {
            // 按鈕回調的處理邏輯
            Log::info(get_class() . ' > ' . __FUNCTION__ . ' : 回調');
        } elseif (isset($update['left_chat_member'])) {
            // 用戶離開聊天的處理邏輯
            Log::info(get_class() . ' > ' . __FUNCTION__ . ' : 離開');
        }

        return response()->json(['status' => 'success']);
    }

    public function GroupWebhook(Request $request)
    {
        $FromId = '';// 發送者ID
        $GroupId = '';// 群組ID
        $ChatId = '';// 頻道ID
        $update = $request->all();
        $tmp = json_encode($update);
        Log::info(get_class() . ' > ' . __FUNCTION__ . ' > Val : ' . $tmp);

        // 使用自創lib，紙非幾自訂規則
        $libTCR = new TelegramCustom();

        if (isset($update['message'])) {
            // 用戶發送訊息的處理邏輯
            Log::info(get_class() . ' > ' . __FUNCTION__ . ' : 訊息');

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
                    return TelegramBotProcess::where('input', '=', 'message')->where('command', '=', $messageText)->where('status', '=', true)->first();
                });

                // 是否指令資料
                if (empty($proces)) {
                    // 非指令的
                    $bot = TelegramBot::where('actor', '=', true)->where('status', '=', true)->inRandomOrder()->first();
                    // print_r($bot);
                    $drama = TelegramDrama::where('trigger', '=', 'user')->where('status', '=', true)->inRandomOrder()->first();
                    // print_r($drama);
                    $message = TelegramDramaMessage::where('drama_id', '=', $drama->id)->where('status', '=', true)->inRandomOrder()->first();
                    // print_r($message);

                    // 是否指令資料
                    if (!empty($message)) {
                        // 呼叫 Telegram Lib 做發送
                        $libTCR->SendRouter($bot->token, $message->output, $ChatId, $message);
                    }
                }
            }
        } elseif (isset($update['channel_post'])) {
            // 頻道PO文
            Log::info(get_class() . ' > ' . __FUNCTION__ . ' : 頻道');
        } elseif (isset($update['callback_query'])) {
            // 按鈕回調的處理邏輯
            Log::info(get_class() . ' > ' . __FUNCTION__ . ' : 回調');
        } elseif (isset($update['left_chat_member'])) {
            // 用戶離開聊天的處理邏輯
            Log::info(get_class() . ' > ' . __FUNCTION__ . ' : 離開');
        }

        return response()->json(['status' => 'success']);
    }
}
