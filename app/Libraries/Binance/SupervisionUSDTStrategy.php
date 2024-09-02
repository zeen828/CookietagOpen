<?php

namespace App\Libraries\Binance;

use App\Libraries\Binance\BinanceFApi;
// Model
use App\Models\Crypto\CryptoSupervisionOne;
use App\Models\Crypto\CryptoSupervisionTargetOneLog;
// Redis
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;

class SupervisionUSDTStrategy extends BinanceFApi
{
    protected $redis = [];// 參考幣

    public function __construct()
    {
        parent::__construct();
        $this->Debug = env('BINANCE_DEBUG', true);
        $conf = config('binance');
        $this->redis = $conf['redisKey'];
    }

    // 查詢Model監控條件
    public function QueryModelSupervision()
    {
        $Models = CryptoSupervisionOne::where('status' , '=', true)->get();

        return $Models;
    }

    // 獲得選折目標K線資料
    public function GetSwitchReferKlineData($refer, $symbol, $target)
    {
        $data = [
            'status' => false,
            'side' => 'SELL',// 走勢
            'price' => 0,// 收盤價當作現價
            'buy_shock' => 0,// 多震盪
            'sell_shock' => 0,// 空震盪
        ];

        // 幣種K線查詢
        switch ( $refer ) {
            case '1d':
                // 使用一日K資料
                $klines = $this->queryUsdtSymbol1DayKlines($symbol, $target);
                break;
            case '1h':
                // 使用一小時K資料
                $klines = $this->queryUsdtSymbol1HourKlines($symbol, $target);
                break;
            case '10m':
                // 使用三十分鐘K資料
                $klines = $this->queryUsdtSymbol30MinuteKlines($symbol, $target);
                break;
            case '5m':
                // 使用五分鐘K資料
                $klines = $this->queryUsdtSymbol5MinuteKlines($symbol, $target);
                break;
            case '1m':
            default:
                // 使用一分鐘K資料
                $klines = $this->queryUsdtSymbol1MinuteKlines($symbol, $target);
                break;
        }

        // 整理資料
        if ( count($klines) > 0) {
            // 取得第一筆資料(最高/最低)
            $firstK = reset($klines);
            // 取得最後一筆資料(最低/最高｜收盤)
            $lastK = end($klines);

            $data['status'] = true;
            $data['side'] = ( $firstK[1] > $lastK[1] )? 'SELL' : 'BUY';// 走勢 開始開盤價 結束開盤價 比高低
            $data['price'] = $lastK[4];// 收盤價(現價)
            $data['buy_shock'] = $lastK[2] - $firstK[3];// 結束最高 - 開始最低
            $data['sell_shock'] = $firstK[2] - $lastK[3];// 開始最高 - 結束最低
        }

        return $data;
    }

