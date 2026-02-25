<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = [
        'Name',
        'Description',
        'Ingredients',
        'Instructions',
    ];
}
