<?php

namespace App\Admin\Controllers\Crypto;

// use App\Models\Crypto\CryptoTargetLog;
use App\Models\Crypto\CryptoTargetQuery;
use App\Admin\Controllers\Crypto\BinanceCryptoTargetLog;
// use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
// 時間
use Carbon\Carbon;
// 表格
use Encore\Admin\Widgets\Box;
use Encore\Admin\Widgets\Table;

class BinanceCryptoTargetLogOne extends BinanceCryptoTargetLog
{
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
        $this->setModel(new CryptoTargetQuery());
    }
}
