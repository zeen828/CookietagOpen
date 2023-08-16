<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TelegramBotSetSeeder extends Seeder
{
    /**
     * Run the database seeds.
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
            ['id' => '2', 'nick' => 'Parcat', 'name' => 'ParcatBot', 'token' => '6583717041:AAHf5b_5yqVBbMHqyd2ovTAaBh9yu4xLc0g', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '3', 'nick' => 'Haolun', 'name' => 'HaolunBot', 'token' => '6179771104:AAHJPIx7veTRjNqtSmoHIDcpdMwq6q7pOvM', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '4', 'nick' => 'Adam', 'name' => 'LiAdamBot', 'token' => '6633289167:AAFJzUDA2qXxLysBm9Dx_ep5nZIbcYPtfHg', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '5', 'nick' => 'Lin Wei Tong', 'name' => 'LinWeiTongBot', 'token' => '6534627521:AAF7HvmGnplYM3sIZuWi9RvwFjsWZsrTTyQ', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // ['id' => '6', 'nick' => '', 'name' => '', 'token' => '', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // ['id' => '7', 'nick' => '', 'name' => '', 'token' => '', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // ['id' => '8', 'nick' => '', 'name' => '', 'token' => '', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // ['id' => '9', 'nick' => '', 'name' => '', 'token' => '', 'actor' => true, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            
        ]);

        DB::table('telegram_channel')->truncate();
        DB::table('telegram_channel')->insert([
            ['id' => '1', 'chat_id' => '-1001958844970', 'name' => 'ZORROR SERVICE CHANNEL', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'chat_id' => '-1001802047699', 'name' => 'WILL TEST CHANNEL', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);
    }
}
