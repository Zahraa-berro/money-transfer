<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agent_id',
        'location_id',
        'store_name',
        'opening_time',     // renamed
        'closing_time',     // renamed
        'commission_rate',
        'status',
    ];

    /**
     * Relationships
     */

    // 🔗 The user who submitted the request
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    // 🔗 The location linked to the request
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Accessors - Format times for display
     */
    public function getOpeningTimeAttribute($value)
    {
        return $value ? date('H:i', strtotime($value)) : null;
    }

    public function getClosingTimeAttribute($value)
    {
        return $value ? date('H:i', strtotime($value)) : null;
    }
}
