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
        if(!Schema::hasTable('telegram_channel_cron'))
        {
            // UPDATE `telegram_channel_cron` SET `cron_at`=' concat(`cron_date`, ' ', `cron_time`);
            Schema::create('telegram_channel_cron', function (Blueprint $table) {
                $table->id();
                $table->timestamp('cron_at')->nullable()->comment('排程時間');// Cron 用時間欄位
                $table->unsignedBigInteger('channel_id')->comment('頻道');
                $table->enum('output', ['message', 'poll', 'contact', 'file', 'location', 'other'])->default('message')->comment('輸出類型,message訊息,poll投票,contact名片,file檔案,location座標,other其他');
                $table->string('title', 30)->comment('標題');
                $table->text('message')->nullable()->comment('訊息');
                $table->text('poll')->nullable()->comment('投票');
                $table->text('line')->nullable()->comment('線');
                $table->text('button')->nullable()->comment('按鈕');
                $table->text('file')->nullable()->comment('檔案');
                $table->boolean('cron')->default(false)->comment('排程');
                $table->boolean('send')->default(false)->comment('發送');
                $table->boolean('status')->default(false)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['cron_at', 'cron', 'send', 'status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `telegram_channel_cron` comment '紙飛機Channel排程'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 檢查table是否存在
        if(Schema::hasTable('telegram_channel_cron'))
        {
            Schema::dropIfExists('telegram_channel_cron');
        }
    }
};
