<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TeacherTimetable;
use App\Models\Staff;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;

class TeacherTimetableController extends Controller
{
     public function index()
{
    $user = auth()->user();

    $teachers = Staff::where('school_id', $user->school_id)->select('id','name','email')->get();
    $subjects = Subject::where('school_id', $user->school_id)->get();
    $classes = SchoolClass::where('school_id', $user->school_id)->get();

    return view('admin.teacher_timetable.index', compact('teachers','subjects','classes'));
}

    public function getData($teacher_id)
    {
        $user = Auth::user();

        $data = TeacherTimetable::with('class','section','subject')
            ->where('school_id', $user->school_id)
            ->where('staff_id', $teacher_id)
            ->get();

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        foreach ($request->entries as $entry) {

   $exists = TeacherTimetable::where('school_id', $user->school_id)
    ->where('staff_id', $request->teacher_id)
    ->where('day', $entry['day'])
    ->where(function ($q) use ($entry) {
        $q->where('start_time', '<', $entry['end_time'])
          ->where('end_time', '>', $entry['start_time']);
    })
    ->exists();

    if ($exists) {
        return response()->json([
            'success' => false,
            'message' => 'Teacher already assigned in this time slot ❌'
        ], 422);
    }

    // 🔥 SAVE (same as before)
    TeacherTimetable::updateOrCreate(
        [
            'staff_id' => $request->teacher_id,
            'day' => $entry['day'],
            'start_time' => $entry['start_time'],
            'end_time' => $entry['end_time'],
        ],
        [
            'school_id' => $user->school_id,
            'class_id' => $entry['class_id'] ?? null,
            'section_id' => $entry['section_id'] ?? null,
            'subject_id' => $entry['subject_id'] ?? null,
            'is_free' => $entry['type'] === 'free'
        ]
    );
}

        return response()->json(['success' => true]);
    }

    public function availableTeachers(Request $request)
{
    $user = auth()->user();

  $busyTeachers = TeacherTimetable::where('school_id', $user->school_id)
    ->where('day', $request->day)
    ->where(function ($q) use ($request) {
        $q->where('start_time', '<', $request->end_time)
          ->where('end_time', '>', $request->start_time);
    })
    ->pluck('staff_id');
    $teachers = Staff::where('school_id', $user->school_id)
        ->whereNotIn('id', $busyTeachers)
        ->get();

    return response()->json($teachers);
}
}
