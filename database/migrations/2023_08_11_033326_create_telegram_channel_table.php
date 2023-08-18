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
        if(!Schema::hasTable('telegram_channel'))
        {
            Schema::create('telegram_channel', function (Blueprint $table) {
                $table->id();
                $table->enum('genre', ['channel', 'group', 'bot', 'other'])->default('group')->comment('類型,channel頻道,group討論群,bot機器人,other其他');
                $table->string('chat_id', 50)->nullable()->comment('ChatId');
                $table->string('name', 30)->comment('名稱');
                $table->boolean('status')->default(false)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['genre', 'status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `telegram_channel` comment '紙飛機Channel'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 檢查table是否存在
        if(Schema::hasTable('telegram_channel'))
        {
            Schema::dropIfExists('telegram_channel');
        }
    }
};
