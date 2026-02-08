<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Scheme extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'scheme_type_id',
        'metal_id',
        'min_amount',
        'max_amount',
        'duration_months',
        'bonus_percentage',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'bonus_percentage' => 'decimal:2',
    ];

    public function schemeType()
    {
        return $this->belongsTo(SchemeType::class);
    }

    public function metal()
    {
        return $this->belongsTo(MetalPrice::class, 'metal_id');
    }

    public function enrollments()
    {
        return $this->hasMany(SchemeEnrollment::class);
    }

    public function image()
    {
        return $this->hasOne(\App\Models\SchemeImage::class, 'scheme_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getCurrentMetalPrice()
    {
        return $this->metal ? $this->metal->price_per_gram : 0;
    }
}