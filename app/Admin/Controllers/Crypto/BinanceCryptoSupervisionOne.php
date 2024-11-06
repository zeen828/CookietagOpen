<?php

namespace App\Admin\Controllers\Crypto;

use App\Models\Crypto\CryptoSupervisionOne;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

// 表格
use Encore\Admin\Widgets\InfoBox;
// 自訂幣安api
use App\Libraries\Binance\JustinUSDTStrategy;

class BinanceCryptoSupervisionOne extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'CryptoSupervisionOne';

    protected $parameter_arr = [
        'status' => [
            0 => '關閉',
            1 => '開啟',
        ],
    ];

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new CryptoSupervisionOne());

        $grid->header(function ($query) {
            // lib
            $JS = new JustinUSDTStrategy();// Lib創建

            // 抓餘額
            $data = $JS->getUsdtUserBalance();

            $infoBox = new InfoBox('餘額', 'bitcoin', 'aqua', '/admin/crypto/binance/supervision/one/logs', $data['asset'] . ':' . $data['balance']);
            return $infoBox->render();
        });

        // 快選
        // $grid->selector(function (Grid\Tools\Selector $selector) {
        //     $selector->select('status', '狀態', $this->parameter_arr['status']);
        // });

        $grid->column('id', __('Id'));
        $grid->column('symbol', __('Symbol'));
        $grid->column('trend', __('Trend'))->using([true => '<span class="label-success">順向</span>', false => '<span class="label-danger">逆向</span>']);
        $grid->column('goal', __('Goal'))->using(['POINT' => '點數', 'SCALE' => '比例']);
        $grid->column('point', __('Point'));
        $grid->column('scale', __('Scale'))->display(function ($scale) {
            return sprintf("%2.1f％", $scale / 10);
        });
        $grid->column('scale_buy', __('Scale Buy'))->display(function ($scale_buy) {
            return sprintf("%2.1f％", $scale_buy / 10);
        });
        $grid->column('scale_sell', __('Scale Sell'))->display(function ($scale_sell) {
            return sprintf("%2.1f％", $scale_sell / 10);
        });
        // $grid->column('k_refer', __('K refer'));
        // $grid->column('k_target', __('K target'));
        $grid->column('side', __('Side'));
        $grid->column('leverage', __('field.crypto_target.leverage'))->display(function ($leverage) {
            return $leverage . ' X';
        });
        $grid->column('value', __('field.crypto_target_log.value'));
        $grid->column('profit', __('field.crypto_target.profit'))->display(function ($profit) {
            return $profit . '％';
        });
        $grid->column('stop', __('field.crypto_target.stop'))->display(function ($stop) {
            return $stop . '％';
        });
        $grid->column('status', __('field.status'))->bool();
        // $grid->column('created_at', __('Created at'));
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
        $show = new Show(CryptoSupervisionOne::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('symbol', __('Symbol'));
        $show->field('trend', __('Trend'));
        $show->field('goal', __('Goal'));
        $show->field('point', __('Point'));
        $show->field('scale', __('Scale'));
        $show->field('scale_buy', __('Scale Buy'));
        $show->field('scale_sell', __('Scale Sell'));
        $show->field('k_refer', __('K refer'));
        $show->field('k_target', __('K target'));
        $show->field('side', __('Side'));
        $show->field('leverage', __('field.crypto_target.leverage'));
        $show->field('value', __('Value'));
        $show->field('profit', __('field.crypto_target.profit'));
        $show->field('stop', __('field.crypto_target.stop'));
        $show->field('status', __('Status'));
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
        $form = new Form(new CryptoSupervisionOne());

        $form->text('symbol', __('Symbol'));
        $form->radio('trend', __('Trend'))->options([true => '順向開單', false => '逆向開單']);
        $form->radio('goal', __('Goal'))->options(['POINT' => '點數', 'SCALE' => '比例'])->default('SCALE')
        ->when('POINT', function (Form $form) { 
            $form->text('point', __('Point'))->default(0)->help('最高最低價差大於point及通知');
        })
        ->when('SCALE', function (Form $form) { 
            $form->number('scale', __('Scale'))->default(30)->help('最高最低大於收盤價指定%數及通知,10代表收盤價的10%');
            $form->number('scale_buy', __('Scale Buy'))->default(20)->help('最高最低大於收盤價指定%數及通知,10代表收盤價的10%');
            $form->number('scale_sell', __('Scale Sell'))->default(20)->help('最高最低大於收盤價指定%數及通知,10代表收盤價的10%');
        });
        $form->radio('k_refer', __('K refer'))->options(['1m'=>'一分鐘K','5m'=>'五分鐘K','30m'=>'三十分鐘K','1h'=>'一小時K','1d'=>'一日K'])->default('1m')->help('參考K線資料');
        $form->number('k_target', __('K target'))->default(5)->help('參考K線資料筆數');
        $form->radio('side', __('Side'))->options(['PAUSE' => '暫停', 'ALL'=> '多空', 'BUY'=> '做多', 'SELL'=> '做空'])->default('PAUSE');
        $form->number('leverage', __('field.crypto_target.leverage'))->default(10)->help('槓桿倍數策略10X');
        $form->number('value', __('Value'))->default(10);
        $form->text('profit', __('field.crypto_target.profit'))->default(20)->rules('max:4')->help('20代表20%，[補倉]止盈');
        $form->text('stop', __('field.crypto_target.stop'))->default(70)->rules('max:4')->help('70代表70%，[策略一]、[策略二]、[補倉]止損');
        $form->switch('status', __('Status'));

        return $form;
    }
}
