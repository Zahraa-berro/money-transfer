<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MoneyCollectedNotification extends Notification
{
    use Queueable;

    public $transfer;

    public function __construct($transfer)
    {
        $this->transfer = $transfer;
    }

    public function via($notifiable)
    {
        $channels = [];



         $channels[] = 'mail';

        return $channels;
    }

    public function toMail($notifiable)
    {
        $transfered_amount = $this->transfer->amount * $this->transfer->exchange_rate;
        return (new MailMessage)
            ->subject("Your Transfer Was Collected")
            ->line("Your beneficiary {$this->transfer->beneficiary->full_name} collected the money.")
            ->line("Amount: " . currency_symbol($this->transfer->currency_to) . number_format($transfered_amount, 2))
            ->line("Agent: {$this->transfer->agent->store_name}")
            ->line("Tracking Code: {$this->transfer->tracking_code}")
            ->line('Thank you for using our service!');
    }

    public function toArray($notifiable)
    {
        return [
            'title'   => 'Money Collected',
            'message' => "Your beneficiary {$this->transfer->beneficiary->full_name} has collected the money.",
            'amount'  => $this->transfer->amount,
            'agent'   => $this->transfer->agent->user->name,
            'tracking_code' => $this->transfer->tracking_code,
        ];
    }
}
