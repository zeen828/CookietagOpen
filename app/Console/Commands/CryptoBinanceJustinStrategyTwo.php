<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Log
use Illuminate\Support\Facades\Log;

class CryptoBinanceJustinStrategyTwo extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance-strategy:justin-two
     *
     * @var string
     */
    protected $signature = 'crypto-binance-strategy:justin-two';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '幣安：策略二';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . '：開始');


        # 在策略時段
        # 1.補倉
            # 抓止損單
            # 是第一次或第二次止損單
                # 止損單交易對查詢api價錢
                # 多單止損：價錢低於止損價
                    # 第一次
                        # 加開2倍單多單，止盈10%止損70%
                    # 第二次
                        # 加開4倍單多單，止盈10%止損70%
                # 空單止損：價錢高於止損價
                    # 第一次
                        # 加開2倍單空單，止盈10%止損70%
                    # 第二次
                        # 加開4倍單空單，止盈10%止損70%
        # 2.策略開單
            # BTC查詢api的CRD
            # 查詢api永續合約交易對清單
                # 交易對查詢api的CRD跟價錢
                # 全部交易對做CRD大到小排名，取前3名
                # 確認交易對：未持單
                    # BTC的CRD正值
                        # 1倍單多單，止盈10%止損70%
                    # BTC的CRD負值
                        # 1倍單空單，止盈10%止損70%


        $this->message($this->description . '：結束');
    }

    // 自訂輸出，為了在Controller跑時不用刪除輸出
    protected function message($message)
    {
        $this->info(sprintf('[UTC:%s]%s', date('Y-m-d H:i:s'), $message));
    }
}
