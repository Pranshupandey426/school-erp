<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exam;

class StudentExamController extends Controller
{
    public function getExamTimetable(Request $request)
    {
        $student = auth()->user(); // student guard

        $exams = Exam::with(['subject'])
            ->where('school_id', $student->school_id)
            ->where('class_id', $student->class_id)
            ->where('section_id', $student->section_id)
            ->orderBy('exam_date', 'asc')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Exam timetable fetched',
            'data' => $exams
        ]);
    }
}