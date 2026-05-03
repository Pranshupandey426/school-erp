<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $fillable = [
        'name',
        'address',
        'principal_name',
        'principal_phone',
        'max_classes',
        'max_students',
        'max_staff',
        'status',
        'plan_id'
    ];

    public function admins()
    {
        return $this->hasMany(User::class);
    }
    public function plan()
{
    return $this->belongsTo(\App\Models\Plan::class);
}
}