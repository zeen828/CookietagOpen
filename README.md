# OpenAi Admin

## 核心算體
Laravel 10
Laravel-Admin 1.*
openai-php/laravel

## Laradock 安裝
<details>
<summary>安裝紀錄</summary>
<pre><code>


### 安裝
```bash
# 安裝
git clone https://github.com/Laradock/laradock.git Laradock
# 切換到固定一個版本，有白痴一直亂修改又不除錯
git checkout 0d213effcc06de905c6c24e48a76eab5a2451554
# 設定檔調整
vi .env
PHP_VERSION=8.2

MYSQL_VERSION=8.4
MYSQL_PORT=33066
```

### 有白痴亂更新lardocker最好先測試Mysql
```bash
# 調整讀取權限
sudo chmod -R 755 Laradock
# 改mysql設定檔，參考下面一段
vi Laradock/mysql/my.cnf
# 只啟動mysql小規模測試
docker-compose up -d mysql
```

#### mysql設定檔 my.cnf
```bash
# The MySQL  Client configuration file.
#
# For explanations see
# http://dev.mysql.com/doc/mysql/en/server-system-variables.html

[mysql]

[mysqld]
sql-mode="STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION"
character-set-server=utf8
# default-authentication-plugin=mysql_native_password
innodb_use_native_aio=0

[mysqld-8.4]
mysql_native_password=on
```

#### mysql設定時區
```sql
SET GLOBAL time_zone = '+08:00';
SET GLOBAL time_zone = 'Asia/Taipei';

SET time_zone = '+08:00';
SET time_zone = 'Asia/Taipei';

SELECT @@global.time_zone as globalTimezone, @@session.time_zone as sessionTimezone, NOW() as now, DATE_SUB(NOW(), INTERVAL 3 HOUR) as 3h
```

### 操作docler容器跟映像檔
```bash
# mac上使用建議env設定Nginx網站8801、44301

docker-compose exec workspace bash
docker-compose exec workspace-82 bash

#停止所有運行中的容器
docker stop $(docker ps -aq)
# 刪除所有容器
docker rm $(docker ps -aq)
# 刪除所有 Docker 映像文件
docker rmi $(docker images -q)

# 啟動服務器
docker-compose up -d nginx mysql redis workspace phpmyadmin
# 進入工作區，並到達bash命令互動介面
docker-compose exec workspace bash
docker-compose exec workspace-82 bash
# 進入Nginx容器
docker-compose exec nginx bash
# 重啟Nginx服務
docker-compose restart nginx
# 查看Nginx紀錄
docker-compose logs nginx
# 查看Nginx即時紀錄
docker-compose logs -f nginx
```

### 設定排程
```bash
crontab -e
* * * * * php /var/www/openai-admin/artisan schedule:run >> /dev/null 2>&1
```

</code></pre>
</details>


## Laravel 安裝
<details>
<summary>安裝紀錄</summary>
<pre><code>

### 安裝步驟
```bash
# 安裝套件
composer install
# 產生Laravel金鑰
php artisan key:generate
# 產生JWT金鑰
php artisan jwt:secret
# 遷移
php artisan migrate
# 返回遷移
php artisan migrate:rollback
# 清除混存
composer dump-autoload
php artisan cache:clear
php artisan config:clear
php artisan view:clear
# 查詢錯誤Log
tail -f storage/logs/laravel.log
```

#### Controllers：指令
```bash
# 使用Redis需要安裝
composer require predis/predis
```

```env
REDIS_CLIENT=predis
```

</code></pre>
</details>

## Laravel 操作

<details>
<summary>Controllers：程式控制</summary>
<pre><code>

#### Controllers：指令
```bash
# 建立controller
php artisan make:controller "Folder/NewController"
# 專案使用的controller
php artisan make:controller "Tests/TestController"
php artisan make:controller "Tests/WebTestController"
# 紙飛機
php artisan make:controller "Telegram/GuzzleController"
php artisan make:controller "Telegram/IrazasyedController"
php artisan make:controller "Telegram/TelegramController"
# Auth 2.0
php artisan make:controller "Auth/LoginController"

php artisan make:controller "CryptoCoins/CryptoCoinController"

php artisan make:controller "Games/RockmanController"
```

#### Controllers：範例
```php
```

</code></pre>
</details>

<details>
<summary>Migrations：遷移資料庫</summary>
<pre><code>

