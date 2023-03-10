<?php

namespace App\Admin\Controllers\Users;

use App\Models\Users\Artists;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
//
use App\Models\Spell\SpellAppearance;
use App\Models\Spell\SpellGender;
use App\Models\Spell\SpellHair;
use App\Models\Spell\SpellRace;

class ArtistsController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Artists';

    /**
     * 調整標題
     */
    protected function title()
    {
        return __('menu.users.artists.title');
        // return trans('menu.users.artists.title');
    }

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Artists());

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
        $grid->column('last_name', __('field.artists.last_name'));
        $grid->column('name', __('field.artists.name'));
        $grid->column('appearance', __('field.artists.appearance'));
        $grid->column('age', __('field.artists.age'));
        $grid->column('gender', __('field.artists.gender'));
        $grid->column('hair_color', __('field.artists.hair_color'));
        $grid->column('hair_style', __('field.artists.hair_style'));
        $grid->column('eye_ball', __('field.artists.eye_ball'));
        $grid->column('race', __('field.artists.race'));
        $grid->column('height', __('field.artists.height'));
        $grid->column('weight', __('field.artists.weight'));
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
        $show = new Show(Artists::findOrFail($id));

        $show->field('id', __('field.id'));
        $show->field('last_name', __('field.artists.last_name'));
        $show->field('name', __('field.artists.name'));
        $show->field('appearance', __('field.artists.appearance'));
        $show->field('age', __('field.artists.age'));
        $show->field('gender', __('field.artists.gender'));
        $show->field('hair_color', __('field.artists.hair_color'));
        $show->field('hair_style', __('field.artists.hair_style'));
        $show->field('eye_ball', __('field.artists.eye_ball'));
        $show->field('race', __('field.artists.race'));
        $show->field('height', __('field.artists.height'));
        $show->field('weight', __('field.artists.weight'));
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
        $form = new Form(new Artists());

        $form->text('last_name', __('field.artists.last_name'));
        $form->text('name', __('field.artists.name'));
        $form->select('appearance', __('field.artists.appearance'))->options(SpellAppearance::where('status', true)->orderBy('sort', 'asc')->get()->pluck('title', 'spell'));
        $form->number('age', __('field.artists.age'))->default(18);
        $form->select('gender', __('field.artists.gender'))->options(SpellGender::where('status', true)->orderBy('sort', 'asc')->get()->pluck('title', 'spell'));
        $form->select('hair_color', __('field.artists.hair_color'))->options(SpellHair::where('type', 'color')->where('status', true)->orderBy('sort', 'asc')->get()->pluck('title', 'spell'));
        $form->select('hair_style', __('field.artists.hair_style'))->options(SpellHair::where('type', 'style')->where('status', true)->orderBy('sort', 'asc')->get()->pluck('title', 'spell'));
        $form->text('eye_ball', __('field.artists.eye_ball'));
        $form->select('race', __('field.artists.race'))->options(SpellRace::where('status', true)->orderBy('sort', 'asc')->get()->pluck('title', 'spell'));
        $form->number('height', __('field.artists.height'))->default(160);
        $form->number('weight', __('field.artists.weight'))->default(54);
        $form->switch('status', __('field.status'))->default(1);

        return $form;
    }
}
