<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ClassTeacherAssignment extends Model
{  
    use HasFactory;
    protected $fillable = [
        'class_id',
        'section_id',
        'staff_id',
        'email',
        'mobile'
    ];

    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function schoolClass()
{
    return $this->belongsTo(SchoolClass::class, 'class_id');
}
}
