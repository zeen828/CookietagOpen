<?php

namespace App\Admin\Controllers\Crypto;

use App\Models\Crypto\CryptoTarget;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
// 時間
use Carbon\Carbon;
// 表格
use Encore\Admin\Widgets\Box;
use Encore\Admin\Widgets\Table;

class BinanceCryptoTarget extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'CryptoTarget';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new CryptoTarget());
        $grid->model()->orderBy('id', 'desc');

        $grid->column('id', __('Id'));
        $grid->column('title', __('Title'));
        $grid->column('side', __('Side'))->using(['BUY' => '做多', 'SELL' => '做空']);
        $grid->column('margintype', __('Margintype'))->using(['ISOLATED' => '逐倉', 'CROSSED' => '全倉']);
        $grid->column('leverage', __('Leverage'))->display(function ($leverage) {
            return $leverage . ' X';
        });
        $grid->column('value', __('Value'))->display(function ($value) {
            return '約 ' . $value / 10 . ' U';
        });

        $grid->column('strategy', __('Strategy'))->display(function ($strategy) {
            $arr = json_decode($strategy, true);
            $html = '參考' . $arr['refer'];
            return $html;
        })->expand(function ($model) {
            $arr = json_decode($model->strategy, true);
            // print_r($arr);

            $html = '參考' . $arr['refer'] . '<br/>';
            $html .= sprintf('%s > %s >= %s , X:%s Y:%s Z:%s , profit:%s stop:%s <br/>', $arr['list']['a']['min'], $arr['refer'], $arr['list']['a']['max'], $arr['list']['a']['x'], $arr['list']['a']['y'], $arr['list']['a']['x'], $arr['list']['a']['profit'], $arr['list']['a']['stop']);
            $html .= sprintf('%s > %s >= %s , X:%s Y:%s Z:%s , profit:%s stop:%s <br/>', $arr['list']['b']['min'], $arr['refer'], $arr['list']['b']['max'], $arr['list']['b']['x'], $arr['list']['b']['y'], $arr['list']['b']['x'], $arr['list']['b']['profit'], $arr['list']['b']['stop']);
            $html .= sprintf('%s > %s >= %s , X:%s Y:%s Z:%s , profit:%s stop:%s <br/>', $arr['list']['c']['min'], $arr['refer'], $arr['list']['c']['max'], $arr['list']['c']['x'], $arr['list']['c']['y'], $arr['list']['c']['x'], $arr['list']['c']['profit'], $arr['list']['c']['stop']);
            $html .= '';

            $box = new Box('幣安API紀錄', $html);
            $box->style('info');
            $box->solid();
            // $box->scrollable();

            return $box;
        });

        $grid->column('one', __('One'))->display(function ($one) {
            return $one . '％';
        });
        $grid->column('two', __('Two'))->display(function ($two) {
            return $two . '％';
        });
        $grid->column('three', __('Three'))->display(function ($three) {
            return $three . '％';
        });
        $grid->column('four', __('Four'))->display(function ($four) {
            return $four . '％';
        });
        $grid->column('profit', __('Profit'))->display(function ($profit) {
            return $profit . '％';
        });
        $grid->column('stop', __('Stop'))->display(function ($stop) {
            return $stop . '％';
        });
        $grid->column('target_start_time', __('Target start time'))->display(function () {
            $taipeiTime = Carbon::parse($this->target_start_time, 'Asia/Taipei')->tz('Asia/Taipei');
            $dubaiTime = Carbon::parse($this->target_start_time, 'Asia/Taipei')->tz('Asia/Dubai');
            $output = sprintf('資料：%s<br/>台灣：%s<br/>杜拜：%s', $this->target_start_time, $taipeiTime->format('H:i:s'), $dubaiTime->format('H:i:s'));
            return $output;
        });
        $grid->column('target_end_time', __('Target end time'))->display(function () {
            $taipeiTime = Carbon::parse($this->target_end_time, 'Asia/Taipei')->tz('Asia/Taipei');
            $dubaiTime = Carbon::parse($this->target_end_time, 'Asia/Taipei')->tz('Asia/Dubai');
            $output = sprintf('資料：%s<br/>台灣：%s<br/>杜拜：%s', $this->target_end_time, $taipeiTime->format('H:i:s'), $dubaiTime->format('H:i:s'));
            return $output;
        });
        $grid->column('minutes_before', __('Minutes before'));
        $grid->column('start_time', __('Start time'));
        $grid->column('end_time', __('End time'));
        $grid->column('status', __('Status'))->bool();
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));
        $grid->column('deleted_at', __('Deleted at'));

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
        $show = new Show(CryptoTarget::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('title', __('Title'));
        $show->field('side', __('Side'));
        $show->field('margintype', __('Margintype'));
        $show->field('leverage', __('Leverage'));
        $show->field('value', __('Value'));
        $show->field('strategy', __('Strategy'));
        $show->field('one', __('One'));
        $show->field('two', __('Two'));
        $show->field('three', __('Three'));
        $show->field('four', __('Four'));
        $show->field('profit', __('Profit'));
        $show->field('stop', __('Stop'));
        $show->field('target_start_time', __('Target start time'));
        $show->field('target_end_time', __('Target end time'));
        $show->field('minutes_before', __('Minutes before'));
        $show->field('start_time', __('Start time'));
        $show->field('end_time', __('End time'));
        $show->field('status', __('Status'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));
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
        $form = new Form(new CryptoTarget());

        $form->text('title', __('Title'));
        // $form->text('side', __('Side'))->default('SELL');
        $form->radio('side', __('Side'))->default('SELL')->options(['BUY' => '做多', 'SELL' => '做空']);
        $form->radio('margintype', __('Margintype'))->default('ISOLATED')->options(['ISOLATED' => '逐倉', 'CROSSED' => '全倉']);
        $form->number('leverage', __('Leverage'))->default(10)->help('槓桿倍數策略10X');
        $form->number('value', __('Value'))->default(100)->rules('max:9')->help('價值要除槓桿倍數,10X下100約10USS');
        $form->textarea('strategy', __('Strategy'))->rows(10)->rules('json');
        $form->text('one', __('One'))->default(40)->rules('max:4')->help('40代表40%');
        $form->text('two', __('Two'))->default(50)->rules('max:4')->help('50代表50%');
        $form->text('three', __('Three'))->default(90)->rules('max:4')->help('90代表90%');
        $form->text('four', __('Four'))->default(30)->rules('max:4')->help('30代表30%');
        $form->text('profit', __('Profit'))->default(20)->rules('max:4')->help('20代表20%');
        $form->text('stop', __('Stop'))->default(70)->rules('max:4')->help('70代表70%');
        $form->time('target_start_time', __('Target start time'))->default(date('H:i:s'))->help('台灣時間');
        $form->time('target_end_time', __('Target end time'))->default(date('H:i:s'))->help('台灣時間');
        $form->number('minutes_before', __('Minutes before'))->default('0')->help('提早幾分鐘');
        $form->hidden('start_time');
        // $form->time('start_time', __('Start time'))->default(date('H:i:s'));
        $form->hidden('end_time');
        // $form->time('end_time', __('End time'))->default(date('H:i:s'));
        $form->switch('status', __('Status'));

        $form->saving(function (Form $form) {
            // var_dump($form->minutes_before);
            if ( !empty($form->minutes_before) ) {
                $form->start_time = Carbon::parse($form->target_start_time)->subMinutes($form->minutes_before)->format('H:i:s');
                $form->end_time = Carbon::parse($form->target_end_time)->subMinutes($form->minutes_before)->format('H:i:s');
            } else {
                $form->start_time = $form->target_start_time;
                $form->end_time = $form->target_end_time;
            }
            // exit();
        });

        return $form;
    }
}
