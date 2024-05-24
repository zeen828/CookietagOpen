<?php

namespace App\Admin\Controllers\Crypto;

use App\Models\Crypto\CryptoTargetTwo;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class BinanceCryptoTargetTwo extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'CryptoTargetTwo';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new CryptoTargetTwo());

        $grid->column('id', __('Id'));
        $grid->column('title', __('Title'));
        $grid->column('symbol', __('Symbol'));
        $grid->column('margintype', __('Margintype'));
        $grid->column('leverage', __('Leverage'));
        $grid->column('value', __('Value'));
        $grid->column('strategy', __('Strategy'));
        $grid->column('profit', __('Profit'));
        $grid->column('stop', __('Stop'));
        $grid->column('target_start_time', __('Target start time'));
        $grid->column('target_end_time', __('Target end time'));
        $grid->column('minutes_before', __('Minutes before'));
        $grid->column('start_time', __('Start time'));
        $grid->column('end_time', __('End time'));
        $grid->column('status', __('Status'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));
        $grid->column('deleted_at', __('Deleted at'));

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
        $show = new Show(CryptoTargetTwo::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('title', __('Title'));
        $show->field('symbol', __('Symbol'));
        $show->field('margintype', __('Margintype'));
        $show->field('leverage', __('Leverage'));
        $show->field('value', __('Value'));
        $show->field('strategy', __('Strategy'));
        $show->field('profit', __('Profit'));
        $show->field('stop', __('Stop'));
        $show->field('target_start_time', __('Target start time'));
        $show->field('target_end_time', __('Target end time'));
        $show->field('minutes_before', __('Minutes before'));
        $show->field('start_time', __('Start time'));
        $show->field('end_time', __('End time'));
        $show->field('status', __('Status'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));
        $show->field('deleted_at', __('Deleted at'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new CryptoTargetTwo());

        $form->text('title', __('Title'));
        $form->text('symbol', __('Symbol'));
        $form->text('margintype', __('Margintype'))->default('ISOLATED');
        $form->switch('leverage', __('Leverage'))->default(10);
        $form->number('value', __('Value'))->default(10);
        $form->text('strategy', __('Strategy'));
        $form->number('profit', __('Profit'))->default(200);
        $form->number('stop', __('Stop'))->default(70);
        $form->time('target_start_time', __('Target start time'))->default(date('H:i:s'));
        $form->time('target_end_time', __('Target end time'))->default(date('H:i:s'));
        $form->number('minutes_before', __('Minutes before'));
        $form->time('start_time', __('Start time'))->default(date('H:i:s'));
        $form->time('end_time', __('End time'))->default(date('H:i:s'));
        $form->switch('status', __('Status'));

        return $form;
    }
}
