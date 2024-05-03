<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
// use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;
// 自訂幣安api
// use App\Libraries\USDT\BinanceJustinRoute;
use App\Libraries\USDT\BinanceApiOrder;

class CryptoBinanceJustinCheck extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:justin-check
     *
     * @var string
     */
    protected $signature = 'crypto-binance:justin-check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安：Justin-檢查';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);

        $this->info('[UTC:' . date('Y-m-d H:i:s') . ']' . $this->description . '：開始');

        // $records = CryptoTargetLog::where('contract', '=', true)->where('order_status', '=', 'NEW')->where('profit_status' , '=', 'NEW')->where('stop_status' , '=', 'NEW')->get();
        $records = CryptoTargetLog::where('contract', '=', true)->where('order_status', '!=', 'READY')->where('profit_status' , '=', 'NEW')->where('stop_status' , '=', 'NEW')->get();
        if ($records->isNotEmpty()) {
            $this->info('[UTC:' . date('Y-m-d H:i:s') . ']運行中訂單：有');

            $binance = new BinanceApiOrder();

            foreach ($records as $key=>$target) {
                // print_r($target);
                // var_dump($target->crypto);
                $data = [];

                $binance->setSymbol($target->crypto);
                $data['Order'] = $binance->getOrder($target->order_id);
                $target->order_status = $data['Order']['status'];
                $data['Profit'] = $binance->getOrder($target->profit_id);
                $target->profit_status = $data['Profit']['status'];
                $data['Stop'] = $binance->getOrder($target->stop_id);
                $target->stop_status = $data['Stop']['status'];

                if ($data['Profit']['status'] != 'NEW' || $data['Stop']['status'] != 'NEW') {
                    $this->info('[UTC:' . date('Y-m-d H:i:s') . ']止損止盈：殘缺');
                    if ($data['Profit']['status'] == 'NEW') {
                        $this->info('[UTC:' . date('Y-m-d H:i:s') . ']撤單：止盈');
                        $data['DelProfit'] = $binance->deleteOrderData($target->profit_id);
                        $target->profit_status = 'OVER';
                    }
                    if ($data['Stop']['status'] == 'NEW') {
                        $this->info('[UTC:' . date('Y-m-d H:i:s') . ']撤單：止損');
                        $data['DelStop'] = $binance->deleteOrderData($target->stop_id);
                        $target->stop_status = 'OVER';
                    }
                } else {
                    $this->info('[UTC:' . date('Y-m-d H:i:s') . ']止損止盈：都在');
                }
                // print_r($data);
                unset($data);

                $target->save();
            }

        } else {
            $this->info('[UTC:' . date('Y-m-d H:i:s') . ']運行中訂單：無');
        }

        $this->info('[UTC:' . date('Y-m-d H:i:s') . ']' . $this->description . '：結束');
    }
}
