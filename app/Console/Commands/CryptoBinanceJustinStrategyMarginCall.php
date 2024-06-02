<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// Model
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// Redis
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
// 時間
use Carbon\Carbon;
// 自訂幣安api
use App\Libraries\Binance\JustinUSDTStrategy;

class CryptoBinanceJustinStrategyMarginCall extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan crypto-binance:justin-strategy-margin-call
     *
     * @var string
     */
    protected $signature = 'crypto-binance:justin-strategy-margin-call';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '加密貨幣-幣安:Justin-策略二-補倉(2024-05-28)';

    protected $strategy = '
    <b>補倉策略:</b><br/>
    1.工作時段<br/>
    2.取幣安api所有交易對資料<br/>
    3.交易對最後一筆有開單資料<br/>
    4.最後一筆資料是不是補單回合(止損單|round二次補單內)<br/>
    5.交易對獲取資料跟算公式資料<br/>
    6-1.開單策略<br/>
    6-2.推力&拉力,反向開單<br/>
    7.開單判斷<br/>
    8.止損單與開單方向順勢才開單<br/>
    9-1.作多價錢要低於止損才開單<br/>
    9-2.做空價錢要高於止損才開單<br/>
    10.開單<br/>';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::info($this->description);
        $this->message($this->description . ':開始', 'alert');

        // 變數整理
        $debug = env('BINANCE_DEBUG', true);// 除錯

        $conf = config('binance');
        $redis = [];// 緩存用
        $redis = $conf['redisKey'];
        $strategy = $conf['strategy']['2'];// 策略編號,看設定檔
        $remark_main = [];// 主線備註

        $JS = new JustinUSDTStrategy();// Lib創建

        # 在策略時段
        $this->message('＃一、獲取排程設定資料', 'line');

        $now = Carbon::now()->tz('Asia/Taipei');
        // $time = $now->format('H:i:s');
        $this->message('#現在日期時間:' . $now);
        // $this->message('#現在時間:' . $time);

        # 任務時段
        // $CronDatas = CryptoTarget::where('start_time', '<=', $time)->where('end_time', '>', $time)->where('status' , '=', true)->get();
        $CronDatas = $JS->QueryStrategyTasks();
        if ( $CronDatas->isNotEmpty() ) {
            $this->message('#獲取排程設定資料:有', 'warn');

            $remark_main = [];
            $remark_main['remark'] = '補倉';
            $remark_main['msg'][] = ['message' => $this->strategy];
            $remark_main['msg'][] = ['message' => '「補倉」:排程時段'];
            foreach ( $CronDatas as $fck=>$cron_data ) {
                // print_r($cron_data);

                # 間隔十分鐘才能執行一次
                $runKey = sprintf($redis['run_margin']['key'],  $cron_data->id);
                $runKeyTime = $redis['run_margin']['time'];
                $this->message('間隔十分鐘Key: ' . $runKey);
                if ( $debug ) {
                    $this->message('DEBUG模式:開啟', 'question');
                    Cache::pull($runKey);// 清除
                }
                if ( Cache::has($runKey) ) {
                    // 未超過9分鍾
                    $at = Cache::get($runKey);
                    $this->message('時間間隔太短上次建立時間:' . $at, 'error');
                    break;
                }
                Cache::put($runKey, $now, $runKeyTime);// 更新緩存9分鐘

                $this->message('＃二、獲取U本位交易對資訊', 'line');
                $symbols = $JS->getUsdtSymbolsInfo();
                // print_r($symbols);

                foreach ( $symbols as $key=>$symbol ) {
                    $this->message('', 'newLine');

                    $this->message(sprintf('＃三、查詢[%s]最新訂單', $symbol['symbol']), 'line');
                    $ModelTargetLog = CryptoTargetLog::where('symbol', '=', $symbol['symbol'])->whereIn('way', $strategy)->where('contract', '=', true)->orderBy('id', 'desc');
                    if ( $ModelTargetLog->exists() ) {
                        $this->message('#獲取幣種資料:有');
                        $target = $ModelTargetLog->first();// 只能取一筆
                        // print_r($target);

                        if ( $target->round >= 3 || $target->stop_status != 'FILLED' ) {
                            $this->message('「補倉」:不是需要補單的回合｜訂單不是止損單', 'warn');
                            continue;
                        }

                        // 獲取資料
                        $this->message('＃四、獲取所需資訊', 'line');
                        $remark = $remark_main;
                        $symbol_hour = $JS->queryUsdtSymbol24Hour($symbol['symbol']);
                        $remark['hour'] = $symbol_hour;
                        $symbol_1hk = $JS->queryUsdtSymbolKlinesHour($symbol['symbol'], 1);
                        $remark['1hk'] = $symbol_1hk;
                        $symbol_price = $JS->queryUsdtSymbolPrice($symbol['symbol']);
                        $remark['price'] = $symbol_price;
                        $open_24c = ( $symbol_hour['day_high'] + $symbol_hour['day_low'] ) / 2;
                        $remark['msg'][] = ['message' => sprintf('「公式」:[ ( 24H最高(%s) + 24H最低(%s) ) / 2 ] = 24-C(%s)', $symbol_hour['day_high'], $symbol_hour['day_low'], $open_24c)];
                        $open_1c = ( $symbol_1hk['high'] + $symbol_1hk['low'] ) / 2;
                        $remark['msg'][] = ['message' => sprintf('「公式」:[ ( 1H最高(%s) + 1H最低(%s) ) / 2 ] = 1-C(%s)', $symbol_1hk['high'], $symbol_1hk['low'], $open_1c)];

                        // 推力&拉力
                        $pull_where = ( ( $symbol_price['price'] - $symbol_1hk['open'] ) - ( $open_1c - $symbol_price['price'] ) );
                        $remark['msg'][] = ['message' => sprintf('「公式」:推拉力(%s) = [現價(%s) - 1h開盤(%s)] - [1C(%s) - 現價(%s)]', $pull_where, $symbol_price['price'], $symbol_1hk['open'], $open_1c, $symbol_price['price'])];

                        // 止損單資料
                        $old_stop = json_decode($target->stop_response, true);

                        // 建立資料
                        $this->message('＃五、建立資料', 'line');
                        $data = [
                            'target_id' => $cron_data->id,
                            'symbol' => $symbol['symbol'],
                            'side' => $target->side,
                            'way' => $strategy['replenish'],// 補單號碼
                            'round' => $target->round + 1,
                            'leverage' => 20,//$cron_data->leverage,
                            'value' => $target->value,
                            'cdr' => $symbol_hour['cdr'],
                            'price' => $symbol_price['price'],
                            'day_high' => $symbol_hour['day_high'],
                            'day_low' => $symbol_hour['day_low'],
                            'remark' => json_encode($remark),
                        ];
                        $TargetLog = CryptoTargetLog::create($data);

                        // [開單策略]:3.現價(0.2639400) < 24-C(0.27097), 1-CDR(0.97607655502392) > 0:做多
                        // [開單價錢比較]:做多-現價(0.2639400) > 止損價(0.2628100):不動作
                        // if ( $debug && $symbol['symbol'] == '1000RATSUSDT' ) {
                        //     echo 'OOXX123';
                        //     $remark['msg'][] = ['message' => '「測試改值」'];
                        //     $symbol_price['price'] = 0.1638300;
                        //     $open_24c = 0.150535;
                        //     // $open_24c = 0.170535;
                        //     // $symbol_1hk['cdr'] = 0.0366367466569;
                        //     $symbol_1hk['cdr'] = -0.0366367466569;
                        //     $old_stop['stopPrice'] = 0.1647900;
                        //     $pull_where = ( ( $symbol_price['price'] - $symbol_1hk['open'] ) - ( $open_1c - $symbol_price['price'] ) );// 拉力推力
                        // }

                        // 開單策略
                        $this->message('＃六、開單策略', 'line');
                        if ( $symbol_price['price'] > $open_24c ) {
                            if ( $symbol_1hk['cdr'] < 0) {
                                // C < Btc, Btc CDR < 0 做空後三
                                $this->message('1:現價 ＞ 24-C, 1-CDR ＜ 0: 做空後三');
                                $openSide = 'SELL';// 開單方向
                                $poenUSDT = true;// 是否開單

                                $remark['msg'][] = ['message' => sprintf('<span class="label-info">「補倉-策略」</span>:1.現價(%s) ＞ 24-C(%s), 1-CDR(%s) ＜ 0(空):<span class="label-danger">做空</span>', $symbol_price['price'], $open_24c, $symbol_1hk['cdr'])];

                                // 拉力推力
                                if ( $pull_where > 0 && $symbol_price['price'] >= min($open_1c, $open_24c) && $symbol_price['price'] <= max($open_1c, $open_24c) ) {
                                    $this->message('空單遇到推力反向開多單');
                                    $openSide = 'BUY';
                                    $remark['remark'] = '反向補倉';
                                    $answer_str = '反向<span class="label-success">做多</span>';
                                } else {
                                    $answer_str = '不反向';
                                }
                                $remark['msg'][] = ['message' => sprintf('「補倉-策略-反向」:1-2.推力(%s), 現價(%s)介於24-C(%s)~24-C(%s): %s', $pull_where, $symbol_price['price'], $open_1c, $open_24c, $answer_str)];
                                unset($answer_str);
                            } else{
                                // C < Btc, Btc CDR > 0 不動作
                                $this->message('2:現價 ＞ 24-C, 1-CDR ＞ 0: 不動作');
                                $openSide = 'PAUSE';
                                $poenUSDT = false;
                                $remark['remark'] = '不動作';

                                $remark['msg'][] = ['message' => sprintf('<span class="label-info">「補倉-策略」</span>:2.現價(%s) ＞ 24-C(%s), 1-CDR(%s) ＞ 0(多):<span class="label-warning">不動作</span>', $symbol_price['price'], $open_24c, $symbol_1hk['cdr'])];
                            }
                        } else {
                            if ( $symbol_1hk['cdr'] > 0) {
                                // C > Btc, Btc CDR > 0 做多前三
                                $this->message('3:現價 ＜ 24-C, 1-CDR ＞ 0: 做多前三');
                                $openSide = 'BUY';
                                $poenUSDT = true;

                                $remark['msg'][] = ['message' => sprintf('<span class="label-info">「補倉-策略」</span>:3.現價(%s) ＜ 24-C(%s), 1-CDR(%s) ＞ 0(多):<span class="label-success">做多</span>', $symbol_price['price'], $open_24c, $symbol_1hk['cdr'])];

                                // 拉力推力
                                if ( $pull_where < 0 && $symbol_price['price'] >= min($open_1c, $open_24c) && $symbol_price['price'] <= max($open_1c, $open_24c) ) {
                                    $this->message('多單遇到拉力反向開空單');
                                    $openSide = 'SELL';
                                    $remark['remark'] = '反向補倉';
                                    $answer_str = '反向<span class="label-danger">做空</span>';
                                } else {
                                    $answer_str = '不反向';
                                }
                                $remark['msg'][] = ['message' => sprintf('「補倉-策略-反向」:3-2.拉力(%s), 現價(%s)介於24-C(%s)~24-C(%s): %s', $pull_where, $symbol_price['price'], $open_1c, $open_24c, $answer_str)];
                                unset($answer_str);
                            } else{
                                // C > Btc, Btc CDR < 0 不動作
                                $this->message('4:現價 ＜ 24-C, 1-CDR ＜ 0: 不動作');
                                $openSide = 'PAUSE';
                                $poenUSDT = false;
                                $remark['remark'] = '不動作';

                                $remark['msg'][] = ['message' => sprintf('<span class="label-info">「補倉-策略」</span>:4.現價(%s) ＜ 24-C(%s), 1-CDR(%s) ＜ 0(空):<span class="label-warning">不動作</span>', $symbol_price['price'], $open_24c, $symbol_1hk['cdr'])];
                            }
                        }
                        // 不做單跳過
                        if ( $poenUSDT == false ) {
                            $this->message('#開單判斷:不開單');
                            // $TargetLog->side = $openSide;
                            $remark['remark'] = '不開單';
                            $remark['msg'][] = ['message' => '「補倉-開單」:逆勢<span class="label-warning">不開單</span>'];
                            $TargetLog->remark = json_encode($remark);
                            $TargetLog->save();
                            continue;
                        } else {
                            $remark['msg'][] = ['message' => '「補倉-開單」:順勢可開單'];
                        }

                        // 不是順勢不開單
                        if ( $TargetLog->side != $openSide ) {
                            $this->message('#不是順勢:不開單');
                            // $TargetLog->side = $openSide;
                            $remark['remark'] = '不是順勢';
                            $remark['msg'][] = ['message' => '「補倉-倉位順勢」:補倉單不是順勢<span class="label-warning">不開單</span>'];
                            $TargetLog->remark = json_encode($remark);
                            $TargetLog->save();
                            continue;
                        } else {
                            $remark['msg'][] = ['message' => '「補倉-倉位順勢」:補倉單順勢開單'];
                        }

                        $this->message('＃七、開單價錢比較', 'line');
                        if ( $TargetLog->side == 'BUY' ) {
                            if ( isset($old_stop['stopPrice']) && $symbol_price['price'] > $old_stop['stopPrice']) {
                                $this->message('#做多價錢高於止損價:不開單');
                                $remark['remark'] = '價錢太高';
                                $remark['msg'][] = ['message' => sprintf('「補倉-價錢比較-做多」:現價(%s) ！＜ 止損價(%s):<span class="label-warning">不開單</span>', $symbol_price['price'], $old_stop['stopPrice'])];
                                $TargetLog->remark = json_encode($remark);
                                $TargetLog->save();
                                continue;
                            } else {
                                $remark['msg'][] = ['message' => sprintf('「補倉-價錢比較-做多」:現價(%s) ＜ 止損價(%s):補倉開單', $symbol_price['price'], $old_stop['stopPrice'])];
                            }
                        } else {
                            if ( isset($old_stop['stopPrice']) && $symbol_price['price'] < $old_stop['stopPrice']) {
                                $this->message('#做空價錢低於止損價:不開單');
                                $remark['remark'] = '價錢太低';
                                $remark['msg'][] = ['message' => sprintf('「補倉-價錢比較-做空」:現價(%s) ！＞ 止損價(%s):<span class="label-warning">不開單</span>', $symbol_price['price'], $old_stop['stopPrice'])];
                                $TargetLog->remark = json_encode($remark);
                                $TargetLog->save();
                                continue;
                            } else {
                                $remark['msg'][] = ['message' => sprintf('「補倉-價錢比較-做空」:現價(%s) ＞ 止損價(%s):補倉開單', $symbol_price['price'], $old_stop['stopPrice'])];
                            }
                        }

                        $this->message('＃八、補倉整理', 'line');
                        if ( $target->round == 1 ) {
                            $this->message('#第一次補倉');
                            $TargetLog->value = $target->value * 1;
                            $remark['msg'][] = ['message' => sprintf('「補倉-整理」:第(%d)次,價值變為(%d) 20X', $target->round, $target->value * 1)];
                        }
                        if ( $target->round == 2 ) {
                            $this->message('#第二次補倉');
                            $TargetLog->value = $target->value * 2;
                            $remark['msg'][] = ['message' => sprintf('「補倉-整理」:第(%d)次,價值變為(%d) 20X', $target->round, $target->value * 2)];
                        }
                        // 合約動作
                        $JS->setSymbol($TargetLog->symbol);
                        $JS->setSide($TargetLog->side);
                        $JS->setMarginType($cron_data->margintype);
                        $m = $JS->sendMarginType();
                        // print_r($m);
                        $JS->setLeverage($TargetLog->leverage);// 改變補倉槓桿倍數
                        $l = $JS->sendLeverage();
                        // print_r($l);
                        $remark['msg'][] = ['message' => sprintf('「補倉」:保證金模式:%s, 槓桿倍數:%s', $cron_data->margintype, $cron_data->leverage)];
                        $JS->setQuantityMax($symbol['maxMoveOrderLimit']);
                        $JS->setQuantityPrecision($symbol['quantityPrecision']);
                        $JS->setPricePrecision($symbol['pricePrecision']);
                        $JS->setTickSize($symbol['tickSize']);
                        $JS->setValue($TargetLog->value);

                        $JS->setProfit($cron_data->profit)->setStop($cron_data->stop);
                        $tmpQ = $JS->setFPrice($symbol_hour['price']);
                        // print_r($tmpQ);
                        $value = $tmpQ['price'] * $tmpQ['quantity'];
                        if ( $value > $l['maxNotionalValue'] ) {
                            $this->message('#超過槓桿上限');
                            $JS->setLeverage($cron_data->leverage);// 改變補倉槓桿倍數
                            $newl = $JS->sendLeverage();
                            // print_r($newl);
                            $JS->setValue($TargetLog->value * 2);
                            $tmpQ = $JS->setFPrice($symbol_hour['price']);
                            // print_r($tmpQ);
                            $remark['msg'][] = ['message' => sprintf('「補倉-超過槓桿上限」:槓桿(%s),交易上限(%s),補單價值(%s),調整槓桿(%s)＝＞交易上限(%s)', $TargetLog->leverage, $l['maxNotionalValue'], $value, $cron_data->leverage, $newl['maxNotionalValue'])];
                        }
                        $TargetLog->quantity = $tmpQ['quantity'];

                        $remark['msg'][] = ['message' => '準備開單'];
                        $TargetLog->remark = json_encode($remark);
                        $TargetLog->save();

                        // 建立
                        $this->message('[' . $symbol['symbol'] . ']建立:合約&止盈&止損');
                        $order = $JS->CreateUsdtOrderUpdateModel($TargetLog, $symbol['tickSize']);
                    } else {
                        $this->message('#獲取幣種資料:無');
                    }
                }
                break;
            }
        } else {
            $this->message('#獲取排程設定資料:無', 'error');
        }

        $this->message('', 'newLine');
        $this->message($this->description . ':結束', 'alert');
    }

    // 自訂輸出,為了在Controller跑時不用刪除輸出
    protected function message($message, $ty = 'info')
    {
        $string = sprintf('[UTC:%s]%s', date('Y-m-d H:i:s'), $message);
        switch ( $ty ) {
            case 'newLine':
                $this->newLine($count = 1);// 空一行
                break;
            case 'alert':
                $this->alert($string, $verbosity = null);// 圖文字
                break;
            case 'warn':
                $this->warn($string, $verbosity = null);// 黃字
                break;
            case 'error':
                $this->error($string, $verbosity = null);// 紅底白字
                break;
            case 'question':
                $this->question($string, $verbosity = null);// 藍底黑字
                break;
            case 'comment':
                $this->comment($string, $verbosity = null);// 黃字
                break;
            case 'line':
                $this->line($string, $style = null, $verbosity = null);// 亮綠字
                break;
            default:
                $this->info($string, $verbosity = null);// 深綠字
        }
    }
}
