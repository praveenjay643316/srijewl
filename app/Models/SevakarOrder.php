<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SevakarOrder extends Model
{
    use HasFactory;

    protected $table = 'sevakar_orders';

    protected $fillable = [
        'category',
        'shop_name',
        'item_details',
        'special_request',
        'photo',
    ];
}
