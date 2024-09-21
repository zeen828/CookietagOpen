<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaravelAdmin04MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 後台資料 - 菜單
     * 
     * 指令:: php artisan db:seed --class=LaravelAdmin04MenuSeeder
     * 
     * @return void
     */
    public function run()
    {
        $now_date = date('Y-m-d h:i:s');

        // 菜單
        DB::table('admin_menu')->truncate();
        DB::table('admin_menu')->insert([
            // 首頁
            ['id' => '1', 'parent_id' => '0', 'order' => '1', 'title' => '儀表板', 'icon' => 'fa-dashboard', 'uri' => '/', 'created_at' => $now_date, 'updated_at' => $now_date],
            // System
            ['id' => '2', 'parent_id' => '0', 'order' => '800', 'title' => '系統管理', 'icon' => 'fa-users', 'uri' => NULL, 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '3', 'parent_id' => '2', 'order' => '801', 'title' => '用戶管理', 'icon' => 'fa-users', 'uri' => 'auth/users', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '4', 'parent_id' => '2', 'order' => '802', 'title' => '角色管理', 'icon' => 'fa-user', 'uri' => 'auth/roles', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '5', 'parent_id' => '2', 'order' => '803', 'title' => '權限管理', 'icon' => 'fa-ban', 'uri' => 'auth/permissions', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '6', 'parent_id' => '2', 'order' => '804', 'title' => '選單管理', 'icon' => 'fa-bars', 'uri' => 'auth/menu', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '7', 'parent_id' => '2', 'order' => '805', 'title' => '操作日誌', 'icon' => 'fa-history', 'uri' => 'auth/logs', 'created_at' => $now_date, 'updated_at' => $now_date],
            // Helpers
            ['id' => '8', 'parent_id' => '0', 'order' => '850', 'title' => 'Helpers', 'icon' => 'fa-gears', 'uri' => NULL, 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '9', 'parent_id' => '8', 'order' => '851', 'title' => 'Scaffold', 'icon' => 'fa-keyboard-o', 'uri' => 'helpers/scaffold', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '10', 'parent_id' => '8', 'order' => '852', 'title' => 'Database terminal', 'icon' => 'fa-database', 'uri' => 'helpers/terminal/database', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '11', 'parent_id' => '8', 'order' => '853', 'title' => 'Laravel artisan', 'icon' => 'fa-terminal', 'uri' => 'helpers/terminal/artisan', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '12', 'parent_id' => '8', 'order' => '854', 'title' => 'Routes', 'icon' => 'fa-list-alt', 'uri' => 'helpers/routes', 'created_at' => $now_date, 'updated_at' => $now_date],
            // Laravel-Admin 額外安裝套件
            ['id' => '13', 'parent_id' => '0', 'order' => '860', 'title' => 'Helpers-2', 'icon' => 'fa-gears', 'uri' => NULL, 'created_at' => $now_date, 'updated_at' => $now_date],
            //     ['id' => '14', 'parent_id' => '13', 'order' => '861', 'title' => 'Log viewer', 'icon' => 'fa-database', 'uri' => 'logs', 'created_at' => $now_date, 'updated_at' => $now_date],
            //     ['id' => '15', 'parent_id' => '13', 'order' => '862', 'title' => 'Backup', 'icon' => 'fa-copy', 'uri' => 'backup', 'created_at' => $now_date, 'updated_at' => $now_date],
            //     ['id' => '16', 'parent_id' => '13', 'order' => '863', 'title' => '', 'icon' => '', 'uri' => '', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '17', 'parent_id' => '13', 'order' => '864', 'title' => 'Api-Tests', 'icon' => 'fa-sliders', 'uri' => 'api-tester', 'created_at' => $now_date, 'updated_at' => $now_date],
            //     ['id' => '18', 'parent_id' => '13', 'order' => '865', 'title' => '', 'icon' => '', 'uri' => '', 'created_at' => $now_date, 'updated_at' => $now_date],
            //     ['id' => '19', 'parent_id' => '13', 'order' => '866', 'title' => '', 'icon' => '', 'uri' => '', 'created_at' => $now_date, 'updated_at' => $now_date],
            //     ['id' => '20', 'parent_id' => '13', 'order' => '867', 'title' => '', 'icon' => '', 'uri' => '', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '21', 'parent_id' => '13', 'order' => '868', 'title' => 'Redis-Manager', 'icon' => 'fa-sellsy', 'uri' => 'redis', 'created_at' => $now_date, 'updated_at' => $now_date],

            // 紙飛機
            ['id' => '100', 'parent_id' => '0', 'order' => '100', 'title' => '紙飛機', 'icon' => 'fa-send-o', 'uri' => NULL, 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '101', 'parent_id' => '100', 'order' => '101', 'title' => '機器人', 'icon' => 'fa-pinterest', 'uri' => 'telegram/bots', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '102', 'parent_id' => '100', 'order' => '102', 'title' => '指令', 'icon' => 'fa-user-secret', 'uri' => 'telegram/bot/processes', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '103', 'parent_id' => '100', 'order' => '103', 'title' => '頻道', 'icon' => 'fa-feed', 'uri' => 'telegram/channels', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '104', 'parent_id' => '100', 'order' => '104', 'title' => '頻道排程', 'icon' => 'fa-codepen', 'uri' => 'telegram/channel/crons', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '105', 'parent_id' => '100', 'order' => '105', 'title' => '劇本', 'icon' => 'fa-weixin', 'uri' => 'telegram/dramas', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '106', 'parent_id' => '100', 'order' => '106', 'title' => '劇本訊息', 'icon' => 'fa-weixin', 'uri' => 'telegram/drama/messages', 'created_at' => $now_date, 'updated_at' => $now_date],

            // 用戶
            ['id' => '150', 'parent_id' => '0', 'order' => '150', 'title' => '用戶管理', 'icon' => 'fa-graduation-cap', 'uri' => NULL, 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '151', 'parent_id' => '150', 'order' => '151', 'title' => '藝術家管理', 'icon' => 'fa-microphone', 'uri' => 'users/artists', 'created_at' => $now_date, 'updated_at' => $now_date],

            // 咒語管理
            ['id' => '200', 'parent_id' => '0', 'order' => '200', 'title' => '咒語管理', 'icon' => 'fa-bullhorn', 'uri' => NULL, 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '201', 'parent_id' => '200', 'order' => '201', 'title' => '外貌咒語', 'icon' => 'fa-tripadvisor', 'uri' => 'spell/appearance', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '202', 'parent_id' => '200', 'order' => '202', 'title' => '性別咒語', 'icon' => 'fa-venus-mars', 'uri' => 'spell/gender', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '203', 'parent_id' => '200', 'order' => '203', 'title' => '頭髮咒語', 'icon' => 'fa-scissors', 'uri' => 'spell/hair', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '204', 'parent_id' => '200', 'order' => '204', 'title' => '眼睛咒語', 'icon' => 'fa-eye', 'uri' => 'spell/eye', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '205', 'parent_id' => '200', 'order' => '205', 'title' => '人種咒語', 'icon' => 'fa-universal-access', 'uri' => 'spell/race', 'created_at' => $now_date, 'updated_at' => $now_date],

            // 網站管理
            ['id' => '300', 'parent_id' => '0', 'order' => '300', 'title' => '網站管理', 'icon' => 'fa-cogs', 'uri' => NULL, 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '301', 'parent_id' => '300', 'order' => '301', 'title' => '國家管理', 'icon' => 'fa-fa', 'uri' => 'website/country', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '302', 'parent_id' => '300', 'order' => '302', 'title' => '城市管理', 'icon' => 'fa-map-marker', 'uri' => 'website/city', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '303', 'parent_id' => '300', 'order' => '303', 'title' => '區域管理', 'icon' => 'fa-map-pin', 'uri' => 'website/area', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '304', 'parent_id' => '300', 'order' => '304', 'title' => '城市區域', 'icon' => 'fa-map-o', 'uri' => 'website/city_area', 'created_at' => $now_date, 'updated_at' => $now_date],

            // 加密貨幣-幣安-策略二
            ['id' => '350', 'parent_id' => '0', 'order' => '350', 'title' => '加密貨幣-策略二', 'icon' => 'fa-bitcoin', 'uri' => NULL, 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '351', 'parent_id' => '350', 'order' => '351', 'title' => '任務設定', 'icon' => 'fa-gg', 'uri' => 'crypto/binance/one/cron', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '352', 'parent_id' => '350', 'order' => '352', 'title' => '檢測紀錄', 'icon' => 'fa-list', 'uri' => 'crypto/binance/one/log', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '353', 'parent_id' => '350', 'order' => '353', 'title' => '策略紀錄一', 'icon' => 'fa-list', 'uri' => 'crypto/binance/one/onelogs', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '354', 'parent_id' => '350', 'order' => '354', 'title' => '策略紀錄二', 'icon' => 'fa-list', 'uri' => 'crypto/binance/one/twologs', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '355', 'parent_id' => '350', 'order' => '355', 'title' => '策略紀錄三', 'icon' => 'fa-list', 'uri' => 'crypto/binance/one/threelogs', 'created_at' => $now_date, 'updated_at' => $now_date],

            // 加密貨幣-幣安-插針
            ['id' => '400', 'parent_id' => '0', 'order' => '400', 'title' => '加密貨幣-插針', 'icon' => 'fa-bitcoin', 'uri' => NULL, 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '401', 'parent_id' => '400', 'order' => '401', 'title' => '插針設定', 'icon' => 'fa-bullhorn', 'uri' => 'crypto/binance/supervision/one/cron', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '402', 'parent_id' => '400', 'order' => '402', 'title' => '插針紀錄一', 'icon' => 'fa-list', 'uri' => 'crypto/binance/supervision/one/logs', 'created_at' => $now_date, 'updated_at' => $now_date],

            // 加密貨幣-幣安-滾倉
            ['id' => '450', 'parent_id' => '0', 'order' => '450', 'title' => '加密貨幣-滾倉', 'icon' => 'fa-bitcoin', 'uri' => NULL, 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '451', 'parent_id' => '450', 'order' => '451', 'title' => '滾倉設定', 'icon' => 'fa-bullhorn', 'uri' => 'crypto/binance/scroll/one/target', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '452', 'parent_id' => '450', 'order' => '452', 'title' => '滾倉紀錄一', 'icon' => 'fa-list', 'uri' => 'crypto/binance/scroll/one/logs', 'created_at' => $now_date, 'updated_at' => $now_date],

            // 加密貨幣-幣安-布林通道
            ['id' => '500', 'parent_id' => '0', 'order' => '500', 'title' => '加密貨幣-布林通道', 'icon' => 'fa-bitcoin', 'uri' => NULL, 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '501', 'parent_id' => '500', 'order' => '501', 'title' => '布林設定', 'icon' => 'fa-gg', 'uri' => 'crypto/binance/two/cron', 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '502', 'parent_id' => '500', 'order' => '502', 'title' => '布林紀錄一', 'icon' => 'fa-list', 'uri' => 'crypto/binance/two/log', 'created_at' => $now_date, 'updated_at' => $now_date],

            // 加密貨幣-幣安-圖表
            ['id' => '550', 'parent_id' => '0', 'order' => '550', 'title' => '圖表', 'icon' => 'fa-line-chart', 'uri' => NULL, 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '551', 'parent_id' => '550', 'order' => '551', 'title' => 'K線', 'icon' => 'fa-line-chart', 'uri' => 'chart/crypto/kline', 'created_at' => $now_date, 'updated_at' => $now_date],
                
            // GCS檔案
            ['id' => '700', 'parent_id' => '0', 'order' => '700', 'title' => 'GoogleCloud', 'icon' => 'fa-google', 'uri' => NULL, 'created_at' => $now_date, 'updated_at' => $now_date],
                ['id' => '701', 'parent_id' => '700', 'order' => '701', 'title' => 'GCS-檔案', 'icon' => 'fa-cloud-upload', 'uri' => 'google/gcs/files', 'created_at' => $now_date, 'updated_at' => $now_date],

        ]);
    }
}
