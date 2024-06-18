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
use Encore\Admin\Widgets\InfoBox;
// 自訂幣安api
use App\Libraries\Binance\JustinUSDTStrategy;

class BinanceCryptoTarget extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'CryptoTarget';

    protected $parameter_arr = [
        'ty' => [
            '1' => '策略一',
            '2' => '策略二',
            '3' => '策略三',
            '10' => '對沖',
        ],
    ];

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new CryptoTarget());
        // $grid->model()->orderBy('id', 'desc');

        $grid->header(function ($query) {
            // lib
            $JS = new JustinUSDTStrategy();// Lib創建
        //     // $refer_1hk = $JS->queryUsdtSymbolMinuteKlinesHour('BTCUSDT');
        //     // print_r($refer_1hk);
        //     // $refer_price = $JS->queryUsdtSymbolPrice('BTCUSDT');
        //     // print_r($refer_price);


        //     // return 'header';
        //     $data = [
        //         ['x' => 10, 'y' => 20],
        //         ['x' => 15, 'y' => 10],
        //         ['x' => 20, 'y' => 30],
        //         ['x' => 25, 'y' => 40],
        //     ];
    
        //     return view('chart.quadrant2', compact('data'));

            // 抓餘額
            $data = $JS->getUsdtUserBalance();

            $infoBox = new InfoBox('餘額', 'bitcoin', 'aqua', '/admin/crypto/binance/twologs', $data['asset'] . ':' . $data['balance']);
            return $infoBox->render();
    
        });
        
        // $grid->footer(function ($query) {
        //     return 'footer'; 
        // });

        $grid->column('id', __('field.id'));
        $grid->column('title', __('field.crypto_target.title'));
        $grid->column('ty', __('field.crypto_target.ty'))->using($this->parameter_arr['ty']);
        // $grid->column('margintype', __('field.crypto_target.margintype'))->using(['ISOLATED' => '逐倉', 'CROSSED' => '全倉']);
        // $grid->column('leverage', __('field.crypto_target.leverage'))->display(function ($leverage) {
        //     return $leverage . ' X';
        // });
        $grid->column('value', __('field.crypto_target.value'))->display(function ($value) {
            // return '約 ' . $value / $this->leverage . ' U';
            $html = '';
            $html .= 'min約 ' . $this->value_min . ' U<br/>';
            $html .= 'mid約 ' . $value . ' U<br/>';
            $html .= 'max約 ' . $this->value_max . ' U<br/>';
            return $html;
        });
        // $grid->column('value_min', __('field.crypto_target.value_min'));
        // $grid->column('value_max', __('field.crypto_target.value_max'));

        $grid->column('strategy', __('field.crypto_target.strategy'))->display(function ($strategy) {
            $html = '';
            // $arr = json_decode($strategy, true);// Model沒有設定json
            $arr = $strategy;// Model設定json
            $html = '參考' . $arr['refer'];
            return $html;
        })->expand(function ($model) {
            $html = '';
            // $arr = json_decode($model->strategy, true);// Model沒有設定json
            $arr = $model->strategy;// Model設定json
            // print_r($arr);

            $html = '';
            $html .= '參考幣：' . $arr['refer'] . '<br/>';

            if (!empty($arr['formula'])) {
                // $data = json_decode($arr['formula'], true);
                $html .= new Table(array_keys($arr['formula']), [$arr['formula']]);
            }

            $html .= '「成交量-不做單」最小作單：' . $arr['trade']['pass_min'] . ' , 最大作單：' . $arr['trade']['pass_max'] . ' , 最小：' . $arr['trade']['min'] . ' , 最大：' . $arr['trade']['max'] . '<br/>';
            $html .= '「成交量-浮動價值」跑的區間：' . $arr['trade']['dynamically'] . '<br/>';
            $html .= '「補倉」保證金模式：' . $arr['remedy']['margintype'] . ' , 槓桿倍數：' . $arr['remedy']['leverage'] . 'X<br/>';
            $html .= sprintf('%s > %s >= %s , X:%s Y:%s Z:%s , profit:%s stop:%s <br/>', $arr['list']['a']['min'], $arr['refer'], $arr['list']['a']['max'], $arr['list']['a']['x'], $arr['list']['a']['y'], $arr['list']['a']['z'], $arr['list']['a']['profit'], $arr['list']['a']['stop']);
            $html .= sprintf('%s > %s >= %s , X:%s Y:%s Z:%s , profit:%s stop:%s <br/>', $arr['list']['b']['min'], $arr['refer'], $arr['list']['b']['max'], $arr['list']['b']['x'], $arr['list']['b']['y'], $arr['list']['b']['z'], $arr['list']['b']['profit'], $arr['list']['b']['stop']);
            $html .= sprintf('%s > %s >= %s , X:%s Y:%s Z:%s , profit:%s stop:%s <br/>', $arr['list']['c']['min'], $arr['refer'], $arr['list']['c']['max'], $arr['list']['c']['x'], $arr['list']['c']['y'], $arr['list']['c']['z'], $arr['list']['c']['profit'], $arr['list']['c']['stop']);
            $html .= '';

            $box = new Box('幣安API紀錄', $html);
            $box->style('info');
            $box->solid();
            // $box->scrollable();

            return $box;
        });

        // $grid->column('one', __('field.crypto_target.one'))->display(function ($one) {
        //     return $one . '％';
        // });
        // $grid->column('two', __('field.crypto_target.two'))->display(function ($two) {
        //     return $two . '％';
        // });
        // $grid->column('three', __('field.crypto_target.three'))->display(function ($three) {
        //     return $three . '％';
        // });
        // $grid->column('four', __('field.crypto_target.four'))->display(function ($four) {
        //     return $four . '％';
        // });
        $grid->column('profit', __('field.crypto_target.profit'))->display(function ($profit) {
            return $profit . '％';
        });
        $grid->column('stop', __('field.crypto_target.stop'))->display(function ($stop) {
            return $stop . '％';
        });
        $grid->column('target_start_time', __('field.crypto_target.target_start_time'))->display(function () {
            $taipeiTime = Carbon::parse($this->target_start_time, 'Asia/Taipei')->tz('Asia/Taipei');
            $dubaiTime = Carbon::parse($this->target_start_time, 'Asia/Taipei')->tz('Asia/Dubai');
            $output = sprintf('資料：%s<br/>台灣：%s<br/>杜拜：%s', $this->target_start_time, $taipeiTime->format('H:i:s'), $dubaiTime->format('H:i:s'));
            return $output;
        });
        $grid->column('target_end_time', __('field.crypto_target.target_end_time'))->display(function () {
            $taipeiTime = Carbon::parse($this->target_end_time, 'Asia/Taipei')->tz('Asia/Taipei');
            $dubaiTime = Carbon::parse($this->target_end_time, 'Asia/Taipei')->tz('Asia/Dubai');
            $output = sprintf('資料：%s<br/>台灣：%s<br/>杜拜：%s', $this->target_end_time, $taipeiTime->format('H:i:s'), $dubaiTime->format('H:i:s'));
            return $output;
        });
        $grid->column('minutes_before', __('field.crypto_target.minutes_before'));
        $grid->column('start_time', __('field.crypto_target.start_time'));
        $grid->column('end_time', __('field.crypto_target.end_time'));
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
        $show = new Show(CryptoTarget::findOrFail($id));

        $show->field('id', __('field.id'));
        $show->field('title', __('field.crypto_target.title'));
        $show->field('ty', __('field.crypto_target.ty'));
        $show->field('margintype', __('field.crypto_target.margintype'));
        $show->field('leverage', __('field.crypto_target.leverage'));
        $show->field('value', __('field.crypto_target.value'));
        $show->field('value_min', __('field.crypto_target.value_min'));
        $show->field('value_max', __('field.crypto_target.value_max'));
        $show->field('strategy', __('field.crypto_target.strategy'));
        $show->field('one', __('field.crypto_target.one'));
        $show->field('two', __('field.crypto_target.two'));
        $show->field('three', __('field.crypto_target.three'));
        $show->field('four', __('field.crypto_target.four'));
        $show->field('profit', __('field.crypto_target.profit'));
        $show->field('stop', __('field.crypto_target.stop'));
        $show->field('target_start_time', __('field.crypto_target.target_start_time'));
        $show->field('target_end_time', __('field.crypto_target.target_end_time'));
        $show->field('minutes_before', __('field.crypto_target.minutes_before'));
        $show->field('start_time', __('field.crypto_target.start_time'));
        $show->field('end_time', __('field.crypto_target.end_time'));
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
        $form = new Form(new CryptoTarget());

        $form->text('title', __('field.crypto_target.title'))->rules('required');
        $form->radio('ty', __('field.crypto_target.ty'))->default(1)->options($this->parameter_arr['ty']);
        $form->radio('margintype', __('field.crypto_target.margintype'))->default('ISOLATED')->options(['ISOLATED' => '逐倉', 'CROSSED' => '全倉'])->help('保證金模式');
        $form->number('leverage', __('field.crypto_target.leverage'))->default(10)->help('槓桿倍數策略10X');
        $form->number('value', __('field.crypto_target.value'))->default(10)->rules('max:9')->help('目標價錢');
        $form->number('value_min', __('field.crypto_target.value_min'))->default(10)->rules('max:9')->help('最小目標價錢');
        $form->number('value_max', __('field.crypto_target.value_max'))->default(10)->rules('max:9')->help('最大目標價錢');
        // $form->textarea('strategy', __('field.crypto_target.strategy'))->rows(10)->rules('json');

        $form->embeds('strategy', __('Strategy'), function ($form) {

            $form->text('refer')->rules('required')->default('BTCUSDT')->help('[策略一]、[策略二]參考幣種CDR');

            // 公式變數
            $form->embeds('formula', function ($form) {
                $form->text('one_sub')->default(60000)->help('[開單](參考幣(BTC)目前價 - [60000]) / 60000 = A : 取絕對值,介於1-30');
                $form->text('one_div')->default(60000)->help('[開單](參考幣(BTC)目前價 - 60000) / [60000] = A : 取絕對值,介於1-30');
                $form->text('a_min')->default(1)->help('[開單](參考幣(BTC)目前價 - 60000) / 60000 = A : 取絕對值,介於[1]-30 : 最小');
                $form->text('a_max')->default(30)->help('[開單](參考幣(BTC)目前價 - 60000) / 60000 = A : 取絕對值,介於1-[30] : 最大');
                $form->text('two_refer')->default(1.02)->help('[開單]A * ([1.02]^A) = B');
                $form->text('three_refer')->default(0.5)->help('[開單](24h最大值 + 24h最小值) * [0.5] * (1 - (B / 100)) = C');
                $form->text('three_add_where')->default(60000)->help('[開單](24h最大值 + 24h最小值) * 0.5 * (1 + (B / 100)) = C : 低於[60000] : 1 + (B / 100)');
                $form->text('three_sub_where')->default(60000)->help('[開單](24h最大值 + 24h最小值) * 0.5 * (1 - (B / 100)) = C : 高於[60000] : 1 - (B / 100)');
                $form->text('items')->default(3)->help('[公式變數]獲取的排名筆數');
                $form->text('x_min')->default(1)->help('[公式變數]浮動獲利：X * 1.1^X，公式X最小值');
                $form->text('x_max')->default(5)->help('[公式變數]浮動獲利：X * 1.1^X，公式X最大值');
                $form->text('prime_buy')->default(1.05)->help('[公式變數]浮動獲利：X * 1.1^X，公式1.1這個值');
                $form->text('prime_sell')->default(1.1)->help('[公式變數]浮動獲利：X * 1.1^X，公式1.1這個值');
                $form->text('reverse')->default(1.1)->help('[公式變數]反轉條件：1.1^X*28，公式1.1這個值');
            });

            // 成交量判斷浮動價值
            $form->embeds('trade', function ($form) {
                $form->text('pass_min')->rules('required')->default(100)->help('[成交量]小於不開單');
                $form->text('pass_max')->rules('required')->default(999999999999)->help('[成交量]大小於不開單');
                $form->text('min')->rules('required')->default(50000)->help('[成交量]最小限制');
                $form->text('max')->rules('required')->default(4000000)->help('[成交量]最大限制');
                $form->text('dynamically')->rules('required')->default('250_900')->help('[成交量]跑的區間，程式上寫死參數，要做數學運算無法紀錄參數');
            });

            // 補倉
            $form->embeds('remedy', function ($form) {
                $form->radio('margintype', __('field.crypto_target.margintype'))->default('ISOLATED')->options(['ISOLATED' => '逐倉', 'CROSSED' => '全倉'])->help('[策略二]補倉-保證金模式');
                $form->number('leverage', __('field.crypto_target.leverage'))->default(20)->help('[策略二]補倉-槓桿倍數策略20X');
            });

            $form->embeds('list', function ($form) {
                $form->embeds('a', function ($form) {
                    $form->text('max')->rules('required')->default(10)->help('[策略一]參考幣範圍條件');
                    $form->text('min')->rules('required')->default(900)->help('[策略一]參考幣範圍條件');
                    $form->text('x')->rules('required')->default(50)->help('[策略一]條件一');
                    $form->text('y')->rules('required')->default(60)->help('[策略一]條件二');
                    $form->text('z')->rules('required')->default(20)->help('[策略一]條件三');
                    $form->text('profit')->rules('required')->default(200)->help('[策略一]止盈');
                    $form->text('stop')->rules('required')->default(70)->help('[策略一]止損');
                    $form->embeds('round', function ($form) {
                        $form->text('1')->rules('required')->default(1)->help('[策略一]');
                        $form->text('2')->rules('required')->default(3)->help('[策略一]第一次補倉');
                        $form->text('3')->rules('required')->default(9)->help('[策略一]第二次補倉');
                    });
                });
                $form->embeds('b', function ($form) {
                    $form->text('max')->rules('required')->default(-10)->help('[策略一]參考幣範圍條件');
                    $form->text('min')->rules('required')->default(10)->help('[策略一]參考幣範圍條件');
                    $form->text('x')->rules('required')->default(30)->help('[策略一]條件一');
                    $form->text('y')->rules('required')->default(40)->help('[策略一]條件二');
                    $form->text('z')->rules('required')->default(20)->help('[策略一]條件三');
                    $form->text('profit')->rules('required')->default(200)->help('[策略一]止盈');
                    $form->text('stop')->rules('required')->default(70)->help('[策略一]止損');
                    $form->embeds('round', function ($form) {
                        $form->text('1')->rules('required')->default(1)->help('[策略一]');
                        $form->text('2')->rules('required')->default(2)->help('[策略一]第一次補倉');
                        $form->text('3')->rules('required')->default(4)->help('[策略一]第二次補倉');
                    });
                });
                $form->embeds('c', function ($form) {
                    $form->text('max')->rules('required')->default(-900)->help('[策略一]參考幣範圍條件');
                    $form->text('min')->rules('required')->default(-10)->help('[策略一]參考幣範圍條件');
                    $form->text('x')->rules('required')->default(15)->help('[策略一]條件一');
                    $form->text('y')->rules('required')->default(20)->help('[策略一]條件二');
                    $form->text('z')->rules('required')->default(20)->help('[策略一]條件三');
                    $form->text('profit')->rules('required')->default(200)->help('[策略一]止盈');
                    $form->text('stop')->rules('required')->default(70)->help('[策略一]止損');
                    $form->embeds('round', function ($form) {
                        $form->text('1')->rules('required')->default(1)->help('[策略一]');
                        $form->text('2')->rules('required')->default(1)->help('[策略一]第一次補倉');
                        $form->text('3')->rules('required')->default(2)->help('[策略一]第二次補倉');
                    });
                });
            });
        });

        $form->text('one', __('field.crypto_target.one'))->default(40)->rules('max:4')->help('40代表40%，沒用了改去策略');
        $form->text('two', __('field.crypto_target.two'))->default(50)->rules('max:4')->help('50代表50%，沒用了改去策略');
        $form->text('three', __('field.crypto_target.three'))->default(90)->rules('max:4')->help('90代表90%，沒用了改去策略');
        $form->text('four', __('field.crypto_target.four'))->default(30)->rules('max:4')->help('30代表30%，沒用了改去策略');
        $form->text('profit', __('field.crypto_target.profit'))->default(20)->rules('max:4')->help('20代表20%，[補倉]止盈');
        $form->text('stop', __('field.crypto_target.stop'))->default(70)->rules('max:4')->help('70代表70%，[策略一]、[策略二]、[補倉]止損');
        $form->time('target_start_time', __('field.crypto_target.target_start_time'))->default(date('H:i:s'))->help('台灣時間');
        $form->time('target_end_time', __('field.crypto_target.target_end_time'))->default(date('H:i:s'))->help('台灣時間');
        $form->number('minutes_before', __('field.crypto_target.minutes_before'))->default('0')->help('提早幾分鐘');
        $form->hidden('start_time');
        // $form->time('start_time', __('field.crypto_target.start_time'))->default(date('H:i:s'));
        $form->hidden('end_time');
        // $form->time('end_time', __('field.crypto_target.end_time'))->default(date('H:i:s'));
        $form->switch('status', __('field.status'));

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
