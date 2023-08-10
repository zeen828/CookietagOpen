<?php

namespace App\Admin\Controllers\Telegram;

use App\Models\Telegram\TelegramBotProcess;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class TelegramBotProcessController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'TelegramBotProcess';

    private $parameter_arr = [
        'type' => [
            'message' => '發送訊息',
            'callback_query' => '回調',
            'left_chat_member' => '離開頻道',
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
        $grid = new Grid(new TelegramBotProcess());

        $grid->column('id', __('Id'));
        $grid->column('type', __('Type'))->using($this->parameter_arr['type']);
        $grid->column('command', __('Command'));
        $grid->column('title', __('Title'));
        $grid->column('message', __('Message'));
        // $grid->column('slave', __('Slave'));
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
        $show = new Show(TelegramBotProcess::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('type', __('Type'));
        $show->field('command', __('Command'));
        $show->field('title', __('Title'));
        $show->field('message', __('Message'));
        $show->field('slave', __('Slave'));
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
        $form = new Form(new TelegramBotProcess());

        $form->select('type', __('Type'))->options($this->parameter_arr['type'])->default('other');
        $form->text('command', __('Command'));
        $form->text('title', __('Title'));
        $form->textarea('message', __('Message'));
        $form->textarea('slave', __('Slave'));
        $form->switch('status', __('Status'));

        return $form;
    }
}
