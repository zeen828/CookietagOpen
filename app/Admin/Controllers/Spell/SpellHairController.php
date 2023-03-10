<?php

namespace App\Admin\Controllers\Spell;

use App\Models\Spell\SpellHair;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class SpellHairController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'SpellHair';

    /**
     * 調整標題
     */
    protected function title()
    {
        return __('menu.spell.hair.title');
    }

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new SpellHair());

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
        $grid->column('type', __('field.spell.type'))->using(['color'=>'髮色', 'style'=>'髮型']);
        $grid->column('title', __('field.spell.title'));
        $grid->column('spell', __('field.spell.spell'));
        $grid->column('sort', __('field.sort'));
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
        $show = new Show(SpellHair::findOrFail($id));

        $show->field('id', __('field.id'));
        $show->field('type', __('field.spell.type'));
        $show->field('title', __('field.spell.title'));
        $show->field('spell', __('field.spell.spell'));
        $show->field('sort', __('field.sort'));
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
        $form = new Form(new SpellHair());

        $form->radio('type', __('field.spell.type'))->options(['color' => '髮色', 'style'=> '髮型'])->default('color');
        $form->text('title', __('field.spell.title'));
        $form->text('spell', __('field.spell.spell'));
        $form->number('sort', __('field.sort'))->default(1);
        $form->switch('status', __('field.status'))->default(1);

        return $form;
    }
}
