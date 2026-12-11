<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class TransactionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $transaction;
    protected $message;

    public function __construct($transaction, $message)
    {
        $this->transaction = $transaction;
        $this->message = $message;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('تنبيه من CyberBank')
            ->greeting('مرحباً ' . $notifiable->name)
            ->line($this->message)
            ->line('المبلغ: ' . number_format($this->transaction->amount, 2) . ' EGP')
            ->line('التاريخ: ' . $this->transaction->created_at->format('Y-m-d H:i'))
            ->action('عرض التفاصيل', url('/transactions'))
            ->line('شكراً لاستخدامك CyberBank');
    }

    public function toArray($notifiable)
    {
        return [
            'transaction_id' => $this->transaction->id,
            'message' => $this->message,
            'amount' => $this->transaction->amount,
            'type' => $this->transaction->type,
            'status' => $this->transaction->status,
        ];
    }
}
