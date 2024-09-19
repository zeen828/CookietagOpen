<?php

namespace App\Admin\Controllers\Crypto;

use App\Models\Crypto\CryptoScrollOneLog;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class BinanceCryptoScrollOneLog extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'CryptoScrollOneLog';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new CryptoScrollOneLog());

        $grid->column('id', __('Id'));
        $grid->column('target_id', __('Target id'));
        $grid->column('symbol', __('Symbol'));
        $grid->column('side', __('Side'));
        $grid->column('scroll', __('Scroll'));
        $grid->column('round', __('Round'));
        $grid->column('margintype', __('Margintype'));
        $grid->column('leverage', __('Leverage'));
        $grid->column('value', __('Value'));
        $grid->column('quantity', __('Quantity'));
        $grid->column('price', __('Price'));
        $grid->column('profit', __('Profit'));
        $grid->column('stop', __('Stop'));
        $grid->column('contract', __('Contract'));
        $grid->column('order_data', __('Order data'));
        $grid->column('order_response', __('Order response'));
        $grid->column('order_id', __('Order id'));
        $grid->column('order_status', __('Order status'));
        $grid->column('profit_data', __('Profit data'));
        $grid->column('profit_response', __('Profit response'));
        $grid->column('profit_id', __('Profit id'));
        $grid->column('profit_status', __('Profit status'));
        $grid->column('stop_data', __('Stop data'));
        $grid->column('stop_response', __('Stop response'));
        $grid->column('stop_id', __('Stop id'));
        $grid->column('stop_status', __('Stop status'));
        $grid->column('settlement', __('Settlement'));
        $grid->column('remark', __('Remark'));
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
        $show = new Show(CryptoScrollOneLog::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('target_id', __('Target id'));
        $show->field('symbol', __('Symbol'));
        $show->field('side', __('Side'));
        $show->field('scroll', __('Scroll'));
        $show->field('round', __('Round'));
        $show->field('margintype', __('Margintype'));
        $show->field('leverage', __('Leverage'));
        $show->field('value', __('Value'));
        $show->field('quantity', __('Quantity'));
        $show->field('price', __('Price'));
        $show->field('profit', __('Profit'));
        $show->field('stop', __('Stop'));
        $show->field('contract', __('Contract'));
        $show->field('order_data', __('Order data'));
        $show->field('order_response', __('Order response'));
        $show->field('order_id', __('Order id'));
        $show->field('order_status', __('Order status'));
        $show->field('profit_data', __('Profit data'));
        $show->field('profit_response', __('Profit response'));
        $show->field('profit_id', __('Profit id'));
        $show->field('profit_status', __('Profit status'));
        $show->field('stop_data', __('Stop data'));
        $show->field('stop_response', __('Stop response'));
        $show->field('stop_id', __('Stop id'));
        $show->field('stop_status', __('Stop status'));
        $show->field('settlement', __('Settlement'));
        $show->field('remark', __('Remark'));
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
        $form = new Form(new CryptoScrollOneLog());

        $form->number('target_id', __('Target id'));
        $form->text('symbol', __('Symbol'));
        $form->text('side', __('Side'))->default('PAUSE');
        $form->switch('scroll', __('Scroll'))->default(1);
        $form->switch('round', __('Round'))->default(1);
        $form->text('margintype', __('Margintype'))->default('ISOLATED');
        $form->switch('leverage', __('Leverage'))->default(10);
        $form->number('value', __('Value'))->default(10);
        $form->number('quantity', __('Quantity'));
        $form->text('price', __('Price'));
        $form->number('profit', __('Profit'))->default(200);
        $form->number('stop', __('Stop'))->default(70);
        $form->switch('contract', __('Contract'));
        $form->textarea('order_data', __('Order data'));
        $form->textarea('order_response', __('Order response'));
        $form->text('order_id', __('Order id'));
        $form->text('order_status', __('Order status'))->default('READY');
        $form->textarea('profit_data', __('Profit data'));
        $form->textarea('profit_response', __('Profit response'));
        $form->text('profit_id', __('Profit id'));
        $form->text('profit_status', __('Profit status'))->default('READY');
        $form->textarea('stop_data', __('Stop data'));
        $form->textarea('stop_response', __('Stop response'));
        $form->text('stop_id', __('Stop id'));
        $form->text('stop_status', __('Stop status'))->default('READY');
        $form->text('settlement', __('Settlement'));
        $form->text('remark', __('Remark'));

        return $form;
    }
}
