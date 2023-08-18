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
        $grid->column('trigger', __('Trigger'))->using($this->parameter_arr['trigger']);
        $grid->column('title', __('Title'))->limit(10);
        $grid->column('actor_count', __('Actor count'));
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
        $show = new Show(TelegramDrama::findOrFail($id));

        $show->field('id', __('field.id'));
        $show->field('trigger', __('Trigger'));
        $show->field('title', __('Title'));
        $show->field('actor_count', __('Actor count'));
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
        $form = new Form(new TelegramDrama());

        $form->select('trigger', __('Trigger'))->options($this->parameter_arr['trigger'])->default('user')->help('觸發時機，user：有用戶在group裡發言會觸發，time：時間隨機PO文用');
        $form->text('title', __('Title'));
        $form->number('actor_count', __('Actor count'))->default(1);
        $form->switch('status', __('field.status'));

        return $form;
    }
}
