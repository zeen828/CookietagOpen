<?php

namespace App\Admin\Controllers\Crypto;

use App\Models\Crypto\CryptoTargetLog;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
// 表格
use Encore\Admin\Widgets\Box;
use Encore\Admin\Widgets\Table;

class BinanceCryptoTargetLog extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'CryptoTargetLog';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new CryptoTargetLog());
        $grid->model()->orderBy('id', 'desc');

        $grid->column('id', __('Id'));
        $grid->column('target_id', __('Target id'));
        $grid->column('crypto', __('Crypto'))->expand(function ($model) {
            $html = '';
            if (!empty($model->order_data)) {
                $data = json_decode($model->order_data, true);
                $html .= new Table(array_keys($data), [$data]);
            }
            if (!empty($model->order_response)) {
                $data = json_decode($model->order_response, true);
                $html .= new Table(array_keys($data), [$data]);
            }
            if (!empty($model->profit_data)) {
                $data = json_decode($model->profit_data, true);
                $html .= new Table(array_keys($data), [$data]);
            }
            if (!empty($model->profit_response)) {
                $data = json_decode($model->profit_response, true);
                $html .= new Table(array_keys($data), [$data]);
            }
            if (!empty($model->stop_data)) {
                $data = json_decode($model->stop_data, true);
                $html .= new Table(array_keys($data), [$data]);
            }
            if (!empty($model->stop_response)) {
                $data = json_decode($model->stop_response, true);
                $html .= new Table(array_keys($data), [$data]);
            }

            $box = new Box('幣安API紀錄', $html);
            $box->style('info');
            $box->solid();
            // $box->scrollable();

            return $box;
        });
        $grid->column('side', __('Side'))->using(['BUY' => '做多', 'SELL' => '做空']);
        $grid->column('round', __('Round'));
        $grid->column('quantity', __('Quantity'));
        $grid->column('cdr', __('Cdr'))->expand(function ($model) {
            $html = '';
            $html .= new Table([
                'CDR',
                'Price',
                'Dat High',
                'Day Low',
                'Year High',
                'Year Low',
                'One Val',
                'One Term',
                'Two Val',
                'Two Term',
                'Three Val',
                'Three Term',
                'Four Val',
                'Four Term',
            ], [[
                $model->cdr,
                $model->price,
                $model->day_high,
                $model->day_low,
                $model->year_high,
                $model->year_low,
                $model->one_val,
                $model->one_term,
                $model->two_val,
                $model->two_term,
                $model->three_val,
                $model->three_term,
                $model->four_val,
                $model->four_term,
            ]]);

            $box = new Box('交易對策略數值', $html);
            $box->style('info');
            $box->solid();
            // $box->scrollable();

            return $box;
        });
        $grid->column('price', __('Price'));
        // $grid->column('day_high', __('Day high'));
        // $grid->column('day_low', __('Day low'));
        // $grid->column('year_high', __('Year high'));
        // $grid->column('year_low', __('Year low'));
        // $grid->column('one_val', __('One val'));
        $grid->column('one_term', __('One term'))->bool();
        // $grid->column('two_val', __('Two val'));
        $grid->column('two_term', __('Two term'))->bool();
        // $grid->column('three_val', __('Three val'));
        $grid->column('three_term', __('Three term'))->bool();
        // $grid->column('four_val', __('Four val'));
        $grid->column('four_term', __('Four term'))->bool();
        $grid->column('contract', __('Contract'))->bool();
        // $grid->column('order_data', __('Order data'));
        // $grid->column('order_response', __('Order response'));
        // $grid->column('order_id', __('Order id'));
        $grid->column('order_status', __('Order status'));
        // $grid->column('profit_data', __('Profit data'));
        // $grid->column('profit_response', __('Profit response'));
        // $grid->column('profit_id', __('Profit id'));
        $grid->column('profit_status', __('Profit status'));
        // $grid->column('stop_data', __('Stop data'));
        // $grid->column('stop_response', __('Stop response'));
        // $grid->column('stop_id', __('Stop id'));
        $grid->column('stop_status', __('Stop status'));
        $grid->column('remark', __('Remark'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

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
        $show = new Show(CryptoTargetLog::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('target_id', __('Target id'));
        $show->field('crypto', __('Crypto'));
        $show->field('side', __('Side'));
        $show->field('round', __('Round'));
        $show->field('quantity', __('Quantity'));
        $show->field('cdr', __('Cdr'));
        $show->field('price', __('Price'));
        $show->field('day_high', __('Day high'));
        $show->field('day_low', __('Day low'));
        $show->field('year_high', __('Year high'));
        $show->field('year_low', __('Year low'));
        $show->field('one_val', __('One val'));
        $show->field('one_term', __('One term'));
        $show->field('two_val', __('Two val'));
        $show->field('two_term', __('Two term'));
        $show->field('three_val', __('Three val'));
        $show->field('three_term', __('Three term'));
        $show->field('four_val', __('Four val'));
        $show->field('four_term', __('Four term'));
        $show->field('contract', __('Contract'));
        $show->field('order_data', __('Order data'));
        $show->field('order_response', __('Order response'));
        $show->field('order_id', __('Order id'));
        $show->field('order_status', __('Order status'));
        $show->field('profit_data', __('Profit data'));
        $show->field('profit_response', __('Profit response'));
        $show->field('profit_id', __('Profit id'));
        $show->field('profit_status', __('Profit status'));
        $show->field('stop_data', __('Stop data'));
        $show->field('stop_response', __('Stop response'));
        $show->field('stop_id', __('Stop id'));
        $show->field('stop_status', __('Stop status'));
        $show->field('remark', __('Remark'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new CryptoTargetLog());

        $form->number('target_id', __('Target id'))->required();
        $form->text('crypto', __('Crypto'))->required()->help('這要參考幣安交易對(Ex:BTCUSDT,ETHUSDT,SOLUSDT)');
        $form->radio('side', __('Side'))->default('SELL')->options(['BUY' => '做多', 'SELL' => '做空']);
        $form->radio('round', __('Round'))->default('1')
            ->options(['1' => '1', '2' => '2', '3' => '3']);
        $form->number('quantity', __('Quantity'));
        $form->decimal('cdr', __('Cdr'))->default(0.00);
        $form->decimal('price', __('Price'))->default(0.00);
        $form->decimal('day_high', __('Day high'))->default(0.00);
        $form->decimal('day_low', __('Day low'))->default(0.00);
        $form->decimal('year_high', __('Year high'))->default(0.00);
        $form->decimal('year_low', __('Year low'))->default(0.00);
        $form->decimal('one_val', __('One val'))->default(0.00);
        $form->switch('one_term', __('One term'));
        $form->decimal('two_val', __('Two val'))->default(0.00);
        $form->switch('two_term', __('Two term'));
        $form->decimal('three_val', __('Three val'))->default(0.00);
        $form->switch('three_term', __('Three term'));
        $form->decimal('four_val', __('Four val'))->default(0.00);
        $form->switch('four_term', __('Four term'));
        $form->switch('contract', __('Contract'));
        $form->textarea('order_data', __('Order data'));
        $form->textarea('order_response', __('Order response'));
        $form->text('order_id', __('Order id'));
        $form->radio('order_status', __('Order status'))->default('READY')
            ->options(['READY' => '準備', 'NEW' => '新建', 'PARTIALLY_FILLED' => '部分成交', 'FILLED' => '全部成交', 'CANCELED' => '撤銷', 'REJECTED' => '被拒絕', 'EXPIRED' => '過期', 'EXPIRED_IN_MATCH' => 'STP過期', 'OVER' => '結束']);
        $form->textarea('profit_data', __('Profit data'));
        $form->textarea('profit_response', __('Profit response'));
        $form->text('profit_id', __('Profit id'));
        $form->radio('profit_status', __('Profit status'))->default('READY')
            ->options(['READY' => '準備', 'NEW' => '新建', 'PARTIALLY_FILLED' => '部分成交', 'FILLED' => '全部成交', 'CANCELED' => '撤銷', 'REJECTED' => '被拒絕', 'EXPIRED' => '過期', 'EXPIRED_IN_MATCH' => 'STP過期', 'OVER' => '結束']);
        $form->textarea('stop_data', __('Stop data'));
        $form->textarea('stop_response', __('Stop response'));
        $form->text('stop_id', __('Stop id'));
        $form->radio('stop_status', __('Stop status'))->default('READY')
            ->options(['READY' => '準備', 'NEW' => '新建', 'PARTIALLY_FILLED' => '部分成交', 'FILLED' => '全部成交', 'CANCELED' => '撤銷', 'REJECTED' => '被拒絕', 'EXPIRED' => '過期', 'EXPIRED_IN_MATCH' => 'STP過期', 'OVER' => '結束']);
        $form->textarea('remark', __('Remark'));

        return $form;
    }
}
