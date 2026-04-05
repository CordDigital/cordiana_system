<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DomainExpirationNotification extends Notification
{
    use Queueable;

    protected $domain;
    protected $daysLeft;
    /**
     * Create a new notification instance.
     */
    public function __construct($domain, $daysLeft)
    {
        $this->domain = $domain;
        $this->daysLeft = $daysLeft;
    }
    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Domain Expiration Notice: {$this->domain->name}")
            ->line("Your domain '{$this->domain->name}' will expire in {$this->daysLeft} days.")
            ->action('Renew Now', url('/domains/' . $this->domain->id))
            ->line('Please take action before expiration.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => "Domain '{$this->domain->name}' expires in {$this->daysLeft} days.",
            'link' => url('/domains/' . $this->domain->id),
            'icon' => 'fa fa-exclamation-triangle',
            'color' => 'bg-warning',
        ];
    }
}
