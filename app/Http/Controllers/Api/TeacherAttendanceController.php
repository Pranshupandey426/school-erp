<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\ClassTeacherAssignment;

class TeacherAttendanceController extends Controller
{
    // ✅ 1. GET STUDENTS + ATTENDANCE
    public function getStudents(Request $request)
    {
        $teacher = auth()->user();

        $date = $request->date ?? date('Y-m-d');

        // 🔥 find assigned class & section
        $assign = ClassTeacherAssignment::where('staff_id', $teacher->id)->first();

        if (!$assign) {
            return response()->json([
                'status' => false,
                'message' => 'No class assigned'
            ]);
        }

        $students = Student::where('class_id', $assign->class_id)
            ->where('section_id', $assign->section_id)
            ->get();

        $data = $students->map(function ($student) use ($date, $assign) {

            $attendance = Attendance::where('student_id', $student->id)
                ->where('date', $date)
                ->first();

            return [
                'student_id' => $student->id,
                'name' => $student->name,
                'status' => $attendance->status ?? 'present'
            ];
        });

        return response()->json([
            'status' => true,
            'date' => $date,
            'data' => $data
        ]);
    }

    // ✅ 2. STORE / UPDATE ATTENDANCE
    public function store(Request $request)
    {
        $teacher = auth()->user();

        $assign = ClassTeacherAssignment::where('staff_id', $teacher->id)->first();

        if (!$assign) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ]);
        }

        foreach ($request->attendance as $att) {

            Attendance::updateOrCreate(
                [
                    'student_id' => $att['student_id'],
                    'date' => $request->date,
                ],
                [
                    'school_id' => $teacher->school_id,
                    'class_id' => $assign->class_id,
                    'section_id' => $assign->section_id,
                    'status' => $att['status'],
                ]
            );
        }

        return response()->json([
            'status' => true,
            'message' => 'Attendance saved'
        ]);
    }

    // ✅ 3. GET BY DATE (OPTIONAL)
    public function getByDate(Request $request)
    {
        $teacher = auth()->user();

        $assign = ClassTeacherAssignment::where('staff_id', $teacher->id)->first();

        $attendance = Attendance::where('class_id', $assign->class_id)
            ->where('section_id', $assign->section_id)
            ->where('date', $request->date)
            ->with('student')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $attendance
        ]);
    }
}