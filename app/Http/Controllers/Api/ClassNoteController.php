<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassNote;
use App\Models\ClassTeacherAssignment;

class ClassNoteController extends Controller
{

    // 🔥 1. TEACHER UPLOAD PDF
    public function upload(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'file' => 'required|mimes:pdf|max:2048'
        ]);

        $teacher = auth()->user();

        // 🔥 find teacher class
        $assignment = ClassTeacherAssignment::where('staff_id', $teacher->id)->first();

        if (!$assignment) {
            return response()->json([
                'status' => false,
                'message' => 'You are not assigned as class teacher'
            ]);
        }

        // 🔥 upload file
        $filePath = $request->file('file')->store('notes', 'public');

        $note = ClassNote::create([
            'school_id' => $teacher->school_id,
            'class_id' => $assignment->class_id,
            'section_id' => $assignment->section_id,
            'teacher_id' => $teacher->id,
            'title' => $request->title,
            'file' => $filePath
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Note uploaded',
            'data' => $note
        ]);
    }


    // 🔥 2. STUDENT VIEW NOTES
    public function studentNotes()
    {
        $student = auth()->user();

        $notes = ClassNote::where('class_id', $student->class_id)
            ->where('section_id', $student->section_id)
            ->latest()
            ->get()
            ->map(function ($note) {
                return [
                    'id' => $note->id,
                    'title' => $note->title,
                    'file_url' => asset('storage/' . $note->file),
                    'created_at' => $note->created_at
                ];
            });

        return response()->json([
            'status' => true,
            'data' => $notes
        ]);
    }
}