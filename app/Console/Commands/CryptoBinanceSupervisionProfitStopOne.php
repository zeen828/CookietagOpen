<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
use App\Models\Crypto\CryptoSupervisionTargetOneLog;
// Redis
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;
// 自訂幣安api
use App\Libraries\Binance\JustinUSDTStrategy;
use App\Libraries\Binance\SupervisionUSDTStrategy;

class CryptoBinanceSupervisionProfitStopOne extends Command
{
    /**
     * The name and signature of the console command.
     * 指令: php artisan crypto-binance:supervision-profit-stop-one
     *
     * @var string
     */
    protected $signature = 'crypto-binance:supervision-profit-stop-one';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安:監控插針-補止盈止損單-One';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . ':開始', 'alert');

        // 查無止盈止損ID,補止盈止損
        // $targetLogs = CryptoTargetLog::whereIn('way', [2, 4])->where('contract', '=', true)->whereNotNull('order_id')->where(function ($query) {
        $TargetLogs = CryptoSupervisionTargetOneLog::where('contract', '=', true)->whereNotNull('order_id')->where(function ($query) {
            $query->whereNull('profit_id')->orWhereNull('stop_id');
        })->get();//->get();->toSql();

        if ( !$TargetLogs->isNotEmpty() ) {
            $this->message('查詢有無需更新資料:無', 'warn');
        } else {
            $count = $TargetLogs->count();
            $this->message(sprintf('查詢有無需更新資料:有%s筆', $count));

            // lib
            $JS = new JustinUSDTStrategy();// Lib創建
            $SUS = new SupervisionUSDTStrategy();// Lib創建

            foreach ( $TargetLogs as $k=>$target ) {
                $this->message(sprintf('開始搶救ID:%s', $target->id));
                // print_r($target);
                $symbolInfo = $JS->queryUsdtSymbolsInfo($target->symbol);// 查詢Symbols規則資訊
                $cron_data = CryptoTarget::find($target->target_id);
                // print_r($cron_data);
                $remark = json_decode($target->remark, true);
                // print_r($remark);

                $JS->setSymbol($target->symbol);
                $JS->setSide($target->side);
                $JS->setValue($target->value);
                $JS->setMarginType($cron_data->margintype)->setLeverage($target->leverage);
                $m = $JS->sendMarginType();
                $l = $JS->sendLeverage();
                
                // 誤差設定
                $JS->setQuantityMax($symbolInfo['maxMoveOrderLimit']);
                $JS->setQuantityPrecision($symbolInfo['quantityPrecision']);
                $JS->setPricePrecision($symbolInfo['pricePrecision']);

                // print_r($remark);
                if ( $target->side == 'BUY' ) {
                    ( isset($remark['where']['buy_profit']) )? $profit = $remark['where']['buy_profit'] : $profit = 10;
                    ( isset($remark['where']['stop']) )? $stop = $remark['where']['stop'] : $stop = $cron_data->stop;
                } else {
                    ( isset($remark['where']['sell_profit']) )? $profit = $remark['where']['sell_profit'] : $profit = 10;
                    ( isset($remark['where']['stop']) )? $stop = $remark['where']['stop'] : $stop = $cron_data->stop;
                }
                $JS->setProfit($profit)->setStop($stop);// 參考CDR公式彈性止盈％,止損一樣看排程

                // 觸發補單提示
                // $remark['remark'] = '<span class="label-danger">「警告」</span>';
                $remark['remark'] = ( isset($remark['remark']) )? sprintf('「※」%s', $remark['remark']) : '「警告」';
                $remark['msg'][] = ['message' => sprintf('<span class="label-danger">「警告」</span>:該筆資料顯示缺失止盈或止損，進入補單排程需要觀察,UTC+0:%s', date('Y-m-d H:i:s'))];

                // 補單環節
                $usdtOrder = $JS->queryUsdtOrder($target->symbol, $target->order_id);
                // print_r($usdtOrder);
                if ( isset($usdtOrder['orderId']) && isset($usdtOrder['avgPrice']) && isset($usdtOrder['executedQty']) && isset($usdtOrder['cumQuote']) ) {
                    $this->message('查詢幣安訂單資料:有');
                    // 演算止損止盈
                    $t = $JS->tidStopProfitUsdtData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);
                    // print_r($t);

                    if ( empty($target->profit_id) ) {
                        $this->message('補止盈單');
                        $remark['msg'][] = ['message' => sprintf('「補止盈止損單」:補止盈單,UTC+0:%s', date('Y-m-d H:i:s'))];
                        $profit_data = $JS->tidyProfitMarketOrderApiData($usdtOrder['orderId'], $symbolInfo['tickSize']);
                        // print_r($profit_data);
                        $target->profit_data = $profit_data;
                        $profit_res = $JS->sendUsdtProfit();// 止盈合約訂單
                        // print_r($profit_res);
                        // exit();
                        if ( isset($profit_res['orderId']) ) {
                            $this->message('補止盈單-成功');
                            $target->profit_response = $profit_res;
                            $target->profit_id = $profit_res['orderId'];
                            $target->profit_status = $profit_res['status'];
                        }
                        if ( isset($profit_res['code'] )) {
                            $this->message('補止盈單-發生錯誤:' . $profit_res['msg']);
                            $remark['msg'][] = ['message' => $profit_res['msg']];
                        }
                        $target->remark = json_encode($remark);
                    }

                    if ( empty($target->stop_id) ) {
                        $this->message('補止損單');
                        $remark['msg'][] = ['message' => sprintf('「補止盈止損單」:補止損單,UTC+0:%s', date('Y-m-d H:i:s'))];
                        $stop_data = $JS->tidyStorMarketOrderApiData($usdtOrder['orderId'], $symbolInfo['tickSize']);
                        // print_r($stop_data);
                        $target->stop_data = $stop_data;
                        $stop_res = $JS->sendUsdtStop();// 止損合約訂單
                        // print_r($stop_res);
                        // exit();
                        if ( isset($stop_res['orderId']) ) {
                            $this->message('補止損單-成功');
                            $target->stop_response = $stop_res;
                            $target->stop_id = $stop_res['orderId'];
                            $target->stop_status = $stop_res['status'];
                        }
                        if ( isset($stop_res['code'] )) {
                            $this->message('補止損單-發生錯誤:' . $stop_res['msg']);
                            $remark['msg'][] = ['message' => $stop_res['msg']];
                        }
                        $target->remark = json_encode($remark);
                    }
                } else {
                    $this->message('查詢幣安訂單資料:無', 'warn');
                }
                $target->save();
                // exit();
            }
        }

        $this->message('', 'newLine');
        $this->message($this->description . ':結束', 'alert');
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
