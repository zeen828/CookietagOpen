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
            ['id' => '1', 'title' => '嬌媚迷人的', 'spell' => 'Enchanting', 'sort' => '1', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'title' => '華麗的', 'spell' => 'Glamorous', 'sort' => '2', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '3', 'title' => '優雅的', 'spell' => 'Elegant', 'sort' => '3', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '4', 'title' => '甜美的', 'spell' => 'Sweet', 'sort' => '4', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '5', 'title' => '神秘的', 'spell' => 'Mysterious', 'sort' => '5', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '6', 'title' => '動人的', 'spell' => 'Alluring', 'sort' => '6', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '7', 'title' => '精緻的', 'spell' => 'Exquisite', 'sort' => '7', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '8', 'title' => '艷麗的', 'spell' => 'Radiant', 'sort' => '8', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '9', 'title' => '迷人的', 'spell' => 'Captivating', 'sort' => '9', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '10', 'title' => '高貴的', 'spell' => 'Regal', 'sort' => '10', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '11', 'title' => '純淨的', 'spell' => 'Pure', 'sort' => '11', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '12', 'title' => '悅目的', 'spell' => 'Eye-catching', 'sort' => '12', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '13', 'title' => '美好的', 'spell' => 'Beautiful', 'sort' => '13', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '14', 'title' => '無與倫比的', 'spell' => 'Unparalleled', 'sort' => '14', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '15', 'title' => '艷冶的', 'spell' => 'Vibrant', 'sort' => '15', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '16', 'title' => '魅力十足的', 'spell' => 'Charismatic', 'sort' => '16', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '17', 'title' => '焕发光彩的', 'spell' => 'Glowing', 'sort' => '17', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '18', 'title' => '美妙的', 'spell' => 'Wonderful', 'sort' => '18', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '19', 'title' => '妖嬈的', 'spell' => 'Seductive', 'sort' => '19', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '20', 'title' => '甜蜜的', 'spell' => 'Lovely', 'sort' => '20', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '21', 'title' => '清新的', 'spell' => 'Fresh', 'sort' => '21', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '22', 'title' => '清秀的', 'spell' => 'Graceful', 'sort' => '22', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '23', 'title' => '清澈的', 'spell' => 'Crystal-clear', 'sort' => '23', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '24', 'title' => '優美的', 'spell' => 'Graceful', 'sort' => '24', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '25', 'title' => '明媚的', 'spell' => 'Bright', 'sort' => '25', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '26', 'title' => '舒適的', 'spell' => 'Comfortable', 'sort' => '26', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '27', 'title' => '迷人的', 'spell' => 'Enchanting', 'sort' => '27', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '28', 'title' => '安靜的', 'spell' => 'Serene', 'sort' => '28', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '29', 'title' => '幸福的', 'spell' => 'Blissful', 'sort' => '29', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '30', 'title' => '光彩照人的', 'spell' => 'Dazzling', 'sort' => '30', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '31', 'title' => '妙齡的', 'spell' => 'Juvenile', 'sort' => '31', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '32', 'title' => '年輕的', 'spell' => 'Youthful', 'sort' => '32', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '33', 'title' => '可愛的', 'spell' => 'Adorable', 'sort' => '33', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '34', 'title' => '無邪的', 'spell' => 'Innocent', 'sort' => '34', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '35', 'title' => '爽朗的', 'spell' => 'Spirited', 'sort' => '35', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '36', 'title' => '雅緻的', 'spell' => 'Delicate', 'sort' => '36', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '37', 'title' => '富有魅力的', 'spell' => 'Attractive', 'sort' => '37', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '38', 'title' => '楚楚動人的', 'spell' => 'Pretty', 'sort' => '38', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '39', 'title' => '優秀的', 'spell' => 'Excellent', 'sort' => '39', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '40', 'title' => '瑩麗的', 'spell' => 'Sparkling', 'sort' => '40', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '41', 'title' => '溫暖的', 'spell' => 'Warm', 'sort' => '41', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '42', 'title' => '富有生命力的', 'spell' => 'Lively', 'sort' => '42', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '43', 'title' => '俊俏的', 'spell' => 'Handsome', 'sort' => '43', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '44', 'title' => '俊雅的', 'spell' => 'Graceful', 'sort' => '44', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '45', 'title' => '芬芳的', 'spell' => 'Fragrant', 'sort' => '45', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '46', 'title' => '温婉的', 'spell' => 'Gentle', 'sort' => '46', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '47', 'title' => '安详的', 'spell' => 'Tranquil', 'sort' => '47', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '48', 'title' => '蒼白的', 'spell' => 'Pallid', 'sort' => '48', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '49', 'title' => '閃亮的', 'spell' => 'Shiny', 'sort' => '49', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '50', 'title' => '奪目的', 'spell' => 'Striking', 'sort' => '50', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        // 法咒-性別
        DB::table('spell_gender')->truncate();
        DB::table('spell_gender')->insert([
            ['id' => '1', 'title' => '大學少女', 'spell' => 'College Girl', 'sort' => '1', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'title' => '大學男生', 'spell' => 'College Boy', 'sort' => '2', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '3', 'title' => '男性藝人', 'spell' => 'Male Celebrity', 'sort' => '3', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '4', 'title' => '女性藝人', 'spell' => 'Female Celebrity', 'sort' => '4', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '5', 'title' => '女性主管', 'spell' => 'Female Executive', 'sort' => '5', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '6', 'title' => '男性主管', 'spell' => 'Male Executive', 'sort' => '6', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '7', 'title' => '女性領袖', 'spell' => 'Female Leader', 'sort' => '7', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '8', 'title' => '男性領袖', 'spell' => 'Male Leader', 'sort' => '8', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '9', 'title' => '女性工程師', 'spell' => 'Female Engineer', 'sort' => '9', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '10', 'title' => '男性工程師', 'spell' => 'Male Engineer', 'sort' => '10', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '11', 'title' => '女性企業家', 'spell' => 'Female Entrepreneur', 'sort' => '11', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '12', 'title' => '男性企業家', 'spell' => 'Male Entrepreneur', 'sort' => '12', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '13', 'title' => '女性教練', 'spell' => 'Female Coach', 'sort' => '13', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '14', 'title' => '男性教練', 'spell' => 'Male Coach', 'sort' => '14', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '15', 'title' => '女性經理', 'spell' => 'Female Manager', 'sort' => '15', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '16', 'title' => '男性經理', 'spell' => 'Male Manager', 'sort' => '16', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '17', 'title' => '女性醫生', 'spell' => 'Female Doctor', 'sort' => '17', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '18', 'title' => '男性醫生', 'spell' => 'Male Doctor', 'sort' => '18', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '19', 'title' => '女性律師', 'spell' => 'Female Lawyer', 'sort' => '19', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '20', 'title' => '男性律師', 'spell' => 'Male Lawyer', 'sort' => '20', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '21', 'title' => '女性會計師', 'spell' => 'Female Accountant', 'sort' => '21', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '22', 'title' => '男性會計師', 'spell' => 'Male Accountant', 'sort' => '22', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '23', 'title' => '女性教授', 'spell' => 'Female Professor', 'sort' => '23', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '24', 'title' => '男性教授', 'spell' => 'Male Professor', 'sort' => '24', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '25', 'title' => '女性科學家', 'spell' => 'Female Scientist', 'sort' => '25', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '26', 'title' => '男性科學家', 'spell' => 'Male Scientist', 'sort' => '26', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '27', 'title' => '女性裁判', 'spell' => 'Female Referee', 'sort' => '27', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '28', 'title' => '男性裁判', 'spell' => 'Male Referee', 'sort' => '28', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '29', 'title' => '女性作家', 'spell' => 'Female Writer', 'sort' => '29', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '30', 'title' => '男性作家', 'spell' => 'Male Writer', 'sort' => '30', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '31', 'title' => '女性記者', 'spell' => 'Female Journalist', 'sort' => '31', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '32', 'title' => '男性記者', 'spell' => 'Male Journalist', 'sort' => '32', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '33', 'title' => '女性議員', 'spell' => 'Female Politician', 'sort' => '33', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '34', 'title' => '男性議員', 'spell' => 'Male Politician', 'sort' => '34', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '35', 'title' => '女性運動員', 'spell' => 'Female Athlete', 'sort' => '35', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '36', 'title' => '男性運動員', 'spell' => 'Male Athlete', 'sort' => '36', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '37', 'title' => '女性戰士', 'spell' => 'Female Warrior', 'sort' => '37', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '38', 'title' => '男性戰士', 'spell' => 'Male Warrior', 'sort' => '38', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '39', 'title' => '女性音樂家', 'spell' => 'Female Musician', 'sort' => '39', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '40', 'title' => '男性音樂家', 'spell' => 'Male Musician', 'sort' => '40', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '41', 'title' => '女性畫家', 'spell' => 'Female Painter', 'sort' => '41', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '42', 'title' => '男性畫家', 'spell' => 'Male Painter', 'sort' => '42', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '43', 'title' => '女性攝影師', 'spell' => 'Female Photographer', 'sort' => '43', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '44', 'title' => '男性攝影師', 'spell' => 'Male Photographer', 'sort' => '44', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '45', 'title' => '女性演員', 'spell' => 'Female Actor', 'sort' => '45', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '46', 'title' => '男性演員', 'spell' => 'Male Actor', 'sort' => '46', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '47', 'title' => '女性歌手', 'spell' => 'Female Singer', 'sort' => '47', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '48', 'title' => '男性歌手', 'spell' => 'Male Singer', 'sort' => '48', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '49', 'title' => '女性舞者', 'spell' => 'Female Dancer', 'sort' => '49', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '50', 'title' => '男性舞者', 'spell' => 'Male Dancer', 'sort' => '50', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        // 法咒-頭髮
        DB::table('spell_hair')->truncate();
        DB::table('spell_hair')->insert([
            // 髮色
            ['id' => '1', 'type' => 'color', 'title' => '黑色', 'spell' => 'black', 'sort' => '1', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'type' => 'color', 'title' => '金色', 'spell' => 'gold', 'sort' => '2', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '3', 'type' => 'color', 'title' => '白色', 'spell' => 'white', 'sort' => '3', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            // 髮型
            ['id' => '51', 'type' => 'style', 'title' => '短髮', 'spell' => 'long hair', 'sort' => '51', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '52', 'type' => 'style', 'title' => '長髮', 'spell' => 'short hair', 'sort' => '52', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '53', 'type' => 'style', 'title' => '馬尾', 'spell' => 'ponytail', 'sort' => '53', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '54', 'type' => 'style', 'title' => '公主頭', 'spell' => 'princess head', 'sort' => '54', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        // 法咒-眼睛
        DB::table('spell_eye')->truncate();
        DB::table('spell_eye')->insert([
            ['id' => '1', 'title' => '棕色眼睛', 'spell' => 'Brown-eyed', 'sort' => '1', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'title' => '藍色眼睛', 'spell' => 'Blue-eyed', 'sort' => '2', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '3', 'title' => '綠色眼睛', 'spell' => 'Green-eyed', 'sort' => '3', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '4', 'title' => '灰色眼睛', 'spell' => 'Grey-eyed', 'sort' => '4', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '5', 'title' => '黑色眼睛', 'spell' => 'Black-eyed', 'sort' => '5', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '6', 'title' => '琥珀色眼睛', 'spell' => 'Amber-eyed', 'sort' => '6', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '7', 'title' => '銀灰色眼睛', 'spell' => 'Silver-eyed', 'sort' => '7', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '8', 'title' => '金色眼睛', 'spell' => 'Golden-eyed', 'sort' => '8', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '9', 'title' => '紫色眼睛', 'spell' => 'Purple-eyed', 'sort' => '9', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '10', 'title' => '橙色眼睛', 'spell' => 'Orange-eyed', 'sort' => '10', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '11', 'title' => '紅色眼睛', 'spell' => 'Red-eyed', 'sort' => '11', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '12', 'title' => '黃色眼睛', 'spell' => 'Yellow-eyed', 'sort' => '12', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '13', 'title' => '粉紅色眼睛', 'spell' => 'Pink-eyed', 'sort' => '13', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '14', 'title' => '藍綠色眼睛', 'spell' => 'Teal-eyed', 'sort' => '14', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '15', 'title' => '青色眼睛', 'spell' => 'Aquamarine-eyed', 'sort' => '15', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '16', 'title' => '水藍色眼睛', 'spell' => 'Sky blue-eyed', 'sort' => '16', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '17', 'title' => '珍珠色眼睛', 'spell' => 'Pearl-eyed', 'sort' => '17', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '18', 'title' => '翠綠色眼睛', 'spell' => 'Jade-eyed', 'sort' => '18', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '19', 'title' => '桔黃色眼睛', 'spell' => 'Tangerine-eyed', 'sort' => '19', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '20', 'title' => '焦糖色眼睛', 'spell' => 'Caramel-eyed', 'sort' => '20', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        // 法咒-人種
        DB::table('spell_race')->truncate();
        DB::table('spell_race')->insert([
            ['id' => '1', 'title' => '白種人', 'spell' => 'Caucasian', 'sort' => '1', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'title' => '黑種人', 'spell' => 'Black', 'sort' => '2', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '3', 'title' => '亞洲人', 'spell' => 'Asian', 'sort' => '3', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '4', 'title' => '拉丁美洲人', 'spell' => 'Latino', 'sort' => '4', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '5', 'title' => '印度人', 'spell' => 'Indian', 'sort' => '5', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '6', 'title' => '中東人', 'spell' => 'Middle Eastern', 'sort' => '6', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '7', 'title' => '太平洋島民', 'spell' => 'Pacific Islander', 'sort' => '7', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '8', 'title' => '原住民', 'spell' => 'Indigenous', 'sort' => '8', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '9', 'title' => '西班牙裔', 'spell' => 'Hispanic', 'sort' => '9', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '10', 'title' => '非洲人', 'spell' => 'African', 'sort' => '10', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '11', 'title' => '菲律賓人', 'spell' => 'Filipino', 'sort' => '11', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '12', 'title' => '韓國人', 'spell' => 'Korean', 'sort' => '12', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '13', 'title' => '日本人', 'spell' => 'Japanese', 'sort' => '13', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '14', 'title' => '越南人', 'spell' => 'Vietnamese', 'sort' => '14', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '15', 'title' => '泰國人', 'spell' => 'Thai', 'sort' => '15', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '16', 'title' => '印尼人', 'spell' => 'Indonesian', 'sort' => '16', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '17', 'title' => '阿拉伯人', 'spell' => 'Arab', 'sort' => '17', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '18', 'title' => '猶太人', 'spell' => 'Jewish', 'sort' => '18', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '19', 'title' => '俄羅斯人', 'spell' => 'Russian', 'sort' => '19', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '20', 'title' => '北歐人', 'spell' => 'Nordic', 'sort' => '20', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);
    }
}
