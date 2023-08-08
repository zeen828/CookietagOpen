<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
//
use Telegram\Bot\Laravel\Facades\Telegram;

class IrazasyedController extends Controller
{
    //
    public function handle(Request $request)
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
}