#### Migrations：指令
```bash
# 建立migration
php artisan make:migration create_names_table
# 專案使用的migration
php artisan make:migration create_websites_table
php artisan make:migration create_openai_table
php artisan make:migration create_spell_table
php artisan make:migration create_artists_table
# 紙飛機
php artisan make:migration create_telegram_bot_table
php artisan make:migration create_telegram_bot_process_table
php artisan make:migration create_telegram_channel_table
php artisan make:migration create_telegram_channel_cron_table
php artisan make:migration create_telegram_drama_table
# GCP
php artisan make:migration create_gcs_files_table
# 部落格內容
php artisan make:migration create_blogs_table
# 網格交易
php artisan make:migration create_members_table
php artisan make:migration create_grid_trading_parameters_table
# 加密貨幣（老闆策略）
php artisan make:migration create_crypto_target_table
php artisan make:migration create_crypto_target_two_table
# 加密貨幣 - 類插針監控
php artisan make:migration create_crypto_supervision_one_table
php artisan make:migration update_crypto_supervision_one_table
# 加密貨幣 - 滾倉
php artisan make:migration create_crypto_scroll_one_table
# 運行migration
php artisan migrate
# 回滾migration
php artisan migrate:rollback
```

#### Migrations：範例
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNamesTable extends Migration
{
    public function up()
    {
        // 檢查table是否存在
        if(!Schema::hasTable('names'))
        {
            // 品牌發布文章
            Schema::create('names', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable()->comment('標題');
                $table->text('desc')->nullable()->comment('描述');
                $table->timestamps();
                $table->softDeletes();
                // 索引
                $table->index(['title'], 'query_index');
                $table->index(['deleted_at'], 'del_index');
            });
            DB::statement("ALTER TABLE `names` comment '文章'");
        }
    }

    public function down()
    {
        // 檢查table是否存在
        if(Schema::hasTable('names'))
        {
            Schema::dropIfExists('names');
        }
    }
}
```

</code></pre>
</details>


<details>
<summary>Model：資料庫模型</summary>
<pre><code>

#### Model：指令
```bash
# 建立model
php artisan make:model Names
# 專案使用的model
php artisan make:model "Website/WebsiteCountry"
php artisan make:model "Website/WebsiteCity"
php artisan make:model "Website/WebsiteArea"
#
php artisan make:model "AI/OpenAI"
#
php artisan make:model "Spell/SpellAppearance"
php artisan make:model "Spell/SpellGender"
php artisan make:model "Spell/SpellHair"
php artisan make:model "Spell/SpellEye"
php artisan make:model "Spell/SpellRace"
#
php artisan make:model "Users/Artists"
#
php artisan make:model "Users/Fans"
# 紙飛機
php artisan make:model "Telegram/TelegramBot"
php artisan make:model "Telegram/TelegramBotProcess"
php artisan make:model "Telegram/TelegramChannel"
php artisan make:model "Telegram/TelegramChannelCron"
php artisan make:model "Telegram/TelegramDrama"
php artisan make:model "Telegram/TelegramDramaMessage"
# GCP
php artisan make:model "GoogleCloud/GcsFiles"
# 加密貨幣
php artisan make:model "Crypto/CryptoTarget"
php artisan make:model "Crypto/CryptoTargetLog"
php artisan make:model "Crypto/CryptoTargetQuery"
php artisan make:model "Crypto/CryptoTargetTwo"
php artisan make:model "Crypto/CryptoTargetTwoLog"
# 加密貨幣
php artisan make:model "Crypto/CryptoSupervisionOne"
php artisan make:model "Crypto/CryptoSupervisionTargetOneLog"
# 加密貨幣
php artisan make:model "Crypto/CryptoScrollTargetOne"
php artisan make:model "Crypto/CryptoScrollOneLog"
```

#### Model：範例
```php
<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// 軟刪除
use Illuminate\Database\Eloquent\SoftDeletes;

