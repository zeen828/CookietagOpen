<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Model
use App\Models\Crypto\CryptoTargetTwo;

class DemoTwoCryptoTargetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 展示: 老闆時段策略
     * 指令: php artisan db:seed --class=DemoTwoCryptoTargetSeeder
     */
    public function run(): void
    {
        $opt = [
            'refer' => 'BTCUSDT',// 參考
            'formula' => [// 變數
                'one_sub' => 60000,// (參考幣(BTC)目前價 - [60000]) / 60000 = A : 取絕對值,介於1-30
                'one_div' => 60000,// (參考幣(BTC)目前價 - 60000) / [60000] = A : 取絕對值,介於1-30
                'a_min' => 1,// (參考幣(BTC)目前價 - 60000) / 60000 = A : 取絕對值,介於[1]-30 : 最小
                'a_max' => 30,// (參考幣(BTC)目前價 - 60000) / 60000 = A : 取絕對值,介於1-[30] : 最大
                'two_refer' => 1.02,// A * ([1.02]^A) = B
                'three_refer' => 0.5,// (24h最大值 + 24h最小值) * [0.5] * (1 - (B / 100)) = C
                'three_add_where' => 60000,// (24h最大值 + 24h最小值) * 0.5 * (1 + (B / 100)) = C : 低於[60000] : 1 + (B / 100)
                'three_sub_where' => 60000,// (24h最大值 + 24h最小值) * 0.5 * (1 - (B / 100)) = C : 高於[60000] : 1 - (B / 100)
                'items' => 3,// 取得名次筆數
                'x_min' => 1,// X的最小
                'x_max' => 5,// X的最大
                'prime_buy' => 1.05,// 作多浮動獲利：X*(1.05^X)*10
                'prime_sell' => 1.05,// 作空浮動獲利：X*(1.1^X)*10
                'reverse' => 1.1,// 反轉條件：1.1^X*28
            ],
            'trade' => [// 成交量判斷浮動價值
                'pass_min' => 100,
                'pass_max' => 999999999999,
                'min' => 60000,
                'max' => 4000000,
                'dynamically' => '20_20',
            ],
            'remedy' => [// 補單
                'margintype' => 'ISOLATED',
                'leverage' => 20,
            ],
            'list' => [
                'a' => [
                    'max' => 10, 'min' => 900,
                    'x' => 50, 'y' => 60, 'z' =>20,
                    'profit' => 200, 'stop'=> 70,
                    'round' => [ '1' => 1, '2' => 3, '3' => 9 ],
                ],
                'b' => [
                    'max' => -10, 'min' => 10,
                    'x' => 30, 'y' => 40, 'z' =>20,
                    'profit' => 200, 'stop'=> 70,
                    'round' => [ '1' => 1, '2' => 2, '3' => 4 ],
                ],
                'c' => [
                    'max' => -900, 'min' => -10,
                    'x' => 15, 'y' => 20, 'z' =>20,
                    'profit' => 200, 'stop'=> 70,
                    'round' => [ '1' => 1, '2' => 1, '3' => 2 ],
                ],
            ],
        ];
        //
        $margintype = 'ISOLATED';
        $leverage = 10;
        $value_min = 20;
        $value = 20;
        $value_max = 20;
        $strategy = json_encode($opt);
        $profit = 20;
        $stop = 50;

        // $now_date = date('Y-m-d h:i:s');
        CryptoTargetTwo::truncate();
        CryptoTargetTwo::insert([
            [
                'title' => '開發用全時段' . __CLASS__,
                'symbol' => 'BTCUSDT',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value_min' => $value_min,
                'value' => $value,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '00:00:01',
                'target_end_time' => '23:59:59',
                'minutes_before' => '0',
                'start_time' => '00:00:01',
                'end_time' => '23:59:59',
                'status' => true,
            ],
            [
                'title' => '開發用全時段',
                'symbol' => 'ETHUSDT',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value_min' => $value_min,
                'value' => $value,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '00:00:01',
                'target_end_time' => '23:59:59',
                'minutes_before' => '0',
                'start_time' => '00:00:01',
                'end_time' => '23:59:59',
                'status' => true,
            ],
            [
                'title' => '開發用全時段',
                'symbol' => 'SOLUSDT',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value_min' => $value_min,
                'value' => $value,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '00:00:01',
                'target_end_time' => '23:59:59',
                'minutes_before' => '0',
                'start_time' => '00:00:01',
                'end_time' => '23:59:59',
                'status' => true,
            ],
            [
                'title' => '開發用全時段',
                'symbol' => 'TRBUSDT',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value_min' => $value_min,
                'value' => $value,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '00:00:01',
                'target_end_time' => '23:59:59',
                'minutes_before' => '0',
                'start_time' => '00:00:01',
                'end_time' => '23:59:59',
                'status' => true,
            ],
            [
                'title' => '開發用全時段',
                'symbol' => 'TOKENUSDT',
                'margintype' => $margintype,
                'leverage' => $leverage,
                'value_min' => $value_min,
                'value' => $value,
                'value_max' => $value_max,
                'strategy' => $strategy,
                'profit' => $profit,
                'stop' => $stop,
                'target_start_time' => '00:00:01',
                'target_end_time' => '23:59:59',
                'minutes_before' => '0',
                'start_time' => '00:00:01',
                'end_time' => '23:59:59',
                'status' => true,
            ],
        ]);
    }
}
