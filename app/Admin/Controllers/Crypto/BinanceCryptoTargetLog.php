<?php

namespace App\Admin\Controllers\Crypto;

use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
// Cache
use Illuminate\Support\Facades\Cache;
// 時間
use Carbon\Carbon;
// 表格
use Encore\Admin\Widgets\Box;
use Encore\Admin\Widgets\Table;
// 策略
use App\Libraries\Binance\JustinUSDTStrategy;

class BinanceCryptoTargetLog extends AdminController
{
    protected $queryModel;

    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'CryptoTargetLog';

    protected $strategyNo = 2;

    protected $parameter_arr = [
        'side' => [
            'PAUSE' => '暫停',
            'BUY' => '做多',
            'SELL' => '做空',
        ],
        'side_color' => [
            'PAUSE' => 'warning',
            'BUY' => 'success',
            'SELL' => 'danger',
        ],
        'way' => [
            1 => '策略一',
            2 => '策略二',
            3 => '策略三',
            4 => '策略四',
            11 => '策略一-補倉',
            12 => '策略二-補倉',
            13 => '策略三-補倉',
            14 => '策略四-補倉',
        ],
        'contract' => [
            0 => '無',
            1 => '有開單',
        ],
        'profit' => [
            'READY' => 'READY',
            'NEW' => 'NEW',
            'PARTIALLY_FILLED' => '部分止盈',
            // 'FILLED' => 'FILLED',
            'CANCELED' => 'CANCELED',
            // 'REJECTED' => 'REJECTED',
            // 'EXPIRED' => 'EXPIRED',
            // 'EXPIRED_IN_MATCH' => 'EXPIRED_IN_MATCH',
            'OVER' => '虧損',
        ],
        'profit_status' => [
            'READY' => 'READY',
            'NEW' => 'NEW',
            'PARTIALLY_FILLED' => 'PARTIALLY_FILLED',
            'FILLED' => 'FILLED',
            'CANCELED' => 'CANCELED',
            'REJECTED' => 'REJECTED',
            'EXPIRED' => 'EXPIRED',
            'EXPIRED_IN_MATCH' => 'EXPIRED_IN_MATCH',
            'OVER' => 'OVER',
        ],
        'profit_color' => [
            // 設置顏色，預設`success`,可選`danger`、`warning`、`info`、`primary`、`default`、`success`
            'READY' => 'default',
            'NEW' => 'warning',
            'PARTIALLY_FILLED' => 'default',
            'FILLED' => 'success',
            'CANCELED' => 'warning',
            'REJECTED' => 'default',
            'EXPIRED' => 'default',
            'EXPIRED_IN_MATCH' => 'default',
            'OVER' => 'danger',
        ],
        'stop' => [
            'READY' => 'READY',
            // 'NEW' => 'NEW',
            // 'PARTIALLY_FILLED' => 'PARTIALLY_FILLED',
            // 'FILLED' => 'FILLED',
            // 'CANCELED' => 'CANCELED',
            // 'REJECTED' => 'REJECTED',
            // 'EXPIRED' => 'EXPIRED',
            // 'EXPIRED_IN_MATCH' => 'EXPIRED_IN_MATCH',
            'OVER' => '獲利',
        ],
        'stop_status' => [
            'READY' => 'READY',
            'NEW' => 'NEW',
            'PARTIALLY_FILLED' => 'PARTIALLY_FILLED',
            'FILLED' => 'FILLED',
            'CANCELED' => 'CANCELED',
            'REJECTED' => 'REJECTED',
            'EXPIRED' => 'EXPIRED',
            'EXPIRED_IN_MATCH' => 'EXPIRED_IN_MATCH',
            'OVER' => 'OVER',
        ],
        'stop_color' => [
            'READY' => 'default',
            'NEW' => 'warning',
            'PARTIALLY_FILLED' => 'default',
            'FILLED' => 'danger',
            'CANCELED' => 'warning',
            'REJECTED' => 'default',
            'EXPIRED' => 'default',
            'EXPIRED_IN_MATCH' => 'default',
            'OVER' => 'success',
        ],
    ];

