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
        if(!Schema::hasTable('telegram_bot_message'))
        {
            Schema::create('telegram_bot_message', function (Blueprint $table) {
                $table->id();
                $table->enum('trigger', ['user', 'time', 'other'])->default('other')->comment('觸發類型,user會員,time時間,other其他');
                $table->string('title', 30)->comment('標題');
                $table->string('message')->nullable()->comment('訊息');
                $table->string('poll')->nullable()->comment('投票');
                $table->string('line')->nullable()->comment('線');
                $table->string('button')->nullable()->comment('按鈕');
                $table->string('image')->nullable()->comment('圖片');
                $table->boolean('status')->default(false)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['trigger', 'status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `telegram_bot_message` comment 'Bot訊息'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 檢查table是否存在
        if(Schema::hasTable('telegram_bot_message'))
        {
            Schema::dropIfExists('telegram_bot_message');
        }
    }
};
