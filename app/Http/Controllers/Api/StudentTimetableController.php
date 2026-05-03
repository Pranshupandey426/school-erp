<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TeacherTimetable;
use Illuminate\Support\Facades\Auth;

class StudentTimetableController extends Controller
{
    public function myTimetable(Request $request)
    {
        $student = Auth::user(); // 👈 logged student

        if (!$student->class_id || !$student->section_id) {
            return response()->json([
                'status' => false,
                'message' => 'Student class or section not assigned'
            ]);
        }

        $timetable = TeacherTimetable::with(['subject','class','section','teacher'])
            ->where('class_id', $student->class_id)
            ->where('section_id', $student->section_id)
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();

        return response()->json([
            'status' => true,
            'student' => [
                'name' => $student->name,
                'class_id' => $student->class_id,
                'section_id' => $student->section_id
            ],
            'timetable' => $timetable
        ]);
    }
}