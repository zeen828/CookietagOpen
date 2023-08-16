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
        'input' => [
            'message' => '發送訊息',
            'callback_query' => '回調',
            'left_chat_member' => '離開頻道',
            'other' => '其他',
        ],
        'output' => [
            'message' => '發送訊息',
            'poll' => '投票',
            'contact' => '名片',
            'file' => '檔案-帶圖片使用',
            'location' => '座標',
            'other' => '其他',
        ],
        'file' => [
            'photo' => '圖片',
            'video' => '影片',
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
            $header .= '設定Bot Webhook：<br/>';
            $header .= '1.加入BotFather。<br/>';
            $header .= '2.在BotFather使用指令/setjoingroups，選擇Bot，選Enable。<br/>';
            $header .= '3.在BotFather使用指令/setprivacy，選擇Bot，選Disable。<br/>';
            $header .= '4.設定Bot的Webhook，透過網頁直接執行，https://api.telegram.org/bot[Bot的Token]/setWebhook?url=' . url('/api/telegram/webhook') . '。<br/>';
            $header .= '5.查看Bot的Webhook狀態，透過網頁直接執行，https://api.telegram.org/bot[Bot的Token]/getWebhookInfo。<br/>';
            // $header .= '</div>';
            // $header .= '<div class="col-md-6">';
            // $header .= '頻道建立教學：<br/>';
            // $header .= '</div>';
            // $header .= '</div>';
            return $header;
        });

        $grid->column('id', __('field.id'));
        $grid->column('input', __('Input'))->using($this->parameter_arr['input']);
        $grid->column('command', __('Command'));
        $grid->column('output', __('Output'))->using($this->parameter_arr['output']);
        $grid->column('title', __('Title'))->limit(10);
        $grid->column('message', __('Message'))->limit(20);
        // $grid->column('poll', __('Poll'));
        // $grid->column('line', __('Line'));
        // $grid->column('button', __('Button'));
        // $grid->column('file', __('File'));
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
        $show = new Show(TelegramBotProcess::findOrFail($id));

        $show->field('id', __('field.id'));
        $show->field('input', __('Input'));
        $show->field('command', __('Command'));
        $show->field('output', __('Output'));
        $show->field('title', __('Title'));
        $show->field('message', __('Message'));
        $show->field('poll', __('Poll'));
        $show->field('line', __('Line'));
        $show->field('button', __('Button'));
        $show->field('file', __('File'));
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
        $form = new Form(new TelegramBotProcess());

        $form->select('input', __('Input'))->options($this->parameter_arr['input'])->default('message')->help('觸發指令來源');
        $form->text('command', __('Command'))->rules('required')->help('指定指令');
        $form->select('output', __('Output'))->options($this->parameter_arr['output'])->default('message')->rules('required')->help('輸出方式');
        $form->text('title', __('Title'))->rules('required')->help('用途說明，不會出現在Telegram');
        $form->textarea('message', __('Message'))->rules('required')->help(sprintf('粗體 *B*，使用「%s」時此欄代表「電話號碼」<br/>', $this->parameter_arr['output']['contact']));
        // Pool說明
        $html = sprintf('使用「%s」時，Poll的title代表「投票項目」<br/>', $this->parameter_arr['output']['poll']);
        $html .= sprintf('使用「%s」時，Poll的title代表「姓」val代表「名」<br/>', $this->parameter_arr['output']['contact']);
        $html .= sprintf('使用「%s」時，Poll的title代表「latitude」val代表「longitude」<br/>', $this->parameter_arr['output']['location']);
        $form->html($html, __('Poll Help'));

        // 參考：https://www.laravel-admin.org/docs/zh/1.x/model-form-json-fields
        $form->table('poll', __('Poll'), function ($table) {
            $table->text('title');
            $table->text('val');
        });
        $form->table('line', __('Line'), function ($table) {
            $table->text('title');
            $table->text('val');
        });
        $form->table('file', __('File'), function ($table) {
            $table->select('type')->options($this->parameter_arr['file'])->default('photo')->help('檔案類型');
            $table->text('val');
        })->help('設定一組');
        $form->table('button', __('Button'), function ($table) {
            $table->text('title')->help('按鈕標題');
            $table->text('val')->help('連結網址');
        })->help('按鈕連結網址');
        $form->switch('status', __('field.status'));

        return $form;
    }
}