    public function __construct()
    {
        $this->setModel(new CryptoTargetLog());
    }

    protected function setModel($model) {
        $this->queryModel = $model;
    }

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $conf = config('binance');

        $grid = new Grid($this->queryModel);

        $grid->quickSearch('symbol');// 搜尋

        $strategy = $conf['strategy'][$this->strategyNo];
        $grid->model()->whereIn('way', $strategy)->orderBy('id', 'desc');

        $grid->selector(function (Grid\Tools\Selector $selector) {
            $selector->select('side', '方向', $this->parameter_arr['side']);
            $selector->select('way', '方式', $this->parameter_arr['way']);
            $selector->select('contract', '合約', $this->parameter_arr['contract']);
            $selector->select('profit_status', '狀態', $this->parameter_arr['profit']);
            $selector->select('stop_status', '狀態', $this->parameter_arr['stop']);
        });

        $grid->column('id', __('field.id'));
        $grid->column('rbTarget.title', __('field.crypto_target_log.target_id'));
        $grid->column('symbol', __('field.crypto_target_log.symbol'))->expand(function ($model) {
            $html = '';
            if (!empty($model->order_data)) {
                $data = json_decode($model->order_data, true);
                $html .= new Table(array_keys($data), [$data]);
            }
            if (!empty($model->order_response)) {
                $data = json_decode($model->order_response, true);
                $html .= new Table(array_keys($data), [$data]);
            }
            if (!empty($model->profit_data)) {
                $data = json_decode($model->profit_data, true);
                $html .= new Table(array_keys($data), [$data]);
            }
            if (!empty($model->profit_response)) {
                $data = json_decode($model->profit_response, true);
                $html .= new Table(array_keys($data), [$data]);
            }
            if (!empty($model->stop_data)) {
                $data = json_decode($model->stop_data, true);
                $html .= new Table(array_keys($data), [$data]);
            }
            if (!empty($model->stop_response)) {
                $data = json_decode($model->stop_response, true);
                $html .= new Table(array_keys($data), [$data]);
            }

            $box = new Box('幣安API紀錄', $html);
            $box->style('info');
            $box->solid();
            // $box->scrollable();

            return $box;
        });
        $grid->column('side', __('field.crypto_target_log.side'))->using($this->parameter_arr['side'])->label($this->parameter_arr['side_color']);
        $grid->column('way', __('field.crypto_target_log.way'))->using($this->parameter_arr['way'])->display(function ($way) {
            return sprintf('%s(%d)', $way, $this->round);
        });
        // $grid->column('round', __('field.crypto_target_log.round'));
        // $grid->column('leverage', __('field.crypto_target_log.leverage'));
        // $grid->column('value', __('field.crypto_target_log.value'));
        // $grid->column('quantity', __('field.crypto_target_log.quantity'));
        $grid->column('cdr', __('field.crypto_target_log.cdr'))->expand(function ($model) {
            $html = '';
            $html .= new Table([
                'Leverage',
                'Value',
                'Quantity',
                'CDR',
                'Price',
                'Dat High',
                'Day Low',
                // 'Year High',
                // 'Year Low',
                // 'One Val',
                // 'One Term',
                // 'Two Val',
                // 'Two Term',
                // 'Three Val',
                // 'Three Term',
                // 'Four Val',
                // 'Four Term',
                'OrderId',
                'ProfitId',
                'StopId',
            ], [[
                $model->leverage,
                $model->value,
                $model->quantity,
                $model->cdr,
                $model->price,
                $model->day_high,
                $model->day_low,
                // $model->year_high,
                // $model->year_low,
                // $model->one_val,
                // $model->one_term,
                // $model->two_val,
                // $model->two_term,
                // $model->three_val,
                // $model->three_term,
                // $model->four_val,
                // $model->four_term,
                $model->order_id,
                $model->profit_id,
                $model->stop_id,
            ]]);

            $box = new Box('交易對策略數值', $html);
            $box->style('info');
            $box->solid();
            // $box->scrollable();

            return $box;
        });
        // $grid->column('price', __('field.crypto_target_log.price'));
        // $grid->column('day_high', __('field.crypto_target_log.day_high'));
        // $grid->column('day_low', __('field.crypto_target_log.day_low'));
        // $grid->column('year_high', __('field.crypto_target_log.year_high'));
        // $grid->column('year_low', __('field.crypto_target_log.year_low'));
        // $grid->column('one_val', __('field.crypto_target_log.one_val'));
        // $grid->column('one_term', __('field.crypto_target_log.one_term'))->bool();
        // $grid->column('two_val', __('field.crypto_target_log.two_val'));
        // $grid->column('two_term', __('field.crypto_target_log.two_term'))->bool();
        // $grid->column('three_val', __('field.crypto_target_log.three_val'));
        // $grid->column('three_term', __('field.crypto_target_log.three_term'))->bool();
        // $grid->column('four_val', __('field.crypto_target_log.four_val'));
        // $grid->column('four_term', __('field.crypto_target_log.four_term'))->bool();
        $grid->column('contract', __('field.crypto_target_log.contract'))->bool();
        // $grid->column('order_data', __('field.crypto_target_log.order_data'));
        // $grid->column('order_response', __('field.crypto_target_log.order_response'));
        // $grid->column('order_id', __('field.crypto_target_log.order_id'));
        // $grid->column('order_status', __('field.crypto_target_log.order_status'));

