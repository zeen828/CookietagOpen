<?php

namespace App\Admin\Controllers\Crypto;

use App\Models\Crypto\CryptoTargetLog;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
// 表格
use Encore\Admin\Widgets\Table;

class BinanceCryptoTargetLog extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'CryptoTargetLog';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new CryptoTargetLog());
        $grid->model()->orderBy('id', 'desc');

        $grid->column('id', __('Id'));
        $grid->column('target_id', __('Target id'));
        $grid->column('crypto', __('Crypto'));
        $grid->column('quantity', __('Quantity'));
        $grid->column('cdr', __('Cdr'));
        $grid->column('price', __('Price'));
        $grid->column('day_high', __('Day high'));
        $grid->column('day_low', __('Day low'));
        $grid->column('year_high', __('Year high'));
        $grid->column('year_low', __('Year low'));
        $grid->column('one_val', __('One val'));
        $grid->column('one_term', __('One term'));
        $grid->column('two_val', __('Two val'));
        $grid->column('two_term', __('Two term'));
        $grid->column('three_val', __('Three val'));
        $grid->column('three_term', __('Three term'));
        $grid->column('contract', __('Contract'));
        // $grid->column('order_data', __('Order data'));
        // $grid->column('order_response', __('Order response'));
        // $grid->column('profit_data', __('Profit data'));
        // $grid->column('profit_response', __('Profit response'));
        // $grid->column('stop_data', __('Stop data'));
        // $grid->column('stop_response', __('Stop response'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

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
        $show = new Show(CryptoTargetLog::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('target_id', __('Target id'));
        $show->field('crypto', __('Crypto'));
        $show->field('quantity', __('Quantity'));
        $show->field('cdr', __('Cdr'));
        $show->field('price', __('Price'));
        $show->field('day_high', __('Day high'));
        $show->field('day_low', __('Day low'));
        $show->field('year_high', __('Year high'));
        $show->field('year_low', __('Year low'));
        $show->field('one_val', __('One val'));
        $show->field('one_term', __('One term'));
        $show->field('two_val', __('Two val'));
        $show->field('two_term', __('Two term'));
        $show->field('three_val', __('Three val'));
        $show->field('three_term', __('Three term'));
        $show->field('contract', __('Contract'));
        $show->field('order_data', __('Order data'));
        $show->field('order_response', __('Order response'));
        $show->field('profit_data', __('Profit data'));
        $show->field('profit_response', __('Profit response'));
        $show->field('stop_data', __('Stop data'));
        $show->field('stop_response', __('Stop response'));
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
        $form = new Form(new CryptoTargetLog());

        $form->number('target_id', __('Target id'));
        // $form->text('crypto', __('Crypto'));
        $form->text('crypto', __('Crypto'))->required()->help('這要參考幣安交易對(Ex:BTCUSDT,ETHUSDT,SOLUSDT)');
        $form->number('quantity', __('Quantity'));
        $form->decimal('cdr', __('Cdr'))->default(0.000);
        $form->decimal('price', __('Price'))->default(0.00000000);
        $form->decimal('day_high', __('Day high'))->default(0.00000000);
        $form->decimal('day_low', __('Day low'))->default(0.00000000);
        $form->decimal('year_high', __('Year high'))->default(0.00000000);
        $form->decimal('year_low', __('Year low'))->default(0.00000000);
        $form->decimal('one_val', __('One val'))->default(0.00000000);
        $form->switch('one_term', __('One term'));
        $form->decimal('two_val', __('Two val'))->default(0.00000000);
        $form->switch('two_term', __('Two term'));
        $form->decimal('three_val', __('Three val'))->default(0.00000000);
        $form->switch('three_term', __('Three term'));
        $form->switch('contract', __('Contract'));
        $form->textarea('order_data', __('Order data'));
        $form->textarea('order_response', __('Order response'));
        $form->textarea('profit_data', __('Profit data'));
        $form->textarea('profit_response', __('Profit response'));
        $form->textarea('stop_data', __('Stop data'));
        $form->textarea('stop_response', __('Stop response'));

        return $form;
    }
}
