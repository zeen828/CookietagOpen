<?php

namespace App\Admin\Actions\Telegram;

use Encore\Admin\Actions\RowAction;
use Illuminate\Database\Eloquent\Model;
// 紙飛機
use App\Libraries\Telegram\TelegramCustom;

class SendMessage extends RowAction
{
    public $name = '發送訊息';

    public function handle(Model $model)
    {
        // $model ...
        // print_r($model);
        $cron = $model;
        if (!empty($cron)) {
            // 使用自創lib，紙非幾自訂規則
            $libTCR = new TelegramCustom();
            $ChatId = $cron->rChannel->chat_id;
            // 呼叫 Telegram Lib 做發送
            $libTCR->SendRouter($Token = '', $cron->output, $ChatId, $cron);
            // $cron->send = true;
            // $cron->save();
        }

        return $this->response()->success('Success message.')->refresh();
    }

}