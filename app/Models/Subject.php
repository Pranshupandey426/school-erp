<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $table = 'subjects';
    protected $fillable = [
    'school_id',
    'class_id',
    'section_id', 
    'name',
    'code',
    'type',
    'credit',
    'status'
];


public function class()
{
    return $this->belongsTo(\App\Models\SchoolClass::class, 'class_id');
}

public function section()
{
    return $this->belongsTo(\App\Models\Section::class, 'section_id');
}

}

