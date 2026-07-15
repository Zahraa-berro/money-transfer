<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agent extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'store_name',
        'location_id',
        'opening_time',
        'closing_time', 
        'commission_rate',
        'approved',
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'approved' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'opening_time' => 'datetime',
        'closing_time' => 'datetime', 
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function transfers()
    {
        return $this->hasMany(Transfer::class);
    }

    public function requests()
    {
        return $this->hasMany(AgentRequest::class);
    }

    public function isCurrentlyOpen()
    {
        if (!$this->opening_time || !$this->closing_time) {
            return false;
        }

        $now = now();
        $currentTime = $now->format('H:i:s');
        $opening = $this->opening_time->format('H:i:s');
        $closing = $this->closing_time->format('H:i:s');
        
        return $currentTime >= $opening && $currentTime <= $closing;
    }
}