<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TeacherTimetable;
use Illuminate\Support\Facades\Auth;

class TeacherTimetableController extends Controller
{
    public function myTimetable()
    {
        // 🔥 logged-in teacher
        $teacher = Auth::user();

        if (!$teacher) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // 🔥 get only his timetable
        $data = TeacherTimetable::with('class','section','subject')
            ->where('staff_id', $teacher->id)
            ->get();

        return response()->json([
            'success' => true,
            'teacher' => $teacher->name,
            'data' => $data
        ]);
    }
}