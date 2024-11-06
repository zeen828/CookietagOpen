<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Model
use App\Models\Crypto\CryptoSupervisionOne;

class CryptoSupervisionOne20241101Seeder extends Seeder
{
    /**
     * Run the database seeds.
     * 展示: 加密貨幣監控插針設定
     * 指令: php artisan db:seed --class=CryptoSupervisionOne20241101Seeder
     */
    public function run(): void
    {
        $now_date = date('Y-m-d h:i:s');

        $trend = true;
        $goal = 'SCALE';
        $point = 0;
        $scale = 20;// 3%,公式用/1000去算
        $scale_buy = 20;
        $scale_sell = 20;
        $k_r = '1m';
        $k_t = 5;
        $side = 'ALL';
        $leverage = 10;
        $value = 40;
        $profit = 15;
        $stop = 15;
        // $status = true;
        $status = false;

        $symbolArr = [
            'MASKUSDT', 'NEIROUSDT', 'MOODENGUSDT', 'TIAUSDT', 'GOATUSDT',
            'APEUSDT', 'NEIROETHUSDT', 'POPCATUSDT', 'ENAUSDT', '1000SHIBUSDT',
            'LINKUSDT', 'BCHUSDT', 'BOMEUSDT', 'EIGENUSDT', 'PIXELUSDT',
            'SEIUSDT', 'NEARUSDT', 'TURBOUSDT', 'MEWUSDT', 'SANTOSUSDT',
            'MKRUSDT', 'ARBUSDT',
        ];
        $insArr = [];
        foreach ( $symbolArr as $key=>$symbol ) {
            // if ( $symbol == 'REEFUSDT' ) {
            //     $status = false;
            // } else {
            //     $status = true;
            // }

            // if ( $symbol == 'BTCUSDT' ) {
            //     $goal = 'POINT';
            //     $point = 1400;
            // } else if ( $symbol == 'ETHUSDT' ) {
            //     $goal = 'POINT';
            //     $point = 90;
            // } else if ( $symbol == 'SOLUSDT' ) {
            //     $goal = 'POINT';
            //     $point = 10;
            // } else {
            //     $goal = 'SCALE';
            //     $point = 0;
            // }
            $insArr[] = [
                'id' => $key + 31,// 累計之前的設定數量
                'symbol' => $symbol,
                'trend' => $trend,
                'goal' => $goal,
                'point' => $point,
                'scale' => $scale,
                'scale_buy' => $scale_buy,
                'scale_sell' => $scale_sell,
                'k_refer' => $k_r,
                'k_target' => $k_t,
                'side' => $side,
                'leverage' => $leverage,
                'value' => $value,
                'profit' => $profit,
                'stop' => $stop,
                'status' => $status,
                'created_at' => $now_date,
                'updated_at' => $now_date,
            ];
        }

        // CryptoSupervisionOne::truncate();// 清除
        CryptoSupervisionOne::insert($insArr);

        // CryptoSupervisionOne::query()->whereIn('id', [5, 6, 10, 11, 15, 19, 20, 22, 23, 24, 25, 26, 27, 28, 30])->update(['status' => false]);
    }
}