class WebsiteCity extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'website_city';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'country_id',
        'city',
        'sort',
        'status',
    ];

    /**
     * 給定預設值
     */
    protected $attributes = [
        'sort' => 1,
        'status' => false,
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'deleted_at',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [];

    /**
     * The other attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * 關係
     */
    // 關係 - 區域
    public function rArea()
    {
        return $this->hasMany('App\Models\Website\WebsiteArea', 'city_id', 'id');
    }

    /**
     * 反向關係
     */
    // 反向關係 - 國家
    public function rbCountry()
    {
        return $this->belongsTo('App\Models\Website\WebsiteCountry', 'country_id', 'id');
    }
}
```

</code></pre>
</details>


<details>
<summary>Seeding：測試/預設資料建構</summary>
<pre><code>

#### Seeding：指令
```bash
# 建立seeder
php artisan make:seeder NamesSeeder
# 專案使用的seeder
php artisan make:seeder WebsiteSeeder
php artisan make:seeder SpellSeeder
# 紙飛機
php artisan make:seeder TelegramBotSetSeeder
php artisan make:seeder TelegramBotSeeder
# 加密貨幣
php artisan make:seeder CryptoSupervisionOneSeeder
php artisan make:seeder CryptoSupervisionOne20241101Seeder
php artisan make:seeder DemoCryptoTargetSeeder
php artisan make:seeder DemoCryptoTargetHourSeeder
php artisan make:seeder JustinCryptoTargetSeeder
php artisan make:seeder JustinCryptoTargetHourSeeder
php artisan make:seeder JustinAllCryptoTargetSeeder
php artisan make:seeder JustinAllCryptoTargetHourSeeder
php artisan make:seeder AllDateCryptoTargetSeeder
php artisan make:seeder AllDateCryptoTargetHourSeeder
php artisan make:seeder WillAllCryptoTargetSeeder
php artisan make:seeder WillAllCryptoTargetHourSeeder

php artisan make:seeder All10_20CryptoTargetSeeder
php artisan make:seeder All20_60CryptoTargetSeeder
php artisan make:seeder All50_150CryptoTargetSeeder
php artisan make:seeder All100_425CryptoTargetSeeder
php artisan make:seeder All200_600CryptoTargetSeeder
php artisan make:seeder All250_900CryptoTargetSeeder
php artisan make:seeder All300_1600CryptoTargetSeeder

php artisan make:seeder DemoTwoCryptoTargetSeeder
```

#### Seeding：範例
```php
```

### Command：範例
```bash
php artisan make:command TelegramCron
php artisan make:command TelegramGroupCron


php artisan make:command TelegramSolCron
php artisan make:command TelegramEthCron

php artisan make:command CryptoSolCron
php artisan make:command CryptoEthCron
php artisan make:command CryptoBtcCron

php artisan make:command CryptoBinanceJustinStrategyOne
php artisan make:command CryptoBinanceJustinStrategyTwo
php artisan make:command CryptoBinanceJustinStrategyThree
php artisan make:command CryptoBinanceJustinStrategyFour
php artisan make:command CryptoBinanceJustinMarginCallOne
php artisan make:command CryptoBinanceJustinMarginCallTwo
php artisan make:command CryptoBinanceJustinUpdateStatusOne
php artisan make:command CryptoBinanceJustinUpdateStatusTwo
php artisan make:command CryptoBinanceJustinProfitStopOne
php artisan make:command CryptoBinanceJustinHedgingOne
php artisan make:command CryptoBinanceJustinHedgingTwo

php artisan make:command CryptoBinanceWillStrategyOne
php artisan make:command CryptoBinanceTest

php artisan make:command CryptoBinanceSupervisionOne
php artisan make:command CryptoBinanceSupervisionTwo
php artisan make:command CryptoBinanceSupervisionThree
php artisan make:command CryptoBinanceSupervisionFour
php artisan make:command CryptoBinanceSupervisionFive
php artisan make:command CryptoBinanceSupervisionSix
    php artisan make:command CryptoBinanceSupervisionSeven
php artisan make:command CryptoBinanceSupervisionUpdateStatusOne
php artisan make:command CryptoBinanceSupervisionProfitStopOne

php artisan make:command CryptoBinanceScrollOne

php artisan make:command CryptoBybitTest

