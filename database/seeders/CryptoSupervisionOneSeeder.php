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
                'undulation' => 20,
                'k_refer' => 10,
                'k_target' => 3,
                'status' => true,
                'created_at' => $now_date,
                'updated_at' => $now_date,
            ],
            [
                'id' => 2,
                'symbol' => 'ETHUSDT',
                'undulation' => 20,
                'k_refer' => 10,
                'k_target' => 3,
                'status' => true,
                'created_at' => $now_date,
                'updated_at' => $now_date,
            ],
            [
                'id' => 3,
                'symbol' => 'SOLUSDT',
                'undulation' => 20,
                'k_refer' => 10,
                'k_target' => 3,
                'status' => true,
                'created_at' => $now_date,
                'updated_at' => $now_date,
            ],
            [
                'id' => 4,
                'symbol' => 'WLDUSDT',
                'undulation' => 20,
                'k_refer' => 10,
                'k_target' => 3,
                'status' => true,
                'created_at' => $now_date,
                'updated_at' => $now_date,
            ],
        ]);
    }
}
