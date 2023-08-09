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
                $table->enum('type', ['message', 'callback_query', 'left_chat_member', 'other'])->default('other')->comment('類型,message訊息,callback_query回調,left_chat_member離開頻道,other其他');
                $table->string('command', 10)->nullable()->comment('指令');
                $table->string('title', 30)->comment('標題');
                $table->string('message')->nullable()->comment('訊息');
                $table->text('slave')->nullable()->comment('附件');
                $table->boolean('status')->default(false)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['type', 'command', 'status', 'deleted_at'], 'query_index');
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
