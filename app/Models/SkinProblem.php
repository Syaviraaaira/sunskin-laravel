<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkinProblem extends Model
{
    use HasFactory;

    protected $fillable = [
        'problem_name',
        'description',
    ];
}
