<?php

namespace App\Libraries\Binance;

use App\Libraries\Binance\BinanceFApi;
// Model
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// 時間
use Carbon\Carbon;

class JustinUSDTStrategy extends BinanceFApi
{
    protected $refer = 'BTCUSDT';// 參考幣
    protected $strategy;

    public function __construct()
    {
        parent::__construct();
        $this->Debug = env('BINANCE_DEBUG', true);
    }

    /**
     * 查詢 策略 任務
     * 
     * @return Model    任務Models
     */
    public function QueryStrategyTasks($strategy = 2)
    {
        $now = Carbon::now()->tz('Asia/Taipei');
        $time = $now->format('H:i:s');

        $Tasks = CryptoTarget::where('ty', '=', $strategy)->where('start_time', '<=', $time)->where('end_time', '>', $time)->where('status' , '=', true)->get();

        return $Tasks;
    }

    // 查詢 對沖(反向消單) 任務
    /**
     * 查詢 對沖(反向消單) 任務
     * 
     * @return Model    任務Models
     */
    public function QueryHedgingTasks()
    {
        $now = Carbon::now()->tz('Asia/Taipei');
        $time = $now->format('H:i:s');

        $Tasks = CryptoTarget::where('ty', '=', '10')->where('start_time', '<=', $time)->where('end_time', '>', $time)->where('status' , '=', true)->get();

        return $Tasks;
    }

    public function loadStrategyJson($json = '[]')
    {
        $this->strategy = json_decode($json, true);
        // print_r($this->strategy);
        if ( isset($this->strategy['refer']) ) {
            $this->refer = $this->strategy['refer'];
        }
        // print_r($this->refer);
    }

    public function loadStrategyData($data = [])
    {
        $this->strategy = $data;
        // print_r($this->strategy);
        if ( isset($data['refer']) ) {
            $this->refer = $this->strategy['refer'];
        }
        // print_r($this->refer);
    }

    // 浮動價值換算
    public function mapExponential($value, $minInput, $maxInput, $minOutput, $maxOutput)
    {
        // 11:21 酷奇鐵克：Justin.TMC 1000以下就以1000計
        // 11:21 酷奇鐵克：Justin.TMC 25000以上就以25000計
        if ($value <= $minInput) {
            $value = $minInput;
        } else if ($value >= $maxInput) {
            $value = $maxInput;
        }

        // 计算输入值在输入范围内的百分比
        $percentage = ($value - $minInput) / ($maxInput - $minInput);
        // 计算指数映射
        $mappedValue = $minOutput + ($maxOutput - $minOutput) * log(1 + $percentage * (exp(1) - 1));
        return intval($mappedValue);
    }

    // 動態調整價值
    public function adjustValueDynamically($value, $minInput, $maxInput, $dynamically = '250_900')
    {
        if ($value <= $minInput) {
            $value = $minInput;
        } else if ($value >= $maxInput) {
            $value = $maxInput;
        }
        $mappedValue = $this->polynomial_func($value, $dynamically);

        return intval($mappedValue);
    }

    // 浮動價值公式
    public function polynomial_func($X, $dynamically = '250_900') {
        // 二次多项式的系数
        $formula = [
            // 固定
            '20_20' => [
                'a' => 1.4217166778255E-25,
                'b' => 5.4210108624275E-20,
                'c' => 20,
            ],
            '50_50' => [
                'a' => 2.5849394142282E-26,
                'b' => -1.0842021724855E-19,
                'c' => 50,
            ],

            // 浮動
            '10_20' => [
                'a' => -3.8726085197388E-12,
                'b' => 1.8215710074562E-5,
                'c' => 9.09889601757,
            ],
            '20_60' => [
                'a' => -1.0924224033293E-11,
                'b' => 5.4369689613318E-5,
                'c' => 17.308826079417,
            ],
            '50_150' => [
                'a' => -2.0461245014739E-11,
                'b' => 0.0001081844980059,
                'c' => 44.641928212242,
            ],
            '100_425' => [
                'a' => -9.1613201549044E-11,
                'b' => 0.00045331194728629,
                'c' => 77.563435639557,
            ],
            '200_600' => [
                'a' => -1.7918039419686E-11,
                'b' => 0.00017383388243455,
                'c' => 191.35310097682,
            ],
            '250_900' => [
                'a' => -1.8322640309809E-10,
                'b' => 0.00090662389457257,
                'c' => 205.12687127911,
            ],
            '300_1600' => [
                'a' => -2.3040411365285E-10,
                'b' => 0.0012653899400092,
                'c' => 224.9060584086,
            ],
            '500_500' => [
                'a' => 1.2407709188295E-24,
                'b' => -5.2041704279304E-18,
                'c' => 500,
            ],
        ];

        // 计算 Y 值
        $Y = $formula[$dynamically]['a'] * pow($X, 2) + $formula[$dynamically]['b'] * $X + $formula[$dynamically]['c'];

        return $Y;
    }

