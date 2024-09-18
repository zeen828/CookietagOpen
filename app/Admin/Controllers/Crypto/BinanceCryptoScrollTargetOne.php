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

        $form->select('symbol', '幣種')->options($symbol_options);
        $form->text('scroll', '次數')->default(1);
        $form->text('round', '回合')->default(1);
        $form->radio('side', __('Side'))->default('PAUSE')->options($this->parameter_arr['side']);
        $form->text('price_start', __('Price start'));
        $form->text('price_end', __('Price end'));
        $form->text('price_revise', __('Price revise'));
        $form->radio('margintype', __('field.crypto_target.margintype'))->default('ISOLATED')->options($this->parameter_arr['margintype']);
        // $form->text('leverage', __('field.crypto_target.leverage'))->default(10);
        // $form->text('leverage_scroll', __('Leverage scroll'))->default(1);
        $form->text('profit', __('field.crypto_target.profit'))->default(15);
        $form->text('stop', __('field.crypto_target.stop'))->default(25);

        $form->embeds('strategy', __('field.crypto_target.strategy'), function ($form) {
            $form->embeds('leverage', '槓桿', function ($form) {
                $form->text('0', '一倉')->rules('required')->default(5)->help('[成交量]最小限制');
                $form->text('1', '二倉')->rules('required')->default(5)->help('[成交量]最小限制');
                $form->text('2', '三倉')->rules('required')->default(5)->help('[成交量]最小限制');
                $form->text('3', '四倉')->rules('required')->default(5)->help('[成交量]最小限制');
                $form->text('4', '五倉')->rules('required')->default(5)->help('[成交量]最小限制');
            });
        });

        $form->switch('status', __('field.status'));

        return $form;
    }
}
