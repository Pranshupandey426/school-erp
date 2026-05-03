<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'max_students',
        'max_staff',
        'max_classes',
        'price'
    ];
   
}