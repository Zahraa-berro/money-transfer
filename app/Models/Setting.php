<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'user_id',
        'email_notifications',
        'sms_notifications',
        'app_notifications',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
