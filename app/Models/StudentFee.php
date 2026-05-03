<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentFee extends Model
{
    use HasFactory;
    protected $fillable = [
    'student_id',
    'month',
    'amount',
    'conveyance',
    'fine_amount',
    'fine_reason',
    'paid_date'
];

public function student()
{
    return $this->belongsTo(\App\Models\Student::class);
}
}
