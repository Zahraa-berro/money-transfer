<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Beneficiary extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'user_id', 'account_id', 'full_name', 'bank_name',
        'account_number', 'country', 'currency', 'phone', 'isAccount'
    ];

    /**
     * Validate if beneficiary is active and valid
     */
    public function isValid()
    {
        // For account beneficiaries, check if the account exists and is verified
        if ($this->isAccount) {
            return $this->account && $this->account->verified;
        }
        
        // For non-account beneficiaries, check required fields based on payout method
        if (!empty($this->bank_name)) {
            // Bank transfer - need bank details
            return !empty($this->bank_name) && !empty($this->account_number);
        } else {
            // Cash pickup - need basic info
            return !empty($this->full_name) && !empty($this->country);
        }
    }

    /**
     * Get the payout method type
     */
    public function getPayoutMethodAttribute()
    {
        if ($this->isAccount) {
            return 'wallet';
        } elseif (!empty($this->bank_name)) {
            return 'bank';
        } else {
            return 'cash';
        }
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 🔗 If this beneficiary corresponds to an internal user account.
     */
    public function account()
    {
        return $this->belongsTo(User::class, 'account_id');
    }

    public function transfers()
    {
        return $this->hasMany(Transfer::class);
    }
}