    /**
     * 建立U本位合約訂單包含止盈止損,更新Model
     * 
     * @param Model     $ModelTarget:   目標Model
     * @param int       $tickSize:      規則尺寸
     * 
     * @return Model    目標Model
     */
    public function CreateUsdtOrderUpdateModel($ModelTarget, $tickSize)
    {
        $debug = env('BINANCE_DEBUG', true);// 除錯
        if ( $debug ) {
            echo "除錯模式:不購買合約!\n";
            return false;
        }

        $remark = json_decode($ModelTarget->remark, true);

        // 合約
        $order_data = $this->tidyMarketUsdtOrderApiData();
        $ModelTarget->order_data = $order_data;
        $order_res = $this->sendUsdtOrder();
        if ( isset($order_res['code']) ) {
            $remark['msg'][] = ['message' => sprintf('主合約API錯誤:%s', $order_res['msg'])];
        }
        if ( isset($order_res['orderId']) && !empty($order_res['orderId']) ) {
            $ModelTarget->contract = true;
            $ModelTarget->order_response = $order_res;
            $ModelTarget->order_id = $order_res['orderId'];
            $ModelTarget->order_status = $order_res['status'];

            $usdtOrder = $this->queryUsdtOrder($order_res['symbol'], $order_res['orderId']);
            if ( isset($usdtOrder['orderId']) && !empty($usdtOrder['orderId']) && isset($usdtOrder['status']) && $usdtOrder['status'] == 'FILLED' ) {
                $ModelTarget->price = $usdtOrder['avgPrice'];
                $ModelTarget->quantity = $usdtOrder['executedQty'];
                $ModelTarget->order_response = $usdtOrder;
                $ModelTarget->order_status = $usdtOrder['status'];
                // 盈損％
                $t = $this->tidStopProfitUsdtData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);
                // 止盈
                $profit_data = $this->tidyProfitMarketOrderApiData($order_res['orderId'], $tickSize);
                $ModelTarget->profit_data = $profit_data;
                $profit_res = $this->sendUsdtProfit();// 止盈合約訂單
                if ( isset($profit_res['code']) ) {
                    $remark['msg'][] = ['message' => sprintf('止盈API錯誤:%s', $profit_res['msg'])];
                }
                if ( isset($profit_res['orderId']) && !empty($profit_res['orderId']) ) {
                    $ModelTarget->profit_response = $profit_res;
                    $ModelTarget->profit_id = $profit_res['orderId'];
                    $ModelTarget->profit_status = $profit_res['status'];
                }
                // 止損
                $stop_data = $this->tidyStorMarketOrderApiData($order_res['orderId'], $tickSize);
                $ModelTarget->stop_data = $stop_data;
                $stop_res = $this->sendUsdtStop();// 止損合約訂單
                if ( isset($stop_res['code']) ) {
                    $remark['msg'][] = ['message' => sprintf('止損API錯誤:%s', $stop_res['msg'])];
                }
                if ( isset($stop_res['orderId']) && !empty($stop_res['orderId']) ) {
                    $ModelTarget->stop_response = $stop_res;
                    $ModelTarget->stop_id = $stop_res['orderId'];
                    $ModelTarget->stop_status = $stop_res['status'];
                }
            }
        }

        $ModelTarget->remark = json_encode($remark);

