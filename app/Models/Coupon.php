<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_value',
        'expiry_date',
        'status'
    ];

    public function isValid($orderTotal = 0)
    {
        if ($this->status != 1) return false;
        
        if ($this->expiry_date && \Carbon\Carbon::parse($this->expiry_date)->isPast()) {
            return false;
        }

        if ($orderTotal < $this->min_order_value) {
            return false;
        }

        return true;
    }

    public function calculateDiscount($orderTotal)
    {
        if ($this->type == 'percent') {
            return ($orderTotal * $this->value) / 100;
        }
        return $this->value;
    }
}
