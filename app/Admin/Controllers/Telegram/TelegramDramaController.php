<?php

namespace App\Admin\Controllers\Telegram;

use App\Models\Telegram\TelegramDrama;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class TelegramDramaController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'TelegramDrama';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new TelegramDrama());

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

        $grid->column('id', __('field.id'));
        $grid->column('trigger', __('Trigger'));
        $grid->column('title', __('Title'));
        $grid->column('actor_count', __('Actor count'));
        $grid->column('status', __('field.status'));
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
        $show = new Show(TelegramDrama::findOrFail($id));

        $show->field('id', __('field.id'));
        $show->field('trigger', __('Trigger'));
        $show->field('title', __('Title'));
        $show->field('actor_count', __('Actor count'));
        $show->field('status', __('field.status'));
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
        $form = new Form(new TelegramDrama());

        $form->text('trigger', __('Trigger'))->default('other');
        $form->text('title', __('Title'));
        $form->switch('actor_count', __('Actor count'))->default(1);
        $form->switch('status', __('field.status'));

        return $form;
    }
}