        $grid->column('order_status', __('field.crypto_target_log.order_status'))->modal('獲利24H推演', function ($model) {
            if ( empty($model->order_response) ) {
                return '無資料';
            }

            $id = $model->id;
            $html = '';
            $buy = [];
            $sell = [];
            $time_now = time();

            $cacheKey = sprintf('KLINES:PROFIT:STOP:%d', $model->id);
            $cacheTime = 60 * 25;
            // Cache::pull($cacheKey);// 清除
            if ( Cache::has($cacheKey) ) {
                // echo '取緩存';
                $html = Cache::get($cacheKey);
            } else {
                $JUS = new JustinUSDTStrategy();

                $order = json_decode($model->order_response, true);
                // print_r($order);
                $profit = json_decode($model->profit_response, true);
                // print_r($profit);
                $stop = json_decode($model->stop_response, true);
                // print_r($stop);
                $price_open = (isset($order['avgPrice']))? $order['avgPrice'] : $model->price;// 平均開倉價
                $price_profit = (isset($profit['price']))? $profit['price'] : $model->price;// 平均開倉價
                $price_stop = (isset($stop['price']))? $stop['price'] : $model->price;// 平均開倉價
                $time_query = $order['time'] - 2040000;// 查詢K線時間
                $time_open = $order['time'] / 1000;// 開倉時間
                $date_open = date('m-d H:i', ($order['time'] / 1000));
                $qty = $order['origQty'];// 單位
                $valux = $order['cumQuote'];// 價值
    
                // $limit = ceil( abs($time_now - $time_open) / 1800 );// 算時間相聚幾個30分鐘
                // $limit = ( $limit >= 48 )? 48 : $limit;
                // $html .= '預估24H的';
                $limit = 48;
                $klines = $JUS->queryUsdtSymbol30MinuteKlines($model->symbol, $limit, $time_query);
                foreach ( $klines as $kk=>$kline ) {
                    if ($kk == 48) {
                        // continue;
                        break;
                    }
                    // 價位成長比
                    $ooxx_b = ( ( $kline['4'] - $price_open ) / $price_open ) * 100;
    
                    // 做多盈虧
                    $buy_profit = ( ( $kline['2'] - $price_open ) * $qty );// 盈虧
                    $buy_profit_b = ( $buy_profit / ( $valux / 10 ) ) * 100;// 盈虧比

                    $buy_stop = ( ( $kline['3'] - $price_open ) * $qty );// 盈虧
                    $buy_stop_b = ( $buy_stop / ( $valux / 10 ) ) * 100;// 盈虧比
    
                    // 做空盈虧
                    $sell_profit = ( ( $price_open - $kline['3'] ) * $qty );// 盈虧
                    $sell_profit_b = ( $sell_profit / ( $valux / 10 ) ) * 100;// 盈虧比

                    $sell_stop = ( ( $price_open - $kline['2'] ) * $qty );// 盈虧
                    $sell_stop_b = ( $sell_stop / ( $valux / 10 ) ) * 100;// 盈虧比
    
                    $buy[] = [
                        'time' => date('m-d H:i', ($kline[6] / 1000)),
                        // 'open' => $kline[1],
                        'high' => $kline[2],
                        'low' => $kline[3],
                        // 'close' => $kline[4],
                        'ox' => sprintf('%3.2f％', $ooxx_b),
                        'profit' => sprintf('%3.2fＵ', $buy_profit),
                        'profit_b' => sprintf('%3.2f％', $buy_profit_b),
                        'stop' => sprintf('%3.2fＵ', $buy_stop),
                        'stop_b' => sprintf('%3.2f％', $buy_stop_b),
                    ];

                    $sell[] = [
                        'time' => date('m-d H:i', ($kline[6] / 1000)),
                        // 'open' => $kline[1],
                        'high' => $kline[2],
                        'low' => $kline[3],
                        // 'close' => $kline[4],
                        'ox' => sprintf('%3.2f％', $ooxx_b),
                        'profit' => sprintf('%3.2fＵ', $sell_profit),
                        'profit_b' => sprintf('%3.2f％', $sell_profit_b),
                        'stop' => sprintf('%3.2fＵ', $sell_stop),
                        'stop_b' => sprintf('%3.2f％', $sell_stop_b),
                    ];
    
                }

                // 標題
                $html .= sprintf('<div>交易對:%s, 做:%s, 開倉價:%s, 查詢Time:%s(%s)</div>', $model->symbol, $model->side, $price_open, $date_open, $order['time']);

                // 曲線圖
                // 交易對比對Ｋ線
                $Comparisons = $JUS->TwoSymboUSDTKlinesComparison('BTCUSDT', $model->symbol, $time_query, $price_open, $price_profit, $price_stop);
                // print_r($Comparisons);
                $xData = $Comparisons['date'];
                $bollingerMain = [
                    'label' => 'BTCUSDT',
                    'data' => $Comparisons['main_close'],
                    'color' => 'rgba(255, 206, 86, 1)',// 黃
                ];

                $bollingerSub = [
                    'label' => $model->symbol,
                    'data' => $Comparisons['sub_close'],
                    'color' => 'rgba(255, 206, 86, 1)',// 黃
                ];
                $bollingerSubH = [
                    'label' => $model->symbol . '高',
                    'data' => $Comparisons['sub_high'],
                    'color' => 'rgba(50, 255, 50, 1)',// 綠, 50 255 50	
                ];
                $bollingerSubL = [
                    'label' => $model->symbol . '低',
                    'data' => $Comparisons['sub_low'],
                    'color' => 'rgba(255, 50, 50, 1)',// 紅, 255 50 50
                ];

                $bollingerOpen = [
                    'label' => '開倉價',
                    'data' => $Comparisons['open'],
                    'color' => 'rgba(54, 162, 235, 1)',// 藍
                ];
                $bollingerProfit = [
                    'label' => '止盈',
                    'data' => $Comparisons['profit'],
                    'color' => 'rgba(60, 179, 113, 1)',// 綠, 60 179 113
                ];
                $bollingerStop = [
                    'label' => '止損',
                    'data' => $Comparisons['stop'],
                    'color' => 'rgba(255, 20, 147, 1)',// 紅, 255 20 147
                ];
                $html .= view('chart.klinebtcsymbol', compact('id', 'xData', 'bollingerMain', 'bollingerSub', 'bollingerSubH', 'bollingerSubL', 'bollingerOpen', 'bollingerProfit', 'bollingerStop'));

                // 表格
                $html .= ( $model->side == 'BUY' )? '<h3><span class="label-success">做多＊</span>24H推演</h3>' : '<h3><span class="label-success">做多</span>24H推演</h3>';
                $html .= new Table(['時間', '最高', '最低', '收盤成長比', '止盈', '止盈比', '止損', '止損比'], $buy);
                $html .= ( $model->side == 'SELL' )? '<h3><span class="label-danger">做空＊</span>24H推演</h3>' : '<h3><span class="label-danger">做空</span>24H推演</h3>';
                $html .= new Table(['時間', '最高', '最低', '收盤成長比', '止盈', '止盈比', '止損', '止損比'], $sell);

                Cache::put($cacheKey, $html, $cacheTime);// 更新緩存
            }

            return  $html;
        });

