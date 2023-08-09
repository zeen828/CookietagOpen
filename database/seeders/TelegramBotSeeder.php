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
            ['id' => '1', 'nick' => '臺灣', 'name' => '1', 'token' => '1', 'actor' => false, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        DB::table('telegram_bot_process')->truncate();
        DB::table('telegram_bot_process')->insert([
            ['id' => '1', 'type' => 'message', 'command' => '/start', 'title' => '開始', 'message' => '開始的的歡迎與', 'slave' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'type' => 'message', 'command' => '/help', 'title' => '幫助', 'message' => '幫助的歡迎與', 'slave' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        DB::table('telegram_bot_message')->truncate();
        DB::table('telegram_bot_message')->insert([
            ['id' => '1', 'type' => 'other', 'title' => '推廣', 'message' => null, 'slave' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);
    }
}
