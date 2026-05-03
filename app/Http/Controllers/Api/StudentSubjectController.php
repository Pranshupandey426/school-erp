<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;

class StudentSubjectController extends Controller
{
    public function mySubjects(Request $request)
    {
        $student = $request->user();

        $subjects = Subject::where('class_id', $student->class_id)
            ->where('section_id', $student->section_id)
            ->where('status', 1)
            ->get(['id', 'name', 'code', 'type', 'credit']);

        return response()->json([
            'status' => true,
            'data' => $subjects
        ]);
    }
}