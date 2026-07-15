<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MoneyReceivedNotification extends Notification
{
    use Queueable;

    public $transfer;

    public function __construct($transfer)
    {
        $this->transfer = $transfer;
    }

    // ✅ Always send email (no settings)
    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject("You Received Money")
            ->line("You have received money from {$this->transfer->sender->name}.")
            ->line("Amount: $" . number_format($this->transfer->amount, 2))
            ->line("Payout Method: Wallet Transfer")
            ->line("Tracking Code: {$this->transfer->tracking_code}")
            ->line('Thank you for using our service!');
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Money Received',
            'message' => "{$this->transfer->sender->name} sent you $" . number_format($this->transfer->amount, 2),
            'amount' => $this->transfer->amount,
            'sender' => $this->transfer->sender->name,
            'tracking_code' => $this->transfer->tracking_code,
        ];
    }
}
