<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
// 紙飛機
use NotificationChannels\Telegram\TelegramChannel;
use NotificationChannels\Telegram\TelegramMessage;

class TelegramNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
        echo '__construct';
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        echo 'via';
        // return ['mail'];
        return [TelegramChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        echo 'toMail';
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        echo 'toArray';
        return [
            //
        ];
    }

    public function toTelegram($notifiable)
    {
        echo 'toTelegram';
        return TelegramMessage::create()
            ->content('Hello, this is a notification from my Laravel app!');
    }

    // 如果你還希望在其他通知頻道發送通知，可以添加其他 toXxx() 方法

    public function routeNotificationForTelegram()
    {
        echo 'routeNotificationForTelegram';
        return '6661171587';
        // return 'YOUR_TELEGRAM_CHAT_ID';
    }
}
