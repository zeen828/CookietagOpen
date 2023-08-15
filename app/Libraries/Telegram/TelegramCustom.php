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
        switch ($Type) {
            default:
            case 'message':
                $telegram = TelegramMessage::create();
                $telegram->content($Data->message);
                if (count($Data->line) >= 1) {
                    foreach ($Data->line as $key=>$line) {
                        if (!empty($line['title'])) {
                                $telegram->line($line['title']);
                        }
                    }
                }
                if (count($Data->button) >= 1) {
                    foreach ($Data->button as $key=>$button) {
                        if (!empty($button['title']) && !empty($button['val'])) {
                            $telegram->button($button['title'], $button['val']);
                        }
                    }
                }
                break;
            case 'poll':
                $telegram = TelegramPoll::create();
                $telegram->question($Data->message);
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
            case 'contact':
                $telegram = TelegramContact::create();
                $telegram->firstName($Data->message);
                $telegram->lastName('笑威');
                $telegram->phoneNumber('0800092092');
                break;
            case 'file':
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
            case 'location':
                $telegram = TelegramLocation::create();
                $telegram->latitude('40.6892494');
                $telegram->longitude('-74.0466891');
                break;
        }
        if (!empty($Token)) {
            $telegram->telegram->setToken($Token);// 切換Token
        }
        $telegram->to($ChatId);
        $telegram->send();
        // print_r($telegram);
        unset($telegram);

        return true;
    }
}