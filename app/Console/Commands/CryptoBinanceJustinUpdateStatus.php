<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
// use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// Redis
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;
// 自訂幣安api
use App\Libraries\Binance\JustinUSDTStrategy;

class CryptoBinanceJustinUpdateStatus extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:justin-update-status
     *
     * @var string
     */
    protected $signature = 'crypto-binance:justin-update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安：Justin-更新訂單狀態';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . '：開始', 'alert');

        // 已有購買查詢
        $logExecuted = CryptoTargetLog::where('contract', '=', true)->where(function ($query) {
            $query->where('order_status', '=', 'NEW')->orWhere('profit_status', '=', 'NEW')->orWhere('stop_status', '=', 'NEW');
        })->exists();//->toSql();
        if ( $logExecuted ) {
            $this->message('查詢有無需更新資料：有');
        } else {
            $this->message('查詢有無需更新資料：無', 'warn');
        }

        $this->message('# 0.結束' . time(), 'question');

        $this->message('', 'newLine');
        $this->message($this->description . '：結束', 'alert');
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
