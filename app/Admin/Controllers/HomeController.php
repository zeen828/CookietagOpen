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
// Redis
use Illuminate\Support\Facades\Cache;
// 時間
use Carbon\Carbon;

class HomeController extends Controller
{

    public function index(Content $content)
    {
        return $content
            ->title(__('menu.dashboard.title'))
            ->description('Description...')
            // ->row(Dashboard::title())
            ->row('策略二')
            ->row(function (Row $row) {

                $row->column(3, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->where('created_at', '<', $hour24)->count();

                    $infoBox = new InfoBox('「24H前」舊單', 'bold', 'yellow', '/admin/crypto/binance/twologs', $count);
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

                    $infoBox = new InfoBox('24H內開單', 'bitcoin', 'aqua', '/admin/crypto/binance/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('profit_status', '=', 'FILLED')->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內獲利', 'chevron-up', 'green', '/admin/crypto/binance/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('stop_status', '=', 'FILLED')->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內虧損', 'chevron-down', 'red', '/admin/crypto/binance/twologs', $count);
                    $column->append($infoBox->render());
                });
            })
            ->row('策略二-累計')
            ->row(function (Row $row) {

                $row->column(3, function (Column $column) {
                    $today = Carbon::today();
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->where('created_at', '>=', $today)->count();

                    $infoBox = new InfoBox('「今日」開單', 'bold', 'yellow', '/admin/crypto/binance/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->count();

                    $infoBox = new InfoBox('累計開單', 'bitcoin', 'aqua', '/admin/crypto/binance/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('stop_status', '=', 'OVER')->count();

                    $infoBox = new InfoBox('累計獲利', 'chevron-up', 'green', '/admin/crypto/binance/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '2')->where('contract', '=', true)->where('profit_status', '=', 'OVER')->count();
                    

                    $infoBox = new InfoBox('累計虧損', 'chevron-down', 'red', '/admin/crypto/binance/twologs', $count);
                    $column->append($infoBox->render());
                });
            })

            ->row('補倉')
            ->row(function (Row $row) {

                $row->column(3, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '4')->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->where('created_at', '<', $hour24)->count();

                    $infoBox = new InfoBox('「24H前」舊單', 'bold', 'yellow', '/admin/crypto/binance/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '4')->where('contract', '=', true)->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內開單', 'bitcoin', 'aqua', '/admin/crypto/binance/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '4')->where('contract', '=', true)->where('profit_status', '=', 'FILLED')->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內獲利', 'chevron-up', 'green', '/admin/crypto/binance/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $hour24 = Carbon::now()->subHours(24);
                    $count = CryptoTargetLog::where('way', '=', '4')->where('contract', '=', true)->where('stop_status', '=', 'FILLED')->where('created_at', '>=', $hour24)->count();

                    $infoBox = new InfoBox('24H內虧損', 'chevron-down', 'red', '/admin/crypto/binance/twologs', $count);
                    $column->append($infoBox->render());
                });
            })
            ->row('補倉-累計')
            ->row(function (Row $row) {

                $row->column(3, function (Column $column) {
                    $today = Carbon::today();
                    $count = CryptoTargetLog::where('way', '=', '4')->where('contract', '=', true)->where('profit_status', '=', 'NEW')->where('stop_status', '=', 'NEW')->where('created_at', '>=', $today)->count();

                    $infoBox = new InfoBox('「今日」開單', 'bold', 'yellow', '/admin/crypto/binance/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '4')->where('contract', '=', true)->count();

                    $infoBox = new InfoBox('累計開單', 'bitcoin', 'aqua', '/admin/crypto/binance/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '4')->where('contract', '=', true)->where('stop_status', '=', 'OVER')->count();

                    $infoBox = new InfoBox('累計獲利', 'chevron-up', 'green', '/admin/crypto/binance/twologs', $count);
                    $column->append($infoBox->render());
                });

                $row->column(3, function (Column $column) {
                    $count = CryptoTargetLog::where('way', '=', '4')->where('contract', '=', true)->where('profit_status', '=', 'OVER')->count();

                    $infoBox = new InfoBox('累計虧損', 'chevron-down', 'red', '/admin/crypto/binance/twologs', $count);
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
