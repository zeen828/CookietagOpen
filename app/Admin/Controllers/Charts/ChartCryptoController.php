<?php

namespace App\Admin\Controllers\Charts;

use App\Http\Controllers\Controller;
use Encore\Admin\Controllers\Dashboard;
use Encore\Admin\Layout\Column;
use Encore\Admin\Layout\Content;
use Encore\Admin\Layout\Row;
use Encore\Admin\Widgets\InfoBox;
// Model
use App\Models\Crypto\CryptoTargetLog;
// Redis
use Illuminate\Support\Facades\Cache;
// 時間
use Carbon\Carbon;

class ChartCryptoController extends Controller
{
    // 區塊統計版本
    public function kline(Content $content)
    {
        $xData = ['一月份', '二月份', '三月份','四月份', '五月份', '六月份', '七月份'];
        $bollingerUp = [
            'label' => 'label',
            'data' => [265, 259, 280, 281, 256, 255, 240],
        ];
        $bollinger = [
            'label' => 'label',
            'data' => [165, 159, 180, 181, 156, 155, 140],
        ];
        $bollingerDo = [
            'label' => 'label',
            'data' => [65, 59, 80, 81, 56, 55, 40],
        ];
        $ma = [
            'label' => 'label',
            'data' => [615, 519, 810, 811, 516, 515, 410],
        ];

        return $content
            ->title(__('menu.dashboard.title'))
            ->description('Description...')
            // ->row(Dashboard::title())
            ->row(view('chart.kline', compact('xData', 'bollingerUp', 'bollinger', 'bollingerDo', 'ma')));
            // ->row(function (Row $row) {

            //     $row->column(4, function (Column $column) {
            //         $column->append(Dashboard::environment());
            //     });

            //     $row->column(4, function (Column $column) {
            //         $column->append(Dashboard::extensions());
            //     });

            //     $row->column(4, function (Column $column) {
            //         $column->append(Dashboard::dependencies());
            //     });
            // });
    }
}