php artisan make:command TestCron
```


</code></pre>
</details>


<details>
<summary>Mail：</summary>
<pre><code>

#### Email：指令
```bash
# 建立
php artisan make:mail TestGoogleMail
```


</code></pre>
</details>


## Laravel Admin

[Admin Docs](https://www.laravel-admin.org/docs/zh/1.x/model-grid-init)

[Admin Deom](https://demo.laravel-admin.org/)

[Demo Code](https://github.com/z-song/demo.laravel-admin.org)


## Laravel Admin 操作

<details>
<summary>Admin Controller：後台程式控制</summary>
<pre><code>

```bash
# 建立admin controller
php artisan admin:make Names\\NameController --model=App\\Models\\Names
# 專案使用的admin controller
php artisan admin:make Website\\WebsiteCountryController --model=App\\Models\\Website\\WebsiteCountry
php artisan admin:make Website\\WebsiteCityController --model=App\\Models\\Website\\WebsiteCity
php artisan admin:make Website\\WebsiteAreaController --model=App\\Models\\Website\\WebsiteArea
php artisan admin:make Website\\CityAreaController --model=App\\Models\\Website\\WebsiteCity
#
php artisan admin:make Spell\\SpellAppearanceController --model=App\\Models\\Spell\\SpellAppearance
php artisan admin:make Spell\\SpellGenderController --model=App\\Models\\Spell\\SpellGender
php artisan admin:make Spell\\SpellHairController --model=App\\Models\\Spell\\SpellHair
php artisan admin:make Spell\\SpellEyeController --model=App\\Models\\Spell\\SpellEye
php artisan admin:make Spell\\SpellRaceController --model=App\\Models\\Spell\\SpellRace
#
php artisan admin:make Users\\ArtistsController --model=App\\Models\\Users\\Artists
# 紙飛機
php artisan admin:make Telegram\\TelegramBotController --model=App\\Models\\Telegram\\TelegramBot
php artisan admin:make Telegram\\TelegramBotProcessController --model=App\\Models\\Telegram\\TelegramBotProcess
php artisan admin:make Telegram\\TelegramChannelController --model=App\\Models\\Telegram\\TelegramChannel
php artisan admin:make Telegram\\TelegramChannelCronController --model=App\\Models\\Telegram\\TelegramChannelCron
php artisan admin:make Telegram\\TelegramDramaController --model=App\\Models\\Telegram\\TelegramDrama
php artisan admin:make Telegram\\TelegramDramaMessageController --model=App\\Models\\Telegram\\TelegramDramaMessage
# GCP
php artisan admin:make GoogleCloud\\GcsFilesController --model=App\\Models\\GoogleCloud\\GcsFiles
# 幣安
php artisan admin:make Crypto\\BinanceCryptoTarget --model=App\\Models\\Crypto\\CryptoTarget
php artisan admin:make Crypto\\BinanceCryptoTargetLogOne --model=App\\Models\\Crypto\\CryptoTargetLog
php artisan admin:make Crypto\\BinanceCryptoTargetLogTwo --model=App\\Models\\Crypto\\CryptoTargetLog
php artisan admin:make Crypto\\BinanceCryptoTargetLogThree --model=App\\Models\\Crypto\\CryptoTargetLog

php artisan admin:make Crypto\\BinanceCryptoTargetTwo --model=App\\Models\\Crypto\\CryptoTargetTwo
php artisan admin:make Crypto\\BinanceCryptoTargetTwoLog --model=App\\Models\\Crypto\\CryptoTargetTwoLog

php artisan admin:make Crypto\\BinanceCryptoSupervisionOne --model=App\\Models\\Crypto\\CryptoSupervisionOne
php artisan admin:make Crypto\\BinanceCryptoSupervisionOne --model=App\\Models\\Crypto\\CryptoSupervisionTargetOneLog

