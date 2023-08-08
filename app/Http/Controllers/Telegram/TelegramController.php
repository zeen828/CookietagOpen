<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TelegramController extends Controller
{
    //
    public function webhook(Request $request)
    {
        $update = $request->input('message');
        $chatId = $update['chat']['id']; // Extract Chat ID

        // Do something with the extracted Chat ID
        Log::info("Received message from Chat ID: $chatId");

        // Respond to the message (optional)
        // ...

        return response()->json(['status' => 'success']);
    }
}
