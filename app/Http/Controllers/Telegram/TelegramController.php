<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
//
use Illuminate\Support\Facades\Log;

class TelegramController extends Controller
{
    //
    public function webhook(Request $request)
    {
        $update = $request->all();
        // $update = $request->input('message');
        $tmp = json_encode($update);
        Log::info("Webhook : $tmp");
        // $chatId = $update['chat']['id']; // Extract Chat ID

        // Do something with the extracted Chat ID
        // Log::info("Received message from Chat ID: $chatId");

        // Respond to the message (optional)
        // ...

        return response()->json(['status' => 'success']);
    }
}
