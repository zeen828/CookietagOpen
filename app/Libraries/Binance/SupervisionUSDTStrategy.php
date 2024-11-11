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

    // 取得選折目標K線資料,判斷插針用整理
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

    public function GetSwitchReferKlineDataTwo($refer, $symbol, $target)
    {
        $data = [
            'status' => false,
            'side' => 'SELL',// 走勢
            'price' => 0,// 收盤價當作現價
            '1h_cdr' => 0,
            'buy_shock' => 0,// 多震盪
            'sell_shock' => 0,// 空震盪
            // 延伸
            'shock' => 0,// 最高最低震盪
            'old_side' => 'SELL',// 舊走勢
            'k_side' => 'SELL',// K棒最高最低位置看走勢
            'oc_side' => 'SELL',// 開盤收盤看走勢
            'm1_side' => 'SELL',// 開盤收盤看走勢
        ];

        $hklines = $this->queryUsdtSymbol1HourKlines($symbol, 1);
        // print_r($hklines);
        $hdata = $this->formatKlinesDatas($hklines);
        // print_r($hdata);
        if ( count($hklines) > 0) {
            $data['1h_cdr'] = $hdata['cdr'];
        }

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
            // print_r($klines);
            $fdata = $this->formatKlinesDatas($klines);
            // print_r($fdata);
            // 取得第一筆資料(最高/最低)
            $firstK = reset($klines);
            // print_r($firstK);
            // 取得最後一筆資料(最低/最高｜收盤)
            $lastK = end($klines);
            // print_r($lastK);

            $data['status'] = true;
            $data['side'] = ( $firstK[1] > $lastK[1] )? 'SELL' : 'BUY';// 走勢 開始開盤價 結束開盤價 比高低
            // $data['side'] = ( $fdata['open'] < $fdata['close'] ) ? 'BUY' : 'SELL';// t3走勢 開盤收盤看大走勢
            // $data['side'] = ( $lastK['1'] < $lastK['4'] ) ? 'BUY' : 'SELL';// t4走勢 最近1M走勢
            $data['price'] = $lastK[4];// 收盤價(現價)
            $data['buy_shock'] = $lastK[2] - $firstK[3];// 結束最高 - 開始最低
            $data['sell_shock'] = $firstK[2] - $lastK[3];// 開始最高 - 結束最低

            // 延伸
            $data['shock'] = $fdata['high'] - $fdata['low'];// 過程最高最低
            $data['old_side'] = ( $firstK[1] > $lastK[1] )? 'SELL' : 'BUY';// v1走勢 開始開盤價 結束開盤價 比高低
            $data['k_side'] = ( $fdata['high_k'] > $fdata['low_k'] ) ? 'BUY' : 'SELL';// t2走勢 最高最低價Ｋ棒位置判斷
            $data['oc_side'] = ( $fdata['open'] < $fdata['close'] ) ? 'BUY' : 'SELL';// t3走勢 開盤收盤看大走勢
            $data['m1_side'] = ( $lastK['1'] < $lastK['4'] ) ? 'BUY' : 'SELL';// t4走勢 最近1M走勢
        }

        return $data;
    }

    // 取得24小時比特幣頗動
    public function GetSwitchReferKlineFormatData($refer, $symbol, $target)
    {
        $data = [
            'symbol' => $symbol,
            'status' => false,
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
            case '30m':
                // 使用三十分鐘K資料
                $klines = $this->queryUsdtSymbol30MinuteKlines($symbol, $target);
                break;
            case '10m':
                // 使用五分鐘K資料
                $klines = $this->queryUsdtSymbol5MinuteKlines($symbol, $target * 2);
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
            $fdata = $this->formatKlinesDatas($klines);
            $data = array_merge($data, $fdata);
            $data['status'] = true;
        }

        return $data;
    }    

    // 取得交易對Ｋ線資料,整理
    public function GetSwitchReferKlineAverageFormatData($refer, $symbol, $target)
    {
        $data = [
            'symbol' => $symbol,
            'status' => false,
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
            $fdata = $this->formatKlinesDatas($klines);
            $data = array_merge($data, $fdata);
            $data['status'] = true;
        }

        return $data;
    }

    // 取得交易對Ｋ線資料,整理
    public function GetSwitchReferKlineCDRFormatData($refer, $symbol, $target)
    {
        $data = [
            'symbol' => $symbol,
            'status' => false,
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
            $fdata = $this->formatKlinesDatas($klines);
            $data = array_merge($data, $fdata);
            $data['status'] = true;
        }

        return $data;
    }

    public function CreateModelUsdtOrderOne($supervision, $side, $countWhere=2, $msgArray=array(), $remarkTitle='建Model')
    {
        $debug = env('BINANCE_DEBUG', true);// 除錯

        # 時間內次數
        $count = 0;
        // $countWhere = 2;
        $rKey = sprintf($this->redis['usdt_shock_symbol_side']['key'], $supervision->symbol, $side);
        $rTime = $this->redis['usdt_shock_symbol_side']['time'];
        // Cache::pull($rKey);// 清除
        if ( Cache::has($rKey) ) {
            $count = Cache::get($rKey);
        }
        $count++;
        Cache::put($rKey, $count, $rTime);// 更新緩存15分鐘

        // 訊息處理
        $remark = [
            'remark' => $remarkTitle,
            'msg' => $msgArray,
        ];

        // 除錯訊息
        $DebugMsg = sprintf("Lib:[%s]監控次數,%s分鐘內插針次數%s!目標開單針數在第%s次\n", $supervision->symbol, $rTime / 60, $count, $countWhere);
        $remark['msg'][] = ['message' => $DebugMsg];
        echo $DebugMsg;

        // Model建立
        $data = [
            'target_id' => $supervision->id,
            'symbol' => $supervision->symbol,
            'trend' => $supervision->trend,
            'side' => $side,
            'way' => 1,// 策略編號
            'round' => $count,
            'leverage' => $supervision->leverage,
            'value' => $supervision->value,
            'price' => 0,
            'profit' => $supervision->profit,
            'stop' => $supervision->stop,
            'remark' => json_encode($remark),
        ];
        $ModelTarget = CryptoSupervisionTargetOneLog::create($data);

        // 錯誤做單方向不開單
        if ( $side != 'BUY' && $side != 'SELL') {
            // $remark['remark'] = '不開單';
            $remark['msg'][] = ['message' => sprintf('Lib:%s不是開單方向不開單', $side)];
            $ModelTarget->remark = json_encode($remark);
            $ModelTarget->save();
            // continue;
            return false;
        }

        // 記錄有無開單
        $modelLog = CryptoSupervisionTargetOneLog::where('symbol', '=', $supervision->symbol)->where('contract', '=', true)->where('order_status', '!=', 'READY')->orderBy('id', 'desc');
        $logExecuted = $modelLog->exists();//->toSql();
        // $logExecuted = true;
        if ( $logExecuted ) {
            $remark['msg'][] = ['message' => 'Lib:紀錄上該交易對查到有記錄'];

            // 取得交易對最後一筆紀錄來做判斷
            $OldTargetOrder = $modelLog->first();
            // print_r($OldTargetOrder);
            // 線上有單
            if ( $OldTargetOrder->profit_status == 'NEW' || $OldTargetOrder->stop_status == 'NEW') {

                $remark['msg'][] = ['message' => 'Lib:[持單增加判定說明]有持單,做方向判定插針與開單反向,[持單反2]第一針可能抖動觀察,[持單反1]二針以上大機率走勢變了強平出場止損止盈,[已持單]順向'];

                // 開單方向和前訂單相反 且 價錢比現價還(buy)低/(sell)高即取消合約
                if ( $side != $OldTargetOrder->side ) {
                    if ( $count == 1 ) {
                        // 反向抖二次以上
                        $remark['remark'] = '持單反1';
                        $remark['msg'][] = ['message' => 'Lib:[測試]現在插針方向與持單方向相反一次:<span class="label-warning">取消持單</span>'];

                        // 取消訂單
                        $this->closeUsdtOrder($OldTargetOrder->symbol, $OldTargetOrder->order_id, $OldTargetOrder->profit_id, $OldTargetOrder->stop_id);

                        // 持單紀錄做調整
                        $remarkOrder = json_decode($OldTargetOrder->remark, true);
                        $remarkOrder['remark'] = ( isset($remarkOrder['remark']) )? sprintf('「X」%s', $remarkOrder['remark']) : '「強平」';
                        $remarkOrder['msg'][] = ['message' => sprintf('Lib:[測試]%s插針判斷一次反向強平:<span class="label-warning">取消持單</span>', $ModelTarget->id)];
                        $OldTargetOrder->remark = json_encode($remarkOrder);
                        $OldTargetOrder->save();
                    } else {
                        // 反向抖一次觀察
                        $remark['remark'] = '持單反n';
                        $remark['msg'][] = ['message' => 'Lib:[測試]現在插針方向與持單方向相反一次以上:<span class="label-warning">可觀察</span>'];
                    }
                    $ModelTarget->remark = json_encode($remark);
                    $ModelTarget->save();
                    // continue;
                    return false;
                }

                // 已持單
                $remark['remark'] = '已持單';
                $remark['msg'][] = ['message' => 'Lib:紀錄上該交易對查到有合約:<span class="label-warning">不開單</span>'];
                $ModelTarget->remark = json_encode($remark);
                $ModelTarget->save();
                // continue;
                return false;
            }
        };

        // 達到提醒次數才買合約(0為沒限制能買都買)
        if ( $count == $countWhere || $countWhere == 0 ) {
            $remark['msg'][] = ['message' => sprintf("Lib:插針次數%s,第%s次做單!(0為沒限制能買都買)\n", $count, $countWhere)];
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
            // $this->setProfit(15)->setStop(25);// line上說改：獲利止損15% 止盈25% (沒補單所以直接用設定的止盈止損設定套用)
            $this->setProfit($data['profit'])->setStop($data['stop']);// 改成後過畀種設定DB資料延續
            $tmpQ = $this->setFPrice($symbol['price']);// 合約版客制設定

            // 訂單
            $order_data = $this->tidyMarketUsdtOrderApiData();
            // print_r($order_data);
            $ModelTarget->order_data = $order_data;
            $order_res = $this->sendUsdtOrder();
            // print_r($order_res);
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
                    // print_r($t);

                    // 止盈
                    $profit_data = $this->tidyProfitMarketOrderApiData($order_res['orderId'], $symbol['tickSize']);
                    // print_r($profit_data);
                    $ModelTarget->profit_data = $profit_data;
                    $profit_res = $this->sendUsdtProfit();// 止盈合約訂單
                    // print_r($profit_res);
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
                    // print_r($stop_data);
                    $ModelTarget->stop_data = $stop_data;
                    $stop_res = $this->sendUsdtStop();// 止損合約訂單
                    // print_r($stop_res);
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
            $remark['remark'] = '不開單';
            $remark['msg'][] = ['message' => sprintf("Lib:插針次數%s,不是第%s次不做單!\n", $count, $countWhere)];
        }
        $ModelTarget->remark = json_encode($remark);
        $ret = $ModelTarget->save();

        return $ret;
    }

    /**
     * 處理推演24H曲線表用-V2
     * 
     * @param string $main         主要交易對
     * @param string $sub          對比交易對
     * @param string $startTime    開始時間
     * @param string $openPrice    開倉價
     * @param string $profitPrice  止盈價
     * @param string $stopPrice    止損價
     * 
     * @return array 曲線圖陣列
     */
    public function TwoSymboUSDTKlinesComparison($main, $sub, $startTime, $openPrice = 0, $profitPrice = 0, $stopPrice = 0)
    {
        $limit = 12 * 6;
        $data = [
            'date' => [],// 時間,X軸
            'main_open' => [],// 主交易對資料,開盤
            'main_high' => [],// 主交易對資料,最高
            'main_low' => [],// 主交易對資料,最低
            'main_close' => [],// 主交易對資料,收盤
            'sub_open' => [],// 次交易對資料,開盤
            'sub_high' => [],// 次交易對資料,最高
            'sub_low' => [],// 次交易對資料,最低
            'sub_close' => [],// 次交易對資料,收盤
            'open' => [],// 開倉
            'profit' => [],// 止盈
            'stop' => [],// 止損
        ];
        // 主要交易對
        // $dataMain = $this->queryUsdtSymbol30MinuteKlines($main, $limit, $startTime);
        $dataMain = $this->queryUsdtSymbol5MinuteKlines($main, $limit, $startTime);
        if ( count($dataMain) > 0 ) {
            foreach ( $dataMain as $km=>$klineMain) {
                $data['date'][$km] = date('H:i:s', $klineMain[0] / 1000);

                $data['main_open'][$km] = $klineMain[1];
                $data['main_high'][$km] = $klineMain[2];
                $data['main_low'][$km] = $klineMain[3];
                $data['main_close'][$km] = $klineMain[4];
            }
        }
        // 次要交易對
        // $dataSub = $this->queryUsdtSymbol30MinuteKlines($sub, $limit, $startTime);
        $dataSub = $this->queryUsdtSymbol5MinuteKlines($sub, $limit, $startTime);
        if ( count($dataSub) > 0 ) {
            foreach ( $dataSub as $ks=>$klineSub) {
                $data['sub_open'][$ks] = $klineSub[1];
                $data['sub_high'][$ks] = $klineSub[2];
                $data['sub_low'][$ks] = $klineSub[3];
                $data['sub_close'][$ks] = $klineSub[4];

                $data['open'][$ks] = $openPrice;
                $data['profit'][$ks] = $profitPrice;
                $data['stop'][$ks] = $stopPrice;
            }
        }

        return $data;
    }

    /**
     * 處理推演24H曲線表用-V3
     * 
     * @param string $main         主要交易對
     * @param string $sub          對比交易對
     * @param string $startTime    開始時間
     * @param string $openPrice    開倉價
     * @param string $profitPrice  止盈價
     * @param string $stopPrice    止損價
     * 
     * @return array 曲線圖陣列
     */
    public function ThreeSymboUSDTKlinesComparison($main, $sub, $startTime, $openPrice = 0, $profitPrice = 0, $stopPrice = 0)
    {
        $limit = 12 * 6;
        $data = [
            'date' => [],// 時間,X軸
            'main_open' => [],// 主交易對資料,開盤
            'main_high' => [],// 主交易對資料,最高
            'main_low' => [],// 主交易對資料,最低
            'main_close' => [],// 主交易對資料,收盤
            'sub_open' => [],// 次交易對資料,開盤
            'sub_high' => [],// 次交易對資料,最高
            'sub_low' => [],// 次交易對資料,最低
            'sub_close' => [],// 次交易對資料,收盤
            'open' => [],// 開倉
            'profit' => [],// 止盈
            'stop' => [],// 止損

            'main' => [],
            'sub' => [],
        ];
        // 主要交易對
        // $dataMain = $this->queryUsdtSymbol30MinuteKlines($main, $limit, $startTime);
        $dataMain = $this->queryUsdtSymbol5MinuteKlines($main, $limit, $startTime);
        if ( count($dataMain) > 0 ) {
            foreach ( $dataMain as $km=>$klineMain) {
                $data['date'][$km] = date('H:i:s', $klineMain[0] / 1000);

                $data['main_time'][$km] = $klineMain[0] / 1000;
                $data['main_open'][$km] = $klineMain[1];
                $data['main_high'][$km] = $klineMain[2];
                $data['main_low'][$km] = $klineMain[3];
                $data['main_close'][$km] = $klineMain[4];

                $data['main'][] = [
                    // {x: 1728285147000, o: 31.94, h: 32.82, l: 30.31, c: 41.4},
                    'x' => $klineMain[0],
                    'o' => $klineMain[1],
                    'h' => $klineMain[2],
                    'l' => $klineMain[3],
                    'c' => $klineMain[4],
                ];
            }
        }
        // 次要交易對
        // $dataSub = $this->queryUsdtSymbol30MinuteKlines($sub, $limit, $startTime);
        $dataSub = $this->queryUsdtSymbol5MinuteKlines($sub, $limit, $startTime);
        if ( count($dataSub) > 0 ) {
            foreach ( $dataSub as $ks=>$klineSub) {
                $data['sub_time'][$ks] = $klineSub[0] / 1000;
                $data['sub_open'][$ks] = $klineSub[1];
                $data['sub_high'][$ks] = $klineSub[2];
                $data['sub_low'][$ks] = $klineSub[3];
                $data['sub_close'][$ks] = $klineSub[4];

                $data['sub'][] = [
                    // {x: 1728285147000, o: 31.94, h: 32.82, l: 30.31, c: 41.4},
                    'x' => $klineSub[0],
                    'o' => $klineSub[1],
                    'h' => $klineSub[2],
                    'l' => $klineSub[3],
                    'c' => $klineSub[4],
                ];

                // $data['open'][$ks] = $openPrice;
                // $data['profit'][$ks] = $profitPrice;
                // $data['stop'][$ks] = $stopPrice;

                $data['open'][] = [
                    'x' => $klineSub[0],
                    'y' => $openPrice,
                ];

                $data['profit'][] = [
                    'x' => $klineSub[0],
                    'y' => $profitPrice,
                ];

                $data['stop'][] = [
                    'x' => $klineSub[0],
                    'y' => $stopPrice,
                ];
            }
        }

        return $data;
    }
}
