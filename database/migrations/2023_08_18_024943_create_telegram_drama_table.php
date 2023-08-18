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
        if(!Schema::hasTable('telegram_drama'))
        {
            Schema::create('telegram_drama', function (Blueprint $table) {
                $table->id();
                $table->enum('trigger', ['user', 'time', 'other'])->default('other')->comment('觸發類型,user會員,time時間,other其他');
                $table->string('title', 30)->comment('標題');
                $table->tinyInteger('actor_count')->default(1)->comment('演員數量');
                $table->boolean('status')->default(false)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['trigger', 'status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `telegram_drama` comment '話劇劇本'");
        }

        // 檢查table是否存在
        if(!Schema::hasTable('telegram_drama_message'))
        {
            Schema::create('telegram_drama_message', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('drama_id')->comment('話劇劇本ID');
                $table->enum('output', ['message', 'poll', 'contact', 'file', 'location', 'other'])->default('message')->comment('輸出類型,message訊息,poll投票,contact名片,file檔案,location座標,other其他');
                $table->string('title', 30)->comment('標題');
                $table->text('message')->nullable()->comment('訊息');
                $table->tinyInteger('actor')->default(1)->comment('演出者');
                $table->tinyInteger('sort')->default(1)->comment('對話順序');
                $table->text('poll')->nullable()->comment('投票');
                $table->text('line')->nullable()->comment('線');
                $table->text('file')->nullable()->comment('檔案');
                $table->text('button')->nullable()->comment('按鈕');
                $table->boolean('status')->default(false)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['drama_id', 'status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `telegram_drama_message` comment 'Bot訊息'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 檢查table是否存在
        if(Schema::hasTable('telegram_drama'))
        {
            Schema::dropIfExists('telegram_drama');
        }

        // 檢查table是否存在
        if(Schema::hasTable('telegram_drama_message'))
        {
            Schema::dropIfExists('telegram_drama_message');
        }
    }
};
