<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Model
use App\Models\Crypto\CryptoTarget;

class JustinCryptoTargetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 展示：老闆運作策略設定
     * php artisan db:seed --class=JustinCryptoTargetSeeder
     */
    public function run(): void
    {
        // $now_date = date('Y-m-d h:i:s');
        CryptoTarget::truncate();
        CryptoTarget::insert([
            [
                'title' => '凌晨',
                // 'crypto' => 'SOLUSDT',
                // 'quantity' => 1,
                'side' => 'SELL',
                'margintype' => 'ISOLATED',
                'leverage' => '10',
                'value' => '800',
                'value_min' => '300',
                'value_max' => '1600',
                'strategy' => '{"refer":"BTCUSDT","formula":{"k_where":2,"cdr_where":1,"items":3,"min_x":1,"max_x":5,"prime":1.1,"reverse":1.1},"trade":{"pass_min":60000,"pass_max":999999999999,"min":50000,"max":4000000,"formula_a":-2.3040411365285e-10,"formula_b":0.0012653899400092,"formula_c":224.9060584086,"value_a":300,"value_b":800,"value_c":1600},"remedy":{"margintype":"ISOLATED","leverage":20},"list":{"a":{"max":10,"min":900,"x":50,"y":60,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":3,"3":9}},"b":{"max":-10,"min":10,"x":30,"y":40,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":2,"3":4}},"c":{"max":-900,"min":-10,"x":15,"y":20,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":1,"3":2}}}}',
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
                'title' => '上午',
                // 'crypto' => 'SOLUSDT',
                // 'quantity' => 1,
                'side' => 'SELL',
                'margintype' => 'ISOLATED',
                'leverage' => '10',
                'value' => '800',
                'value_min' => '300',
                'value_max' => '1600',
                'strategy' => '{"refer":"BTCUSDT","formula":{"k_where":2,"cdr_where":1,"items":3,"min_x":1,"max_x":5,"prime":1.1,"reverse":1.1},"trade":{"pass_min":60000,"pass_max":999999999999,"min":50000,"max":4000000,"formula_a":-2.3040411365285e-10,"formula_b":0.0012653899400092,"formula_c":224.9060584086,"value_a":300,"value_b":800,"value_c":1600},"remedy":{"margintype":"ISOLATED","leverage":20},"list":{"a":{"max":10,"min":900,"x":50,"y":60,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":3,"3":9}},"b":{"max":-10,"min":10,"x":30,"y":40,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":2,"3":4}},"c":{"max":-900,"min":-10,"x":15,"y":20,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":1,"3":2}}}}',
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
                'title' => '下午',
                // 'crypto' => 'SOLUSDT',
                // 'quantity' => 1,
                'side' => 'SELL',
                'margintype' => 'ISOLATED',
                'leverage' => '10',
                'value' => '800',
                'value_min' => '300',
                'value_max' => '1600',
                'strategy' => '{"refer":"BTCUSDT","formula":{"k_where":2,"cdr_where":1,"items":3,"min_x":1,"max_x":5,"prime":1.1,"reverse":1.1},"trade":{"pass_min":60000,"pass_max":999999999999,"min":50000,"max":4000000,"formula_a":-2.3040411365285e-10,"formula_b":0.0012653899400092,"formula_c":224.9060584086,"value_a":300,"value_b":800,"value_c":1600},"remedy":{"margintype":"ISOLATED","leverage":20},"list":{"a":{"max":10,"min":900,"x":50,"y":60,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":3,"3":9}},"b":{"max":-10,"min":10,"x":30,"y":40,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":2,"3":4}},"c":{"max":-900,"min":-10,"x":15,"y":20,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":1,"3":2}}}}',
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
                'title' => '晚上',
                // 'crypto' => 'SOLUSDT',
                // 'quantity' => 1,
                'side' => 'SELL',
                'margintype' => 'ISOLATED',
                'leverage' => '10',
                'value' => '800',
                'value_min' => '300',
                'value_max' => '1600',
                'strategy' => '{"refer":"BTCUSDT","formula":{"k_where":2,"cdr_where":1,"items":3,"min_x":1,"max_x":5,"prime":1.1,"reverse":1.1},"trade":{"pass_min":60000,"pass_max":999999999999,"min":50000,"max":4000000,"formula_a":-2.3040411365285e-10,"formula_b":0.0012653899400092,"formula_c":224.9060584086,"value_a":300,"value_b":800,"value_c":1600},"remedy":{"margintype":"ISOLATED","leverage":20},"list":{"a":{"max":10,"min":900,"x":50,"y":60,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":3,"3":9}},"b":{"max":-10,"min":10,"x":30,"y":40,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":2,"3":4}},"c":{"max":-900,"min":-10,"x":15,"y":20,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":1,"3":2}}}}',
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

        ]);
    }
}
