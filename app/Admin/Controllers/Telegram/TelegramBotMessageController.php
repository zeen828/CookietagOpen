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
        'type' => [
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

        $grid->column('id', __('Id'));
        $grid->column('type', __('Type'))->using($this->parameter_arr['type']);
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
        $show = new Show(TelegramBotMessage::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('type', __('Type'));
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
        $form = new Form(new TelegramBotMessage());

        $form->select('type', __('Type'))->options($this->parameter_arr['type'])->default('other');
        $form->text('title', __('Title'));
        $form->textarea('message', __('Message'));
        $form->textarea('slave', __('Slave'));
        $form->switch('status', __('Status'));

        return $form;
    }
}
