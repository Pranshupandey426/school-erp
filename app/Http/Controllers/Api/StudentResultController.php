<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ExamResult;

class StudentResultController extends Controller
{
    public function myResults()
    {
        $student = Auth::user();

        if (!$student) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // 🔥 GET RESULTS
        $results = ExamResult::with('subject','exam')
            ->where('student_id', $student->id)
            ->get();

        // 🔥 FORMAT DATA
        $data = $results->map(function ($r) {
            return [
                'exam' => $r->exam->title ?? null,
                'subject' => $r->subject->name ?? null,
                'marks_obtained' => $r->marks_obtained,
                'total_marks' => $r->total_marks,
                'percentage' => $r->total_marks > 0 
                    ? round(($r->marks_obtained / $r->total_marks) * 100, 2) 
                    : 0,
                'grade' => $r->grade ?? '-'
            ];
        });

        return response()->json([
            'status' => true,
            'student' => [
                'name' => $student->name,
                'class_id' => $student->class_id,
                'section_id' => $student->section_id
            ],
            'results' => $data
        ]);
    }
}