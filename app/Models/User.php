<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'security_level',
        'loyalty_points',
        'behavioral_signature',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'loyalty_points' => 'integer',
        ];
    }

    // ===== العلاقات =====
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function itineraries()
    {
        return $this->hasMany(Itinerary::class);
    }

    public function securityLogs()
    {
        return $this->hasMany(SecurityLog::class);
    }

    // ===== دوال المساعدة =====
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isEmployee()
    {
        return $this->role === 'employee';
    }

    public function getTotalSpent()
    {
        return $this->tickets()->where('is_paid', true)->sum('total_price');
    }

    public function getSecurityRiskLevel()
    {
        $lastLog = $this->securityLogs()->latest()->first();
        return $lastLog ? $lastLog->risk_level : 'low';
    }

    public function getSecurityRiskScore()
    {
        $lastLog = $this->securityLogs()->latest()->first();
        return $lastLog ? $lastLog->risk_score : 0;
    }
}
