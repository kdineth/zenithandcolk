<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cart extends Model
{
    use HasFactory;

    // Viva: one cart per user; many items
    protected $fillable = ['user_id', 'status']; // e.g., active, converted, abandoned

    public function user()      { return $this->belongsTo(User::class); }   // Cart owner
    public function items()     { return $this->hasMany(CartItem::class); } // Line items
}