        // $grid->column('profit_data', __('field.crypto_target_log.profit_data'));
        // $grid->column('profit_response', __('field.crypto_target_log.profit_response'));
        // $grid->column('profit_id', __('field.crypto_target_log.profit_id'));
        $grid->column('profit_status', __('field.crypto_target_log.profit_status'))->label($this->parameter_arr['profit_color']);
        // $grid->column('stop_data', __('field.crypto_target_log.stop_data'));
        // $grid->column('stop_response', __('field.crypto_target_log.stop_response'));
        // $grid->column('stop_id', __('field.crypto_target_log.stop_id'));
        $grid->column('stop_status', __('field.crypto_target_log.stop_status'))->label($this->parameter_arr['stop_color']);
        $grid->column('remark', __('field.crypto_target_log.remark'))->display(function ($remark) {
            $remark  = json_decode($remark, true);
            $title = isset($remark['remark'])? $remark['remark'] : '詳細';
            return $title;
        })->expand(function ($model) {
            if( empty($model->remark) ) {
                return '無';
            }
            $html = '';
            $remark  = json_decode($model->remark, true);
            if (!empty($remark['refer'])) {
                $html .= '<b class="text-primary">參考幣資料</b>';
                $html .= new Table(array_keys($remark['refer']), [$remark['refer']]);
            }

            if (!empty($remark['hour'])) {
                $html .= '<b class="text-primary">24小時</b>';
                $html .= new Table(array_keys($remark['hour']), [$remark['hour']]);
            }

            if (!empty($remark['1hk'])) {
                $html .= '<b class="text-primary">1小時K</b>';
                $html .= new Table(array_keys($remark['1hk']), [$remark['1hk']]);
            }

            if (!empty($remark['24hk'])) {
                $html .= '<b class="text-primary">24小時K</b>';
                $html .= new Table(array_keys($remark['24hk']), [$remark['24hk']]);
            }

            if (!empty($remark['price'])) {
                $html .= '<b class="text-primary">最新價錢</b>';
                $html .= new Table(array_keys($remark['price']), [$remark['price']]);
            }

            if (!empty($remark['symbol_1hk'])) {
                $html .= '<b class="text-primary">幣種1小時K</b>';
                $html .= new Table(array_keys($remark['symbol_1hk']), [$remark['symbol_1hk']]);
            }

            if (!empty($remark['where'])) {
                $html .= '<b class="text-primary">止盈止損</b>';
                $html .= new Table(array_keys($remark['where']), [$remark['where']]);
            }

            if (!empty($remark['api_data'])) {
                $html .= new Table(array_keys($remark['api_data']), [$remark['api_data']]);
            }

            if (!empty($remark['justin'])) {
                $html .= new Table(array_keys($remark['justin']), [$remark['justin']]);
            }

            if (!empty($remark['old_order'])) {
                $html .= '<b class="text-primary">舊訂單紀錄</b>';
                $html .= new Table(array_keys($remark['old_order']['0']), $remark['old_order']);
            }

            // 策略紀錄
            if (!empty($remark['msg'])) {
                $html .= new Table(['運作紀錄資訊'], $remark['msg']);
            }

            if (!empty($remark['pass'])) {
                $html .= new Table(array_keys($remark['pass']), [$remark['pass']]);
            }

            $box = new Box('交易對策略數值', $html);
            $box->style('info');
            $box->solid();
            // $box->scrollable();

            return $box;
        });
        $grid->column('created_at', __('field.created_at'))->display(function () {
            $taipeiTime = Carbon::parse($this->created_at, 'Asia/Taipei')->tz('Asia/Taipei');
            $dubaiTime = Carbon::parse($this->created_at, 'Asia/Taipei')->tz('Asia/Dubai');
            // $output = sprintf('資料：%s<br/>台灣：%s<br/>杜拜：%s', $this->created_at, $taipeiTime->format('m-d H:i:s'), $dubaiTime->format('m-d H:i:s'));
            $output = sprintf('台灣：%s<br/>杜拜：%s', $taipeiTime->format('m-d H:i:s'), $dubaiTime->format('m-d H:i:s'));
            return $output;
        });
        // $grid->column('updated_at', __('field.updated_at'));

