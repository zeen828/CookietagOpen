<?php

namespace App\Admin\Controllers\Telegram;

use App\Models\Telegram\TelegramDramaMessage;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class TelegramDramaMessageController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'TelegramDramaMessage';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new TelegramDramaMessage());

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
        $grid->column('drama_id', __('Drama id'));
        $grid->column('output', __('Output'));
        $grid->column('title', __('Title'));
        $grid->column('message', __('Message'));
        $grid->column('actor', __('Actor'));
        $grid->column('sort', __('Sort'));
        $grid->column('poll', __('Poll'));
        $grid->column('line', __('Line'));
        $grid->column('file', __('File'));
        $grid->column('button', __('Button'));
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
        $show = new Show(TelegramDramaMessage::findOrFail($id));

        $show->field('id', __('field.id'));
        $show->field('drama_id', __('Drama id'));
        $show->field('output', __('Output'));
        $show->field('title', __('Title'));
        $show->field('message', __('Message'));
        $show->field('actor', __('Actor'));
        $show->field('sort', __('Sort'));
        $show->field('poll', __('Poll'));
        $show->field('line', __('Line'));
        $show->field('file', __('File'));
        $show->field('button', __('Button'));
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
        $form = new Form(new TelegramDramaMessage());

        $form->number('drama_id', __('Drama id'));
        $form->text('output', __('Output'))->default('message');
        $form->text('title', __('Title'));
        $form->textarea('message', __('Message'));
        $form->switch('actor', __('Actor'))->default(1);
        $form->switch('sort', __('Sort'))->default(1);
        $form->textarea('poll', __('Poll'));
        $form->textarea('line', __('Line'));
        $form->textarea('file', __('File'));
        $form->textarea('button', __('Button'));
        $form->switch('status', __('field.status'));

        return $form;
    }
}
