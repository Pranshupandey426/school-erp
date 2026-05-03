<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'school_class_id',
        'section_name',
        'classroom_id',
    ];

    // Relationships (optional, but useful)
   public function schoolClass()
{
    return $this->belongsTo(\App\Models\SchoolClass::class, 'school_class_id');
}

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }


    
}