        return $ModelTarget->save();
    }

    /**
     * 取消U本位合約訂單包含止盈止損,更新Model
     * 
     * @param Model     $ModelTarget:   目標Model
     * @param array     $MsgArray:      訊息陣列,合併用
     * 
     * @return Model    目標Model
     */
    public function CloseUsdtOrderUpdateModel($ModelTarget, $MsgArray=array())
    {
        // print_r($ModelTarget);
        // 註解
        $remark = json_decode($ModelTarget->remark, true);
        $remark['remark'] = '取消倉位';
        $remark['msg'] = array_merge($remark['msg'], $MsgArray);
        $ModelTarget->remark = json_encode($remark);
        $ModelTarget->save();

        $debug = env('BINANCE_DEBUG', true);// 除錯
        if ( $debug ) {
            echo "除錯模式:不購買合約!\n";
            return false;
        }

        // 標記取消單
        $ModelTarget->order_status = 'CANCELED';
        $remark['msg'][] = ['message' => '取消倉位'];

        // 查風險倉位價值
        $risks = $this->queryUsdtRiskOrder($ModelTarget->symbol);
        // $risks = $this->queryUsdtRiskOrder('OMUSDT');
        $risk = reset($risks);// 第一個陣列
        // print_r($risk);
        $remark['risk'] = $risk;
        if ( isset($risk['isolatedMargin']) && $risk['isolatedMargin'] > 0 ) {
            $remark['msg'][] = ['message' => '倉位尚有保證金'];
            // 還有價值做對沖艙位
            $order = $this->queryUsdtOrder($ModelTarget->symbol, $ModelTarget->order_id);
            // $order = $this->queryUsdtOrder('OMUSDT', 1414639369);
            // print_r($order);
            if ( isset($order['orderId']) ) {
                // 清除倉位訂單
                // https://fapi.binance.com/fapi/v1/order
                $method = 'POST';
                $uri = '/fapi/v1/order';
                $params = [
                    'symbol' => $order['symbol'],
                    'side' => ( $order['side'] == 'BUY' )? 'SELL' : 'BUY',
                    'type' => 'MARKET',
                    'quantity' => $order['executedQty'],
                    'timestamp' => round(microtime(true) * 1000),
                ];
                $closeOrder = $this->SendRestFApi($method, $uri, $params);
                // $closeOrder = $this->queryUsdtOrder('TRUUSDT', 1408939921);
                $remark['closeOrder'] = $closeOrder;
            }
        } else {
            $remark['msg'][] = ['message' => '倉位已無保證金'];
        }

        // 取消止盈
        $delProfit = $this->deleteUsdtOrder($ModelTarget->symbol, $ModelTarget->profit_id);
        $remark['delProfit'] = $delProfit;
        $profit = $this->queryUsdtOrder($ModelTarget->symbol, $ModelTarget->profit_id);
        if ( isset($profit['orderId']) && isset($profit['status']) ) {
            $remark['msg'][] = ['message' => '取消止盈'];
            $ModelTarget->profit_status = $profit['status'];
        } else {
            print_r($profit);
        }

        // 取消止損
        $delStop = $this->deleteUsdtOrder($ModelTarget->symbol, $ModelTarget->stop_id);
        $remark['delStop'] = $delStop;
        $stop = $this->queryUsdtOrder($ModelTarget->symbol, $ModelTarget->stop_id);
        if ( isset($stop['orderId']) && isset($stop['status']) ) {
            $remark['msg'][] = ['message' => '取消止損'];
            $ModelTarget->stop_status = $stop['status'];
        } else {
            print_r($stop);
        }

        $ModelTarget->remark = json_encode($remark);

        return $ModelTarget->save();
    }

    // 更新Ｕ本位合約止盈止損,更新Model
    public function UpdateUsdtProfitStopUpdateModel($ModelTarget, $MsgArray=array())
    {
        $remark = json_decode($ModelTarget->remark, true);
        // 舊紀錄
        $remark['old_order'][] = [
            'order_id' => $ModelTarget->order_id,
            'profit_id' => $ModelTarget->profit_id,
            'stop_id' => $ModelTarget->stop_id,
        ];

        $risk = $this->queryUsdtRiskOrder($ModelTarget->symbol);
        if ( is_array($risk) ) {
            // 陣列推前,原本有[0]
            $risk = reset($risk);
            print_r($risk);
            // 止盈比例
            $profit_r = ( $risk['unRealizedProfit'] / $risk['isolatedWallet'] ) * 100;
            var_dump($profit_r);
            // one_val
            if ( $risk['unRealizedProfit'] > 0 && $profit_r >= 10 ) {
                // 正值,10%以上獲利
                



            } else if ( $risk['unRealizedProfit'] < 0 ) {
                // 負值,思考滾倉怎麼做
            }
        } else {
        }
    }

    // 取消Ｕ本位合約止盈止損,更新Model
    public function CloseUsdtProfitStopUpdateModel($ModelTarget, $MsgArray=array())
    {

    }

    /**
     * 處理推演24H曲線表用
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
        $limit = 48;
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
        $dataMain = $this->queryUsdtSymbol30MinuteKlines($main, $limit, $startTime);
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
        $dataSub = $this->queryUsdtSymbol30MinuteKlines($sub, $limit, $startTime);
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
}
