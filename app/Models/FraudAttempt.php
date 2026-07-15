<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FraudAttempt extends Model
{
    use HasFactory;

    const ATTEMPT_TYPES = [
        'failed_login_attempts' => 'failed_login_attempts',
        'suspicious_transaction' => 'suspicious_transaction',
        'duplicate_transaction' => 'duplicate_transaction',
        'high_frequency_transaction' => 'high_frequency_transaction',
        'large_transaction' => 'large_transaction'
    ];

    protected $fillable = [
        'user_id', 'attempt_type', 'details', 'ip_address',
        'user_agent', 'blocked', 'resolved_at'
    ];

    protected $casts = [
        'blocked' => 'boolean',
        'resolved_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeBlocked($query)
    {
        return $query->where('blocked', true);
    }

    public function scopeResolved($query)
    {
        return $query->whereNotNull('resolved_at');
    }

    public function scopeUnresolved($query)
    {
        return $query->whereNull('resolved_at');
    }

    public function scopeRecent($query, $time = null)
    {
        $time = $time ?: now()->subHour();
        return $query->where('created_at', '>=', $time);
    }

    public function resolve()
    {
        $this->update([
            'resolved_at' => now(),
            'blocked' => false
        ]);
    }

public function getAttemptTypeBadgeClass()
{
    switch ($this->attempt_type) {
        case 'failed_login_attempts':
            return 'bg-danger';
        case 'suspicious_transaction':
            return 'bg-warning';
        case 'duplicate_transaction':
            return 'bg-purple';
        case 'large_transaction':
            return 'bg-info';
        default:
            return 'bg-secondary';
    }
}
}