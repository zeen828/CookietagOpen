<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 檢查table是否存在
        if(!Schema::hasTable('spell_appearance'))
        {
            // 法咒-外貌
            Schema::create('spell_appearance', function (Blueprint $table) {
                $table->id();
                $table->string('title')->comment('標題');
                $table->string('spell')->comment('法咒');
                $table->unsignedInteger('sort')->default(1)->comment('排序');
                $table->boolean('status')->default(true)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['sort', 'status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `spell_appearance` comment '法咒-外貌'");
        }

        // 檢查table是否存在
        if(!Schema::hasTable('spell_gender'))
        {
            // 法咒-性別
            Schema::create('spell_gender', function (Blueprint $table) {
                $table->id();
                $table->string('title')->comment('標題');
                $table->string('spell')->comment('法咒');
                $table->unsignedInteger('sort')->default(1)->comment('排序');
                $table->boolean('status')->default(true)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['sort', 'status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `spell_gender` comment '法咒-性別'");
        }

        if(!Schema::hasTable('spell_hair'))
        {
            // 法咒-頭髮
            Schema::create('spell_hair', function (Blueprint $table) {
                $table->id();
                $table->enum('type', ['color', 'style'])->default('color')->comment('類型');
                $table->string('title')->comment('標題');
                $table->string('spell')->comment('法咒');
                $table->unsignedInteger('sort')->default(1)->comment('排序');
                $table->boolean('status')->default(true)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['type', 'sort', 'status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `spell_hair` comment '法咒-頭髮'");
        }

        // 檢查table是否存在
        if(!Schema::hasTable('spell_eye'))
        {
            // 法咒-人種
            Schema::create('spell_eye', function (Blueprint $table) {
                $table->id();
                $table->string('title')->comment('標題');
                $table->string('spell')->comment('法咒');
                $table->unsignedInteger('sort')->default(1)->comment('排序');
                $table->boolean('status')->default(true)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['sort', 'status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `spell_eye` comment '法咒-眼睛'");
        }

        // 檢查table是否存在
        if(!Schema::hasTable('spell_race'))
        {
            // 法咒-人種
            Schema::create('spell_race', function (Blueprint $table) {
                $table->id();
                $table->string('title')->comment('標題');
                $table->string('spell')->comment('法咒');
                $table->unsignedInteger('sort')->default(1)->comment('排序');
                $table->boolean('status')->default(true)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['sort', 'status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `spell_race` comment '法咒-人種'");
        }

        // 檢查table是否存在
        if(!Schema::hasTable('artists'))
        {
            // 漂亮的 20歲 女性（小女生、婦人） 紅色 短髮 藍色 眼珠 亞洲人 身高160 體重54 
            Schema::create('artists', function (Blueprint $table) {
                $table->id();
                $table->string('last_name')->nullable()->comment('姓氏');
                $table->string('name')->comment('姓名');
                $table->string('appearance')->nullable()->comment('外貿');
                $table->date('birthday')->nullable()->comment('生日');
                $table->unsignedTinyInteger('age')->default(18)->comment('年齡');
                $table->string('gender')->nullable()->comment('性別');
                $table->string('hair_color')->nullable()->comment('髮色');
                $table->string('hair_style')->nullable()->comment('髮型');
                $table->string('eye_ball')->nullable()->comment('眼珠');
                $table->string('race')->default('asian')->comment('人種');
                $table->unsignedTinyInteger('height')->default(160)->comment('身高');
                $table->unsignedTinyInteger('weight')->default(54)->comment('體重');
                $table->boolean('status')->default(true)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `artists` comment '藝術家'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 檢查table是否存在
        if(Schema::hasTable('spell_appearance'))
        {
            Schema::dropIfExists('spell_appearance');
        }

        // 檢查table是否存在
        if(Schema::hasTable('spell_gender'))
        {
            Schema::dropIfExists('spell_gender');
        }

        // 檢查table是否存在
        if(Schema::hasTable('spell_hair'))
        {
            Schema::dropIfExists('spell_hair');
        }

        // 檢查table是否存在
        if(Schema::hasTable('spell_eye'))
        {
            Schema::dropIfExists('spell_eye');
        }

        // 檢查table是否存在
        if(Schema::hasTable('spell_race'))
        {
            Schema::dropIfExists('spell_race');
        }

        // 檢查table是否存在
        if(Schema::hasTable('artists'))
        {
            Schema::dropIfExists('artists');
        }
    }
};
