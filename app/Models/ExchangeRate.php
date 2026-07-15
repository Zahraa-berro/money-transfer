<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExchangeRate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'from_currency',
        'to_currency',
        'rate'
    ];

    protected $casts = [
        'rate' => 'decimal:10',
    ];

    

    public function getFormattedRateAttribute()
    {
        return number_format($this->rate, 4);
    }

    public function getCurrencyPairAttribute()
    {
        return "{$this->from_currency}/{$this->to_currency}";
    }
}
