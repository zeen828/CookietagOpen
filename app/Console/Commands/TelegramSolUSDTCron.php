<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// 紙飛機
use App\Libraries\Telegram\TelegramCustom;
// 紙飛機
use NotificationChannels\Telegram\TelegramUpdates;
use NotificationChannels\Telegram\TelegramMessage;
use NotificationChannels\Telegram\TelegramPoll;
use NotificationChannels\Telegram\TelegramContact;
use NotificationChannels\Telegram\TelegramFile;
use NotificationChannels\Telegram\TelegramLocation;
// http
use GuzzleHttp\Client;
// 時間
use Carbon\Carbon;
// Redis
use Illuminate\Support\Facades\Redis;

class TelegramSolUSDTCron extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan telegram:sol-usdt-1h
     *
     * @var string
     */
    protected $signature = 'telegram:sol-usdt-1h';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '紙飛機：SOLUSDT檢查雙子星警報';

    protected $telegram ;
    // protected $symbol = 'ETHUSDT';
    protected $symbol = 'SOLUSDT';
    protected $interval = '1h';
    protected $limit = 24;
    // protected $limit = 48;

    protected $dataArr = [
        '5m' => ['des' => '五分鍾線', 'limit' => 50, 'expire' => 172800, 'seconds' => 300],
        '1h' => ['des' => '一小時線', 'limit' => 24, 'expire' => 172800, 'seconds' => 3600],
        '1d' => ['des' => '一日線', 'limit' => 15, 'expire' => 432000, 'seconds' => 86400],
        '1w' => ['des' => '一周線', 'limit' => 12, 'expire' => 604800, 'seconds' => 300],
    ];
    //des=文字, limit=資料筆數, expire=不重複記錄秒數, seconds=區間秒數

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->telegram = TelegramMessage::create();

        $this->info($this->description);

        // 清除Redis
        // Redis::command('flushall');
        // 讀取幣安趨勢資料
        $this->getKLineData();

        $this->info('結束.');
    }

    // 抓幣安Ｋ棒資料
    public function getKLineData()
    {
        $client = new Client();
        $response = $client->request('GET', "https://api.binance.com/api/v3/klines", [
            'query' => [
                'symbol' => $this->symbol,
                'interval' => $this->interval,
                'limit' => $this->limit
            ]
        ]);
        $data = json_decode($response->getBody()->getContents(), true);

        // 接下來是資料處理和分析的部分
        return $this->analyzeKLineData($data);
    }

    // 解析幣安Ｋ棒資料
    protected function analyzeKLineData($data)
    {
        $nowTime = time();
        $crossStarCount = 0;
        $lastCrossStarHigh = null;
        $lastCrossStarLow = null;

        foreach ($data as $kLine) {
            // $twDate = Carbon::parse($kLine[0] / 1000)->timezone('Asia/Taipei')->format('Y-m-d H:i:s');
            // $this->info($twDate);
            $KlineTime = $kLine[0] / 1000;// K線時間
            $open = $kLine[1];// 開盤
            $high = $kLine[2];// 高點
            $low = $kLine[3];// 低點
            $close = $kLine[4];// 收盤

            // K棒資料是不是可參考
            if (($nowTime - $KlineTime) < $this->dataArr[$this->interval]['seconds']) {
                $this->error('K棒資料還不滿足參考價值');
                continue;
            }

            // 檢查十字星
            if ($this->isCrossStar($open, $close, $high, $low)) {
                $this->comment('出現十字星');
                $crossStarCount++;
                $lastCrossStarHigh = $high;
                $lastCrossStarLow = $low;
                // 不重複發信
                $text = sprintf(" %s\n出現十字⭐️", $this->dataArr[$this->interval]['des']);
                $this->notRepeatingSend($this->symbol, $this->interval, $KlineTime, 's', $text, $this->dataArr[$this->interval]['expire']);
            } else {
                if ($crossStarCount == 1) {
                    // $this->info($high);
                    // $this->info($low);
                    // $this->info($lastCrossStarHigh);
                    // $this->info($lastCrossStarLow);
                    if ($high > $lastCrossStarHigh && $low < $lastCrossStarLow) {
                        $this->info('十字星後K棒突破高低點');
                        // 不重複發信
                        $text = sprintf(" %s\n注意!十字⭐️後K棒突破高低點📈📉", $this->dataArr[$this->interval]['des']);
                        $this->notRepeatingSend($this->symbol, $this->interval, $KlineTime, '1s', $text, $this->dataArr[$this->interval]['expire']);
                    } else if ($high > $lastCrossStarHigh) {
                        $this->info('十字星後K棒突破高點');
                        // 不重複發信
                        $text = sprintf(" %s\n注意!十字⭐️後K棒突破高點📈", $this->dataArr[$this->interval]['des']);
                        $this->notRepeatingSend($this->symbol, $this->interval, $KlineTime, '1s', $text, $this->dataArr[$this->interval]['expire']);
                    } else if ($low < $lastCrossStarLow) {
                        $this->info('十字星後K棒突破低點');
                        // 不重複發信
                        $text = sprintf(" %s\n注意!十字⭐️後K棒突破低點📉", $this->dataArr[$this->interval]['des']);
                        $this->notRepeatingSend($this->symbol, $this->interval, $KlineTime, '1s', $text, $this->dataArr[$this->interval]['expire']);
                    }
                } else if($crossStarCount >= 2) {
                    // $this->info($high);
                    // $this->info($low);
                    // $this->info($lastCrossStarHigh);
                    // $this->info($lastCrossStarLow);
                    if ($high > $lastCrossStarHigh && $low < $lastCrossStarLow) {
                        $this->info('雙十字星後K棒突破高低點');
                        // 不重複發信
                        $text = sprintf(" %s\n注意!雙十字⭐️⭐️後K棒突破高低點📈📉", $this->dataArr[$this->interval]['des']);
                        $this->notRepeatingSend($this->symbol, $this->interval, $KlineTime, '1s', $text, $this->dataArr[$this->interval]['expire']);
                    } else if ($high > $lastCrossStarHigh) {
                        $this->info('雙十字星後K棒突破高點');
                        // 不重複發信
                        $text = sprintf(" %s\n注意!雙十字⭐️⭐️後K棒📈突破高點📈", $this->dataArr[$this->interval]['des']);
                        $this->notRepeatingSend($this->symbol, $this->interval, $KlineTime, '2s', $text, $this->dataArr[$this->interval]['expire']);
                    } else if ($low < $lastCrossStarLow) {
                        $this->info('雙十字星後K棒突破低點');
                        // 不重複發信
                        $text = sprintf(" %s\n注意!雙十字⭐️⭐️後K棒📉突破低點📉", $this->dataArr[$this->interval]['des']);
                        $this->notRepeatingSend($this->symbol, $this->interval, $KlineTime, '2s', $text, $this->dataArr[$this->interval]['expire']);
                    }
                }
                $crossStarCount = 0;
                // $lastCrossStarHigh = null;
                // $lastCrossStarLow = null;            
            }
        }

        return "未偵測到突破形態";
    }

    // 判斷十字星
    protected function isCrossStar($open, $close, $high, $low)
    {
        // JS公式
        // const isCrossStar = Math.abs(openPrice - closePrice) <= 0.001 * (highPrice + lowPrice) / 2;
        // PHP公式
        $cross = abs($open - $close) <= 0.002 * ($high + $low) / 2;
        // 判斷是否為十字星的邏輯，可以根據需要進行調整(AI給的公式)
        // $cross = abs($open - $close) <= (max($open, $close) - min($open, $close)) * 0.005;
        // if ($cross) {
        //     $this->comment('出現十字星');
        // }

        return $cross;
    }

    // 不重複發訊息
    protected function notRepeatingSend($symbol, $interval, $kTime, $tag, $text, $expire=432000)
    {
        $kDate = Carbon::parse($kTime)->timezone('Asia/Taipei')->format('YmdHisA');
        $key = sprintf("%s:%s:%s:%s", $symbol, $interval, $tag, $kDate);
        if (!Redis::get($key)) {
            Redis::set($key, 'send');
            Redis::expire($key, $expire);
            // 通知
            $twDate = Carbon::parse($kTime)->timezone('Asia/Taipei')->format('Y-m-d H:i:s A');
            $message = sprintf("%s\n%s%s", $twDate, $symbol, $text);
            $this->sendTelegramMessage($message);    
        }

        return true;
    }

    // 發送訊息到群裡
    protected function sendTelegramMessage($message = '測試')
    {
        // 查詢bot相關
        // https://api.telegram.org/bot6794762154:AAFkwUt30ZoTzT3NB6l2UhJ1lv8S41a2l-Q/getUpdates
        $this->error('發送紙飛機訊息');
        // 準備資料
        $Token = '6794762154:AAFkwUt30ZoTzT3NB6l2UhJ1lv8S41a2l-Q';// SOLUSDT
        // $Token = '6770419176:AAGx2-hB6ZO11XVKYa2A__iJGjIU0xMFacY';// ETHUSDT
        // $ChatId = '';
        $ChatId = '-4006142272';// SOL 測試-Group
        // $ChatId = '-4027599430';// ETH 測試-Group
        // $message = '測試';
        $this->telegram->telegram->setToken($Token);// 切換Token
        $this->telegram->content($message);
        $this->telegram->to($ChatId);
        $this->telegram->send();

        return true;
    }
}
