<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class Staff extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'staff';

    protected $fillable = [
        'school_id',
        'name',
        'email',
        'mobile',
        'department',
        'designation',
        'photo',
        'password',
        'plain_password',
        'status',
    ];

    protected $hidden = ['password'];

    public function classTeacherAssignment()
{
    return $this->hasOne(ClassTeacherAssignment::class, 'staff_id');
}

}
