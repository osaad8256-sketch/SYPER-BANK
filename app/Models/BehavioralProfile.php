<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BehavioralProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'avg_keystroke_speed',
        'std_keystroke_speed',
        'avg_mouse_speed',
        'std_mouse_speed',
        'common_devices',
        'common_devices_fingerprints',
        'common_locations',
        'common_login_times',
        'last_updated',
    ];

    protected $casts = [
        'common_devices' => 'array',
        'common_devices_fingerprints' => 'array',
        'common_locations' => 'array',
        'common_login_times' => 'array',
        'last_updated' => 'datetime',
        'avg_keystroke_speed' => 'decimal:2',
        'std_keystroke_speed' => 'decimal:2',
        'avg_mouse_speed' => 'decimal:2',
        'std_mouse_speed' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
