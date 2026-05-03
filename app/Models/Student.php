<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class Student extends Authenticatable
{
    use HasApiTokens, HasFactory;

    protected $table = 'students';

    protected $fillable = [
        'school_id',
        'name',
        'email',
        'password',
        'plain_password', 
        'phone',
        'roll_number',
        'class_id',
        'section_id',
        'photo',
        'dob',
        'gender',
        'address',
        'status'
    ];

    protected $hidden = [
        'password'
    ];

    public function class()
{
    return $this->belongsTo(\App\Models\SchoolClass::class, 'class_id');
}

public function section()
{
    return $this->belongsTo(\App\Models\Section::class, 'section_id');
}

public function schoolClass()
{
    return $this->belongsTo(\App\Models\SchoolClass::class, 'class_id');
}

public function sectionRel()
{
    return $this->belongsTo(\App\Models\Section::class, 'section_id');
}

}