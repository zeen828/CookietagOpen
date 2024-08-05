<?php

namespace App\Admin\Controllers\Crypto;

use App\Models\Crypto\CryptoSupervisionOne;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class BinanceCryptoSupervisionOne extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'CryptoSupervisionOne';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new CryptoSupervisionOne());

        $grid->column('id', __('Id'));
        $grid->column('symbol', __('Symbol'));
        $grid->column('undulation', __('Undulation'));
        $grid->column('k_refer', __('K refer'));
        $grid->column('k_target', __('K target'));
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
        $show->field('undulation', __('Undulation'));
        $show->field('k_refer', __('K refer'));
        $show->field('k_target', __('K target'));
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
        $form->number('undulation', __('Undulation'))->default(20);
        $form->number('k_refer', __('K refer'))->default(10);
        $form->number('k_target', __('K target'))->default(3);
        $form->switch('status', __('Status'));

        return $form;
    }
}
