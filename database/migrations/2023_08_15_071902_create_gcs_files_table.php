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
        if(!Schema::hasTable('gcs_files'))
        {
            Schema::create('gcs_files', function (Blueprint $table) {
                $table->id();
                $table->string('title', 100)->comment('標題');
                $table->text('file')->nullable()->comment('檔案');
                $table->timestamps();
                $table->softDeletes();
            });
            DB::statement("ALTER TABLE `gcs_files` comment 'GCS檔案'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gcs_files');
        // 檢查table是否存在
        if(Schema::hasTable('gcs_files'))
        {
            Schema::dropIfExists('gcs_files');
        }
    }
};
