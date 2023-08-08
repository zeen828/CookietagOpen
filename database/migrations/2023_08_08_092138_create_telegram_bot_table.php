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
        if(!Schema::hasTable('telegram_bot'))
        {
            Schema::create('telegram_bot', function (Blueprint $table) {
                $table->id();
                $table->string('nick', 30)->comment('暱稱');
                $table->string('name', 30)->comment('名稱()');
                $table->string('token')->nullable()->comment('Token');
                $table->boolean('actor')->default(false)->comment('演員');
                $table->boolean('status')->default(false)->comment('狀態');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['actor', 'status', 'deleted_at'], 'query_index');
            });
            DB::statement("ALTER TABLE `telegram_bot` comment '紙飛機Bot'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 檢查table是否存在
        if(Schema::hasTable('telegram_bot'))
        {
            Schema::dropIfExists('telegram_bot');
        }
    }
};
