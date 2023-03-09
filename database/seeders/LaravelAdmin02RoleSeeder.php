<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaravelAdmin02RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 後台資料 - 角色
     * 
     * 指令:: php artisan db:seed --class=LaravelAdmin02RoleSeeder
     * 
     * @return void
     */
    public function run()
    {
        $now_date = date('Y-m-d h:i:s');

        // 角色
        DB::table('admin_roles')->truncate();
        DB::table('admin_roles')->insert([
            ['id' => '1', 'name' => '系統管理員', 'slug' => 'administrator', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'name' => '網站管理員', 'slug' => 'webadmin', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '3', 'name' => '產品管理員', 'slug' => 'product', 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        // 角色菜單
        DB::table('admin_role_menu')->truncate();
        DB::table('admin_role_menu')->insert([
            // admin
            ['role_id' => '1', 'menu_id' => '1', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '1', 'menu_id' => '2', 'created_at' => $now_date, 'updated_at' => $now_date],
            // ['role_id' => '1', 'menu_id' => '8', 'created_at' => $now_date, 'updated_at' => $now_date],
            // webadmin
            ['role_id' => '2', 'menu_id' => '1', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'menu_id' => '2', 'created_at' => $now_date, 'updated_at' => $now_date],
            // product
            ['role_id' => '3', 'menu_id' => '1', 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        // 角色權限
        DB::table('admin_role_permissions')->truncate();
        DB::table('admin_role_permissions')->insert([
            // admin
            ['role_id' => '1', 'permission_id' => '1', 'created_at' => $now_date, 'updated_at' => $now_date],
            // webadmin
            ['role_id' => '2', 'permission_id' => '2', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'permission_id' => '3', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'permission_id' => '4', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'permission_id' => '5', 'created_at' => $now_date, 'updated_at' => $now_date],// 系統管理
            // product
            ['role_id' => '3', 'permission_id' => '2', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '3', 'permission_id' => '3', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '3', 'permission_id' => '4', 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        // 角色管理員
        DB::table('admin_role_users')->truncate();
        DB::table('admin_role_users')->insert([
            // admin
            ['role_id' => '1', 'user_id' => '1', 'created_at' => $now_date, 'updated_at' => $now_date],
            // webadmin
            ['role_id' => '2', 'user_id' => '2', 'created_at' => $now_date, 'updated_at' => $now_date],
            // product
            ['role_id' => '3', 'user_id' => '3', 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);
    }
}
