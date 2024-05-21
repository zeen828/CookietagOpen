<?php

namespace App\Admin\Controllers\Crypto;

use App\Models\Crypto\CryptoTargetLog;
use App\Admin\Controllers\Crypto\BinanceCryptoTargetOneLog;
// use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
// 時間
use Carbon\Carbon;
// 表格
use Encore\Admin\Widgets\Box;
use Encore\Admin\Widgets\Table;

class BinanceCryptoTargetThreeLog extends BinanceCryptoTargetOneLog
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'CryptoTargetLog';

    private $parameter_arr = [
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
            // 1 => '策略一',
            // 2 => '策略二',
            3 => '策略三',
            // 4 => '策略四',
            // 11 => '策略一-補倉',
            // 12 => '策略二-補倉',
            13 => '策略三-補倉',
            // 14 => '策略四-補倉',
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
        $conf = config('binance');

        $grid = new Grid(new CryptoTargetLog());

        $grid->quickSearch('crypto');// 搜尋

        $strategy = $conf['strategy']['3'];
        $grid->model()->whereIn('way', $strategy)->orderBy('id', 'desc');

        $grid->selector(function (Grid\Tools\Selector $selector) {
            $selector->select('way', '方式', $this->parameter_arr['way']);
            $selector->select('contract', '合約', $this->parameter_arr['contract']);
            $selector->select('profit_status', '狀態', $this->parameter_arr['profit']);
            $selector->select('stop_status', '狀態', $this->parameter_arr['stop']);
        });

        $grid->column('id', __('field.id'));
        $grid->column('rbTarget.title', __('field.crypto_target_log.target_id'));
        $grid->column('crypto', __('field.crypto_target_log.crypto'))->expand(function ($model) {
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
        $grid->column('order_status', __('field.crypto_target_log.order_status'));
        // $grid->column('profit_data', __('field.crypto_target_log.profit_data'));
        // $grid->column('profit_response', __('field.crypto_target_log.profit_response'));
        // $grid->column('profit_id', __('field.crypto_target_log.profit_id'));
        $grid->column('profit_status', __('field.crypto_target_log.profit_status'))->label($this->parameter_arr['profit_color']);
        // $grid->column('stop_data', __('field.crypto_target_log.stop_data'));
        // $grid->column('stop_response', __('field.crypto_target_log.stop_response'));
        // $grid->column('stop_id', __('field.crypto_target_log.stop_id'));
        $grid->column('stop_status', __('field.crypto_target_log.stop_status'))->label($this->parameter_arr['stop_color']);
        $grid->column('remark', __('field.crypto_target_log.remark'))->display(function ($remark) {
            return '詳細';
        })->expand(function ($model) {
            if( empty($model->remark) ) {
                return '無';
            }
            $html = '';
            $remark  = json_decode($model->remark, true);
            if (!empty($remark['refer'])) {
                $html .= new Table(array_keys($remark['refer']), [$remark['refer']]);
            }

            if (!empty($remark['where'])) {
                $html .= new Table(array_keys($remark['where']), [$remark['where']]);
            }

            if (!empty($remark['api_data'])) {
                $html .= new Table(array_keys($remark['api_data']), [$remark['api_data']]);
            }

            if (!empty($remark['justin'])) {
                $html .= new Table(array_keys($remark['justin']), [$remark['justin']]);
            }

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
}
