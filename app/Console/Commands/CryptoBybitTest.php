<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
use Illuminate\Support\Facades\DB;
// Redis
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;
// 自訂幣安api
use App\Libraries\Bybit\BybitApi;

class CryptoBybitTest extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-bybit:test 0
     *
     * @var string
     */
    protected $signature = 'crypto-bybit:test {no} {symbol?} {orderId?} {value1?} {value2?} {value3?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-Bybit:測試區';

    /**
     * @var string
     */
    public static $logo = <<<LOGO
__   ___   __   _    __   __            _____
| | /   | / /  (_)  / /  / /           / ____\
| |/ /| |/ /  __   / /  / /  ______   / /
|   / |   /  / /  / /  / /  /_____/  / /____
|__/  |__/  /_/  /_/  /_/            \_____/ rypto

LOGO;

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->line(static::$logo);
        Log::info($this->description);

        $this->message($this->description . ':開始');

        // 基礎資料預設
        $app = env('APP_NAME');
        $debug = env('BINANCE_DEBUG', true);// 除錯
        $conf = config('binance');
        $redis = [];// 緩存用
        $redis = $conf['redisKey'];

        // 接收變數
        // $no = 'USDT_CACHE_CLEAR';
        $no = $this->argument('no');
        $symbol = $this->argument('symbol');
        $orderId = $this->argument('orderId');
        $value1 = $this->argument('value1');
        $value2 = $this->argument('value2');
        $value3 = $this->argument('value3');

        switch ($no) {
            case 'GET_REDIS_KEYS':
                break;
            default:
            $this->message('執行[default]:');
        }

        $this->message($this->description . ':結束');
    }

    // 自訂輸出，為了在Controller跑時不用刪除輸出
    protected function message($message, $ty = 'info')
    {
        $string = sprintf('[UTC:%s]%s', date('Y-m-d H:i:s'), $message);
        switch ( $ty ) {
            case 'newLine':
                $this->newLine($count = 1);// 空一行
                break;
            case 'alert':
                $this->alert($string, $verbosity = null);// 圖文字
                break;
            case 'warn':
                $this->warn($string, $verbosity = null);// 黃字
                break;
            case 'error':
                $this->error($string, $verbosity = null);// 紅底白字
                break;
            case 'question':
                $this->question($string, $verbosity = null);// 藍底黑字
                break;
            case 'comment':
                $this->comment($string, $verbosity = null);// 黃字
                break;
            case 'line':
                $this->line($string, $style = null, $verbosity = null);// 亮綠字
                break;
            default:
                $this->info($string, $verbosity = null);// 深綠字
        }
    }
}
