<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrustScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'score',
        'risk_level',
        'triggered_action',
    ];

    protected $casts = [
        'score' => 'decimal:2',
    ];

    // ========== العلاقات ==========

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
