<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    use HasFactory;

    protected $fillable = [
    'school_id',
    'section_id',
    'day',
    'subject_id',   // 🔥 FIX
    'teacher_id',   // 🔥 FIX
    'is_lunch',
    'start_time',
    'end_time',
];

    // Relationships
    public function section()
    {
        return $this->belongsTo(Section::class);
    }
public function subject()
{
    return $this->belongsTo(\App\Models\Subject::class);
}

public function teacher()
{
    return $this->belongsTo(\App\Models\Staff::class, 'teacher_id');
}

}