    public function CreateModelUsdtOrder($supervision, $side, $MsgArray=array())
    {
        $debug = env('BINANCE_DEBUG', true);// 除錯

        # 時間內次數
        $count = 0;
        $countWhere = 2;
        $rKey = sprintf($this->redis['usdt_shock_symbol_side']['key'], $supervision->symbol, $side);
        $rTime = $this->redis['usdt_shock_symbol_side']['time'];
        // Cache::pull($rKey);// 清除
        if ( Cache::has($rKey) ) {
            $count = Cache::get($rKey);
        }
        $count++;
        Cache::put($rKey, $count, $rTime);// 更新緩存9分鐘

        // 訊息處理
        $remark['msg'] = $MsgArray;

        // 除錯訊息
        $DebugMsg = sprintf("Lib:[%s]監控次數,%s分鐘內插針次數%s!\n", $supervision->symbol, $rTime / 60, $count);
        $remark['msg'][] = ['message' => $DebugMsg];
        echo $DebugMsg;

        // Model建立
        $data = [
            'target_id' => $supervision->id,
            'symbol' => $supervision->symbol,
            'side' => $side,
            'way' => 1,// 策略編號
            'round' => $count,
            'leverage' => 10,
            'value' => 10,
            'price' => 0,
            'remark' => json_encode($remark),
        ];
        $ModelTarget = CryptoSupervisionTargetOneLog::create($data);

        $modelLog = CryptoSupervisionTargetOneLog::where('symbol', '=', $supervision->symbol)->where('contract', '=', true)->where('order_status', '!=', 'READY')->orderBy('id', 'desc');
        $logExecuted = $modelLog->exists();//->toSql();
        // $logExecuted = true;
        if ( $logExecuted ) {
            $this->message('[' . $supervision->symbol . ']查訂單資料:有');

            $targetStatus = $modelLog->first();
            // print_r($targetStatus);
            if ( $targetStatus->profit_status == 'NEW' || $targetStatus->stop_status == 'NEW') {
                // 線上有單
                $remark['remark'] = '已持單';
                $remark['msg'][] = ['message' => '「」:紀錄上該交易對查到有合約:<span class="label-warning">不開單</span>'];
                $ModelTarget->remark = json_encode($remark);
                $ModelTarget->save();
                // continue;
                return false;
            }
        };

        // 第二次才買單
        if ( $count == $countWhere ) {
            $remark['msg'][] = ['message' => sprintf("Lib:148:插針次數%s,第%s次做單!\n", $count, $countWhere)];
            // 測試阻擋
            if ( $debug ) {
                echo "除錯模式:不購買合約!\n";
                $ModelTarget->remark = json_encode($remark);
                $ModelTarget->save();
                return false;
            }

            $symbols = $this->mergeQueryUsdtSymbol24HourInfo($supervision->symbol);
            $symbol = reset($symbols);
            // print_r($symbol);

            // 主要設定
            $this->setSymbol($supervision->symbol);
            $this->setSide($side);
            $this->setMarginType('ISOLATED');// ISOLATED:逐倉,CROSSED:全倉
            $m = $this->sendMarginType();
            // print_r($m);
            $this->setLeverage($data['leverage']);
            $l = $this->sendLeverage();
            // print_r($l);
    
            // 誤差設定
            $this->setQuantityMax($symbol['maxMoveOrderLimit']);
            $this->setQuantityPrecision($symbol['quantityPrecision']);
            $this->setPricePrecision($symbol['pricePrecision']);
            $this->setTickSize($symbol['tickSize']);
            $this->setValue($data['value']);

            // 止盈止損%
            $this->setProfit(15)->setStop(25);// line上說改：獲利止損10% 止盈50% (沒補單所以直接用設定的止盈止損設定套用)
            $tmpQ = $this->setFPrice($symbol['price']);// 合約版客制設定

            // 訂單
            $order_data = $this->tidyMarketUsdtOrderApiData();
            print_r($order_data);
            $ModelTarget->order_data = $order_data;
            $order_res = $this->sendUsdtOrder();
            print_r($order_res);
            $ModelTarget->order_response = $order_res;

            if ( isset($order_res['orderId']) && !empty($order_res['orderId']) ) {
                $ModelTarget->contract = true;
                $ModelTarget->order_response = $order_res;
                $ModelTarget->order_id = $order_res['orderId'];
                $ModelTarget->order_status = $order_res['status'];
    
                // 有成功
                $usdtOrder = $this->queryUsdtOrder($order_res['symbol'], $order_res['orderId']);
                if ( isset($usdtOrder['orderId']) && !empty($usdtOrder['orderId']) && isset($usdtOrder['status']) && $usdtOrder['status'] == 'FILLED' ) {
                    $ModelTarget->price = $usdtOrder['avgPrice'];
                    $ModelTarget->quantity = $usdtOrder['executedQty'];
                    $ModelTarget->order_response = $usdtOrder;
                    $ModelTarget->order_status = $usdtOrder['status'];
    
                    $t = $this->tidStopProfitUsdtData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);
                    print_r($t);

                    // 止盈
                    $profit_data = $this->tidyProfitMarketOrderApiData($order_res['orderId'], $symbol['tickSize']);
                    print_r($profit_data);
                    $ModelTarget->profit_data = $profit_data;
                    $profit_res = $this->sendUsdtProfit();// 止盈合約訂單
                    print_r($profit_res);
                    $ModelTarget->profit_response = $profit_res;
                    if ( isset($profit_res['code']) ) {
                        $remark['msg'][] = ['message' => sprintf('Lib:止盈API錯誤:%s', $profit_res['msg'])];
                    }
                    if ( isset($profit_res['orderId']) && !empty($profit_res['orderId']) ) {
                        $ModelTarget->profit_response = $profit_res;
                        $ModelTarget->profit_id = $profit_res['orderId'];
                        $ModelTarget->profit_status = $profit_res['status'];
                    }

                    // 止損
                    $stop_data = $this->tidyStorMarketOrderApiData($order_res['orderId'], $symbol['tickSize']);
                    print_r($stop_data);
                    $ModelTarget->stop_data = $stop_data;
                    $stop_res = $this->sendUsdtStop();// 止損合約訂單
                    print_r($stop_res);
                    $ModelTarget->stop_response = $stop_res;
                    if ( isset($stop_res['code']) ) {
                        $remark['msg'][] = ['message' => sprintf('Lib:止損API錯誤:%s', $stop_res['msg'])];
                    }
                    if ( isset($stop_res['orderId']) && !empty($stop_res['orderId']) ) {
                        $ModelTarget->stop_response = $stop_res;
                        $ModelTarget->stop_id = $stop_res['orderId'];
                        $ModelTarget->stop_status = $stop_res['status'];
                    }
                }
            }
        } else {
            $remark['msg'][] = ['message' => sprintf("Lib:插針次數%s,不是第%s次不做單!\n", $count, $countWhere)];
        }
        $ModelTarget->remark = json_encode($remark);
        $ret = $ModelTarget->save();

        return $ret;
    }
}
