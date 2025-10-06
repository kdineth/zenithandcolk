<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','number','status','subtotal','discount','shipping','tax','total','payment_status','placed_at'
    ];
    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'shipping' => 'decimal:2',
        'tax'      => 'decimal:2',
        'total'    => 'decimal:2',
        'placed_at'=> 'datetime',
    ];

    public function user()    { return $this->belongsTo(User::class); }
    public function items()   { return $this->hasMany(OrderItem::class); }
    public function payments(){ return $this->hasMany(Payment::class); } // we allow multiple payments
}
