<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaravelAdmin03PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 後台資料 - 權限
     * 
     * 指令:: php artisan db:seed --class=LaravelAdmin03PermissionsSeeder
     * 
     * @return void
     */
    public function run()
    {
        $now_date = date('Y-m-d h:i:s');

        // 權限
        DB::table('admin_permissions')->truncate();
        DB::table('admin_permissions')->insert([
            // system
            // 可用號碼1~6(使用到:6)
            ['id' => '1', 'name' => 'All permission', 'slug' => '*', 'http_method' => '', 'http_path' => "*\r\n", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'name' => '儀表板', 'slug' => 'dashboard', 'http_method' => 'GET', 'http_path' => "/dashboard\r\n", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '3', 'name' => '登入登出', 'slug' => 'auth.login', 'http_method' => '', 'http_path' => "/auth/login\r\n/auth/logout\r\n", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '4', 'name' => '會員設定', 'slug' => 'auth.setting', 'http_method' => 'GET,PUT', 'http_path' => "/auth/setting\r\n", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '5', 'name' => '系統管理', 'slug' => 'auth.management', 'http_method' => '', 'http_path' => "/auth/users\r\n/auth/users/*\r\n/auth/roles\r\n/auth/roles/*\r\n/auth/permissions\r\n/auth/permissions/*\r\n/auth/menu\r\n/auth/menu/*\r\n/auth/logs\r\n/auth/logs/*\r\n", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '6', 'name' => 'Admin helpers', 'slug' => 'ext.helpers', 'http_method' => '', 'http_path' => "/helpers/*", 'created_at' => $now_date, 'updated_at' => $now_date],
            // 紙飛機
            ['id' => '101', 'name' => '紙飛機-機器人', 'slug' => 'telegram.bots', 'http_method' => '', 'http_path' => "/telegram/bots\r\n/telegram/bots/*", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '102', 'name' => '紙飛機-指令流程', 'slug' => 'telegram.bot.processes', 'http_method' => '', 'http_path' => "/telegram/bot/processes\r\n/telegram/bot/processes/*", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '103', 'name' => '紙飛機-頻道', 'slug' => 'telegram.channels', 'http_method' => '', 'http_path' => "/telegram/channels\r\n/telegram/channels/*", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '104', 'name' => '紙飛機-頻道排程', 'slug' => 'telegram.channel.crons', 'http_method' => '', 'http_path' => "/telegram/channel/crons\r\n/telegram/channel/crons/*", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '105', 'name' => '紙飛機-劇本', 'slug' => 'telegram.dramas', 'http_method' => '', 'http_path' => "/telegram/dramas\r\n/telegram/dramas/*", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '106', 'name' => '紙飛機-劇本台詞', 'slug' => 'telegram.drama.messages', 'http_method' => '', 'http_path' => "/telegram/drama/messages\r\n/telegram/drama/messages/*", 'created_at' => $now_date, 'updated_at' => $now_date],
            // 加密貨幣-幣安
            ['id' => '351', 'name' => '加密貨幣-幣安-任務設定-讀', 'slug' => 'crypto.binance.cron.l', 'http_method' => 'GET', 'http_path' => "/crypto/binance/cron", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '352', 'name' => '加密貨幣-幣安-任務設定-寫', 'slug' => 'crypto.binance.cron.s', 'http_method' => '', 'http_path' => "/crypto/binance/cron\r\n/crypto/binance/cron/*", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '353', 'name' => '加密貨幣-幣安-檢測紀錄-讀', 'slug' => 'crypto.binance.log.l', 'http_method' => 'GET', 'http_path' => "/crypto/binance/log", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '354', 'name' => '加密貨幣-幣安-檢測紀錄-寫', 'slug' => 'crypto.binance.log.s', 'http_method' => '', 'http_path' => "/crypto/binance/log\r\n/crypto/binance/log/*", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '355', 'name' => '加密貨幣-幣安-策略一紀錄-讀', 'slug' => 'crypto.binance.onelog.l', 'http_method' => 'GET', 'http_path' => "/crypto/binance/onelogs", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '356', 'name' => '加密貨幣-幣安-策略一紀錄-寫', 'slug' => 'crypto.binance.onelog.s', 'http_method' => '', 'http_path' => "/crypto/binance/onelogs\r\n/crypto/binance/onelogs/*", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '357', 'name' => '加密貨幣-幣安-策略二紀錄-讀', 'slug' => 'crypto.binance.twolog.l', 'http_method' => 'GET', 'http_path' => "/crypto/binance/twologs", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '358', 'name' => '加密貨幣-幣安-策略二紀錄-寫', 'slug' => 'crypto.binance.twolog.s', 'http_method' => '', 'http_path' => "/crypto/binance/twologs\r\n/crypto/binance/twologs/*", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '359', 'name' => '加密貨幣-幣安-策略三紀錄-讀', 'slug' => 'crypto.binance.threelog.l', 'http_method' => 'GET', 'http_path' => "/crypto/binance/threelogs", 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '360', 'name' => '加密貨幣-幣安-策略三紀錄-寫', 'slug' => 'crypto.binance.threelog.s', 'http_method' => '', 'http_path' => "/crypto/binance/threelogs\r\n/crypto/binance/threelogs/*", 'created_at' => $now_date, 'updated_at' => $now_date],
            // GCS檔案
            ['id' => '701', 'name' => 'GoogleCloud-GCS-檔案', 'slug' => 'google.cloud.gcs.files', 'http_method' => '', 'http_path' => "/google/gcs/files\r\n/google/gcs/files/*", 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);
    }
}
