<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkincareProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name',
        'brand',
        'category',
        'skin_type',
        'description',
        'image',
        'price',
    ];
}
