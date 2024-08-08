<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Model
use App\Models\Crypto\CryptoSupervisionOne;

class CryptoSupervisionOneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 展示: 加密貨幣監控插針設定
     * 指令: php artisan db:seed --class=CryptoSupervisionOneSeeder
     */
    public function run(): void
    {
        $now_date = date('Y-m-d h:i:s');

        CryptoSupervisionOne::truncate();
        CryptoSupervisionOne::insert([
            [
                'id' => 1,
                'symbol' => 'BTCUSDT',
                'goal' => 'SCALE',
                'point' => 0,
                'scale' => 3,
                'k_refer' => '1m',
                'k_target' => 5,
                'side' => 'SELL',
                'status' => true,
                'created_at' => $now_date,
                'updated_at' => $now_date,
            ],
            [
                'id' => 2,
                'symbol' => 'ETHUSDT',
                'goal' => 'POINT',
                'point' => 50,
                'scale' => 0,
                'k_refer' => '1m',
                'k_target' => 5,
                'side' => 'BUY',
                'status' => true,
                'created_at' => $now_date,
                'updated_at' => $now_date,
            ],
            [
                'id' => 3,
                'symbol' => 'SOLUSDT',
                'goal' => 'POINT',
                'point' => 10,
                'scale' => 0,
                'k_refer' => '1m',
                'k_target' => 5,
                'side' => 'ALL',
                'status' => true,
                'created_at' => $now_date,
                'updated_at' => $now_date,
            ],
            [
                'id' => 4,
                'symbol' => 'WLDUSDT',
                'goal' => 'POINT',
                'point' => 0.8,
                'scale' => 0,
                'k_refer' => '1m',
                'k_target' => 5,
                'side' => 'SELL',
                'status' => true,
                'created_at' => $now_date,
                'updated_at' => $now_date,
            ],
        ]);
    }
}
