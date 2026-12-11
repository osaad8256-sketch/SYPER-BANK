<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BehaviorLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'keystroke_speed',
        'keystroke_variance',
        'mouse_speed',
        'mouse_accuracy',
        'device_type',
        'os',
        'browser',
        'screen_resolution',
        'timezone',
        'ip_address',
        'location',
        'login_time',
    ];

    protected $casts = [
        'login_time' => 'datetime',
        'keystroke_speed' => 'decimal:2',
        'keystroke_variance' => 'decimal:2',
        'mouse_speed' => 'decimal:2',
        'mouse_accuracy' => 'decimal:2',
    ];

    // ========== العلاقات ==========

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
