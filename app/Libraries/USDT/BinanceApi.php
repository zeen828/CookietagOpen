<?php

namespace App\Libraries\USDT;

// 紙飛機
use NotificationChannels\Telegram\TelegramMessage;
// Redis
use Illuminate\Support\Facades\Redis;
// http
use GuzzleHttp\Client;
// 時間
use Carbon\Carbon;

class BinanceApi
{
    /**
     * 判斷用設定
     * 
     * @var array
     */
    protected $conf;

    /**
     * 紙飛機機器人token
     *
     * @var string
     */
    protected $token = '6770419176:AAGx2-hB6ZO11XVKYa2A__iJGjIU0xMFacY';

    /**
     * 紙飛機發訊息用頻道ID
     *
     * @var string
     */
    protected $chatId = '-4027599430';

    /**
     * 幣安查詢幣種
     *
     * @var string
     */
    protected $symbol = 'SOLUSDT';

    /**
     * 幣安查詢時段
     *
     * @var string
     */
    protected $interval = '1h';

    /**
     * 幣安資料筆數
     *
     * @var string
     */
    protected $limit = 24;

    public function __construct()
    {
        $this->conf = config('binance');
    }

    public function setTelegramToken($token)
    {
        $this->token = $token;
    }

    public function setTelegramChatId($chatId)
    {
        $this->chatId = $chatId;
    }

    public function setBinanceApiSymbol($symbol)
    {
        $this->symbol = $symbol;
    }

    public function setBinanceApiInterval($interval)
    {
        $this->interval = $interval;
    }

    public function setBinanceApiLimit($limit)
    {
        $this->limit = $limit;
    }

    /**
     * 取得幣安K線資料
     */
    public function getBinanceApiKLineData()
    {
        // https://api.telegram.org/bot6733008320:AAFn9rDLMxMQHr7Iu5XDcGkcAN3hAf3YQkA/getUpdates
        $client = new Client();
        $response = $client->request('GET', "https://api.binance.com/api/v3/klines", [
            'query' => [
                'symbol' => $this->symbol,
                'interval' => $this->interval,
                'limit' => $this->limit
            ]
        ]);
        $data = json_decode($response->getBody()->getContents(), true);
        unset($response);
        unset($client);

        // 接下來是資料處理和分析的部分
        return $this->analyzeKLineData($data);
    }

    /**
     * 分析K線資料
     */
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
            if (($nowTime - $KlineTime) < $this->conf[$this->interval]['seconds']) {
                // $this->error('K棒資料還不滿足參考價值');
                continue;
            }

