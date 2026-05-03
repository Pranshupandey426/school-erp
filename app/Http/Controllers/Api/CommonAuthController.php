<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Staff;
use Illuminate\Support\Facades\Hash;

class CommonAuthController extends Controller
{
    public function login(Request $request)
    {
        // ✅ VALIDATION
        $request->validate([
            'role' => 'required|in:student,staff',
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 🎯 ROLE CHECK
        if ($request->role === 'student') {

            $user = Student::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid email'
                ], 401);
            }

            if ($request->password !== $user->password) {
    return response()->json([
        'success' => false,
        'message' => 'Invalid password'
    ], 401);
}

            if ($user->status !== 'active') {
                return response()->json([
                    'success' => false,
                    'message' => 'Account inactive'
                ], 403);
            }

            $token = $user->createToken('student-token')->plainTextToken;

            return response()->json([
                'success' => true,
                'role' => 'student',
                'message' => 'Login successful',
                'token' => $token,
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'class_id' => $user->class_id,
'section_id' => $user->section_id,
                    'roll_number' => $user->roll_number,
                    'status' => $user->status,
                    'school_id' => $user->school_id,
                    'photo' => $user->photo 
                        ? url('storage/student_photos/' . $user->photo) 
                        : null
                ]
            ]);
        }

        // 🎯 STAFF LOGIN
        if ($request->role === 'staff') {

            $user = Staff::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid email'
                ], 401);
            }

            if ($request->password !== $user->password) {
    return response()->json([
        'success' => false,
        'message' => 'Invalid password'
    ], 401);
}

            if ($user->status !== 'active') {
                return response()->json([
                    'success' => false,
                    'message' => 'Account inactive'
                ], 403);
            }

            $token = $user->createToken('staff-token')->plainTextToken;

            $classTeacher = \App\Models\ClassTeacherAssignment::with('class','section')
    ->where('staff_id', $user->id)
    ->first();

            return response()->json([
    'success' => true,
    'role' => 'staff',
    'message' => 'Login successful',
    'token' => $token,

    // 🔥 ADD THIS
    'is_class_teacher' => $classTeacher ? true : false,

    'class_teacher_data' => $classTeacher ? [
        'class_id' => $classTeacher->class_id,
        'class_name' => $classTeacher->class->name ?? null,
        'section_id' => $classTeacher->section_id,
        'section_name' => $classTeacher->section->section_name ?? null,
    ] : null,

    'data' => [
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'mobile' => $user->mobile,
        'department' => $user->department,
        'designation' => $user->designation,
        'photo' => $user->photo 
            ? url('storage/staff_photos/' . $user->photo) 
            : null,
        'status' => $user->status,
        'school_id' => $user->school_id
    ]
]);
        }
    }
}