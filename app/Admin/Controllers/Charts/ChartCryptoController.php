<?php

namespace App\Admin\Controllers\Charts;

use App\Http\Controllers\Controller;
use Encore\Admin\Layout\Content;
use Encore\Admin\Layout\Row;
// 自訂幣安api
use App\Libraries\Binance\JustinUSDTStrategy;

class ChartCryptoController extends Controller
{
    // 區塊統計版本
    public function kline(Content $content)
    {
        // lib
        $JS = new JustinUSDTStrategy();// Lib創建
        $abc = $JS->GetUsdtBollingerDatas('SOLUSDT');
        $xData = $abc['date'];
        // $abc['ma']
        // $abc['upperBand']
        // $abc['sma']
        // $abc['lowerBand']

        // $xData = ['一月份', '二月份', '三月份','四月份', '五月份', '六月份', '七月份'];
        $bollingerUp = [
            'label' => '布林上',
            // 'data' => [265, 259, 280, 281, 256, 255, 240],
            'data' => $abc['upperBand'],
        ];
        $bollinger = [
            'label' => '布林中',
            // 'data' => [165, 159, 180, 181, 156, 155, 140],
            'data' => $abc['sma'],
        ];
        $bollingerDo = [
            'label' => '布林下',
            // 'data' => [65, 59, 80, 81, 56, 55, 40],
            'data' => $abc['lowerBand'],
        ];
        $ma = [
            'label' => 'MA',
            // 'data' => [615, 519, 810, 811, 516, 515, 410],
            'data' => $abc['ma'],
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