            // 檢查十字星
            if ($this->isCrossStar($open, $close, $high, $low)) {
                // $this->comment('出現十字星');
                $crossStarCount++;
                $lastCrossStarHigh = $high;
                $lastCrossStarLow = $low;
                // 不重複發信
                $text = sprintf(" %s\n出現十字⭐️", $this->conf[$this->interval]['title']);
                $this->notRepeatingSend($this->symbol, $this->interval, $KlineTime, 's', $text, $this->conf[$this->interval]['expire']);
            } else {
                if ($crossStarCount == 1) {
                    // $this->info($high);
                    // $this->info($low);
                    // $this->info($lastCrossStarHigh);
                    // $this->info($lastCrossStarLow);
                    if ($high > $lastCrossStarHigh && $low < $lastCrossStarLow) {
                        // $this->info('十字星後K棒突破高低點');
                        // 不重複發信
                        $text = sprintf(" %s\n注意!十字⭐️後K棒突破高低點📈📉", $this->conf[$this->interval]['title']);
                        $this->notRepeatingSend($this->symbol, $this->interval, $KlineTime, '1s', $text, $this->conf[$this->interval]['expire']);
                    } else if ($high > $lastCrossStarHigh) {
                        // $this->info('十字星後K棒突破高點');
                        // 不重複發信
                        $text = sprintf(" %s\n注意!十字⭐️後K棒突破高點📈", $this->conf[$this->interval]['title']);
                        $this->notRepeatingSend($this->symbol, $this->interval, $KlineTime, '1s', $text, $this->conf[$this->interval]['expire']);
                    } else if ($low < $lastCrossStarLow) {
                        // $this->info('十字星後K棒突破低點');
                        // 不重複發信
                        $text = sprintf(" %s\n注意!十字⭐️後K棒突破低點📉", $this->conf[$this->interval]['title']);
                        $this->notRepeatingSend($this->symbol, $this->interval, $KlineTime, '1s', $text, $this->conf[$this->interval]['expire']);
                    }
                } else if($crossStarCount >= 2) {
                    // $this->info($high);
                    // $this->info($low);
                    // $this->info($lastCrossStarHigh);
                    // $this->info($lastCrossStarLow);
                    if ($high > $lastCrossStarHigh && $low < $lastCrossStarLow) {
                        // $this->info('雙十字星後K棒突破高低點');
                        // 不重複發信
                        $text = sprintf(" %s\n注意!雙十字⭐️⭐️後K棒突破高低點📈📉", $this->conf[$this->interval]['title']);
                        $this->notRepeatingSend($this->symbol, $this->interval, $KlineTime, '2s', $text, $this->conf[$this->interval]['expire']);
                    } else if ($high > $lastCrossStarHigh) {
                        // $this->info('雙十字星後K棒突破高點');
                        // 不重複發信
                        $text = sprintf(" %s\n注意!雙十字⭐️⭐️後K棒📈突破高點📈", $this->conf[$this->interval]['title']);
                        $this->notRepeatingSend($this->symbol, $this->interval, $KlineTime, '2s', $text, $this->conf[$this->interval]['expire']);
                    } else if ($low < $lastCrossStarLow) {
                        // $this->info('雙十字星後K棒突破低點');
                        // 不重複發信
                        $text = sprintf(" %s\n注意!雙十字⭐️⭐️後K棒📉突破低點📉", $this->conf[$this->interval]['title']);
                        $this->notRepeatingSend($this->symbol, $this->interval, $KlineTime, '2s', $text, $this->conf[$this->interval]['expire']);
                    }
                }
                $crossStarCount = 0;
                // $lastCrossStarHigh = null;
                // $lastCrossStarLow = null;            
            }
        }

        return "分析K線資料完成";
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
            if ($tag == '2s') {
                $key2 = sprintf("%s:%s:%s:%s", $symbol, $interval, '1s', $kDate);
                Redis::set($key2, 'send');
            }
            Redis::set($key, 'send');
            Redis::expire($key, $expire);
            // 通知
            $twDate = Carbon::parse($kTime)->timezone('Asia/Taipei')->format('Y-m-d H:i:s A');
            $message = sprintf("%s\n%s%s\nDebug:%s", $twDate, $symbol, $text, $key);
            $this->sendTelegramMessage($message);    
        }

        return true;
    }

    /**
     * 發送紙飛機訊息
     */
    protected function sendTelegramMessage($message = '測試')
    {
        // 查詢bot相關
        // https://api.telegram.org/bot6770419176:AAGx2-hB6ZO11XVKYa2A__iJGjIU0xMFacY/getUpdates
        // $Token = '6794762154:AAFkwUt30ZoTzT3NB6l2UhJ1lv8S41a2l-Q';// SOLUSDT
        // $Token = '6770419176:AAGx2-hB6ZO11XVKYa2A__iJGjIU0xMFacY';// ETHUSDT
        // $Token = '6733008320:AAFn9rDLMxMQHr7Iu5XDcGkcAN3hAf3YQkA';// BTCUSDT
        // $ChatId = '-4006142272';// 以太練-測試-Group
        // $ChatId = '-4027599430';// 開發-測試-Group
        $telegram = TelegramMessage::create();
        $telegram->telegram->setToken($this->token);// 切換Token
        $telegram->content($message);
        $telegram->to($this->chatId);
        $telegram->send();
    }


    // 假设 $data 是从 Binance API 获取的原始数据
    // 示例数据结构：[[时间戳, 开盘价, 最高价, 最低价, 收盘价, ...], [...], ...]
    // $hourlyHighs = array_map(function ($hourData) {
        // return $hourData[2]; // 假设最高价是每个小时数据的第三个元素
    // }, $data);
}
