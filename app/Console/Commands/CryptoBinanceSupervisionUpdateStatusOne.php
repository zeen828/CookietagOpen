<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
use App\Models\Crypto\CryptoSupervisionTargetOneLog;
// Redis
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;
// 自訂幣安api
use App\Libraries\Binance\SupervisionUSDTStrategy;

class CryptoBinanceSupervisionUpdateStatusOne extends Command
{
    /**
     * The name and signature of the console command.
     * 指令: php artisan crypto-binance:supervision-update-status-one
     *
     * @var string
     */
    protected $signature = 'crypto-binance:supervision-update-status-one';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安:監控插針-更新訂單狀態-One';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . ':開始', 'alert');

        // 變數整理
        $redis = [];// 緩存用
        $conf = config('binance');
        $redis = $conf['redisKey'];

        // 抓取要檢查紀錄
        $targetLogs = CryptoSupervisionTargetOneLog::where('contract', '=', true)->where('order_status', '!=', 'CANCELED')->where(function ($query) {
            $query->where('order_status', '=', 'NEW')->orWhere('profit_status', '=', 'NEW')->orWhere('stop_status', '=', 'NEW');
            $query->orWhere('profit_status', '=', 'PARTIALLY_FILLED')->orWhere('stop_status', '=', 'PARTIALLY_FILLED');
        })->get();//->toSql();

        if ( $targetLogs->isNotEmpty() ) {
            $this->message('查詢有無需更新資料:有', 'question');

            // lib
            $SUS = new SupervisionUSDTStrategy();// Lib創建

            foreach ( $targetLogs as $key=>$target ) {
                // print_r($target);

                $data = [
                    'Order' => null,
                    'Profit' => null,
                    'Stop' => null,
                ];
                $remark = json_decode($target->remark, true);
                // print_r($remark);

                $this->message(sprintf('U本位合約記錄[ID:%s]-交易對:%s', $target->id, $target->symbol));

                // (3-1):
                $this->message('1.查詢訂單');
                if ( !empty($target->order_id) ) {
                    $data['Order'] = $SUS->queryUsdtOrder($target->symbol, $target->order_id);
                    // print_r($data['Order']);
                    if ( isset($data['Order']['code']) ) {
                        $target->order_status = 'REJECTED';
                        $remark['msg'][] = ['message' => sprintf("[更新狀態]送API發生錯誤:%s", $data['Order']['msg'])];
                        $target->remark = json_encode($remark);
                    } else if ( isset($data['Order']['status']) ) {
                        $target->order_response = $data['Order'];
                        $target->order_status = $data['Order']['status'];
                    }    
                } else {
                    $this->message('沒訂單ID', 'error');
                    $remark['msg'][] = ['message' => sprintf("[更新狀態]沒訂單ID:%s", date('Y-m-d H:i:s'))];
                    $target->remark = json_encode($remark);
                }

                // (3-2):
                $this->message('2.查詢止盈');
                if ( !empty($target->profit_id) ) {
                    $data['Profit'] = $SUS->queryUsdtOrder($target->symbol, $target->profit_id);
                    // print_r($data['Profit']);
                    if ( isset($data['Profit']['code']) ) {
                        $target->profit_status = 'REJECTED';
                        $remark['msg'][] = ['message' => sprintf("[更新狀態]送API發生錯誤:%s", $data['Profit']['msg'])];
                        $target->remark = json_encode($remark);
                    } else if ( isset($data['Profit']['status']) ) {
                        $target->profit_response = $data['Profit'];
                        $target->profit_status = $data['Profit']['status'];
                    }
                } else {
                    $this->message('沒止盈ID', 'error');
                    $remark['msg'][] = ['message' => sprintf("[更新狀態]沒止盈ID:%s", date('Y-m-d H:i:s'))];
                    $target->remark = json_encode($remark);
                }

                // (3-3):
                $this->message('3.查詢止損');
                if ( !empty($target->stop_id) ) {
                    $data['Stop'] = $SUS->queryUsdtOrder($target->symbol, $target->stop_id);
                    // print_r($data['Stop']);
                    if ( isset($data['Stop']['code']) ) {
                        $target->stop_status = 'REJECTED';
                        $remark['msg'][] = ['message' => sprintf("[更新狀態]送API發生錯誤:%s", $data['Stop']['msg'])];
                        $target->remark = json_encode($remark);
                    } else if ( isset($data['Stop']['status']) ) {
                        $target->stop_response = $data['Stop'];
                        $target->stop_status = $data['Stop']['status'];
                    }
                } else {
                    $this->message('沒止損ID', 'error');
                    $remark['msg'][] = ['message' => sprintf("[更新狀態]沒止損ID:%s", date('Y-m-d H:i:s'))];
                    $target->remark = json_encode($remark);
                }

                // (4-1):
                if ( ( isset($data['Profit']['status']) && $data['Profit']['status'] != 'NEW' ) || ( isset($data['Stop']['status']) && $data['Stop']['status'] != 'NEW' ) ) {
                    $this->info('[UTC:' . date('Y-m-d H:i:s') . ']止損止盈:殘缺');

                    // (4-1-1):
                    if ( isset($data['Profit']['status']) && in_array($data['Profit']['status'], ['FILLED', 'PARTIALLY_FILLED']) ) {
                        $this->message('止盈單:撤單:止盈');

                        $data['DelStop'] = $SUS->deleteUsdtOrder($target->symbol, $target->stop_id);
                        // $target->stop_response = $data['DelStop'];
                        $target->stop_status = 'OVER';
                    }

                    // (4-1-2):
                    if ( isset($data['Stop']['status']) && in_array($data['Stop']['status'], ['FILLED', 'PARTIALLY_FILLED']) ) {
                        $this->message('止損單:撤單:止損');

                        $data['DelProfit'] = $SUS->deleteUsdtOrder($target->symbol, $target->profit_id);
                        // $target->profit_response = $data['DelProfit'];
                        $target->profit_status = 'OVER';
                    }
                } else {
                    $this->info('[UTC:' . date('Y-m-d H:i:s') . ']止損止盈:都在');

                    // (4-1-3):
                }

                $target->save();
                unset($data);
                // exit();
            }

        } else {
            $this->message('查詢有無需更新資料:無', 'error');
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
