<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TelegramBotSetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 紙飛機Bot資料
     * 
     * 指令:: php artisan db:seed --class=TelegramBotSetSeeder
     */
    public function run(): void
    {
        //
        $now_date = date('Y-m-d h:i:s');

        DB::table('telegram_bot')->truncate();
        DB::table('telegram_bot')->insert([
            ['id' => '1', 'nick' => 'ZORRO SERVICE BOT', 'name' => 'zorro_service_bot', 'token' => '6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU', 'actor' => false, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'nick' => 'Parcat', 'name' => 'ParcatBot', 'token' => '6583717041:AAHf5b_5yqVBbMHqyd2ovTAaBh9yu4xLc0g', 'actor' => false, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '3', 'nick' => 'Haolun', 'name' => 'HaolunBot', 'token' => '6179771104:AAHJPIx7veTRjNqtSmoHIDcpdMwq6q7pOvM', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '4', 'nick' => 'Adam', 'name' => 'LiAdamBot', 'token' => '6633289167:AAFJzUDA2qXxLysBm9Dx_ep5nZIbcYPtfHg', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '5', 'nick' => 'Lin Wei Tong', 'name' => 'LinWeiTongBot', 'token' => '6534627521:AAF7HvmGnplYM3sIZuWi9RvwFjsWZsrTTyQ', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '6', 'nick' => 'Haolun', 'name' => 'LiHaolun0828Bot', 'token' => '6646743419:AAE0jI_ap_bLwZ8NI9I4xU8mHMNJYmxHVaY', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '7', 'nick' => 'YoC', 'name' => 'liYoCBot', 'token' => '6314679478:AAE6c_C7wKkTofI8pm3pT3SIxxZVFZccgOo', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '8', 'nick' => 'Zi Kan', 'name' => 'Zi_KanBot', 'token' => '6365256009:AAGOQsWqWpxiqlNoGgJOJ6K9_8xjsuoZA3U', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '9', 'nick' => 'Noriko Wu', 'name' => 'NorikoWuBot', 'token' => '6294234443:AAGyljT7DFbROFZVYeXt1Emoj-yQN8Wj9oA', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '10', 'nick' => 'Kin Lo', 'name' => 'Kin_LoBot', 'token' => '6399156503:AAEV1kYQam0mbGYDs4h3fvAGe29touZypyA', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '11', 'nick' => 'Kerry Wang', 'name' => 'KerryWangBot', 'token' => '6341581604:AAHNXaqExkOVpQAkqzmpBE-9T2d-N19c9qQ', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // ['id' => '', 'nick' => '', 'name' => '', 'token' => '', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // ['id' => '', 'nick' => '', 'name' => '', 'token' => '', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // ['id' => '', 'nick' => '', 'name' => '', 'token' => '', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // ['id' => '', 'nick' => '', 'name' => '', 'token' => '', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // ['id' => '', 'nick' => '', 'name' => '', 'token' => '', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        DB::table('telegram_channel')->truncate();
        DB::table('telegram_channel')->insert([
            ['id' => '1', 'genre' => 'channel', 'chat_id' => '-1001958844970', 'name' => 'ZORROR SERVICE CHANNEL', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'genre' => 'channel', 'chat_id' => '-1001802047699', 'name' => 'WILL TEST CHANNEL', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],

            ['id' => '3', 'genre' => 'group', 'chat_id' => '-930240671', 'name' => 'ZORRO SERVICE GROUP', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '4', 'genre' => 'group', 'chat_id' => '-984830424', 'name' => 'WLL TEST GROUP', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],

            ['id' => '11', 'genre' => 'group', 'chat_id' => '-1001177565160', 'name' => 'TFI AUTOTRADING DISCUSSION', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '12', 'genre' => 'group', 'chat_id' => '-1001350986464', 'name' => 'ARA HUNTER stock', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '12', 'genre' => 'group', 'chat_id' => '-1001246140350', 'name' => 'INTRADAY BTST CASH F&O', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);
    }
}
