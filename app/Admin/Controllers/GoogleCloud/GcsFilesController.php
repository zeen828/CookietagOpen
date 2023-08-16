<?php

namespace App\Admin\Controllers\GoogleCloud;

use App\Models\GoogleCloud\GcsFiles;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
//
use Illuminate\Support\Facades\Storage;

class GcsFilesController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'GcsFiles';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new GcsFiles());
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

        $grid->column('id', __('field.id'));
        $grid->column('title', __('Title'));
        $grid->column('file', __('File'))->image();
        $grid->column('gcs', __('Gcs'))->display(function () {
            $url = Storage::disk('gcs')->url($this->file);
            return $url;
        });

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
        $show = new Show(GcsFiles::findOrFail($id));

        $show->field('id', __('field.id'));
        $show->field('title', __('Title'));
        $show->field('file', __('File'));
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
        $form = new Form(new GcsFiles());

        // 上傳圖片目錄，blocks/tw-l/20220828/xxxx.jpg
        $folderSub = sprintf('%s/%s', env('APP_AREA', 'tw-l'), date('Ymd'));
        $folder = sprintf('zorro_file/%s', $folderSub);
        // var_dump($folder);

        $form->text('title', __('Title'))->rules('required');
        $form->image('file', __('File'))->move($folder)->uniqueName()->rules('required');

        // 刪除前
        $form->deleting(function () use ($form) {
            $modelData = $form->model();
            Storage::disk('gcs')->delete($modelData->file);
            // Storage::disk('gcs')->delete('images/74a940162b9cd45b92178d74668db4f4.jpe');
        });
        $form->deleted(function () use ($form) {
            $modelData = $form->model();
            Storage::disk('gcs')->delete($modelData->file);
            // Storage::disk('gcs')->delete('images/74a940162b9cd45b92178d74668db4f4.jpe');
        });

        return $form;
    }
}
