<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'imagepath',
        'quantity',
        'price',
        'category_id',
    ];


    public function category()
    {
        return $this->belongsTo(category::class, 'category_id');
    }

    public function ProductPhoto()
    {
        return $this->hasMany(ProductPhoto::class);
    }
}
