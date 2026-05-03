<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Staff;
use Illuminate\Support\Facades\Hash;

class StaffAuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validate
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 2. Check staff
        $staff = Staff::where('email', $request->email)->first();

        if (!$staff) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email'
            ], 401);
        }

        // 3. Check password
        if (!Hash::check($request->password, $staff->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid password'
            ], 401);
        }

        // 4. Check status
        if ($staff->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Account inactive'
            ], 403);
        }

        // 5. Generate Token (Sanctum)
        $token = $staff->createToken('staff-token')->plainTextToken;

        // 6. SUCCESS RESPONSE
        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'token' => $token,
            'data' => [
                'id' => $staff->id,
                'name' => $staff->name,
                'email' => $staff->email,
                'mobile' => $staff->mobile,
                'department' => $staff->department,
                'designation' => $staff->designation,
                'photo' => $staff->photo 
                    ? url('storage/staff_photos/' . $staff->photo) 
                    : null,
                'status' => $staff->status,
                'school_id' => $staff->school_id,
                'created_at' => $staff->created_at
                
            ]
        ]);
    }
}