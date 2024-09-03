<?php

namespace App\Libraries\Binance;

use App\Libraries\Binance\BinanceFApi;
// Model
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// Log
use Illuminate\Support\Facades\Log;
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
            $remark['msg'][] = ['message' => sprintf('主合約API錯誤:%s(%s)', $order_res['msg'], $order_res['code'])];
            if ( $order_res['code'] == -2019 || $order_res['code'] == '-2019' ) {
                $remark['remark'] = '金額不足';
            }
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

        // 查風險倉位價值
        $risk = $this->queryUsdtRiskOrder($ModelTarget->symbol);
        $remark['risk'] = $risk;

        // 標記取消單
        $ModelTarget->order_status = 'CANCELED';
        $remark['msg'][] = ['message' => '取消倉位'];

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

    public function CloseUsdtOrderRiskUpdateModel($ModelTarget, $MsgArray=array())
    {
        // print_r($ModelTarget);
        // 註解
        $remark = json_decode($ModelTarget->remark, true);
        $remark['remark'] = '取消倉位';
        $remark['msg'] = array_merge($remark['msg'], $MsgArray);
        $ModelTarget->remark = json_encode($remark);

        $debug = env('BINANCE_DEBUG', true);// 除錯
        if ( $debug && false ) {
            $ModelTarget->save();
            echo "除錯模式:不購買合約!\n";
            return false;
        }

        // 查風險倉位價值
        $risk = $this->queryUsdtRiskOrder($ModelTarget->symbol);
        $remark['risk'] = $risk;

        print_r($risk);
        if ( isset($risk['symbol']) ) {
            echo "不!\n";
            return false;
        }
        exit();

        // 標記取消單
        $ModelTarget->order_status = 'CANCELED';
        $remark['msg'][] = ['message' => '取消倉位'];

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
        Log::info(sprintf('[Model-%s]進入更新止盈止損函式', $ModelTarget->id));

        // $message = sprintf('[Model-%s]進入更新止盈止損函式', $ModelTarget->id);
        // Log::emergency($message);// 緊急情況
        // Log::alert($message);// 警報
        // Log::critical($message);// 關鍵
        // Log::error($message);// 錯誤
        // Log::warning($message);// 警告
        // Log::notice($message);// 通知
        // Log::info($message);// 訊息
        // Log::debug($message);// 除錯

        $remark = json_decode($ModelTarget->remark, true);
        // print_r('備註');
        // print_r($remark);
        // 舊合約紀錄
        $oldOrder = [
            'price' => $ModelTarget->price,
            'profit_r' => 0,
            'profit_id' => $ModelTarget->profit_id,
            'profit_status' => $ModelTarget->profit_status,
            'stop_id' => $ModelTarget->stop_id,
            'stop_status' => $ModelTarget->stop_status,
            'at' => date('Y-m-d H:i:s'),
            't' => time(),
        ];

        // $usdtOrder = $this->queryUsdtOrder($ModelTarget->symbol, '3032947187');
        // print_r('訂單');
        // print_r($usdtOrder);

        // 查詢合約持倉風險
        $risk = $this->queryUsdtRiskOrder($ModelTarget->symbol);
        // print_r('持倉風險');
        // print_r($risk);
        if ( isset($risk['unRealizedProfit']) && isset($risk['isolatedWallet']) ) {
            Log::notice(sprintf('查詢[%s]運行中訂單-有資料', $ModelTarget->symbol));
            echo sprintf('查詢[%s]運行中訂單-有資料', $ModelTarget->symbol), "\n";

            // 測試資料
            // $risk['unRealizedProfit'] = 100;
            // $risk['profitRatio'] = 75.5;

            // 止盈比例, 轉移到lib
            $oldOrder['profit_r'] = $risk['profitRatio'];

            Log::notice(sprintf('[%s]盈虧比例%s', $ModelTarget->symbol, $risk['profitRatio']));
            echo sprintf('[%s]盈虧比例%s', $ModelTarget->symbol, $risk['profitRatio']), "\n";
            // exit();

            if ( $risk['unRealizedProfit'] > 0 ) {
                // 正值[獲利]
                Log::notice(sprintf('[%s]訂單獲利(%s),正值-獲利', $ModelTarget->symbol, $risk['unRealizedProfit']));
                echo sprintf('[%s]訂單獲利(%s),正值-獲利', $ModelTarget->symbol, $risk['unRealizedProfit']), "\n";

                $x = 10;
                if ( $risk['profitRatio'] >= $x ) {
                    Log::notice(sprintf('訂單獲利盈虧(%s) - 大於一單位(%s)', $risk['profitRatio'], $x));
                    echo sprintf('訂單獲利盈虧(%s) - 大於一單位(%s)', $risk['profitRatio'], $x), "\n";
                    // 10%以上獲利

                    $symbolInfo = $this->queryUsdtSymbolsInfo($ModelTarget->symbol);// 查詢Symbols規則資訊

                    // 用除法除整除數做不重複設定止盈止損
                    $r = floor($risk['profitRatio'] / $x);
                    Log::notice(sprintf('盈虧單位數(%s)', $r));
                    echo sprintf('盈虧單位數(%s)', $r), "\n";

                    switch ( $r ) {
                        case 0:
                            echo '0';
                            break;
                        case 1:
                            echo '1';
                            if ( $ModelTarget->one_term == 1 ) {
                                print_r('已執行過第一次-跳過');
                                return;
                            }
                            $remark['remark'] = '10%更新';
                            $ModelTarget->one_term = 1;
                            break;
                        case 2:
                            echo '2';
                            if ( $ModelTarget->two_term == 1 ) {
                                print_r('已執行過第二次-跳過');
                                return;
                            }
                            $remark['remark'] = '20%更新';
                            $ModelTarget->one_term = 1;
                            $ModelTarget->two_term = 1;
                            break;
                        case 3:
                            echo '3';
                            if ( $ModelTarget->three_term == 1 ) {
                                print_r('已執行過第三次-跳過');
                                return;
                            }
                            $remark['remark'] = '30%更新';
                            $ModelTarget->one_term = 1;
                            $ModelTarget->two_term = 1;
                            $ModelTarget->three_term = 1;
                            break;
                        case 4:
                        default:
                            echo '4或更多';
                            if ( $ModelTarget->four_term == 1 ) {
                                print_r('已執行過第四次-跳過');
                                return;
                            }
                            $remark['remark'] = '40%以上更新';
                            $ModelTarget->one_term = 1;
                            $ModelTarget->two_term = 1;
                            $ModelTarget->three_term = 1;
                            $ModelTarget->four_term = 1;
                            break;
                    }

                    $this->setSymbol($ModelTarget->symbol);
                    $this->setSide($ModelTarget->side);
                    $this->setValue($ModelTarget->value);

                    $this->setMarginType($risk['marginType']);
                    // $m = $this->sendMarginType();
                    // print_r($m);
                    $this->setLeverage($ModelTarget->leverage);
                    // $l = $this->sendLeverage();
                    // print_r($l);

                    // 誤差設定
                    $this->setQuantityMax($symbolInfo['maxMoveOrderLimit']);
                    $this->setQuantityPrecision($symbolInfo['quantityPrecision']);
                    $this->setPricePrecision($symbolInfo['pricePrecision']);

                    // 止盈止損
                    // $this->setProfit($remark['where']['profit'])->setStop($remark['where']['stop']);
                    $this->setProfit(15)->setStop(25);

                    // 當下現價,算止盈止損立基點
                    $tmpQ = $this->setFPrice($risk['markPrice']);

                    // 統計止盈止損點位
                    // $t = $JS->tidStopProfitUsdtData($usdtOrder['avgPrice'], $usdtOrder['executedQty'], $usdtOrder['cumQuote']);
                    $t = $this->tidStopProfitUsdtData($risk['markPrice'], abs($risk['positionAmt']), $risk['isolatedWallet']);
                    // print_r('止盈止損');
                    // print_r($t);

                    // 止盈
                    $profit_data = $this->tidyProfitMarketOrderApiData($ModelTarget->order_id, $symbolInfo['tickSize']);
                    $profit_res = $this->sendUsdtProfit();// 止盈合約訂單
                    $profit_str = '';
                    if ( isset($profit_res['orderId']) ) {
                        $profit_str .= sprintf('1-1:現價重新建立止盈委託(%s), ', $profit_res['orderId']);
                        $ModelTarget->profit_data = $profit_data;
                        $ModelTarget->profit_response = $profit_res;
                        $ModelTarget->profit_id = $profit_res['orderId'];
                        $ModelTarget->profit_status = $profit_res['status'];
                        // 刪除舊止盈
                        $del_profit_res = $this->deleteUsdtOrder($ModelTarget->symbol, $oldOrder['profit_id']);
                        if ( isset($del_profit_res['status']) ) {
                            $profit_str .= sprintf('1-2:刪除舊止盈委託(%s), ', $oldOrder['profit_id']);
                            $oldOrder['profit_status'] = $del_profit_res['status'];
                        }
                        unset($del_profit_res);
                    } else if ( isset($profit_res['code']) ) {
                        $profit_str .= sprintf('1-Error:%s(%s), ', $profit_res['msg'], $profit_res['code']);
                    }
                    unset($profit_res);
                    unset($profit_data);

                    // 止損
                    $stop_data = $this->tidyStorMarketOrderApiData($ModelTarget->order_id, $symbolInfo['tickSize']);
                    $stop_res = $this->sendUsdtStop();// 止損合約訂單
                    $stop_str = '';
                    if ( isset($stop_res['orderId']) ) {
                        $stop_str .= sprintf('2-1:現價重新建立止損委託(%s), ', $stop_res['orderId']);
                        $ModelTarget->stop_data = $stop_data;
                        $ModelTarget->stop_response = $stop_res;
                        $ModelTarget->stop_id = $stop_res['orderId'];
                        $ModelTarget->stop_status = $stop_res['status'];
                        // 刪除舊止損
                        $del_stop_res = $this->deleteUsdtOrder($ModelTarget->symbol, $oldOrder['stop_id']);
                        if ( isset($del_stop_res['status']) ) {
                            $stop_str .= sprintf('2-2:刪除舊止損委託(%s), ', $oldOrder['stop_id']);
                            $oldOrder['stop_status'] = $del_stop_res['status'];
                        }
                        unset($del_stop_res);
                    } else if ( isset($profit_res['code']) ) {
                        $stop_str .= sprintf('2-Error:%s(%s), ', $stop_res['msg'], $stop_res['code']);
                    }
                    unset($stop_res);
                    unset($stop_data);

                    // 紀錄舊止盈止損
                    $remark['old_order'][] = $oldOrder;

                    $remark['msg'][] = ['message' => sprintf('<span class="label-info">「刷新止盈止損」</span>%s|%s', $profit_str, $stop_str)];
                } else {
                    Log::notice(sprintf('訂單獲利盈虧(%s) - 未達一單位(%s)', $risk['profitRatio'], $x));
                    echo sprintf('訂單獲利盈虧(%s) - 未達一單位(%s)', $risk['profitRatio'], $x), "\n";
                }
            } else if ( $risk['unRealizedProfit'] < 0 ) {
                // 負值[虧損],要思考滾倉怎麼做
                Log::notice(sprintf('[%s]訂單獲利(%s),負值-虧損', $ModelTarget->symbol, $risk['unRealizedProfit']));
                echo sprintf('[%s]訂單獲利(%s),負值-虧損', $ModelTarget->symbol, $risk['unRealizedProfit']), "\n";
            }

            $ModelTarget->remark = json_encode($remark);
            $ModelTarget->save();
        } else {
            // 沒資料
            Log::notice(sprintf('查詢[%s]運行中訂單-錯誤', $ModelTarget->symbol));
            echo sprintf('查詢[%s]運行中訂單-錯誤', $ModelTarget->symbol), "\n";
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
