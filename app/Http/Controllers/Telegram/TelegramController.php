<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// 紙飛機
use NotificationChannels\Telegram\TelegramUpdates;
use NotificationChannels\Telegram\TelegramMessage;
use NotificationChannels\Telegram\TelegramPoll;
use NotificationChannels\Telegram\TelegramContact;
use NotificationChannels\Telegram\TelegramFile;
use NotificationChannels\Telegram\TelegramLocation;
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
                    // 呼叫 __TelegramSend 做發送
                    $this->__TelegramSend($Token = '', $proces->output, $ChatId, $proces);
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
                    // 呼叫 __TelegramSend 做發送
                    $this->__TelegramSend($Token = '', $proces->output, $ChatId, $proces);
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

                    // 是否指令資料
                    if (!empty($message)) {
                        // $ChatId = '-1001958844970';// 頻道
                        // 呼叫 __TelegramSend 做發送
                        $this->__TelegramSend($bot->token, $message->output, $ChatId, $message);
                    }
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

    public function __TelegramSend($Token = '', $Type = 'message', $ChatId, $Data)
    {
        switch ($Type) {
            default:
            case 'message':
                $telegram = TelegramMessage::create();
                $telegram->content($Data->message);
                if (count($Data->line) >= 1) {
                    foreach ($Data->line as $key=>$line) {
                        if (!empty($line['title'])) {
                                $telegram->line($line['title']);
                        }
                    }
                }
                if (count($Data->button) >= 1) {
                    foreach ($Data->button as $key=>$button) {
                        if (!empty($button['title']) && !empty($button['val'])) {
                            $telegram->button($button['title'], $button['val']);
                        }
                    }
                }
                break;
            case 'poll':
                $telegram = TelegramPoll::create();
                $telegram->question($Data->message);
                // if (count($Data->poll) >= 1) {
                //     foreach ($Data->poll as $key=>$poll) {
                //         if (!empty($poll['title']) && !empty($poll['val'])) {
                //             $telegram->choices(['Yes', 'No']);
                //         }
                //     }
                // }
                break;
            case 'contact':
                $telegram = TelegramContact::create();
                $telegram->firstName($Data->message);
                $telegram->lastName('笑威');
                $telegram->phoneNumber('0800092092');
                break;
            case 'file':
                $telegram = TelegramFile::create();
                $telegram->content($Data->message);
                if (count($Data->file) >= 1) {
                    foreach ($Data->file as $key=>$file) {
                        if (empty($file['val']))
                            continue;// 跳出當次迴圈
                        switch ($file['type']) {
                            case 'photo':
                                $telegram->photo($file['val']);
                                break;
                            case 'gif':// O
                                $telegram->animation($file['val']);
                                break;
                            case 'video':// O
                                $telegram->video($file['val']);
                                break;
                            case 'pdf':
                                $telegram->document($file['val'], 'sample.pdf');
                                break;
                            case 'mp3':
                                $telegram->audio($file['val']);
                                break;
                            default:
                            $telegram->file($file['val'], $file['type']);
                                break;
                        }                        
                    }
                }
                break;
            case 'location':
                $telegram = TelegramLocation::create();
                $telegram->latitude('40.6892494');
                $telegram->longitude('-74.0466891');
                break;
        }
        if (!empty($Token)) {
            $telegram->telegram->setToken($Token);// 切換Token
        }
        $telegram->to($ChatId);
        $telegram->send();
        unset($telegram);

        return true;
    }
}
