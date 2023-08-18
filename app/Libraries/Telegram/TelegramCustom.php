<?php

namespace App\Libraries\Telegram;

// 紙飛機
use NotificationChannels\Telegram\TelegramUpdates;
use NotificationChannels\Telegram\TelegramMessage;
use NotificationChannels\Telegram\TelegramPoll;
use NotificationChannels\Telegram\TelegramContact;
use NotificationChannels\Telegram\TelegramFile;
use NotificationChannels\Telegram\TelegramLocation;

class TelegramCustom
{
    protected $user;

    public function __construct()
    {
    }

    public function SendRouter($Token = '', $Type = 'message', $ChatId, $Data)
    {
        // 防呆沒資料
        if (empty($Data))
            return false;
        // 分類啟用不同的Class
        switch ($Type) {
            default:
            case 'message':// 訊息
                $telegram = TelegramMessage::create();
                $telegram->content($Data->message);
                // 訊息特有Line
                if (count($Data->line) >= 1) {
                    foreach ($Data->line as $key=>$line) {
                        if (!empty($line['title'])) {
                                $telegram->line($line['title']);
                        }
                    }
                }
                break;
            case 'poll':// 投票
                $telegram = TelegramPoll::create();
                $telegram->question($Data->message);
                // 投票特有
                if (count($Data->poll) >= 1) {
                    $poll_arr = [];
                    foreach ($Data->poll as $key=>$poll) {
                        // if (!empty($poll['title']) && !empty($poll['val'])) {
                        if (!empty($poll['title'])) {
                            // $telegram->choices(['Yes', 'No']);
                            $poll_arr[] = $poll['title'];
                        }
                    }
                    $telegram->choices($poll_arr);
                }
                break;
            case 'contact':// 名片
                $telegram = TelegramContact::create();
                $telegram->phoneNumber($Data->message);
                // 挪用來使用
                if (count($Data->poll) >= 1) {
                    $poll_arr = [];
                    foreach ($Data->poll as $key=>$poll) {
                        if (!empty($poll['title']) && !empty($poll['val'])) {
                            $telegram->firstName($poll['title']);
                            $telegram->lastName($poll['val']);
                        }
                    }
                    $telegram->choices($poll_arr);
                }
                break;
            case 'file':// 檔案
                $telegram = TelegramFile::create();
                $telegram->content($Data->message);
                if (count($Data->file) >= 1) {
                    foreach ($Data->file as $key=>$file) {
                        if (empty($file['val']))
                            continue;// 跳出當次迴圈
                        switch ($file['type']) {
                            case 'photo':
                                $telegram->photo($file['val']);
                                break;
                            case 'gif':// O
                                $telegram->animation($file['val']);
                                break;
                            case 'video':// O
                                $telegram->video($file['val']);
                                break;
                            case 'pdf':
                                $telegram->document($file['val'], 'sample.pdf');
                                break;
                            case 'mp3':
                                $telegram->audio($file['val']);
                                break;
                            default:
                            $telegram->file($file['val'], $file['type']);
                                break;
                        }                        
                    }
                }
                break;
            case 'location':// 座標
                $telegram = TelegramLocation::create();
                // 挪用來使用
                if (count($Data->poll) >= 1) {
                    $poll_arr = [];
                    foreach ($Data->poll as $key=>$poll) {
                        if (!empty($poll['title']) && !empty($poll['val'])) {
                            $telegram->latitude($poll['title']);
                            $telegram->longitude($poll['val']);
                        }
                    }
                    $telegram->choices($poll_arr);
                }
                break;
        }
        // 共用按鈕
        if (count($Data->button) >= 1) {
            foreach ($Data->button as $key=>$button) {
                if (!empty($button['title']) && !empty($button['val'])) {
                    $telegram->button($button['title'], $button['val']);
                }
            }
        }
        // 如果有指定Token做替換
        if (!empty($Token)) {
            $telegram->telegram->setToken($Token);// 切換Token
        }
        $telegram->to($ChatId);
        $telegram->send();
        // print_r($telegram);
        unset($telegram);

        return true;
    }

    // 直接發送訊息
    public function SendMessage($Token = '', $ChatId, $message, $lines = [], $buttons = [])
    {
        // 防呆如果沒訊息一切白搭
        if (empty($message))
            return true;
        $telegram = TelegramMessage::create();
        // 如果有指定Token做替換
        if (!empty($Token)) {
            $telegram->telegram->setToken($Token);// 切換Token，不同發送者使用
        }
        $telegram->to($ChatId);
        $telegram->content($message);
        // 訊息特有Line
        if (count($lines) >= 1) {
            foreach ($lines as $key=>$line) {
                if (!empty($line['title'])) {
                        $telegram->line($line['title']);
                }
            }
        }
        // 共用按鈕
        if (count($buttons) >= 1) {
            foreach ($buttons as $key=>$button) {
                if (!empty($button['title']) && !empty($button['val'])) {
                    $telegram->button($button['title'], $button['val']);
                }
            }
        }
        $telegram->send();
        // print_r($telegram);
        unset($telegram);

        return true;
    }

    public function SendFileMessage($Token = '', $ChatId, $message, $lines = [], $buttons = [])
    {
        // 防呆如果沒訊息一切白搭
        if (empty($message))
            return true;
            $telegram = TelegramFile::create();
            $telegram->content($Data->message);

        $telegram = TelegramMessage::create();
        // 如果有指定Token做替換
        if (!empty($Token)) {
            $telegram->telegram->setToken($Token);// 切換Token，不同發送者使用
        }
        $telegram->to($ChatId);
        $telegram->content($message);
        // 訊息特有Line
        if (count($lines) >= 1) {
            foreach ($lines as $key=>$line) {
                if (!empty($line['title'])) {
                        $telegram->line($line['title']);
                }
            }
        }
        // 共用按鈕
        if (count($buttons) >= 1) {
            foreach ($buttons as $key=>$button) {
                if (!empty($button['title']) && !empty($button['val'])) {
                    $telegram->button($button['title'], $button['val']);
                }
            }
        }
        $telegram->send();
        // print_r($telegram);
        unset($telegram);

        return true;
    }
}