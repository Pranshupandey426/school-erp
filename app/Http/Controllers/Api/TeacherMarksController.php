<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TeacherSubjectAssignment;
use App\Models\Student;
use App\Models\ExamResult;
use Illuminate\Support\Facades\Auth;

class TeacherMarksController extends Controller
{

    // ✅ GET STUDENTS + SUBJECT
    public function getStudents(Request $request)
    {
        $teacher = Auth::user();

        $class_id = $request->class_id;
        $section_id = $request->section_id;

        // 🔥 CHECK ASSIGNMENT
        $assignment = TeacherSubjectAssignment::where('staff_id', $teacher->id)
            ->where('class_id', $class_id)
            ->where('section_id', $section_id)
            ->first();

        if (!$assignment) {
            return response()->json([
                'status' => false,
                'message' => 'Not authorized for this class ❌'
            ]);
        }

        // 🔥 GET STUDENTS
        $students = Student::where('class_id', $class_id)
            ->where('section_id', $section_id)
            ->get();

        return response()->json([
            'status' => true,
            'subject_id' => $assignment->subject_id,
            'subject_name' => $assignment->subject->name,
            'students' => $students
        ]);
    }


    // ✅ STORE MARKS
    public function storeMarks(Request $request)
    {
        $teacher = Auth::user();

        foreach ($request->marks as $mark) {

            // 🔥 VERIFY AGAIN (SECURITY)
            $assignment = TeacherSubjectAssignment::where('staff_id', $teacher->id)
                ->where('class_id', $mark['class_id'])
                ->where('section_id', $mark['section_id'])
                ->where('subject_id', $mark['subject_id'])
                ->first();

            if (!$assignment) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized ❌'
                ]);
            }

            ExamResult::updateOrCreate(
                [
                    'exam_id' => $request->exam_id,
                    'student_id' => $mark['student_id'],
                    'subject_id' => $mark['subject_id'],
                ],
                [
                    'school_id' => $teacher->school_id,
                    'marks_obtained' => $mark['marks_obtained'],
                    'total_marks' => $mark['total_marks'],
                ]
            );
        }

        return response()->json([
            'status' => true,
            'message' => 'Marks uploaded successfully ✅'
        ]);
    }
}