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
    public function Webhook(Request $request)
    {
        $FromId = '';// 發送者ID
        $ChatId = '';// 聊天ID
        $update = $request->all();
        $tmp = json_encode($update);
        Log::info(get_class() . ' > ' . __FUNCTION__ . ' > Val : ' . $tmp);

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
                    // $ChatId = '-1001958844970';// 頻道
                    // 屬於指令
                    $telegram = TelegramMessage::create()->to($ChatId);
                    // 訊息
                    $telegram->content($proces->message);

                    // print_r($proces);
                    if (count($proces->poll) >= 1) {
                        foreach ($proces->poll as $key=>$poll) {
                        }
                    }

                    if (count($proces->line) >= 1) {
                        foreach ($proces->line as $key=>$line) {
                            if (!empty($line['title'])) {
                                    $telegram->line($line['title']);
                            }
                        }
                    }

                    if (count($proces->button) >= 1) {
                        foreach ($proces->button as $key=>$button) {
                            if (!empty($button['title']) && !empty($button['val'])) {
                                $telegram->button($button['title'], $button['val']);
                            }
                        }
                    }

                    // if (count($proces->image) >= 1) {
                    //     foreach ($proces->image as $key=>$image) {
                    //         if ($image['title'] == 'video' && !empty($image['val'])) {
                    //             $telegram->video($image['val']);
                    //         }
                    //         if ($image['title'] == 'photo' && !empty($image['val'])) {
                    //             $telegram->photo($image['val']);
                    //         }
                    //     }
                    // }

                    $telegram->send();
                }
            }
        } elseif (isset($update['channel_post'])) {
            // 頻道PO文
            Log::info(get_class() . ' > ' . __FUNCTION__ . ' : 回調');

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
                    // 屬於指令
                    $telegram = TelegramMessage::create()->to($ChatId);
                    // 訊息
                    $telegram->content($proces->message);

                    // print_r($proces);
                    if (count($proces->poll) >= 1) {
                        foreach ($proces->poll as $key=>$poll) {
                        }
                    }

                    if (count($proces->line) >= 1) {
                        foreach ($proces->line as $key=>$line) {
                            if (!empty($line['title'])) {
                                    $telegram->line($line['title']);
                            }
                        }
                    }

                    if (count($proces->button) >= 1) {
                        foreach ($proces->button as $key=>$button) {
                            if (!empty($button['title']) && !empty($button['val'])) {
                                $telegram->button($button['title'], $button['val']);
                            }
                        }
                    }

                    // if (count($proces->image) >= 1) {
                    //     foreach ($proces->image as $key=>$image) {
                    //         if ($image['title'] == 'video' && !empty($image['val'])) {
                    //             $telegram->video($image['val']);
                    //         }
                    //         if ($image['title'] == 'photo' && !empty($image['val'])) {
                    //             $telegram->photo($image['val']);
                    //         }
                    //     }
                    // }

                    $telegram->send();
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
        $ChatId = '';// 聊天ID
        $update = $request->all();
        $tmp = json_encode($update);
        Log::info(get_class() . ' > ' . __FUNCTION__ . ' > Val : ' . $tmp);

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
                    $message = TelegramBotMessage::where('trigger', '=', 'user')->where('status', '=', true)->inRandomOrder()->first();
                    // print_r($message);

                    $telegram = TelegramMessage::create();
                    $telegram->telegram->setToken($bot->token);// 切換Token
                    $telegram->to($ChatId);
                    // 訊息
                    $telegram->content($message->message);

                    // print_r($proces);
                    if (count($message->poll) >= 1) {
                        foreach ($message->poll as $key=>$poll) {
                        }
                    }

                    if (count($message->line) >= 1) {
                        foreach ($message->line as $key=>$line) {
                            if (!empty($line['title'])) {
                                    $telegram->line($line['title']);
                            }
                        }
                    }

                    if (count($message->button) >= 1) {
                        foreach ($message->button as $key=>$button) {
                            if (!empty($button['title']) && !empty($button['val'])) {
                                $telegram->button($button['title'], $button['val']);
                            }
                        }
                    }

                    // if (count($message->image) >= 1) {
                    //     foreach ($message->image as $key=>$image) {
                    //         if ($image['title'] == 'video' && !empty($image['val'])) {
                    //             $telegram->video($image['val']);
                    //         }
                    //         if ($image['title'] == 'photo' && !empty($image['val'])) {
                    //             $telegram->photo($image['val']);
                    //         }
                    //     }
                    // }

                    $telegram->send();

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
            Log::info(get_class() . ' > ' . __FUNCTION__ . ' : 回調');
        } elseif (isset($update['left_chat_member'])) {
            // 用戶離開聊天的處理邏輯
            Log::info(get_class() . ' > ' . __FUNCTION__ . ' : 離開');
        }

        return response()->json(['status' => 'success']);
    }
}
