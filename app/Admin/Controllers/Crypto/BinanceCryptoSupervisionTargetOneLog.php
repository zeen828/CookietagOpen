<?php

namespace App\Admin\Controllers\Crypto;

use App\Models\Crypto\CryptoSupervisionTargetOneLog;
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
// use App\Libraries\Binance\JustinUSDTStrategy;
use App\Libraries\Binance\SupervisionUSDTStrategy;

class BinanceCryptoSupervisionTargetOneLog extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'CryptoSupervisionTargetOneLog';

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

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new CryptoSupervisionTargetOneLog());
        $grid->model()->orderBy('id', 'desc');

        // 搜尋
        $grid->quickSearch('symbol');

        // 快選
        $grid->selector(function (Grid\Tools\Selector $selector) {
            $selector->select('side', '方向', $this->parameter_arr['side']);
            $selector->select('contract', '合約', $this->parameter_arr['contract']);
            $selector->select('profit_status', '狀態', $this->parameter_arr['profit']);
            $selector->select('stop_status', '狀態', $this->parameter_arr['stop']);
        });

        $grid->column('id', __('field.id'));
        // $grid->column('target_id', __('field.crypto_target_log.target_id'));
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
        $grid->column('trend', __('Trend'))->using([true => '<span class="label-success">順向</span>', false => '<span class="label-danger">逆向</span>']);
        $grid->column('side', __('field.crypto_target_log.side'))->using($this->parameter_arr['side'])->label($this->parameter_arr['side_color']);
        // $grid->column('way', __('Way'));
        $grid->column('round', __('Round'));
        // $grid->column('leverage', __('Leverage'));
        $grid->column('value', __('field.crypto_target_log.value'));
        // $grid->column('quantity', __('Quantity'));
        // $grid->column('price', __('Price'));
        $grid->column('profit', __('field.crypto_target.profit'))->display(function ($profit) {
            return $profit . '％';
        });
        $grid->column('stop', __('field.crypto_target.stop'))->display(function ($stop) {
            return $stop . '％';
        });
        $grid->column('contract', __('field.crypto_target_log.contract'))->bool();
        // $grid->column('order_data', __('Order data'));
        // $grid->column('order_response', __('Order response'));
        // $grid->column('order_id', __('Order id'));
        // $grid->column('order_status', __('field.crypto_target_log.order_status'));
        $grid->column('order_status', __('field.crypto_target_log.order_status'))->modal('獲利12H推演', function ($model) {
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
            Cache::pull($cacheKey);// 清除
            if ( Cache::has($cacheKey) ) {
                // echo '取緩存';
                $html = Cache::get($cacheKey);
            } else {
                // $JUS = new JustinUSDTStrategy();
                $SUS = new SupervisionUSDTStrategy();

                $order = json_decode($model->order_response, true);

                if ( empty($order['time']) || empty($order['origQty']) || empty($order['cumQuote']) ) {
                    return '發生錯誤或缺資料！！';
                }
                // print_r($order);
                $profit = json_decode($model->profit_response, true);
                // print_r($profit);
                $stop = json_decode($model->stop_response, true);
                // print_r($stop);
                $price_open = (isset($order['avgPrice']))? $order['avgPrice'] : $model->price;// 平均開倉價
                $price_profit = (isset($profit['price']))? $profit['price'] : $model->price;// 平均開倉價
                $price_stop = (isset($stop['price']))? $stop['price'] : $model->price;// 平均開倉價
                // print_r($order['time']);echo "<br/>\n";
                // $time_query = $order['time'] - 2040000;// 查詢K線時間(提前34恩)
                $time_query = $order['time'] - 600000;// 查詢K線時間(提前10分)
                $time_open = $order['time'] / 1000;// 開倉時間
                $date_open = date('m-d H:i', ($order['time'] / 1000));
                $qty = $order['origQty'];// 單位
                $valux = $order['cumQuote'];// 價值

                // $limit = ceil( abs($time_now - $time_open) / 1800 );// 算時間相聚幾個30分鐘
                // $limit = ( $limit >= 48 )? 48 : $limit;
                // $html .= '預估24H的';
                $limit = 12 * 2;
                $klines = $SUS->queryUsdtSymbol30MinuteKlines($model->symbol, $limit, $time_query);
                // $klines = $SUS->queryUsdtSymbol10MinuteKlines($model->symbol, $limit, $time_query);// 沒用
                // $klines = $SUS->queryUsdtSymbol5MinuteKlines($model->symbol, $limit, $time_query);
                foreach ( $klines as $kk=>$kline ) {
                    if ($kk == $limit) {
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
                // $Comparisons = $SUS->TwoSymboUSDTKlinesComparison('BTCUSDT', $model->symbol, $time_query, $price_open, $price_profit, $price_stop);
                $Comparisons = $SUS->ThreeSymboUSDTKlinesComparison('BTCUSDT', $model->symbol, $time_query, $price_open, $price_profit, $price_stop);
                // print_r($Comparisons);
                $xData = $Comparisons['date'];
                $bollingerMain = [
                    'label' => 'BTCUSDT',
                    'data' => $Comparisons['main'],
                    'color' => 'rgba(255, 206, 86, 1)',// 黃
                ];

                $bollingerSub = [
                    'label' => $model->symbol,
                    'data' => $Comparisons['sub'],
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
                $html .= view('chart.klineCandlestickLine', compact('id', 'xData', 'bollingerMain', 'bollingerSub', 'bollingerSubH', 'bollingerSubL', 'bollingerOpen', 'bollingerProfit', 'bollingerStop'));

                // 表格
                $html .= ( $model->side == 'BUY' )? '<h3><span class="label-success">做多＊</span>12H推演</h3>' : '<h3><span class="label-success">做多</span>12H推演</h3>';
                $html .= new Table(['時間', '最高', '最低', '收盤成長比', '止盈', '止盈比', '止損', '止損比'], $buy);
                $html .= ( $model->side == 'SELL' )? '<h3><span class="label-danger">做空＊</span>12H推演</h3>' : '<h3><span class="label-danger">做空</span>12H推演</h3>';
                $html .= new Table(['時間', '最高', '最低', '收盤成長比', '止盈', '止盈比', '止損', '止損比'], $sell);

                Cache::put($cacheKey, $html, $cacheTime);// 更新緩存
            }

            return  $html;
        });
        // $grid->column('profit_data', __('Profit data'));
        // $grid->column('profit_response', __('Profit response'));
        // $grid->column('profit_id', __('Profit id'));
        $grid->column('profit_status', __('field.crypto_target_log.profit_status'))->label($this->parameter_arr['profit_color']);
        // $grid->column('stop_data', __('Stop data'));
        // $grid->column('stop_response', __('Stop response'));
        // $grid->column('stop_id', __('Stop id'));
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
            // 訊息紀錄
            if (!empty($remark['msg'])) {
                $html .= new Table(['運作紀錄資訊'], $remark['msg']);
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

        // $grid->column('updated_at', __('Updated at'));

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
        $show = new Show(CryptoSupervisionTargetOneLog::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('target_id', __('Target id'));
        $show->field('symbol', __('Symbol'));
        $show->field('trend', __('Trend'));
        $show->field('side', __('Side'));
        $show->field('way', __('Way'));
        $show->field('round', __('Round'));
        $show->field('leverage', __('Leverage'));
        $show->field('value', __('Value'));
        $show->field('quantity', __('Quantity'));
        $show->field('price', __('Price'));
        $show->field('profit', __('field.crypto_target.profit'));
        $show->field('stop', __('field.crypto_target.stop'));
        $show->field('contract', __('Contract'));
        $show->field('order_data', __('Order data'));
        $show->field('order_response', __('Order response'));
        $show->field('order_id', __('Order id'));
        $show->field('order_status', __('Order status'));
        $show->field('profit_data', __('Profit data'));
        $show->field('profit_response', __('Profit response'));
        $show->field('profit_id', __('Profit id'));
        $show->field('profit_status', __('Profit status'));
        $show->field('stop_data', __('Stop data'));
        $show->field('stop_response', __('Stop response'));
        $show->field('stop_id', __('Stop id'));
        $show->field('stop_status', __('Stop status'));
        $show->field('remark', __('Remark'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new CryptoSupervisionTargetOneLog());

        $form->number('target_id', __('Target id'));
        $form->text('symbol', __('Symbol'));
        $form->radio('trend', __('Trend'))->options([true => '順向開單', false => '逆向開單']);
        $form->text('side', __('Side'))->default('PAUSE');
        $form->switch('way', __('Way'))->default(1);
        $form->switch('round', __('Round'))->default(1);
        $form->switch('leverage', __('Leverage'))->default(10);
        $form->number('value', __('Value'))->default(10);
        $form->number('quantity', __('Quantity'));
        $form->text('price', __('Price'));
        $form->text('profit', __('field.crypto_target.profit'))->default(20)->rules('max:4')->help('20代表20%，[補倉]止盈');
        $form->text('stop', __('field.crypto_target.stop'))->default(70)->rules('max:4')->help('70代表70%，[策略一]、[策略二]、[補倉]止損');
        $form->switch('contract', __('Contract'));
        $form->textarea('order_data', __('Order data'));
        $form->textarea('order_response', __('Order response'));
        $form->text('order_id', __('Order id'));
        $form->text('order_status', __('Order status'))->default('READY');
        $form->textarea('profit_data', __('Profit data'));
        $form->textarea('profit_response', __('Profit response'));
        $form->text('profit_id', __('Profit id'));
        $form->text('profit_status', __('Profit status'))->default('READY');
        $form->textarea('stop_data', __('Stop data'));
        $form->textarea('stop_response', __('Stop response'));
        $form->text('stop_id', __('Stop id'));
        $form->text('stop_status', __('Stop status'))->default('READY');
        $form->text('remark', __('Remark'));

        return $form;
    }
}
