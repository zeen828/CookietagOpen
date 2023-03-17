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
        if(!Schema::hasTable('fans'))
        {
            // 漂亮的 20歲 女性（小女生、婦人） 紅色 短髮 藍色 眼珠 亞洲人 身高160 體重54 
            Schema::create('fans', function (Blueprint $table) {
                $table->id();
                $table->string('last_name')->nullable()->comment('姓氏');
                $table->string('name')->comment('姓名');
                $table->date('birthday')->nullable()->comment('生日');
                $table->unsignedTinyInteger('age')->default(18)->comment('年齡');
                $table->string('gender')->nullable()->comment('性別');
                $table->unsignedTinyInteger('height')->default(160)->comment('身高');
                $table->unsignedTinyInteger('weight')->default(54)->comment('體重');
                // 住所
                $table->unsignedInteger('country_id')->comment('國家ID');
                $table->unsignedInteger('city_id')->comment('城市ID');
                $table->unsignedInteger('area_id')->comment('區域ID');
                $table->string('address')->nullable()->comment('地址');
                $table->boolean('status')->default(true)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `fans` comment '粉絲'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 檢查table是否存在
        if(Schema::hasTable('fans'))
        {
            Schema::dropIfExists('fans');
        }
    }
};
