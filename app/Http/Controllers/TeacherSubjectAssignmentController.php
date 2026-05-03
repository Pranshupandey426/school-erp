<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TeacherSubjectAssignment;
use App\Models\Staff;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;

class TeacherSubjectAssignmentController extends Controller
{
    public function create()
    {
        $user = auth()->user();

        $teachers = Staff::where('school_id', $user->school_id)->get();
        $classes = SchoolClass::where('school_id', $user->school_id)->get();

        return view('admin.teacher_subject_assign.create', compact('teachers', 'classes'));
    }

    public function getSections($class_id)
    {
        $user = auth()->user();

        $sections = Section::where('school_class_id', $class_id)
            ->where('school_id', $user->school_id)
            ->get();

        return response()->json($sections);
    }

    public function getSubjects($class_id, $section_id)
    {
        $user = auth()->user();

        $subjects = Subject::where('class_id', $class_id)
            ->where('section_id', $section_id)
            ->where('school_id', $user->school_id)
            ->get();

        return response()->json($subjects);
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        TeacherSubjectAssignment::create([
            'school_id' => $user->school_id,
            'staff_id' => $request->staff_id,
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            'subject_id' => $request->subject_id,
        ]);

        return back()->with('success', 'Assigned successfully ✅');
    }
}