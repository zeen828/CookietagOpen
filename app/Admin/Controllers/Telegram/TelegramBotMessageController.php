<?php

namespace App\Admin\Controllers\Telegram;

use App\Models\Telegram\TelegramBotMessage;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class TelegramBotMessageController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'TelegramBotMessage';

    private $parameter_arr = [
        'trigger' => [
            'user' => '會員觸發',
            'time' => '時間觸發',
            'other' => '其他',
        ],
    ];

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new TelegramBotMessage());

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
        $grid->column('trigger', __('Trigger'))->using($this->parameter_arr['trigger']);
        $grid->column('title', __('Title'));
        $grid->column('message', __('Message'));
        // $grid->column('poll', __('Poll'));
        // $grid->column('line', __('Line'));
        // $grid->column('button', __('Button'));
        // $grid->column('image', __('Image'));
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
        $show = new Show(TelegramBotMessage::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('trigger', __('Trigger'));
        $show->field('title', __('Title'));
        $show->field('message', __('Message'));
        $show->field('poll', __('Poll'));
        $show->field('line', __('Line'));
        $show->field('button', __('Button'));
        $show->field('image', __('Image'));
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
        $form = new Form(new TelegramBotMessage());

        $form->select('trigger', __('Trigger'))->options($this->parameter_arr['trigger'])->default('other');
        $form->text('title', __('Title'));
        $form->textarea('message', __('Message'));
        $form->table('poll', function ($table) {
            $table->text('title');
            $table->text('val');
        });
        $form->table('line', function ($table) {
            $table->text('title');
            $table->text('val');
        });
        $form->table('button', function ($table) {
            $table->text('title');
            $table->text('val');
        });
        $form->table('image', function ($table) {
            $table->text('title');
            $table->text('val');
        });
        $form->switch('status', __('Status'));

        return $form;
    }
}
