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
        if(!Schema::hasTable('telegram_bot_process'))
        {
            Schema::create('telegram_bot_process', function (Blueprint $table) {
                $table->id();
                $table->enum('input', ['message', 'channel_post', 'callback_query', 'left_chat_member', 'other'])->default('message')->comment('輸入類型,message訊息,channel_post頻道,callback_query回調,left_chat_member離開頻道,other其他');
                $table->string('command', 20)->nullable()->comment('指令');
                $table->enum('output', ['message', 'poll', 'contact', 'file', 'location', 'other'])->default('message')->comment('輸出類型,message訊息,poll投票,contact名片,file檔案,location座標,other其他');
                $table->string('title', 30)->comment('標題');
                $table->text('message')->nullable()->comment('訊息');
                $table->text('poll')->nullable()->comment('投票');
                $table->text('line')->nullable()->comment('線');
                $table->text('button')->nullable()->comment('按鈕');
                $table->text('file')->nullable()->comment('檔案');
                $table->boolean('status')->default(false)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['input', 'command', 'status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `telegram_bot_process` comment 'Bot流程'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telegram_bot_process');
        // 檢查table是否存在
        if(Schema::hasTable('telegram_bot_process'))
        {
            Schema::dropIfExists('telegram_bot_process');
        }
    }
};
