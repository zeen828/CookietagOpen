<?php

namespace App\Admin\Controllers\Telegram;

use App\Models\Telegram\TelegramDramaMessage;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
// Model
use App\Models\Telegram\TelegramDrama;

class TelegramDramaMessageController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'TelegramDramaMessage';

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
        // $grid->column('drama_id', __('Drama id'));
        $grid->column('rbDrama.title', __('Drama'));
        $grid->column('output', __('Output'))->using($this->parameter_arr['output']);
        $grid->column('title', __('Title'))->limit(10);
        $grid->column('message', __('Message'))->limit(20);
        $grid->column('actor', __('Actor'));
        $grid->column('sort', __('Sort'));
        // $grid->column('poll', __('Poll'));
        // $grid->column('line', __('Line'));
        // $grid->column('file', __('File'));
        // $grid->column('button', __('Button'));
        $grid->column('status', __('field.status'))->bool();
        $grid->column('created_at', __('field.created_at'));
        // $grid->column('updated_at', __('field.updated_at'));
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
        $show->field('created_at', __('field.created_at'));
        $show->field('updated_at', __('field.updated_at'));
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

        // $form->number('drama_id', __('Drama id'));
        $form->select('drama_id', __('Drama'))->options(function ($id) {
            return TelegramDrama::orderby('id', 'desc')->get()->pluck('title', 'id');
        });
        $form->select('output', __('Output'))->options($this->parameter_arr['output'])->default('message')->rules('required')->help('輸出方式');
        $form->text('title', __('Title'))->rules('required')->help('用途說明，不會出現在Telegram');
        $form->textarea('message', __('Message'))->rules('required')->help(sprintf('粗體 *B*，使用「%s」時此欄代表「電話號碼」<br/>', $this->parameter_arr['output']['contact']));
        $form->number('actor', __('Actor'))->default(1);
        $form->number('sort', __('Sort'))->default(1);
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
        $form->switch('status', __('field.status'));

        return $form;
    }
}
