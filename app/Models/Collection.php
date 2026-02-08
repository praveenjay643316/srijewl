<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    use HasFactory;


// In Subcategory.php
protected $fillable = ['name', 'image'];

    // Subcategory.php
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    // Subcategory.php
    public function products()
    {
        return $this->hasMany(Product::class);
    }
public function subcategories()
    {
        return $this->hasMany(Subcategory::class);
    }

}
