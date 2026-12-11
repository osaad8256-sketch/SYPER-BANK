<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecurityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'session_id', 'ip_address', 'user_agent',
        'device_type', 'browser', 'risk_score', 'risk_level',
        'behavior_data', 'is_suspicious', 'action'
    ];

    protected $casts = [
        'behavior_data' => 'array',
        'is_suspicious' => 'boolean',
        'risk_score' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRiskLevelLabel()
    {
        return match($this->risk_level) {
            'low' => '🟢 Low Risk',
            'medium' => '🟡 Medium Risk',
            'high' => '🟠 High Risk',
            'critical' => '🔴 Critical Risk',
            default => '⚪ Unknown',
        };
    }
}
