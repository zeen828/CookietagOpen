<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Model
use App\Models\Crypto\CryptoTarget;

class JustinAllCryptoTargetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 展示: 全時段策略
     * 指令: php artisan db:seed --class=JustinAllCryptoTargetSeeder
     */
    public function run(): void
    {
        $margintype = 'ISOLATED';
        $leverage = 10;
        $value = 800;
        $value_min = 300;
        $value_max = 1600;

        $strategy = '{"refer":"BTCUSDT","formula":{"one_sub":60000,"one_div":60000,"a_min":1,"a_max":30,"two_refer":1.02,"three_refer":0.5,"three_add_where":60000,"three_sub_where":60000,"items":3,"x_min":1,"x_max":5,"prime_buy":1.05,"prime_sell":1.1,"reverse":1.1},"trade":{"pass_min":60000,"pass_max":999999999999,"min":60000,"max":4000000,"dynamically":"300_1600"},"remedy":{"margintype":"ISOLATED","leverage":20},"list":{"a":{"max":10,"min":900,"x":50,"y":60,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":3,"3":9}},"b":{"max":-10,"min":10,"x":30,"y":40,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":2,"3":4}},"c":{"max":-900,"min":-10,"x":15,"y":20,"z":20,"profit":200,"stop":70,"round":{"1":1,"2":1,"3":2}}}}';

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
