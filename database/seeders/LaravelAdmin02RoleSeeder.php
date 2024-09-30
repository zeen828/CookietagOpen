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
            ['id' => '4', 'name' => 'ZORRO管理員', 'slug' => 'zorro', 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        // 角色菜單
        DB::table('admin_role_menu')->truncate();
        DB::table('admin_role_menu')->insert([
            // admin
            ['role_id' => '1', 'menu_id' => '1', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '1', 'menu_id' => '2', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '1', 'menu_id' => '8', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '1', 'menu_id' => '13', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '1', 'menu_id' => '100', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '1', 'menu_id' => '150', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '1', 'menu_id' => '200', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '1', 'menu_id' => '300', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '1', 'menu_id' => '350', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '1', 'menu_id' => '400', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '1', 'menu_id' => '450', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '1', 'menu_id' => '500', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '1', 'menu_id' => '550', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '1', 'menu_id' => '700', 'created_at' => $now_date, 'updated_at' => $now_date],
            // webadmin
            ['role_id' => '2', 'menu_id' => '1', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'menu_id' => '2', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'menu_id' => '100', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'menu_id' => '150', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'menu_id' => '200', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'menu_id' => '300', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'menu_id' => '350', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'menu_id' => '400', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'menu_id' => '450', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'menu_id' => '500', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'menu_id' => '550', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '2', 'menu_id' => '700', 'created_at' => $now_date, 'updated_at' => $now_date],
            // product
            ['role_id' => '3', 'menu_id' => '1', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '3', 'menu_id' => '150', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '3', 'menu_id' => '200', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '3', 'menu_id' => '300', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '3', 'menu_id' => '350', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '3', 'menu_id' => '400', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '3', 'menu_id' => '450', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '3', 'menu_id' => '500', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '3', 'menu_id' => '550', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '3', 'menu_id' => '700', 'created_at' => $now_date, 'updated_at' => $now_date],
            // zorro
            ['role_id' => '4', 'menu_id' => '1', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'menu_id' => '100', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'menu_id' => '350', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'menu_id' => '400', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'menu_id' => '450', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'menu_id' => '500', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'menu_id' => '550', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'menu_id' => '700', 'created_at' => $now_date, 'updated_at' => $now_date],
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
            // zorro
            ['role_id' => '4', 'permission_id' => '2', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '3', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '4', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '101', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '102', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '103', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '104', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '105', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '106', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '351', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '353', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '355', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '357', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '359', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '361', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '362', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '363', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '365', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '366', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '367', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '368', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '369', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '370', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '371', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '372', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '701', 'created_at' => $now_date, 'updated_at' => $now_date],
            ['role_id' => '4', 'permission_id' => '702', 'created_at' => $now_date, 'updated_at' => $now_date],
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
            // zorro
            ['role_id' => '4', 'user_id' => '4', 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);
    }
}
