<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    use HasFactory;

    protected $table = 'memberships';

    protected $fillable = [
        'name',
        'relationship_name',
        'address',
        'date_of_birth',
        'date_of_anniversary',
        'phone',
        'aadhar_number',
        'pan_number',
        'gas_bill_photo',
        'referral_number',
        'live_photo',
    ];

    // Accessors to return full image URL automatically
    protected $appends = ['gas_bill_photo_url', 'live_photo_url'];

    public function getGasBillPhotoUrlAttribute()
    {
        if ($this->gas_bill_photo) {
            return url($this->gas_bill_photo);
        }
        return null;
    }

    public function getLivePhotoUrlAttribute()
    {
        if ($this->live_photo) {
            return url($this->live_photo);
        }
        return null;
    }
}
