<?php

namespace App\Admin\Controllers\Charts;

use App\Http\Controllers\Controller;
use Encore\Admin\Layout\Content;
use Encore\Admin\Layout\Row;
// 自訂幣安api
use App\Libraries\Binance\WillUSDTStrategy;

class ChartCryptoController extends Controller
{
    public function klineMenu(Content $content)
    {
        $WS = new WillUSDTStrategy();// Lib創建
        $symbolsInfo = $WS->getUsdtSymbolsInfo();
        // print_r($symbolsInfo);

        $html = '';
        if ( count($symbolsInfo) > 0 ) {
            foreach ( $symbolsInfo as $k=>$info ) {
                $html .= sprintf('<a href="%s">%s</a>,<a href="%s">%s</a><br>', url('admin/chart/crypto/' . $info['symbol'] . '/kline'), $info['symbol'], url('admin/chart/crypto/' . $info['symbol'] . '/candlestick'), $info['symbol']);
            }
        }

        return $content
            ->title(__('menu.dashboard.title'))
            ->description('交易對K線目錄')
            ->row($html);
    }

    // 區塊統計版本
    public function kline(Content $content, $symbol='TRBUSDT')
    {
        // lib
        $WS = new WillUSDTStrategy();// Lib創建

        // $symbol = 'SOLUSDT';
        // $symbol = 'TRBUSDT';
        $bollData = $WS->getUsdtSymbolBollingerData($symbol);
        $xData = $bollData['date'];
        // $abc['ma']
        // $abc['upperBand']
        // $abc['sma']
        // $abc['lowerBand']

        // $xData = ['一月份', '二月份', '三月份','四月份', '五月份', '六月份', '七月份'];
        $bollingerUp = [
            'label' => '布林上',
            // 'data' => [265, 259, 280, 281, 256, 255, 240],
            'data' => $bollData['boll_up'],
        ];
        $bollinger = [
            'label' => '布林SMA',
            // 'data' => [165, 159, 180, 181, 156, 155, 140],
            'data' => $bollData['boll_sma'],
        ];
        $bollingerDo = [
            'label' => '布林下',
            // 'data' => [65, 59, 80, 81, 56, 55, 40],
            'data' => $bollData['boll_lo'],
        ];
        $ma = [
            'label' => 'SMA',
            // 'data' => [615, 519, 810, 811, 516, 515, 410],
            'data' => $bollData['sma'],
        ];

        return $content
            ->title(__('menu.dashboard.title'))
            ->description(sprintf('[%s]布林通道、五單位MA', $symbol))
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

    public function candlestick(Content $content, $symbol='TRBUSDT')
    {
        // lib
        $WS = new WillUSDTStrategy();// Lib創建

        // $symbol = 'SOLUSDT';
        // $symbol = 'TRBUSDT';
        $bollData = $WS->getUsdtSymbolBollingerData($symbol);
        $xData = $bollData['date'];

        // $xData = ['一月份', '二月份', '三月份','四月份', '五月份', '六月份', '七月份'];
        $bollingerUp = [
            'label' => '布林上',
            // 'data' => [265, 259, 280, 281, 256, 255, 240],
            'data' => $bollData['boll_up'],
        ];
        $bollinger = [
            'label' => '布林SMA',
            // 'data' => [165, 159, 180, 181, 156, 155, 140],
            'data' => $bollData['boll_sma'],
        ];
        $bollingerDo = [
            'label' => '布林下',
            // 'data' => [65, 59, 80, 81, 56, 55, 40],
            'data' => $bollData['boll_lo'],
        ];
        $ma = [
            'label' => 'SMA',
            // 'data' => [615, 519, 810, 811, 516, 515, 410],
            'data' => $bollData['sma'],
        ];

        return $content
            ->title(__('menu.dashboard.title'))
            ->description(sprintf('[%s]布林通道、五單位MA', $symbol))
            // ->row(Dashboard::title())
            ->row(view('chart.candlestick', compact('xData', 'bollingerUp', 'bollinger', 'bollingerDo', 'ma')));
    }

    public function TestBar(Content $content)
    {
        $id = 1;
        return $content
            ->title('[測試]柱狀圖')
            ->description('[測試]柱狀圖')
            // ->row(Dashboard::title())
            ->row(view('chart.TestBar', compact('id')));
    }

    public function TestCandlestick(Content $content)
    {
        $id = 1;
        return $content
            ->title('[測試]K線圖')
            ->description('[測試]K線圖')
            // ->row(Dashboard::title())
            ->row(view('chart.TestCandlestick', compact('id')));
    }
}
