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
                'side' => 'SELL',
                'undulation' => 3,
                'k_refer' => 10,
                'k_target' => 5,
                'status' => true,
                'created_at' => $now_date,
                'updated_at' => $now_date,
            ],
            [
                'id' => 2,
                'symbol' => 'ETHUSDT',
                'side' => 'BUY',
                'undulation' => 1,
                'k_refer' => 10,
                'k_target' => 5,
                'status' => true,
                'created_at' => $now_date,
                'updated_at' => $now_date,
            ],
            [
                'id' => 3,
                'symbol' => 'SOLUSDT',
                'side' => 'ALL',
                'undulation' => 2,
                'k_refer' => 10,
                'k_target' => 5,
                'status' => true,
                'created_at' => $now_date,
                'updated_at' => $now_date,
            ],
            [
                'id' => 4,
                'symbol' => 'WLDUSDT',
                'side' => 'SELL',
                'undulation' => 1,
                'k_refer' => 10,
                'k_target' => 5,
                'status' => true,
                'created_at' => $now_date,
                'updated_at' => $now_date,
            ],
        ]);
    }
}
