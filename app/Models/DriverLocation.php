<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverLocation extends Model
{
    use HasFactory;


    protected $table = 'driver_locations';

    // Define which attributes can be mass-assigned
    protected $fillable = [
        'driver_id', 
        'latitude', 
        'longitude',
    ];

    // Optionally, if you want to define a relationship to the Driver model
    public function driver()
    {
        return $this->belongsTo(User::class);
    }
}
