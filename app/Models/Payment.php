<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = ['order_id','amount','method','status','transaction_id','meta'];
    protected $casts = [
        'amount' => 'decimal:2',
        'meta'   => 'array',
    ];

    public function order() { return $this->belongsTo(Order::class); }
}
