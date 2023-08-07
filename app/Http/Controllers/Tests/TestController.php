<?php

namespace App\Http\Controllers\Tests;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Model
use App\Models\Website\WebsiteCountry;
use App\Models\Website\WebsiteCity;
use App\Models\Website\WebsiteArea;
// 打外部API用
use Illuminate\Support\Facades\Http;

class TestController extends Controller
{
    //
    public function TestController(Request $request)
    {
        $data = [];

        return response()->json($data);
    }

    public function TestModel(Request $request)
    {
        $data = [];
        $data['country'] = WebsiteCountry::with('rCity', 'rArea')->find(1);
        $data['city'] = WebsiteCity::with('rbCountry', 'rArea')->find(1);
        $data['area'] = WebsiteArea::with('rbCountry', 'rbCity')->find(1);

        return response()->json($data);
    }

    public function TestRedis(Request $request)
    {
        $data = [];

        return response()->json($data);
    }

    public function TestView(Request $request)
    {
        $data = [];

        return response()->json($data);
    }

    public function TestEmail(Request $request)
    {
        $data = [];

        return response()->json($data);
    }

    public function TestSms(Request $request)
    {
        $data = [];

        return response()->json($data);
    }

    public function TestGcs(Request $request)
    {
        $data = [];

        return response()->json($data);
    }

    public function TestTelegramSend(Request $request)
    {
        $data = [];

        // https://api.telegram.org/6239680824:AAFLy4SlzswGrJjQvO7ThD8tfgAQf87LQEs/sendMessage?chat_id=6239680824&text=Hello+World
        // AI教學
        $telegramBotToken = env('TELEGRAM_BOT_TOKEN');
        $chatId = '6239680824'; // 將 chat_id 替換為你希望發送訊息的聊天 ID
        $message = 'Hello, this is a message from my Laravel app!';
    
        $response = Http::post("https://api.telegram.org/bot$telegramBotToken/sendMessage", [
            'chat_id' => $chatId,
            'text' => $message,
        ]);
        // 在這裡處理 API 回應
        // 例如，你可以檢查回應中的 status code 或處理響應的內容
        $data['status'] = $response->status();
        $data['json'] = $response->json();

        return response()->json($data);
    }
}
