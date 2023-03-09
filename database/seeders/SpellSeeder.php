<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpellSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 法咒資料
     * 
     * 指令:: php artisan db:seed --class=SpellSeeder
     * 
     * @return void
     */
    public function run(): void
    {
        $now_date = date('Y-m-d h:i:s');

        // 法咒-外貌
        DB::table('spell_appearance')->truncate();
        DB::table('spell_appearance')->insert([
            ['id' => '1', 'title' => '五官端正', 'spell' => 'good facial features', 'sort' => '1', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        // 法咒-性別
        DB::table('spell_gender')->truncate();
        DB::table('spell_gender')->insert([
            ['id' => '1', 'title' => '大學少女', 'spell' => 'college girl', 'sort' => '1', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        // 法咒-頭髮
        DB::table('spell_hair')->truncate();
        DB::table('spell_hair')->insert([
            // 髮色
            ['id' => '1', 'type' => 'color', 'title' => '金色', 'spell' => 'gold', 'sort' => '1', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // 髮型
            ['id' => '2', 'type' => 'style', 'title' => '長髮', 'spell' => 'long hair', 'sort' => '1', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        // 法咒-人種
        DB::table('spell_race')->truncate();
        DB::table('spell_race')->insert([
            ['id' => '1', 'title' => '亞洲人', 'spell' => 'asian', 'sort' => '1', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);
    }
}
