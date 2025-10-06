<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Media extends Model
{
    use HasFactory;

    protected $fillable = ['product_id','disk','path','type','is_primary','position'];
    protected $casts = [
        'is_primary' => 'boolean',
        'position'   => 'integer',
    ];

    public function product() { return $this->belongsTo(Product::class); }
}
