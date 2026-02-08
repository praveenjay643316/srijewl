<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Add all fields that you want to mass assign
    protected $fillable = [
        'name',
        'price',
        'weight',
        'type_id',
        'image',
        'subcategory_id',
    ];

    // Relationships
    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function type()
    {
        return $this->belongsTo(Type::class);
    }
}
