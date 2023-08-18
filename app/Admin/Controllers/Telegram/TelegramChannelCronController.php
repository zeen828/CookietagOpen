<?php

namespace App\Admin\Controllers\Telegram;

use App\Models\Telegram\TelegramChannelCron;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
// 自訂功能
use App\Admin\Actions\Telegram\SendMessage;
// Model
use App\Models\Telegram\TelegramChannel;
// 時間
use Carbon\Carbon;

class TelegramChannelCronController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'TelegramChannelCron';

    private $parameter_arr = [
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
        $grid = new Grid(new TelegramChannelCron());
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
            // 增加自訂功能
            $actions->add(new SendMessage);
        });

        $grid->header(function ($query) {
            $header = '';
            // $header .= '<div class="row">';
            // $header .= '<div class="col-md-6">';
            $header .= 'WILL TEST CHANNEL(測試頻道)：<a href="https://t.me/will_test_channel">https://t.me/will_test_channel</a><p/>';
            $header .= '配置教學：<br/>';
            $header .= '1.先加入測試頻道WILL TEST CHANNEL。<br/>';
            $header .= '2.如使用圖片請先貼到網頁確定沒錯誤。<br/>';
            $header .= '3.新增一筆資料Channel先選折WILL TEST CHANNEL，cron & send設置off，。<br/>';
            $header .= '4.透過操作選擇「發送訊息」，彈出綠色發送成功設定無問題，彈出紅色訊息代表錯誤設置上有問題。<br/>';
            $header .= '5.透過操作選擇「Edit」，調整Channel到正確目標，cron設置on。<br/>';
            // $header .= '</div>';
            // $header .= '<div class="col-md-6">';
            // $header .= '頻道建立教學：<br/>';
            // $header .= '</div>';
            // $header .= '</div>';
            return $header;
        });

        $grid->column('id', __('field.id'));
        $grid->column('cron_at', __('Cron at'))->display(function () {
            // 轉換為台灣時區
            $taipeiTime = Carbon::createFromFormat('Y-m-d H:i:s', $this->cron_at, 'UTC')->tz('Asia/Taipei');
            // 轉換為杜拜時區
            $dubaiTime = Carbon::createFromFormat('Y-m-d H:i:s', $this->cron_at, 'UTC')->tz('Asia/Dubai');

            $output = sprintf('UTC：%s<br/>台灣：%s<br/>杜拜：%s', $this->cron_at, $taipeiTime->format('Y-m-d H:i:s'), $dubaiTime->format('Y-m-d H:i:s'));
            return $output;
        });
        // $grid->column('channel_id', __('Channel id'));
        $grid->column('rChannel.name', __('Channel'))->limit(10);
        $grid->column('output', __('Output'))->using($this->parameter_arr['output']);
        $grid->column('title', __('Title'))->limit(10);
        $grid->column('message', __('Message'))->limit(20);
        // $grid->column('poll', __('Poll'));
        // $grid->column('line', __('Line'));
        // $grid->column('button', __('Button'));
        // $grid->column('file', __('File'));
        $grid->column('cron', __('Cron'))->bool();
        $grid->column('send', __('Send'))->bool()->help('已發送');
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
        $show = new Show(TelegramChannelCron::findOrFail($id));

        $show->field('id', __('field.id'));
        $show->field('cron_at', __('Cron at'));
        $show->field('channel_id', __('Channel id'));
        $show->field('output', __('Output'));
        $show->field('title', __('Title'));
        $show->field('message', __('Message'));
        $show->field('poll', __('Poll'));
        $show->field('line', __('Line'));
        $show->field('button', __('Button'));
        $show->field('file', __('File'));
        $show->field('cron', __('Cron'));
        $show->field('send', __('Send'));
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
        $form = new Form(new TelegramChannelCron());

        $form->datetime('cron_at', __('Cron at'))->format('YYYY-MM-DD HH:mm:ss')->default(date('Y-m-d H:i:s'))
            ->help('UTC時間，當下UTC時間：' . date('Y-m-d H:i:s') . '，<br/>台灣UTC+8：設定往前扣8小時，杜拜UTC+4：設定往前扣4小時');
        // $form->number('channel_id', __('Channel id'));
        $form->select('channel_id', __('Channel'))->options(function ($id) {
            return TelegramChannel::where('genre', '=', 'channel')->orderby('id', 'desc')->get()->pluck('name', 'id');
        });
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
            $table->text('val')->help('檔案網址，請傳道WIX');
        })->help('設定一組');
        $form->table('button', __('Button'), function ($table) {
            $table->text('title')->help('按鈕標題');
            $table->text('val')->help('連結網址');
        })->help('按鈕連結網址');
        $form->switch('cron', __('Cron'))->help('開啟排程');
        $form->switch('send', __('Send'))->help('系統記錄已發送，要發送設定off');
        $form->switch('status', __('field.status'))->help('上線');

        return $form;
    }
}