        return $grid;
    }


    /**
     * Make a show builder.
     *
     * @param mixed $id
     * @return Show
     */
    protected function detail($id)
    {
        $show = new Show($this->queryModel::findOrFail($id));

        $show->field('id', __('field.id'));
        $show->field('target_id', __('field.crypto_target_log.target_id'));
        $show->field('symbol', __('field.crypto_target_log.symbol'));
        $show->field('side', __('field.crypto_target_log.side'));
        $show->field('way', __('field.crypto_target_log.way'));
        $show->field('round', __('field.crypto_target_log.round'));
        $show->field('leverage', __('field.crypto_target_log.leverage'));
        $show->field('value', __('field.crypto_target_log.value'));
        $show->field('quantity', __('field.crypto_target_log.quantity'));
        $show->field('cdr', __('field.crypto_target_log.cdr'));
        $show->field('price', __('field.crypto_target_log.price'));
        $show->field('day_high', __('field.crypto_target_log.day_high'));
        $show->field('day_low', __('field.crypto_target_log.day_low'));
        $show->field('year_high', __('field.crypto_target_log.year_high'));
        $show->field('year_low', __('field.crypto_target_log.year_low'));
        $show->field('one_val', __('field.crypto_target_log.one_val'));
        $show->field('one_term', __('field.crypto_target_log.one_term'));
        $show->field('two_val', __('field.crypto_target_log.two_val'));
        $show->field('two_term', __('field.crypto_target_log.two_term'));
        $show->field('three_val', __('field.crypto_target_log.three_val'));
        $show->field('three_term', __('field.crypto_target_log.three_term'));
        $show->field('four_val', __('field.crypto_target_log.four_val'));
        $show->field('four_term', __('field.crypto_target_log.four_term'));
        $show->field('contract', __('field.crypto_target_log.contract'));
        $show->field('order_data', __('field.crypto_target_log.order_data'));
        $show->field('order_response', __('field.crypto_target_log.order_response'));
        $show->field('order_id', __('field.crypto_target_log.order_id'));
        $show->field('order_status', __('field.crypto_target_log.order_status'));
        $show->field('profit_data', __('field.crypto_target_log.profit_data'));
        $show->field('profit_response', __('field.crypto_target_log.profit_response'));
        $show->field('profit_id', __('field.crypto_target_log.profit_id'));
        $show->field('profit_status', __('field.crypto_target_log.profit_status'));
        $show->field('stop_data', __('field.crypto_target_log.stop_data'));
        $show->field('stop_response', __('field.crypto_target_log.stop_response'));
        $show->field('stop_id', __('field.crypto_target_log.stop_id'));
        $show->field('stop_status', __('field.crypto_target_log.stop_status'));
        $show->field('remark', __('field.crypto_target_log.remark'));
        $show->field('created_at', __('field.created_at'));
        $show->field('updated_at', __('field.updated_at'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form($this->queryModel);

        // $form->number('target_id', __('field.crypto_target_log.target_id'))->required();
        $form->select('target_id', __('field.crypto_target_log.target_id'))->options(CryptoTarget::all()->pluck('title', 'id'))->required();
        $form->text('symbol', __('field.crypto_target_log.symbol'))->required()->help('這要參考幣安交易對(Ex:BTCUSDT,ETHUSDT,SOLUSDT)');
        $form->radio('side', __('field.crypto_target_log.side'))->default('SELL')->options($this->parameter_arr['side']);
        $form->radio('way', __('field.crypto_target_log.way'))->default('1')->options($this->parameter_arr['way']);
        $form->radio('round', __('field.crypto_target_log.round'))->default('1')->options(['1' => '1', '2' => '2', '3' => '3']);
        $form->number('leverage', __('field.crypto_target_log.leverage'))->default(10)->help('槓桿倍數策略10X');
        $form->number('value', __('field.crypto_target_log.value'))->default(10)->rules('max:9')->help('目標價錢');
        $form->number('quantity', __('field.crypto_target_log.quantity'))->default(0.001);
        $form->decimal('cdr', __('field.crypto_target_log.cdr'))->default(0.00);
        $form->decimal('price', __('field.crypto_target_log.price'))->default(0.00);
        $form->decimal('day_high', __('field.crypto_target_log.day_high'))->default(0.00);
        $form->decimal('day_low', __('field.crypto_target_log.day_low'))->default(0.00);
        $form->decimal('year_high', __('field.crypto_target_log.year_high'))->default(0.00);
        $form->decimal('year_low', __('field.crypto_target_log.year_low'))->default(0.00);
        $form->decimal('one_val', __('field.crypto_target_log.one_val'))->default(0.00);
        $form->switch('one_term', __('field.crypto_target_log.one_term'));
        $form->decimal('two_val', __('field.crypto_target_log.two_val'))->default(0.00);
        $form->switch('two_term', __('field.crypto_target_log.two_term'));
        $form->decimal('three_val', __('field.crypto_target_log.three_val'))->default(0.00);
        $form->switch('three_term', __('field.crypto_target_log.three_term'));
        $form->decimal('four_val', __('field.crypto_target_log.four_val'))->default(0.00);
        $form->switch('four_term', __('field.crypto_target_log.four_term'));
        $form->switch('contract', __('field.crypto_target_log.contract'));
        $form->textarea('order_data', __('field.crypto_target_log.order_data'));
        $form->textarea('order_response', __('field.crypto_target_log.order_response'));
        $form->text('order_id', __('field.crypto_target_log.order_id'));
        $form->radio('order_status', __('field.crypto_target_log.order_status'))->default('READY')
            ->options(['READY' => '準備', 'NEW' => '新建', 'PARTIALLY_FILLED' => '部分成交', 'FILLED' => '全部成交', 'CANCELED' => '撤銷', 'REJECTED' => '被拒絕', 'EXPIRED' => '過期', 'EXPIRED_IN_MATCH' => 'STP過期', 'OVER' => '結束']);
        $form->textarea('profit_data', __('field.crypto_target_log.profit_data'));
        $form->textarea('profit_response', __('field.crypto_target_log.profit_response'));
        $form->text('profit_id', __('field.crypto_target_log.profit_id'));
        $form->radio('profit_status', __('field.crypto_target_log.profit_status'))->default('READY')
            ->options(['READY' => '準備', 'NEW' => '新建', 'PARTIALLY_FILLED' => '部分成交', 'FILLED' => '全部成交', 'CANCELED' => '撤銷', 'REJECTED' => '被拒絕', 'EXPIRED' => '過期', 'EXPIRED_IN_MATCH' => 'STP過期', 'OVER' => '結束']);
        $form->textarea('stop_data', __('field.crypto_target_log.stop_data'));
        $form->textarea('stop_response', __('field.crypto_target_log.stop_response'));
        $form->text('stop_id', __('field.crypto_target_log.stop_id'));
        $form->radio('stop_status', __('field.crypto_target_log.stop_status'))->default('READY')
            ->options(['READY' => '準備', 'NEW' => '新建', 'PARTIALLY_FILLED' => '部分成交', 'FILLED' => '全部成交', 'CANCELED' => '撤銷', 'REJECTED' => '被拒絕', 'EXPIRED' => '過期', 'EXPIRED_IN_MATCH' => 'STP過期', 'OVER' => '結束']);
        $form->textarea('remark', __('field.crypto_target_log.remark'));

        return $form;
    }
}
