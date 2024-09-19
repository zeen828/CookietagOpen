<?php

namespace App\Admin\Controllers\Crypto;

use App\Models\Crypto\CryptoScrollTargetOne;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
// 自訂幣安api
use App\Libraries\Binance\JustinUSDTStrategy;

class BinanceCryptoScrollTargetOne extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'CryptoScrollTargetOne';

    protected $parameter_arr = [
        'side' => [
            'PAUSE' => '暫停',
            'BUY' => '做多',
            'SELL' => '做空',
        ],
        'margintype' => [
            'ISOLATED' => '逐倉',
            'CROSSED' => '全倉',
        ],
    ];

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new CryptoScrollTargetOne());

        $grid->column('id', __('Id'));
        $grid->column('symbol', '幣種');
        $grid->column('scroll', '次數');
        // $grid->column('round', '回合');
        $grid->column('side', __('Side'))->using($this->parameter_arr['side']);
        $grid->column('price_start', __('Price start'));
        $grid->column('price_end', __('Price end'));
        // $grid->column('price_revise', __('Price revise'));
        // $grid->column('margintype', __('field.crypto_target.margintype'))->using($this->parameter_arr['margintype']);
        // $grid->column('leverage', __('field.crypto_target.leverage'));
        // $grid->column('leverage_scroll', __('Leverage scroll'));
        $grid->column('value', __('field.crypto_target.value'));
        $grid->column('profit', __('field.crypto_target.profit'));
        $grid->column('stop', __('field.crypto_target.stop'));
        // $grid->column('strategy', __('field.crypto_target.strategy'));
        $grid->column('status', __('field.status'))->bool();
        // $grid->column('created_at', __('field.created_at'));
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
        $show = new Show(CryptoScrollTargetOne::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('symbol', '幣種');
        $show->field('scroll', '次數');
        $show->field('round', '回合');
        $show->field('side', __('Side'));
        $show->field('price_start', __('Price start'));
        $show->field('price_end', __('Price end'));
        $show->field('price_revise', __('Price revise'));
        $show->field('margintype', __('field.crypto_target.margintype'));
        // $show->field('leverage', __('field.crypto_target.leverage'));
        // $show->field('leverage_scroll', __('Leverage scroll'));
        $show->field('value', __('field.crypto_target.value'));
        $show->field('profit', __('field.crypto_target.profit'));
        $show->field('stop', __('field.crypto_target.stop'));
        $show->field('strategy', __('field.crypto_target.strategy'));
        $show->field('status', __('field.status'));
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
        $symbol_options = [];
        $JUS = new JustinUSDTStrategy();
        $symbols = $JUS->getUsdtSymbolsInfo();
        if ( count($symbols) >= 1 ) {
            foreach ( $symbols as $key=>$val ) {
                $symbol_options[$val['symbol']] = $val['symbol'];
            }    
        }
        // print_r($symbols);

        $form = new Form(new CryptoScrollTargetOne());

        $form->select('symbol', '幣種')->options($symbol_options)->help('交易對代號');
        $form->text('scroll', '次數')->default(1)->help('目標滾倉次數');
        // $form->text('round', '回合')->default(1)->help('紀錄任務目前執行回合');
        $form->radio('side', __('Side'))->default('PAUSE')->options($this->parameter_arr['side'])->help('開單方向');
        $form->text('price_start', __('Price start'))->help('開始價錢');
        $form->text('price_end', __('Price end'))->help('結束價錢');
        $form->text('price_revise', __('Price revise'))->help('價錢誤差');
        $form->radio('margintype', __('field.crypto_target.margintype'))->default('ISOLATED')->options($this->parameter_arr['margintype'])->help('保證金模式');
        // $form->text('leverage', __('field.crypto_target.leverage'))->default(10)->help('槓桿倍數策略10X');
        // $form->text('leverage_scroll', __('Leverage scroll'))->default(1)->help('槓桿每滾倉一次扣除倍數');
        $form->text('value', __('field.crypto_target.value'))->default(15)->help('開第一倉成本');
        $form->text('profit', __('field.crypto_target.profit'))->default(15)->help('15代表本金的15%');
        $form->text('stop', __('field.crypto_target.stop'))->default(150)->help('150代表本金的150%，超過100就是全部');

        $form->embeds('strategy', __('field.crypto_target.strategy'), function ($form) {
            $form->embeds('leverage', '槓桿', function ($form) {
                $form->text('0', '一倉')->rules('required')->default(5)->help('[第一倉]槓桿');
                $form->text('1', '二倉')->rules('required')->default(5)->help('[第二倉]槓桿');
                $form->text('2', '三倉')->rules('required')->default(5)->help('[第三倉]槓桿');
                $form->text('3', '四倉')->rules('required')->default(5)->help('[第四倉]槓桿');
                $form->text('4', '五倉')->rules('required')->default(5)->help('[第五倉]槓桿');
            });
        });

        $form->switch('status', __('field.status'));

        return $form;
    }
}
