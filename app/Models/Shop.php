<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    protected $fillable = [
        'shop_name',
        'shop_contact_number',
        'shop_personal_number',
        'shop_email',
        'shop_image',
        'shop_address',
        'shop_timing',
        'location_url'
    ];
}
