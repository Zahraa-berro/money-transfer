<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransferFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'transfer_type',
        'fixed_fee',
        'percentage_fee'
    ];

    protected $casts = [
        'fixed_fee' => 'decimal:2',
        'percentage_fee' => 'decimal:2'
    ];

    public function getFormattedFixedFeeAttribute()
    {
        return '$' . number_format($this->fixed_fee, 2);
    }

    public function getFormattedPercentageFeeAttribute()
    {
        return $this->percentage_fee . '%';
    }
}