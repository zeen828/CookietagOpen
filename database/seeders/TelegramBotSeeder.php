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
            // ['id' => '4', 'nick' => '', 'name' => '', 'token' => '', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        DB::table('telegram_bot_process')->truncate();
        DB::table('telegram_bot_process')->insert([
            [
                'id' => '1', 'type' => 'message', 'command' => '/start', 'title' => '開始',
                'message' => "TRADE WITH CONFIDENCE USING ZORRO GRID TRADE",
                'slave' => '{"line":[{"title":"\u9023\u7d50"}],"button":[{"title":"ZORRO","url":"https:\/\/www.zorrogrid.com\/"},{"title":"About","url":"https:\/\/www.zorrogrid.com\/about"},{"title":"Features","url":"https:\/\/www.zorrogrid.com\/services-7"},{"title":"Bot","url":"https:\/\/www.zorrogrid.com\/bot"},{"title":"Feedback","url":"https:\/\/www.zorrogrid.com\/feedback"},{"title":"Plans & Pricing","url":"https:\/\/www.zorrogrid.com\/general-4"}]}',
                'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            [
                'id' => '2', 'type' => 'message', 'command' => '/help', 'title' => '幫助',
                'message' => "我們提供的幫助有\n/start\n/help",
                'slave' => '{"line":[{"title":"\u9023\u7d50"}],"button":[{"title":"\u95dc\u65bc\u6211","url":""},{"title":"\u95dc\u65bc\u6211","url":""}]}',
                'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
        ]);

        DB::table('telegram_bot_message')->truncate();
        DB::table('telegram_bot_message')->insert([
            ['id' => '1', 'type' => 'user', 'title' => '按讚', 'message' => "👍", 'slave' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);
    }
}
