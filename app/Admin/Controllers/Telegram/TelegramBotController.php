<?php

namespace App\Admin\Controllers\Telegram;

use App\Models\Telegram\TelegramBot;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class TelegramBotController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'TelegramBot';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new TelegramBot());

        // $grid->disableCreateButton();// 隱藏新增按鈕
        $grid->disableBatchActions();// 隱藏批量操作
        $grid->disableFilter();// 隱藏選擇器
        $grid->disableColumnSelector();// 隱藏欄位選擇
        $grid->disableExport();// 隱藏匯出
        // $grid->disableActions();// 隱藏動作
        $grid->actions(function (Grid\Displayers\Actions $actions) {
            $actions->disableView();
            // $actions->disableEdit();
            $actions->disableDelete();
        });

        $grid->column('id', __('Id'));
        $grid->column('nick', __('Nick'));
        $grid->column('name', __('Name'));
        // $grid->column('token', __('Token'));
        $grid->column('actor', __('Actor'))->bool();
        $grid->column('status', __('Status'))->bool();
        $grid->column('created_at', __('Created at'));
        // $grid->column('updated_at', __('Updated at'));
        // $grid->column('deleted_at', __('Deleted at'));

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
        $show = new Show(TelegramBot::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('nick', __('Nick'));
        $show->field('name', __('Name'));
        $show->field('token', __('Token'));
        $show->field('actor', __('Actor'));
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
        $form = new Form(new TelegramBot());

        $form->text('nick', __('Nick'));
        $form->text('name', __('Name'));
        $form->text('token', __('Token'));
        $form->switch('actor', __('Actor'));
        $form->switch('status', __('Status'));

        return $form;
    }
}
