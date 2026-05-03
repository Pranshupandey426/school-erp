<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class ClassNotice extends Model
{
    protected $fillable = [
        'school_id',
        'class_id',
        'section_id',
        'staff_id',
        'title',
        'description',
        'pdf'
    ];

    public function class()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }
}