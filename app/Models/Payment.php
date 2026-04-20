<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['order_id', 'reference', 'method', 'status', 'amount', 'meta', 'paid_at'];

    protected $casts = [
        'amount' => 'float',
        'meta' => 'array',
        'paid_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
