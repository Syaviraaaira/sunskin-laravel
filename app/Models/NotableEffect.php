<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotableEffect extends Model
{
    use HasFactory;

    protected $fillable = ['effect_name', 'description'];
}
