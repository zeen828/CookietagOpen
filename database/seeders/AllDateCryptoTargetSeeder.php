<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Model
use App\Models\Crypto\CryptoTarget;

class AllDateCryptoTargetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 展示: 全時段策略
     * 指令: php artisan db:seed --class=AllDateCryptoTargetSeeder
     */
    public function run(): void
    {
        // 杜拜時間 03:00-03:30 → 台灣時間 07:00-07:30
        // 杜拜時間 04:30-05:00 → 台灣時間 08:30-09:00
        // 杜拜時間 06:45-07:15 → 台灣時間 10:45-11:15
        // 杜拜時間 08:30-09:00 → 台灣時間 12:30-13:00
        // 杜拜時間 12:30-13:00 → 台灣時間 16:30-17:00
        // 杜拜時間 16:00-16:30 → 台灣時間 20:00-20:30
        // 杜拜時間 18:45-19:15 → 台灣時間 22:45-23:15
        // 杜拜時間 22:45-23:15 → 台灣時間 02:45-03:15（隔日）
        // 杜拜時間 23:45-00:15 → 台灣時間 03:45-04:15（隔日）

        // $a = [
        //     'refer' => 'BTCUSDT',// 參考
        //     'formula' => [// 變數
        //         'one_sub' => 60000,// (參考幣(BTC)目前價 - [60000]) / 60000 = A : 取絕對值,介於1-30
        //         'one_div' => 60000,// (參考幣(BTC)目前價 - 60000) / [60000] = A : 取絕對值,介於1-30
        //         'a_min' => 1,// (參考幣(BTC)目前價 - 60000) / 60000 = A : 取絕對值,介於[1]-30 : 最小
        //         'a_max' => 30,// (參考幣(BTC)目前價 - 60000) / 60000 = A : 取絕對值,介於1-[30] : 最大
        //         'two_refer' => 1.02,// A * ([1.02]^A) = B
        //         'three_refer' => 0.5,// (24h最大值 + 24h最小值) * [0.5] * (1 - (B / 100)) = C
        //         'three_add_where' => 60000,// (24h最大值 + 24h最小值) * 0.5 * (1 + (B / 100)) = C : 低於[60000] : 1 + (B / 100)
        //         'three_sub_where' => 60000,// (24h最大值 + 24h最小值) * 0.5 * (1 - (B / 100)) = C : 高於[60000] : 1 - (B / 100)
        //         'items' => 3,// 取得名次筆數
        //         'x_min' => 1,// X的最小
        //         'x_max' => 5,// X的最大
        //         'prime_buy' => 1.05,// 作多浮動獲利：X*(1.05^X)*10
        //         'prime_sell' => 1.05,// 作空浮動獲利：X*(1.1^X)*10
        //         'reverse' => 1.1,// 反轉條件：1.1^X*28
        //     ],
        //     'trade' => [// 成交量判斷浮動價值
        //         'pass_min' => 100,
        //         'pass_max' => 999999999999,
        //         'min' => 50000,
        //         'max' => 4000000,
        //         'dynamically' => '20_40',
        //     ],
        //     'remedy' => [// 補單
        //         'margintype' => 'ISOLATED',
        //         'leverage' => 20,
        //     ],
        //     'list' => [
        //         'a' => [
        //             'max' => 10, 'min' => 900,
        //             'x' => 50, 'y' => 60, 'z' =>20,
        //             'profit' => 200, 'stop'=> 70,
        //             'round' => [ '1' => 1, '2' => 3, '3' => 9 ],
        //         ],
        //         'b' => [
        //             'max' => -10, 'min' => 10,
        //             'x' => 30, 'y' => 40, 'z' =>20,
        //             'profit' => 200, 'stop'=> 70,
        //             'round' => [ '1' => 1, '2' => 2, '3' => 4 ],
        //         ],
        //         'c' => [
        //             'max' => -900, 'min' => -10,
        //             'x' => 15, 'y' => 20, 'z' =>20,
        //             'profit' => 200, 'stop'=> 70,
        //             'round' => [ '1' => 1, '2' => 1, '3' => 2 ],
        //         ],
        //     ],
        // ];
        // echo json_encode($a);

        $margintype = 'ISOLATED';
        $leverage = 10;
        $value = 30;
        $value_min = 20;
        $value_max = 40;

        $strategy = '{"refer":"BTCUSDT","formula":{"one_sub":60000,"one_div":60000,"a_min":1,"a_max":30,"two_refer":1.02,"three_refer":0.5,"three_add_where":60000,"three_sub_where":60000,"items":3,"x_min":1,"x_max":5,"prime_buy":1.05,"prime_sell":1.05,"reverse":1.1},"trade":{"pass_min":100,"pass_max":999999999999,"min":50000,"max":4000000,"dynamically":"20_40"},"remedy":{"margintype":"ISOLATED","leverage":20},"list":{"a":{"max":10,"min":900,"x":50,"y":60,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":3,"3":9}},"b":{"max":-10,"min":10,"x":30,"y":40,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":2,"3":4}},"c":{"max":-900,"min":-10,"x":15,"y":20,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":1,"3":2}}}}';

        $profit = 100;
        $stop = 50;

        // $now_date = date('Y-m-d h:i:s');
        CryptoTarget::truncate();
        CryptoTarget::insert([
            [
                'title' => '開發用全時段',
                'side' => 'SELL',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value' => $value,
                'value_min' => $value_min,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'one' => '25',
                'two' => '30',
                'three' => '80',
                'four' => '30',
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '00:00:01',
                'target_end_time' => '23:59:59',
                'minutes_before' => '0',
                'start_time' => '00:00:01',
                'end_time' => '23:59:59',
                'status' => false,
            ],

            [
                'title' => '凌晨-1',
                'side' => 'SELL',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value' => $value,
                'value_min' => $value_min,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'one' => '25',
                'two' => '30',
                'three' => '80',
                'four' => '30',
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '02:45:00',
                'target_end_time' => '03:16:00',
                'minutes_before' => '0',
                'start_time' => '02:45:00',
                'end_time' => '03:16:00',
                'status' => true,
            ],

            [
                'title' => '凌晨-2',
                'side' => 'SELL',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value' => $value,
                'value_min' => $value_min,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'one' => '25',
                'two' => '30',
                'three' => '80',
                'four' => '30',
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '03:45:00',
                'target_end_time' => '04:16:00',
                'minutes_before' => '0',
                'start_time' => '03:45:00',
                'end_time' => '04:16:00',
                'status' => true,
            ],

            [
                'title' => '上午-1',
                'side' => 'SELL',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value' => $value,
                'value_min' => $value_min,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'one' => '25',
                'two' => '30',
                'three' => '80',
                'four' => '30',
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '07:00:00',
                'target_end_time' => '07:31:00',
                'minutes_before' => '0',
                'start_time' => '07:00:00',
                'end_time' => '07:31:00',
                'status' => true,
            ],

            [
                'title' => '上午-2',
                'side' => 'SELL',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value' => $value,
                'value_min' => $value_min,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'one' => '25',
                'two' => '30',
                'three' => '80',
                'four' => '30',
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '08:30:00',
                'target_end_time' => '09:01:00',
                'minutes_before' => '0',
                'start_time' => '08:30:00',
                'end_time' => '09:01:00',
                'status' => true,
            ],

            [
                'title' => '上午-3',
                'side' => 'SELL',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value' => $value,
                'value_min' => $value_min,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'one' => '25',
                'two' => '30',
                'three' => '80',
                'four' => '30',
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '10:45:00',
                'target_end_time' => '11:16:00',
                'minutes_before' => '0',
                'start_time' => '10:45:00',
                'end_time' => '11:16:00',
                'status' => true,
            ],

            [
                'title' => '下午-1',
                'side' => 'SELL',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value' => $value,
                'value_min' => $value_min,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'one' => '25',
                'two' => '30',
                'three' => '80',
                'four' => '30',
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '12:30:00',
                'target_end_time' => '13:01:00',
                'minutes_before' => '0',
                'start_time' => '12:30:00',
                'end_time' => '13:01:00',
                'status' => true,
            ],

            [
                'title' => '下午-2',
                'side' => 'SELL',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value' => $value,
                'value_min' => $value_min,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'one' => '25',
                'two' => '30',
                'three' => '80',
                'four' => '30',
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '16:30:00',
                'target_end_time' => '17:01:00',
                'minutes_before' => '0',
                'start_time' => '16:30:00',
                'end_time' => '17:01:00',
                'status' => true,
            ],

            [
                'title' => '晚上-1',
                'side' => 'SELL',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value' => $value,
                'value_min' => $value_min,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'one' => '40',
                'two' => '50',
                'three' => '80',
                'four' => '30',
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '20:00:00',
                'target_end_time' => '20:31:00',
                'minutes_before' => '0',
                'start_time' => '20:00:00',
                'end_time' => '20:31:00',
                'status' => true,
            ],

            [
                'title' => '晚上-2',
                'side' => 'SELL',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value' => $value,
                'value_min' => $value_min,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'one' => '40',
                'two' => '50',
                'three' => '80',
                'four' => '30',
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '22:45:00',
                'target_end_time' => '23:16:00',
                'minutes_before' => '0',
                'start_time' => '22:45:00',
                'end_time' => '23:16:00',
                'status' => true,
            ],
        ]);
    }
}
