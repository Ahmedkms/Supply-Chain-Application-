<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'user_id',
        'name',
        'sku',
        'category',
        'image_url',
        'stock_quantity',
        'price',
        'sold_count',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function supplier()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
