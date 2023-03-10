<?php

namespace App\Admin\Controllers\Website;

use App\Models\Website\WebsiteArea;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
//
use App\Models\Website\WebsiteCountry;
use App\Models\Website\WebsiteCity;

class WebsiteAreaController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'WebsiteArea';

    /**
     * 調整標題
     */
    protected function title()
    {
        return __('menu.website.area.title');
    }

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new WebsiteArea());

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
        // $grid->column('country_id', __('Country id'));
        $grid->column('rbCountry.country', __('field.website.country'));
        // $grid->column('city_id', __('City id'));
        $grid->column('rbCity.city', __('field.website.city'));
        $grid->column('area', __('field.website.area'));
        $grid->column('zip', __('field.website.zip'));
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
        $show = new Show(WebsiteArea::findOrFail($id));

        $show->field('id', __('field.id'));
        // $show->field('country_id', __('Country id'));
        $show->field('rbCountry.country', __('field.website.country'));
        // $show->field('city_id', __('City id'));
        $show->field('rbCity.city', __('field.website.city'));
        $show->field('area', __('field.website.area'));
        $show->field('zip', __('field.website.zip'));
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
        $form = new Form(new WebsiteArea());

        $form->select('country_id', __('field.website.country'))->options(WebsiteCountry::where('status', true)->orderBy('sort', 'asc')->get()->pluck('country', 'id'));
        $form->select('city_id', __('field.website.city'))->options(WebsiteCity::where('status', true)->orderBy('sort', 'asc')->get()->pluck('city', 'id'));
        $form->text('area', __('field.website.area'));
        $form->number('zip', __('field.website.zip'));
        $form->number('sort', __('field.sort'))->default(1);
        $form->switch('status', __('field.status'))->default(1);

        return $form;
    }
}
