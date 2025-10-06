<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tag extends Model
{
    use HasFactory;

    // Viva: many-to-many labels for products
    protected $fillable = ['name', 'slug'];

    public function products() { return $this->belongsToMany(Product::class)->withTimestamps(); }
}
