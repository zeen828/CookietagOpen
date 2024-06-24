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

class CryptoBinanceJustinMarginCallTwo extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:justin-margin-call-two
     *
     * @var string
     */
    protected $signature = 'crypto-binance:justin-margin-call-two';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安:Justin-補倉-Two(2024-06-12)';

    protected $strategy = '
    <b>補倉策略:</b><br/>
    1.每五分鐘<br/>
    2.取幣安api所有交易對資料<br/>
    3.交易對最後一筆有開單資料，十分鐘內的<br/>
    4.最後一筆資料是不是補單回合(止損單|round二次補單內)<br/>
    5.開單<br/>';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . ':開始', 'alert');

        // 變數整理
        $debug = env('BINANCE_DEBUG', true);// 除錯

        $conf = config('binance');
        $redis = [];// 緩存用
        $redis = $conf['redisKey'];
        $strategy = $conf['strategy']['2'];// 策略編號,看設定檔
        $remark_main = [];// 主線備註

        $remark_main['remark'] = '補倉';
        $remark_main['msg'][] = ['message' => $this->strategy];

        $JS = new JustinUSDTStrategy();// Lib創建

        $now = Carbon::now();
        $inTenMinutes = $now->copy()->subMinutes(10)->format('Y/m/d H:i:s');
        // var_dump($inTenMinutes);

        $symbols = $JS->getUsdtSymbolsInfo();
        foreach ( $symbols as $key=>$symbol ) {
            $ModelTargetLog = CryptoTargetLog::where('symbol', '=', $symbol['symbol'])->whereIn('way', $strategy)->where('contract', '=', true)->where('updated_at', '>=', $inTenMinutes)->orderBy('id', 'desc');
            // echo $ModelTargetLog->toSql();
            if ( $ModelTargetLog->exists() ) {
                $remark = $remark_main;

                $this->message('#獲取幣種開單資料:有');
                $target = $ModelTargetLog->first();// 只能取一筆
                // print_r($target);

                $remark['msg'][] = ['message' => sprintf('「補倉」:針對ID(%d)做補倉', $target->id)];

                // 不是需要補倉單
                if ( $target->round >= 3 || $target->stop_status != 'FILLED' ) {
                    $this->message('「補倉」:不是需要補單的回合｜訂單不是止損單', 'warn');
                    continue;
                }

                $cron_data = CryptoTarget::find($target->target_id);
                // print_r($cron_data);

                

                $symbol_hour = $JS->queryUsdtSymbol24Hour($symbol['symbol']);
                $remark['hour'] = $symbol_hour;


                $this->message('＃五、建立資料', 'line');
                $data = [
                    'target_id' => $cron_data->id,
                    'symbol' => $symbol['symbol'],
                    'side' => ($target->side == 'BUY')? 'SELL' : 'BUY',
                    'way' => $strategy['replenish'],// 補單號碼
                    'round' => $target->round + 1,
                    'leverage' => 20,//$cron_data->leverage,
                    'value' => $target->value,
                    // 'cdr' => $symbol_hour['cdr'],
                    // 'price' => $symbol_price['price'],
                    // 'day_high' => $symbol_hour['day_high'],
                    // 'day_low' => $symbol_hour['day_low'],
                    'remark' => json_encode($remark),
                ];
                $TargetLog = CryptoTargetLog::create($data);


                $this->message('＃八、補倉整理', 'line');
                if ( $target->round == 1 ) {
                    $this->message('#第一次補倉');
                    $TargetLog->value = $target->value * 1;
                    $remark['msg'][] = ['message' => sprintf('「補倉-整理」:第(%d)次,價值變為(%d) 20X', $target->round, $target->value * 1)];
                }
                if ( $target->round == 2 ) {
                    $this->message('#第二次補倉');
                    $TargetLog->value = $target->value * 2;
                    $remark['msg'][] = ['message' => sprintf('「補倉-整理」:第(%d)次,價值變為(%d) 20X', $target->round, $target->value * 2)];
                }


                // 合約動作
                $JS->setSymbol($TargetLog->symbol);
                $JS->setSide($TargetLog->side);
                $JS->setMarginType($cron_data->margintype);
                $m = $JS->sendMarginType();
                // print_r($m);
                $JS->setLeverage($TargetLog->leverage);// 改變補倉槓桿倍數
                $l = $JS->sendLeverage();
                // print_r($l);
                $remark['msg'][] = ['message' => sprintf('「補倉」:保證金模式:%s, 槓桿倍數:%s', $cron_data->margintype, $cron_data->leverage)];
                $JS->setQuantityMax($symbol['maxMoveOrderLimit']);
                $JS->setQuantityPrecision($symbol['quantityPrecision']);
                $JS->setPricePrecision($symbol['pricePrecision']);
                $JS->setTickSize($symbol['tickSize']);
                $JS->setValue($TargetLog->value);

                $JS->setProfit($cron_data->profit)->setStop($cron_data->stop);
                $tmpQ = $JS->setFPrice($symbol_hour['price']);
                // print_r($tmpQ);
                $value = $tmpQ['price'] * $tmpQ['quantity'];
                if ( $value > $l['maxNotionalValue'] ) {
                    $this->message('#超過槓桿上限');
                    $JS->setLeverage($cron_data->leverage);// 改變補倉槓桿倍數
                    $newl = $JS->sendLeverage();
                    // print_r($newl);
                    $JS->setValue($TargetLog->value * 2);
                    $tmpQ = $JS->setFPrice($symbol_hour['price']);
                    // print_r($tmpQ);
                    $remark['msg'][] = ['message' => sprintf('「補倉-超過槓桿上限」:槓桿(%s),交易上限(%s),補單價值(%s),調整槓桿(%s)＝＞交易上限(%s)', $TargetLog->leverage, $l['maxNotionalValue'], $value, $cron_data->leverage, $newl['maxNotionalValue'])];
                }
                $TargetLog->quantity = $tmpQ['quantity'];

                $remark['msg'][] = ['message' => '準備開單'];
                $TargetLog->remark = json_encode($remark);
                $TargetLog->save();

                // 建立
                $this->message('[' . $symbol['symbol'] . ']建立:合約&止盈&止損');
                $order = $JS->CreateUsdtOrderUpdateModel($TargetLog, $symbol['tickSize']);
            } else {
                $this->message('#獲取幣種開單資料:無');
            }
        }

        $this->message('', 'newLine');
        $this->message($this->description . ':結束', 'alert');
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
