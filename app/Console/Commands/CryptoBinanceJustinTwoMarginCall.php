<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// Redis
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;
// 自訂幣安api
use App\Libraries\Binance\JustinUSDTStrategy;

class CryptoBinanceJustinTwoMarginCall extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:justin-two-margin-call
     *
     * @var string
     */
    protected $signature = 'crypto-binance:justin-two-margin-call';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安:Justin-(一)補倉(2024-06-12)';

    protected $strategy = '
    <b>補倉策略:</b><br/>
    1.工作時段<br/>
    2.取幣安api所有交易對資料<br/>
    3.交易對最後一筆有開單資料<br/>
    4.最後一筆資料是不是補單回合(止損單|round二次補單內)<br/>
    5.交易對獲取資料跟算公式資料<br/>
    6-1.開單策略<br/>
    6-2.推力&拉力,反向開單<br/>
    7.開單判斷<br/>
    8.止損單與開單方向順勢才開單<br/>
    9-1.作多價錢要低於止損才開單<br/>
    9-2.做空價錢要高於止損才開單<br/>
    10.開單<br/>';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        //
    }

    // 自訂輸出,為了在Controller跑時不用刪除輸出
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
