<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
//
use Illuminate\Support\Facades\Http;

class GuzzleController extends Controller
{
    //
    public function sendMessage()
    {
        $data = [];

        $telegramBotToken = env('TELEGRAM_BOT_TOKEN');
        // $chatId = 'REPLACE_WITH_CHAT_ID'; // 將 chat_id 替換為你希望發送訊息的聊天 ID
        $chatId = '6661171587'; // 將 chat_id 替換為你希望發送訊息的聊天 ID
        $message = 'Hello, this is a message from my Laravel app!';
    
        $response = Http::post("https://api.telegram.org/bot$telegramBotToken/sendMessage", [
            'chat_id' => $chatId,
            'text' => $message,
        ]);
    
        // 在這裡處理 API 回應
        // 例如，你可以檢查回應中的 status code 或處理響應的內容
        // $response->status()
        // $response->json()

        return response()->json($data);
    }
}
