<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TrustScoreAlert extends Notification implements ShouldQueue
{
    use Queueable;

    protected $score;
    protected $riskLevel;

    public function __construct($score, $riskLevel)
    {
        $this->score = $score;
        $this->riskLevel = $riskLevel;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        $riskMessages = [
            'low' => 'منخفض ✅',
            'medium' => 'متوسط ⚠️',
            'high' => 'مرتفع 🚨',
        ];

        return (new MailMessage)
            ->subject('🔐 تنبيه Trust Score - ' . config('app.name'))
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('تم رصد تغير في مستوى الثقة الخاص بك.')
            ->line('📊 **Trust Score الحالي:** ' . $this->score . '%')
            ->line('⚠️ **مستوى المخاطر:** ' . ($riskMessages[$this->riskLevel] ?? $this->riskLevel))
            ->line('🛡️ **نصيحة:** ' . $this->getAdvice($this->riskLevel))
            ->action('عرض التفاصيل', url('/trust-score'))
            ->line('شكراً لاستخدامك ' . config('app.name'));
    }

    public function toArray($notifiable)
    {
        return [
            'score' => $this->score,
            'risk_level' => $this->riskLevel,
            'message' => 'تغير Trust Score إلى ' . $this->score . '%',
            'advice' => $this->getAdvice($this->riskLevel),
        ];
    }

    private function getAdvice($riskLevel)
    {
        return match($riskLevel) {
            'low' => 'حافظ على سلوكك الآمن 🟢',
            'medium' => 'تأكد من أنك تستخدم جهازك المعتاد 📱',
            'high' => 'تحقق من حسابك فوراً! قد يكون هناك نشاط مشبوه 🚨',
            default => 'تابع حسابك باستمرار',
        };
    }
}