php artisan admin:make Crypto\\BinanceCryptoScrollTargetOne --model=App\\Models\\Crypto\\CryptoScrollTargetOne
php artisan admin:make Crypto\\BinanceCryptoScrollOneLog --model=App\\Models\\Crypto\\CryptoScrollOneLog
```

```php
php artisan admin:action Telegram\\SendMessage --grid-row --name="發送訊息"
```

</code></pre>
</details>

## Laravel Admin Helpers 套件

<details>
<summary>Admin Helpers：安裝</summary>
<pre><code>

```bash
# For laravel-admin 1.x
composer require "laravel-admin-ext/helpers:1.*"
# For laravel-admin 2.x
composer require "laravel-admin-ext/helpers:2.*"
# 建立目錄結構
php artisan admin:import helpers
```

</code></pre>
</details>

## Laravel Admin api-tester 套件

<details>
<summary>Admin api-tester：安裝</summary>
<pre><code>

```bash
# For laravel-admin 1.x
composer require laravel-admin-ext/api-tester -vvv
# 建立目錄結構
php artisan vendor:publish --tag=api-tester
```

</code></pre>
</details>


## OpenAI 函式庫

<details>
<summary>openai-php/laravel：提供的方法包括</summary>
<pre><code>

1. OpenAI::completions()->create():
    调用 OpenAI 的文本自动补全 API，生成自动补全文本。
2. OpenAI::davinciCompletion()->create():
    调用 OpenAI 的 Davinci 模型的文本自动补全 API，生成自动补全文本。
3. OpenAI::search()->create():
    调用 OpenAI 的文本搜索 API，查询相关的文本信息。
4. OpenAI::davinciSearch()->create():
    调用 OpenAI 的 Davinci 模型的文本搜索 API，查询相关的文本信息。
5. OpenAI::classification()->create():
    调用 OpenAI 的文本分类 API，对给定的文本进行分类。
6. OpenAI::davinciClassification()->create():
    调用 OpenAI 的 Davinci 模型的文本分类 API，对给定的文本进行分类。
7. OpenAI::answer()->create():
    调用 OpenAI 的文本问答 API，生成对于问题的回答。
8. OpenAI::davinciAnswer()->create():
    调用 OpenAI 的 Davinci 模型的文本问答 API，生成对于问题的回答。
9. OpenAI::images()->create():
    调用 OpenAI 的图像生成 API，生成指定的图像。
10. OpenAI::translate():
    调用 OpenAI 的翻译 API，翻译输入文本。
11. OpenAI::summarize():
    调用 OpenAI 的文本摘要 API，生成对输入文本的摘要。
12. OpenAI::intent():
    调用 OpenAI 的意图识别 API，识别输入文本的意图。
13. OpenAI::davinci():
    指定默认的模型为 Davinci 模型。
14. OpenAI::curie():
    指定默认的模型为 Curie 模型。
15. OpenAI::babbage():
    指定默认的模型为 Babbage 模型。
16. OpenAI::setDefaultModel($model):
    设置默认的模型。
17. OpenAI::getDefaultModel():
    获取当前默认的模型。
18. OpenAI::setApiKey($apiKey):
    设置 OpenAI 的 API 密钥。
19. OpenAI::files()->create():
    调用 OpenAI 的文件上传 API，上传文件至 OpenAI 服务器。

</code></pre>
</details>

### Completions範例

<details>
<summary>OpenAI::completions()->create():聊天</summary>
<pre><code>

```php

```

</code></pre>
</details>

### Images範例

<details>
<summary>OpenAI::images()->create():圖片</summary>
<pre><code>

```php

```

</code></pre>
</details>


### 排程解釋

<details>
<summary>lardocker設定排程</summary>
<pre><code>

```bash
# 目前是在workspace-82上設置
crontab -e
service cron restart

# 在排成上設置
* * * * * php /var/www/pos-system/artisan schedule:run >> /dev/null 2>&1

# 看log
history
tail -f storage/logs/laravel.log
```

</code></pre>
</details>


<details>
<summary>碧安邏輯</summary>
<pre><code>

```
第一隻：主策略
    1.每五分鐘執行一次
    2.查詢是不是有後台設定執行時段
        不是：結束該排程
    3.「幣安API」查詢所有交易對資訊（原本是後台時段設定指定交易對改透過幣安API）
        交易對是否有提供合約交易：人工判斷增加交易對黑名單更新code後排除
    4.檢查「執行紀錄」中是否有排成時段已有系統成功下單（補足重複下單排除）
        執行紀錄中有程式下單成功記錄：跳下一個交易對
    5.「幣安API」查詢24H資料，取CRD、現在價錢、日最高、日最低
    6.判斷是否條件有達成條件一
        CRD沒滿足40%：跳下一個交易對
    7.「幣安API」查詢年K線資料，取年最高、年最低
    8.整理獲取資料三個條件運算，計算止損止盈點位
    9.達成條件一的寫入「執行紀錄」
    10.三個條件判斷
        某一項沒達成：跳下一個交易對
    11.「幣安API」設定逐倉
    12.「幣安API」設定桿倍數固
    13.「幣安API」下合約訂單
    14.「幣安API」訂單成功，下止損止盈訂單
    15.回寫「執行紀錄」合約、止損、止盈訂單資料（擴充這些提供第二隻排成使用）

第二隻：檢查止損止盈觸發取消對應訂單
    1.每分鐘執行一次
    2.檢查「執行紀錄」合約成功止損止盈狀態度為新定單的
    3.「幣安API」分別查詢合約止損止盈頂單最新狀態
    4.止損或止盈其中一個成功觸發，取消另一個未觸發的訂單
    5.回寫「執行紀錄」合約、止損、止盈最新狀態
```

</code></pre>
</details>

2 | 1
------
3 | 4


24C > 現價 /\

    cdr+ /
        1C > 現 3
        1C < 現 2
            (Btc - 1Hopen) - (1C - Btc) > 0, 做多
    cdr- \
        1C > 現 4
        1C < 現 1


24C < 現價 \/
    cdr+ /
        1C > 現
        1C < 現
    cdr- \
        1C > 現
        1C < 現
