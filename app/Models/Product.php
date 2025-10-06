<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['sku','name','slug','description','price','stock','is_active'];
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

    public function media()         { return $this->hasMany(Media::class); }
    public function reviews()       { return $this->hasMany(Review::class); }
    public function orderItems()    { return $this->hasMany(OrderItem::class); }
    public function cartItems()     { return $this->hasMany(CartItem::class); }
    public function wishlistItems() { return $this->hasMany(WishlistItem::class); }
    public function tags()          { return $this->belongsToMany(Tag::class, 'product_tag')->withTimestamps(); }
}
