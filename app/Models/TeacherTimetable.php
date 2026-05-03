<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class TeacherTimetable extends Model
{
    protected $fillable = [
        'school_id',
        'staff_id',
        'day',
        'start_time',
        'end_time',
        'class_id',
        'section_id',
        'subject_id',
        'is_free'
    ];

    public function teacher()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}