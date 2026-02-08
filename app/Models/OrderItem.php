<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'product_name', 'quantity', 'price', 'total','image','weight','type'
    ];

    protected $appends = ['image_url'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function getImageUrlAttribute()
{
    return $this->image ? url($this->image) : null;
}

}

