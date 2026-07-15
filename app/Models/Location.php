<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    public function agents()
    {
        return $this->hasMany(Agent::class);
    }

    protected $fillable = [
        'location_lat',
        'location_lng',
    ];
    public function agentRequests()
    {
        return $this->hasMany(AgentRequest::class);
    }

    // Add this accessor method
    public function getLocationNameAttribute()
    {
        // Format the coordinates into a readable location name
        return "Lat: " . number_format($this->location_lat, 6) . ", Lng: " . number_format($this->location_lng, 6);
    }
}
