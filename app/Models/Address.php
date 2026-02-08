<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'house_or_building_no',
        'address_line_1',
        'address_line_2',
        'landmark',
        'active_status',
        'name',
        'longitude',
        'latitude',
         'pincode'

    ];
}
