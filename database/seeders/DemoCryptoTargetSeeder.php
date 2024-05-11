<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Model
use App\Models\Crypto\CryptoTarget;

class DemoCryptoTargetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 展示：老闆時段策略
     * 指令:: php artisan db:seed --class=DemoCryptoTargetSeeder
     */
    public function run(): void
    {
        // *杜拜最佳賣出時間 700-730pm(-3hr) 1200-1230pm(x) 1045-1115am(-4hr) 0145-0215pm (-2hr)
        // ()為買進時間，抓一小時區間

        // 杜拜 7:00 PM -> 台灣 11:00 PM -> UTC+0 3:00 PM
        // 杜拜 7:30 PM -> 台灣 11:30 PM -> UTC+0 3:30 PM
        // 杜拜 12:00 PM -> 台灣 4:00 PM -> UTC+0 8:00 AM
        // 杜拜 12:30 PM -> 台灣 4:30 PM -> UTC+0 8:30 AM
        // 杜拜 10:45 AM -> 台灣 2:45 PM -> UTC+0 6:45 AM
        // 杜拜 11:15 AM -> 台灣 3:15 PM -> UTC+0 7:15 AM
        // 杜拜 1:45 PM -> 台灣 5:45 PM -> UTC+0 9:45 AM
        // 杜拜 2:15 PM -> 台灣 6:15 PM -> UTC+0 10:15 AM
        // 計算失誤

        // 16:00 - 16:30
        // 12:00 - 12:30
        // 06:45 - 07:15
        // 23:45 - 00:15
        // 杜拜時間 16:00 - 16:30 轉換為台灣時間是 20:00 - 20:30。
        // 杜拜時間 12:00 - 12:30 轉換為台灣時間是 16:00 - 16:30。
        // 杜拜時間 06:45 - 07:15 轉換為台灣時間是 10:45 - 11:15。
        // 杜拜時間 23:45 - 00:15 跨越午夜，轉換為台灣時間是 03:45 - 04:15。

        // $now_date = date('Y-m-d h:i:s');
        CryptoTarget::truncate();
        CryptoTarget::insert([
            [
                'title' => '晚上',
                // 'crypto' => 'SOLUSDT',
                // 'quantity' => 1,
                'side' => 'SELL',
                'margintype' => 'ISOLATED',
                'leverage' => '10',
                'value' => '300',
                'value_min' => '250',
                'value_max' => '900',
                'strategy' => '{"refer":"BTCUSDT","formula":{"k_where":2,"cdr_where":1,"items":3,"min_x":1,"max_x":5,"prime":1.1,"reverse":1.1},"trade":{"pass_min":100,"pass_max":999999999999,"min":50000,"max":4000000,"formula_a":-1.8322640309809e-10,"formula_b":0.00090662389457257,"formula_c":205.12687127911,"value_a":250,"value_b":500,"value_c":900},"remedy":{"margintype":"ISOLATED","leverage":20},"list":{"a":{"max":10,"min":900,"x":50,"y":60,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":3,"3":9}},"b":{"max":-10,"min":10,"x":30,"y":40,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":2,"3":4}},"c":{"max":-900,"min":-10,"x":15,"y":20,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":1,"3":2}}}}',
                'one' => '40',
                'two' => '50',
                'three' => '80',
                'four' => '30',
                'profit' => '100',
                'stop' => '70',
                'target_start_time' => '20:00:00',
                'target_end_time' => '20:31:00',
                'minutes_before' => '0',
                'start_time' => '20:00:00',
                'end_time' => '20:31:00',
                'status' => true,
            ],
            [
                'title' => '下午',
                // 'crypto' => 'SOLUSDT',
                // 'quantity' => 1,
                'side' => 'SELL',
                'margintype' => 'ISOLATED',
                'leverage' => '10',
                'value' => '300',
                'value_min' => '250',
                'value_max' => '900',
                'strategy' => '{"refer":"BTCUSDT","formula":{"k_where":2,"cdr_where":1,"items":3,"min_x":1,"max_x":5,"prime":1.1,"reverse":1.1},"trade":{"pass_min":100,"pass_max":999999999999,"min":50000,"max":4000000,"formula_a":-1.8322640309809e-10,"formula_b":0.00090662389457257,"formula_c":205.12687127911,"value_a":250,"value_b":500,"value_c":900},"remedy":{"margintype":"ISOLATED","leverage":20},"list":{"a":{"max":10,"min":900,"x":50,"y":60,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":3,"3":9}},"b":{"max":-10,"min":10,"x":30,"y":40,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":2,"3":4}},"c":{"max":-900,"min":-10,"x":15,"y":20,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":1,"3":2}}}}',
                'one' => '25',
                'two' => '30',
                'three' => '80',
                'four' => '30',
                'profit' => '100',
                'stop' => '70',
                'target_start_time' => '16:30:00',
                'target_end_time' => '17:01:00',
                'minutes_before' => '0',
                'start_time' => '16:30:00',
                'end_time' => '17:01:00',
                'status' => true,
            ],
            [
                'title' => '上午',
                // 'crypto' => 'SOLUSDT',
                // 'quantity' => 1,
                'side' => 'SELL',
                'margintype' => 'ISOLATED',
                'leverage' => '10',
                'value' => '300',
                'value_min' => '250',
                'value_max' => '900',
                'strategy' => '{"refer":"BTCUSDT","formula":{"k_where":2,"cdr_where":1,"items":3,"min_x":1,"max_x":5,"prime":1.1,"reverse":1.1},"trade":{"pass_min":100,"pass_max":999999999999,"min":50000,"max":4000000,"formula_a":-1.8322640309809e-10,"formula_b":0.00090662389457257,"formula_c":205.12687127911,"value_a":250,"value_b":500,"value_c":900},"remedy":{"margintype":"ISOLATED","leverage":20},"list":{"a":{"max":10,"min":900,"x":50,"y":60,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":3,"3":9}},"b":{"max":-10,"min":10,"x":30,"y":40,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":2,"3":4}},"c":{"max":-900,"min":-10,"x":15,"y":20,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":1,"3":2}}}}',
                'one' => '25',
                'two' => '30',
                'three' => '80',
                'four' => '30',
                'profit' => '100',
                'stop' => '70',
                'target_start_time' => '10:45:00',
                'target_end_time' => '11:16:00',
                'minutes_before' => '0',
                'start_time' => '10:45:00',
                'end_time' => '11:16:00',
                'status' => true,
            ],
            [
                'title' => '凌晨',
                // 'crypto' => 'SOLUSDT',
                // 'quantity' => 1,
                'side' => 'SELL',
                'margintype' => 'ISOLATED',
                'leverage' => '10',
                'value' => '300',
                'value_min' => '250',
                'value_max' => '900',
                'strategy' => '{"refer":"BTCUSDT","formula":{"k_where":2,"cdr_where":1,"items":3,"min_x":1,"max_x":5,"prime":1.1,"reverse":1.1},"trade":{"pass_min":100,"pass_max":999999999999,"min":50000,"max":4000000,"formula_a":-1.8322640309809e-10,"formula_b":0.00090662389457257,"formula_c":205.12687127911,"value_a":250,"value_b":500,"value_c":900},"remedy":{"margintype":"ISOLATED","leverage":20},"list":{"a":{"max":10,"min":900,"x":50,"y":60,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":3,"3":9}},"b":{"max":-10,"min":10,"x":30,"y":40,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":2,"3":4}},"c":{"max":-900,"min":-10,"x":15,"y":20,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":1,"3":2}}}}',
                'one' => '25',
                'two' => '30',
                'three' => '80',
                'four' => '30',
                'profit' => '100',
                'stop' => '70',
                'target_start_time' => '03:45:00',
                'target_end_time' => '04:16:00',
                'minutes_before' => '0',
                'start_time' => '03:45:00',
                'end_time' => '04:16:00',
                'status' => true,
            ],

            [
                'title' => '開發用全時段',
                // 'crypto' => 'SOLUSDT',
                // 'quantity' => 1,
                'side' => 'SELL',
                'margintype' => 'ISOLATED',
                'leverage' => '10',
                'value' => '10',
                'value_min' => '10',
                'value_max' => '20',
                'strategy' => '{"refer":"BTCUSDT","formula":{"k_where":2,"cdr_where":1,"items":3,"min_x":1,"max_x":5,"prime":1.1,"reverse":1.1},"trade":{"pass_min":100,"pass_max":999999999999,"min":50000,"max":4000000,"formula_a":-1.8322640309809e-10,"formula_b":0.00090662389457257,"formula_c":205.12687127911,"value_a":250,"value_b":500,"value_c":900},"remedy":{"margintype":"ISOLATED","leverage":20},"list":{"a":{"max":10,"min":900,"x":50,"y":60,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":3,"3":9}},"b":{"max":-10,"min":10,"x":30,"y":40,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":2,"3":4}},"c":{"max":-900,"min":-10,"x":15,"y":20,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":1,"3":2}}}}',
                'one' => '25',
                'two' => '30',
                'three' => '80',
                'four' => '30',
                'profit' => '100',
                'stop' => '70',
                'target_start_time' => '00:00:01',
                'target_end_time' => '23:59:59',
                'minutes_before' => '0',
                'start_time' => '00:00:01',
                'end_time' => '23:59:59',
                'status' => false,
            ],
        ]);
    }
}
