<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassNote extends Model
{
    use HasFactory;
    protected $fillable = [
    'school_id',
    'class_id',
    'section_id',
    'teacher_id',
    'title',
    'file'
];
}
