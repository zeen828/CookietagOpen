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
        $grid->model()->orderBy('id', 'desc');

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

        $grid->header(function ($query) {
            $header = '';
            // $header .= '<div class="row">';
            // $header .= '<div class="col-md-6">';
            $header .= '建立Bot：<br/>';
            $header .= '1.加入BotFather。<br/>';
            $header .= '2.使用指令/newbot。<br/>';
            $header .= '3.對話輸入Bot名稱，顯示的名稱。<br/>';
            $header .= '4.對話輸入Bot系統名稱，需要_bot或Bot結尾。<br/>';
            $header .= '5.把token紀錄下來。<br/>';
            // $header .= '</div>';
            // $header .= '<div class="col-md-6">';
            // $header .= '頻道建立教學：<br/>';
            // $header .= '</div>';
            // $header .= '</div>';
            return $header;
        });

        $grid->column('id', __('field.id'));
        $grid->column('nick', __('telegram.bot.field.nick'));
        $grid->column('name', __('telegram.bot.field.name'));
        // $grid->column('token', __('telegram.bot.field.token'));
        $grid->column('actor', __('telegram.bot.field.actor'))->bool();
        $grid->column('status', __('field.status'))->bool();
        $grid->column('created_at', __('field.created_at'));
        // $grid->column('updated_at', __('field.updated_at'));
        // $grid->column('deleted_at', __('field.deleted_at'));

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

        $show->field('id', __('field.id'));
        $show->field('nick', __('telegram.bot.field.nick'));
        $show->field('name', __('telegram.bot.field.name'));
        $show->field('token', __('telegram.bot.field.token'));
        $show->field('actor', __('telegram.bot.field.actor'));
        $show->field('status', __('field.status'));
        $show->field('created_at', __('field.created_at'));
        $show->field('updated_at', __('field.updated_at'));
        $show->field('deleted_at', __('field.deleted_at'));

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

        $form->text('nick', __('telegram.bot.field.nick'));
        $form->text('name', __('telegram.bot.field.name'));
        $form->text('token', __('telegram.bot.field.token'));
        $form->switch('actor', __('telegram.bot.field.actor'));
        $form->switch('status', __('field.status'));

        return $form;
    }
}
