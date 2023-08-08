<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
//
use Telegram\Bot\Laravel\Facades\Telegram;
// 紙飛機
use NotificationChannels\Telegram\TelegramUpdates;

class IrazasyedController extends Controller
{
    //
    public function handle_test(Request $request)
    {
        $data = [];

        $update = Telegram::commandsHandler(true);

        $message = $update->getMessage();
        
        // $chat_id = $message->getChat()->getId();

        // Telegram::sendMessage([
            // 'chat_id' => $chat_id,
            // 'text' => 'Hello!'
        // ]);

        $data['update'] = $update;
        $data['message'] = $message;
        return response()->json($data);
    }

    public function handle(Request $request)
    {
        $data = [];

        $updates = TelegramUpdates::create()
            // (Optional). Get's the latest update. NOTE: All previous updates will be forgotten using this method.
            // ->latest()
            // (Optional). Limit to 2 updates (By default, updates starting with the earliest unconfirmed update are returned).
            ->limit(2)
            // (Optional). Add more params to the request.
            ->options([
                'timeout' => 0,
            ])
            ->get();

        if($updates['ok']) {
            // Chat ID
            $chatId = $updates['result'][0]['message']['chat']['id'];
        }

        $data['updates'] = $updates;
        return response()->json($data);
    }

}
