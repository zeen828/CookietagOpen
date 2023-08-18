<?php

namespace App\Admin\Controllers\Telegram;

use App\Models\Telegram\TelegramChannel;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class TelegramChannelController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'TelegramChannel';

    private $parameter_arr = [
        'genre' => [
            'channel' => '頻道',
            'group' => '討論群',
            'bot' => '機器人',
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
        $grid = new Grid(new TelegramChannel());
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
            $header .= '#只能用創建Bot的帳號去創建Channel，無法跨帳號邀請Bot進Channel<br/>';
            $header .= '建立Channel：<br/>';
            $header .= '1.點 New Channel。<br/>';
            $header .= '2.點 Create Channel。<br/>';
            $header .= '3.配置圖片、名稱、描述，點 Next。<br/>';
            $header .= '4.選Public、設置一個連結t.me/ooxx，點Next。<br/>';
            $header .= '5.選要邀請的使用者，點Next。<br/>';
            $header .= '6.添加Bot管理員@zorro_service_bot & @ParcatBot。<br/>';
            // $header .= '</div>';
            // $header .= '<div class="col-md-6">';
            // $header .= '頻道建立教學：<br/>';
            // $header .= '</div>';
            // $header .= '</div>';
            return $header;
        });

        $grid->column('id', __('field.id'));
        $grid->column('genre', __('Genre'))->using($this->parameter_arr['genre']);
        $grid->column('chat_id', __('Chat id'));
        $grid->column('name', __('Name'));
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
        $show = new Show(TelegramChannel::findOrFail($id));

        $show->field('id', __('field.id'));
        $show->field('genre', __('Genre'));
        $show->field('chat_id', __('Chat id'));
        $show->field('name', __('Name'));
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
        $form = new Form(new TelegramChannel());

        $form->radio('genre', __('Genre'))->options($this->parameter_arr['genre'])->default('group');
        $form->text('chat_id', __('Chat id'));
        $form->text('name', __('Name'));
        $form->switch('status', __('field.status'));

        return $form;
    }
}
