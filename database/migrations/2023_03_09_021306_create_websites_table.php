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
        if(!Schema::hasTable('website_country'))
        {
            // 品牌發布文章
            Schema::create('website_country', function (Blueprint $table) {
                $table->id();
                $table->string('country')->comment('國家');
                $table->unsignedInteger('sort')->default(1)->comment('排序');
                $table->boolean('status')->default(true)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['sort', 'status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `website_country` comment '網站-國家'");
        }

        // 檢查table是否存在
        if(!Schema::hasTable('website_city'))
        {
            // 品牌發布文章
            Schema::create('website_city', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('country_id')->comment('國家ID');
                $table->string('city')->comment('城市');
                $table->unsignedInteger('sort')->default(1)->comment('排序');
                $table->boolean('status')->default(true)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['country_id', 'sort', 'status', 'deleted_at'], 'query_country');
            });
            DB::statement("ALTER TABLE `website_city` comment '網站-城市'");
        }

        // 檢查table是否存在
        if(!Schema::hasTable('website_area'))
        {
            // 品牌發布文章
            Schema::create('website_area', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('country_id')->comment('國家ID');
                $table->unsignedInteger('city_id')->comment('城市ID');
                $table->string('area')->comment('區域');
                $table->unsignedInteger('zip')->default(0)->comment('郵遞區號');
                $table->unsignedInteger('sort')->default(1)->comment('排序');
                $table->boolean('status')->default(true)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['country_id', 'sort', 'status', 'deleted_at'], 'query_country');
                $table->index(['city_id', 'sort', 'status', 'deleted_at'], 'query_city');
            });
            DB::statement("ALTER TABLE `website_area` comment '網站-區域'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 檢查table是否存在
        if(Schema::hasTable('website_country'))
        {
            Schema::dropIfExists('website_country');
        }

        // 檢查table是否存在
        if(Schema::hasTable('website_city'))
        {
            Schema::dropIfExists('website_city');
        }

        // 檢查table是否存在
        if(Schema::hasTable('website_area'))
        {
            Schema::dropIfExists('website_area');
        }
    }
};
