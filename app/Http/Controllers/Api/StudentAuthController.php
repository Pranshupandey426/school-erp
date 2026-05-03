<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class StudentAuthController extends Controller
{
    public function login(Request $request)
    {
        // ✅ Validate
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // ✅ Check student
        $student = Student::where('email', $request->email)->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email'
            ], 401);
        }

        // ✅ Check password
        if (!Hash::check($request->password, $student->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid password'
            ], 401);
        }

        // ✅ Check status
        if ($student->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Account inactive'
            ], 403);
        }

        // ✅ Generate token
        $token = $student->createToken('student-token')->plainTextToken;

        // ✅ Response
        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'token' => $token,
            'data' => [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'phone' => $student->phone,
                'class' => $student->class,
                'section' => $student->section,
                'roll_number' => $student->roll_number,
                'status' => $student->status,
                'school_id' => $student->school_id,
                'photo' => $student->photo 
    ? url('storage/student_photos/' . $student->photo) 
    : null
            ]
        ]);
    }
}