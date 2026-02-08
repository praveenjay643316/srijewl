<?php   

// app/Models/LiveOrder.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'product_id',
        'gram',
        'gold_or_silver',
        'other_info',
        'status',
        'user_id'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
