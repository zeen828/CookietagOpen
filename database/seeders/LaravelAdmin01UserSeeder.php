<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaravelAdmin01UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 後台資料 - 管理員
     * 
     * 指令:: php artisan db:seed --class=LaravelAdmin01UserSeeder
     * 
     * @return void
     */
    public function run()
    {
        $now_date = date('Y-m-d h:i:s');

        // 管理員
        DB::table('admin_users')->truncate();
        DB::table('admin_users')->insert([
            // will / admin
            ['id' => '1', 'username' => 'Will', 'password' => '$2y$10$hR.BLlFF.GLIp70.VMAY1ucH63a9J4KPSM3dlwodAY2YVpuHIhPpC', 'name' => '系統管理員', 'created_at' => $now_date, 'updated_at' => $now_date],
            // webadmin / webadmin
            ['id' => '2', 'username' => 'webadmin', 'password' => '$2y$10$NHdn7yiXOcp04Cyit82loOU8qICFYrOTx8qhyuVw5hlq3/lNkb7Qe', 'name' => '網站管理員', 'created_at' => $now_date, 'updated_at' => $now_date],
            // product / product
            ['id' => '3', 'username' => 'product', 'password' => '$2y$10$0gjLF5AhfER/ag.rubbWueAfMVxk7vOenSRT2.QEomfAwxRbbGJya', 'name' => '產品管理員', 'created_at' => $now_date, 'updated_at' => $now_date],
            // zorro / zorro
            ['id' => '4', 'username' => 'zorro', 'password' => '$2y$10$GFgqvvmrr/yN3ODzfjUJKeYV6W2a6TRqTh1QF94PVrycJB2h0hf/e', 'name' => 'ZORRO管理員', 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        // 管理員權限
        DB::table('admin_user_permissions')->truncate();
    }
}
