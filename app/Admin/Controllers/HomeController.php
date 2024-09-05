<?php

namespace App\Admin\Controllers;

use App\Http\Controllers\Controller;
use Encore\Admin\Controllers\Dashboard;
use Encore\Admin\Layout\Column;
use Encore\Admin\Layout\Content;
use Encore\Admin\Layout\Row;
use Encore\Admin\Widgets\InfoBox;
// Model
use App\Models\Crypto\CryptoTargetLog;
use App\Models\Crypto\CryptoSupervisionTargetOneLog;
// Redis
use Illuminate\Support\Facades\Cache;
// 時間
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index3(Content $content)
    {
        return $content
            ->title(__('menu.dashboard.title'))
            ->description('Description...')
            // ->row(Dashboard::title())
            ->row('插針1順勢開單')
            ->row(function (Row $row) {

                $row->column(2, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoSupervisionTargetOneLog::where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('「24H內」在線單', 'bold', 'yellow', '/admin/crypto/binance/one/supervision/onelog', $count);
                    $column->append($infoBox->render());
                    // default（默認）: 默認主題，可能是一個簡潔的白色或淺色調主題。
                    // dark（暗黑）: 深色主題，通常背景是黑色或深色調，適合在低光環境下使用或者對於喜歡深色介面的用戶。
                    // blue（藍色）: 藍色主題，整體風格以藍色為主調。
                    // green（綠色）: 綠色主題，整體風格以綠色為主調。
                    // red（紅色）: 紅色主題，整體風格以紅色為主調。
                    // yellow（黃色）: 黃色主題，整體風格以黃色為主調。
                    // purple（紫色）: 紫色主題，整體風格以紫色為主調。
                });

                $row->column(3, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoSupervisionTargetOneLog::where('contract', '=', true)->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內開單', 'bitcoin', 'aqua', '/admin/crypto/binance/one/supervision/onelog', $count);
                    $column->append($infoBox->render());
                });

                $row->column(2, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoSupervisionTargetOneLog::where('contract', '=', true)->where('order_status', '=', 'CANCELED')->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內銷單', 'bitcoin', 'yellow', '/admin/crypto/binance/one/supervision/onelog', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoSupervisionTargetOneLog::where('contract', '=', true)->where('stop_status', '=', 'OVER')->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內獲利', 'chevron-up', 'green', '/admin/crypto/binance/one/supervision/onelog', $count);
                    $column->append($infoBox->render());
                });

                $row->column(2, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoSupervisionTargetOneLog::where('contract', '=', true)->where('profit_status', '=', 'OVER')->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內虧損', 'chevron-down', 'red', '/admin/crypto/binance/one/supervision/onelog', $count);
                    $column->append($infoBox->render());
                });
            })
            ->row('插針1順勢開單-累計')
            ->row(function (Row $row) {

                $row->column(2, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    // $today = Carbon::today();
                    $count = CryptoSupervisionTargetOneLog::where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->where('created_at', '<', $hour24)->count();

                    $infoBox = new InfoBox('「24H前」在線單', 'bold', 'yellow', '/admin/crypto/binance/one/supervision/onelog', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoSupervisionTargetOneLog::where('contract', '=', true)->count();

                    $infoBox = new InfoBox('累計開單', 'bitcoin', 'aqua', '/admin/crypto/binance/one/supervision/onelog', $count);
                    $column->append($infoBox->render());
                });

                $row->column(2, function (Column $column) {
                    $count = CryptoSupervisionTargetOneLog::where('contract', '=', true)->where('order_status', '=', 'CANCELED')->count();

                    $infoBox = new InfoBox('累計銷單', 'chevron-up', 'yellow', '/admin/crypto/binance/one/supervision/onelog', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoSupervisionTargetOneLog::where('contract', '=', true)->where('stop_status', '=', 'OVER')->count();

                    $infoBox = new InfoBox('累計獲利', 'chevron-up', 'green', '/admin/crypto/binance/one/supervision/onelog', $count);
                    $column->append($infoBox->render());
                });

                $row->column(2, function (Column $column) {
                    $count = CryptoSupervisionTargetOneLog::where('contract', '=', true)->where('profit_status', '=', 'OVER')->count();
                    

                    $infoBox = new InfoBox('累計虧損', 'chevron-down', 'red', '/admin/crypto/binance/one/supervision/onelog', $count);
                    $column->append($infoBox->render());
                });
            });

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

    // 圓餅圖統計版本
    public function index2(Content $content)
    {
        $hour24 = Carbon::now()->subHours(24);// 24小時內
        $oneWeekAgo = Carbon::now()->subWeeks(1);// 一週前
        $oneMonthAgo = Carbon::now()->subMonths(1);// 一月前

        $H2_model = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('created_at', '>=', $hour24)->get();
        // $H2_open = (clone $H2_model)->count();
        $H2_run = (clone $H2_model)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->count();
        $H2_profit = (clone $H2_model)->where('stop_status', '=', 'OVER')->count();
        $H2_stop = (clone $H2_model)->where('profit_status', '=', 'OVER')->count();

        $W2_model = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('created_at', '>=', $oneWeekAgo);
        // $W2_open = (clone $W2_model)->count();
        $W2_run = (clone $W2_model)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->count();
        $W2_profit = (clone $W2_model)->where('stop_status', '=', 'OVER')->count();
        $W2_stop = (clone $W2_model)->where('profit_status', '=', 'OVER')->count();

        $M2_model = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('created_at', '>=', $oneMonthAgo);
        // $M2_open = (clone $M2_model)->count();
        $M2_run = (clone $M2_model)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->count();
        $M2_profit = (clone $M2_model)->where('stop_status', '=', 'OVER')->count();
        $M2_stop = (clone $M2_model)->where('profit_status', '=', 'OVER')->count();

        $A2_model = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->get();
        // $A2_open = (clone $A2_model)->count();
        $A2_run = (clone $A2_model)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->count();
        $A2_profit = (clone $A2_model)->where('stop_status', '=', 'OVER')->count();
        $A2_stop = (clone $A2_model)->where('profit_status', '=', 'OVER')->count();

        $pieChartData1 = [
            'title' => '',
            'labels' => ['運作', '獲利', '虧損'],
            'data' => [$H2_run, $H2_profit, $H2_stop],
            'backgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
            'hoverBackgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
        ];

        $pieChartData2 = [
            'title' => '',
            'labels' => ['運作', '獲利', '虧損'],
            'data' => [$W2_run, $W2_profit, $W2_stop],
            'backgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
            'hoverBackgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
        ];

        $pieChartData3 = [
            'title' => '',
            'labels' => ['運作', '獲利', '虧損'],
            'data' => [$M2_run, $M2_profit, $M2_stop],
            'backgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
            'hoverBackgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
        ];

        $pieChartData4 = [
            'title' => '',
            'labels' => ['運作', '獲利', '虧損'],
            'data' => [$A2_run, $A2_profit, $A2_stop],
            'backgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
            'hoverBackgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
        ];


        $H4_model = CryptoTargetLog::where('way', '=', '4')->where('contract', '=', true)->where('created_at', '>=', $hour24)->get();
        // $H4_open = (clone $H4_model)->count();
        $H4_run = (clone $H4_model)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->count();
        $H4_profit = (clone $H4_model)->where('stop_status', '=', 'OVER')->count();
        $H4_stop = (clone $H4_model)->where('profit_status', '=', 'OVER')->count();

        $W4_model = CryptoTargetLog::where('way', '=', '4')->where('contract', '=', true)->where('created_at', '>=', $oneWeekAgo);
        // $W4_open = (clone $W4_model)->count();
        $W4_run = (clone $W4_model)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->count();
        $W4_profit = (clone $W4_model)->where('stop_status', '=', 'OVER')->count();
        $W4_stop = (clone $W4_model)->where('profit_status', '=', 'OVER')->count();

        $M4_model = CryptoTargetLog::where('way', '=', '4')->where('contract', '=', true)->where('created_at', '>=', $oneMonthAgo);
        // $M4_open = (clone $M4_model)->count();
        $M4_run = (clone $M4_model)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->count();
        $M4_profit = (clone $M4_model)->where('stop_status', '=', 'OVER')->count();
        $M4_stop = (clone $M4_model)->where('profit_status', '=', 'OVER')->count();

        $A4_model = CryptoTargetLog::where('way', '=', '4')->where('contract', '=', true)->get();
        // $A4_open = (clone $A4_model)->count();
        $A4_run = (clone $A4_model)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->count();
        $A4_profit = (clone $A4_model)->where('stop_status', '=', 'OVER')->count();
        $A4_stop = (clone $A4_model)->where('profit_status', '=', 'OVER')->count();

        $pieChartData5 = [
            'title' => '',
            'labels' => ['運作', '獲利', '虧損'],
            'data' => [$H4_run, $H4_profit, $H4_stop],
            'backgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
            'hoverBackgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
        ];

        $pieChartData6 = [
            'title' => '',
            'labels' => ['運作', '獲利', '虧損'],
            'data' => [$W4_run, $W4_profit, $W4_stop],
            'backgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
            'hoverBackgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
        ];

        $pieChartData7 = [
            'title' => '',
            'labels' => ['運作', '獲利', '虧損'],
            'data' => [$M4_run, $M4_profit, $M4_stop],
            'backgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
            'hoverBackgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
        ];

        $pieChartData8 = [
            'title' => '',
            'labels' => ['運作', '獲利', '虧損'],
            'data' => [$A4_run, $A4_profit, $A4_stop],
            'backgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
            'hoverBackgroundColor' => ['#FFCE56', '#02C874', '#FF6384'],
        ];
        return $content
        ->title(__('menu.dashboard.title'))
        ->description('Description...')
        ->row(view('chart.pie', compact('pieChartData1', 'pieChartData2', 'pieChartData3', 'pieChartData4', 'pieChartData5', 'pieChartData6', 'pieChartData7', 'pieChartData8')));
    }

    // 區塊統計版本
    public function index(Content $content)
    {
        return $content
            ->title(__('menu.dashboard.title'))
            ->description('Description...')
            // ->row(Dashboard::title())
            ->row('策略二')
            ->row(function (Row $row) {

                $row->column(2, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('「24H內」在線單', 'bold', 'yellow', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                    // default（默認）: 默認主題，可能是一個簡潔的白色或淺色調主題。
                    // dark（暗黑）: 深色主題，通常背景是黑色或深色調，適合在低光環境下使用或者對於喜歡深色介面的用戶。
                    // blue（藍色）: 藍色主題，整體風格以藍色為主調。
                    // green（綠色）: 綠色主題，整體風格以綠色為主調。
                    // red（紅色）: 紅色主題，整體風格以紅色為主調。
                    // yellow（黃色）: 黃色主題，整體風格以黃色為主調。
                    // purple（紫色）: 紫色主題，整體風格以紫色為主調。
                });

                $row->column(3, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內開單', 'bitcoin', 'aqua', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(2, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('order_status', '=', 'CANCELED')->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內銷單', 'bitcoin', 'yellow', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('stop_status', '=', 'OVER')->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內獲利', 'chevron-up', 'green', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(2, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('profit_status', '=', 'OVER')->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內虧損', 'chevron-down', 'red', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });
            })
            ->row('策略二-累計')
            ->row(function (Row $row) {

                $row->column(2, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    // $today = Carbon::today();
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->where('created_at', '<', $hour24)->count();

                    $infoBox = new InfoBox('「24H前」在線單', 'bold', 'yellow', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->count();

                    $infoBox = new InfoBox('累計開單', 'bitcoin', 'aqua', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(2, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('order_status', '=', 'CANCELED')->count();

                    $infoBox = new InfoBox('累計銷單', 'chevron-up', 'yellow', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('stop_status', '=', 'OVER')->count();

                    $infoBox = new InfoBox('累計獲利', 'chevron-up', 'green', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(2, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('profit_status', '=', 'OVER')->count();
                    

                    $infoBox = new InfoBox('累計虧損', 'chevron-down', 'red', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });
            })

            ->row('補倉')
            ->row(function (Row $row) {

                $row->column(3, function (Column $column) {
                    // $hour24 = Carbon::now()->subHours(24);
                    // $count = CryptoTargetLog::where('way', '=', '4')->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->where('created_at', '<', $hour24)->count();
                    $count = CryptoTargetLog::where('way', '=', '12')->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->count();

                    $infoBox = new InfoBox('在線粽合補單', 'bold', 'yellow', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '12')->where('contract', '=', true)->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內開單', 'bitcoin', 'aqua', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '12')->where('contract', '=', true)->where('stop_status', '=', 'OVER')->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內獲利', 'chevron-up', 'green', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '12')->where('contract', '=', true)->where('profit_status', '=', 'OVER')->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內虧損', 'chevron-down', 'red', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });
            })
            ->row('補倉-累計(第一次)')
            ->row(function (Row $row) {

                $row->column(3, function (Column $column) {
                    // $hour24 = Carbon::now()->subHours(24);
                    // $count = CryptoTargetLog::where('way', '=', '4')->where('round', '=', '2')->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->where('created_at', '>=', $hour24)->count();
                    $count = CryptoTargetLog::where('way', '=', '12')->where('round', '=', '2')->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->count();

                    $infoBox = new InfoBox('在線第一次補單', 'bold', 'yellow', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '12')->where('round', '=', '2')->where('contract', '=', true)->count();

                    $infoBox = new InfoBox('累計開單', 'bitcoin', 'aqua', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '12')->where('round', '=', '2')->where('contract', '=', true)->where('stop_status', '=', 'OVER')->count();

                    $infoBox = new InfoBox('累計獲利', 'chevron-up', 'green', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '12')->where('round', '=', '2')->where('contract', '=', true)->where('profit_status', '=', 'OVER')->count();

                    $infoBox = new InfoBox('累計虧損', 'chevron-down', 'red', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });
            })
            ->row('補倉-累計(第二次)')
            ->row(function (Row $row) {

                $row->column(3, function (Column $column) {
                    // $hour24 = Carbon::now()->subHours(24);
                    // $count = CryptoTargetLog::where('way', '=', '4')->where('round', '=', '3')->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->where('created_at', '>=', $hour24)->count();
                    $count = CryptoTargetLog::where('way', '=', '12')->where('round', '=', '3')->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->count();

                    $infoBox = new InfoBox('在線第二次補單', 'bold', 'yellow', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '12')->where('round', '=', '3')->where('contract', '=', true)->count();

                    $infoBox = new InfoBox('累計開單', 'bitcoin', 'aqua', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '12')->where('round', '=', '3')->where('contract', '=', true)->where('stop_status', '=', 'OVER')->count();

                    $infoBox = new InfoBox('累計獲利', 'chevron-up', 'green', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '12')->where('round', '=', '3')->where('contract', '=', true)->where('profit_status', '=', 'OVER')->count();

                    $infoBox = new InfoBox('累計虧損', 'chevron-down', 'red', '/admin/crypto/binance/one/twologs', $count);
                    $column->append($infoBox->render());
                });
            });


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
