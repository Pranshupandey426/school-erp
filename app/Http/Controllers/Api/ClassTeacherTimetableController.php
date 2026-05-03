<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\ClassTeacherAssignment;
use App\Models\Timetable;

class ClassTeacherTimetableController extends Controller
{
    public function myClassTimetable()
    {
        $user = Auth::user();

        // ❌ अगर login नहीं है
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // ❌ अगर staff नहीं है
        if (!$user instanceof \App\Models\Staff) {
            return response()->json([
                'status' => false,
                'message' => 'Only teacher allowed'
            ]);
        }

        // 🔥 CHECK: Class Teacher Assignment
        $assignment = ClassTeacherAssignment::where('staff_id', $user->id)->first();

        if (!$assignment) {
            return response()->json([
                'status' => false,
                'message' => 'You are not a class teacher ❌'
            ]);
        }

        // 🔥 GET TIMETABLE
        $timetable = Timetable::with('subject','teacher','section.schoolClass')
    ->where('school_id', $user->school_id)
    ->where('section_id', $assignment->section_id)
    ->orderBy('day')
    ->orderBy('start_time')
    ->get();

        return response()->json([
            'status' => true,
            'teacher' => $user->name,
            'class_id' => $assignment->class_id,
            'section_id' => $assignment->section_id,
            'timetable' => $timetable
        ]);
    }
}