<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TelegramBotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * 指令:: php artisan db:seed --class=TelegramBotSeeder
     */
    public function run(): void
    {
        //
        $now_date = date('Y-m-d h:i:s');

        DB::table('telegram_bot')->truncate();
        DB::table('telegram_bot')->insert([
            ['id' => '1', 'nick' => 'ZORRO SERVICE BOT', 'name' => 'zorro_service_bot', 'token' => '6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU', 'actor' => false, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'nick' => 'Parcat', 'name' => 'ParcatBot', 'token' => '6583717041:AAHf5b_5yqVBbMHqyd2ovTAaBh9yu4xLc0g', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '3', 'nick' => 'Haolun', 'name' => 'HaolunBot', 'token' => '6179771104:AAHJPIx7veTRjNqtSmoHIDcpdMwq6q7pOvM', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '4', 'nick' => 'Adam', 'name' => 'LiAdamBot', 'token' => '6633289167:AAFJzUDA2qXxLysBm9Dx_ep5nZIbcYPtfHg', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '5', 'nick' => 'Lin Wei Tong', 'name' => 'LinWeiTongBot', 'token' => '6534627521:AAF7HvmGnplYM3sIZuWi9RvwFjsWZsrTTyQ', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // ['id' => '6', 'nick' => '', 'name' => '', 'token' => '', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // ['id' => '7', 'nick' => '', 'name' => '', 'token' => '', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // ['id' => '8', 'nick' => '', 'name' => '', 'token' => '', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // ['id' => '9', 'nick' => '', 'name' => '', 'token' => '', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            
        ]);

        DB::table('telegram_bot_process')->truncate();
        DB::table('telegram_bot_process')->insert([
            [
                'id' => '1', 'input' => 'message', 'command' => '/start', 'output' => 'message', 'title' => '開始',
                'message' => "TRADE WITH CONFIDENCE USING ZORRO GRID TRADE",
                'poll' => null,
                'line' => null,
                'button' => null,
                'image' => null,
                'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            [
                'id' => '2', 'input' => 'message', 'command' => '/help', 'output' => 'message', 'title' => '幫助',
                'message' => "我們提供的幫助有\n/start\n/help",
                'poll' => null,
                'line' => null,
                'button' => '[{"title":"\u95dc\u65bc\u6211","val":"https://google.com"},{"title":"\u95dc\u65bc\u6211","val":"https://google.com"}]',
                'image' => null,
                'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
        ]);

        DB::table('telegram_bot_message')->truncate();
        DB::table('telegram_bot_message')->insert([
            ['id' => '1', 'trigger' => 'user', 'title' => '按讚', 'message' => "👍", 'poll' => null, 'line' => null, 'button' => null, 'image' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'trigger' => 'user', 'title' => '按讚', 'message' => "群組的活躍度真是令人驚訝！我有種這裡會是我能夠學習、分享和交流的好地方。", 'poll' => null, 'line' => null, 'button' => null, 'image' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '3', 'trigger' => 'user', 'title' => '按讚', 'message' => "我對於這個群組的期待一點也不低於大家對我們的熱情。我迫不及待想要參與討論。", 'poll' => null, 'line' => null, 'button' => null, 'image' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '4', 'trigger' => 'user', 'title' => '按讚', 'message' => "真是太棒了，我剛加入這個群組，準備開始一段有意義的互動之旅！", 'poll' => null, 'line' => null, 'button' => null, 'image' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '5', 'trigger' => 'user', 'title' => '按讚', 'message' => "看著這麼多活躍的成員，我充滿了好奇和興奮。這會是一個很棒的經驗！", 'poll' => null, 'line' => null, 'button' => null, 'image' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '6', 'trigger' => 'user', 'title' => '按讚', 'message' => "看到大家的熱情，我知道我來對地方了！我期待能夠貢獻一些內容。", 'poll' => null, 'line' => null, 'button' => null, 'image' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '7', 'trigger' => 'user', 'title' => '按讚', 'message' => "這個群組的氛圍真的很鼓舞人心。我迫不及待地想參與其中，和大家一起學習和成長。", 'poll' => null, 'line' => null, 'button' => null, 'image' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);
    }
}
