<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GenericNotification extends Notification
{
    use Queueable;

    protected $title;
    protected $message;
    protected $link;
    protected $icon;
    protected $color;
    protected $ctaText;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        string $title,
        string $message,
        string $link = '',
        string $icon = 'fa fa-info-circle',
        string $color = 'bg-primary',
        string $ctaText = 'View Details'
    ) {
        $this->title = $title;
        $this->message = $message;
        $this->link = $link;
        $this->icon = $icon;
        $this->color = $color;
        $this->ctaText = $ctaText;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject($this->title)
            ->line($this->message);

        if ($this->link) {
            $mail->action($this->ctaText, $this->link);
        }

        return $mail;
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'link' => $this->link,
            'icon' => $this->icon,
            'color' => $this->color,
            'ctaText' => $this->ctaText,
        ];
    }
}
