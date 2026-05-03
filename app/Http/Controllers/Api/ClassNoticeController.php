<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassNotice;
use App\Models\ClassTeacherAssignment;

class ClassNoticeController extends Controller
{
    // ✅ CREATE NOTICE (ONLY CLASS TEACHER)
    public function store(Request $request)
    {
        $user = auth()->user();

        // 🔒 CHECK: IS CLASS TEACHER
        $assignment = ClassTeacherAssignment::where('staff_id', $user->id)->first();

        if (!$assignment) {
            return response()->json([
                'success' => false,
                'message' => 'You are not assigned as class teacher'
            ], 403);
        }

        // ✅ VALIDATION
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'pdf' => 'nullable|file|mimes:pdf|max:2048'
        ]);

        // 📁 PDF UPLOAD
        $pdfPath = null;
        if ($request->hasFile('pdf')) {
            $pdfPath = $request->file('pdf')->store('class_notices', 'public');
        }

        // ✅ CREATE NOTICE
        $notice = ClassNotice::create([
            'school_id' => $user->school_id,
            'class_id' => $assignment->class_id,
            'section_id' => $assignment->section_id,
            'staff_id' => $user->id,
            'title' => $request->title,
            'description' => $request->description,
            'pdf' => $pdfPath
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Class Notice Created Successfully',
            'data' => $notice
        ]);
    }

    // ✅ STUDENT: GET ONLY THEIR CLASS NOTICES
    public function studentNotices(Request $request)
    {
        $student = auth()->user();

        $notices = ClassNotice::where('school_id', $student->school_id)
            ->where('class_id', $student->class_id)
            ->where('section_id', $student->section_id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $notices
        ]);
    }

    // ✅ OPTIONAL: STAFF VIEW THEIR NOTICE
    public function myNotices(Request $request)
    {
        $user = auth()->user();

        $notices = ClassNotice::where('staff_id', $user->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $notices
        ]);
    }
}