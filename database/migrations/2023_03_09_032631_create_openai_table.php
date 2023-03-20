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
        if(!Schema::hasTable('openai'))
        {
            // 網站-國家
            Schema::create('openai', function (Blueprint $table) {
                $table->id();
                $table->string('account')->comment('帳號');
                $table->string('api_key')->comment('openAI API key');
                $table->string('organization')->comment('openAI ORGANIZATION');
                $table->unsignedInteger('balance')->default(0)->comment('餘額');
                $table->boolean('status')->default(true)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `openai` comment 'OpenAI設定'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 檢查table是否存在
        if(Schema::hasTable('openai'))
        {
            Schema::dropIfExists('openai');
        }
    }
};
