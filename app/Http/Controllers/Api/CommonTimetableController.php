<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Timetable;
use App\Models\Student;
use App\Models\Staff;

class CommonTimetableController extends Controller
{
    public function myTimetable()
{
    $user = auth()->user();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    // ✅ अगर user Student model का है
    if ($user instanceof Student) {

        $data = Timetable::with('subject','teacher','section.schoolClass')
            ->where('section_id', $user->section_id)
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();

        return response()->json([
            'status' => true,
            'type' => 'student',
            'name' => $user->name,
            'class_id' => $user->class_id,
            'section_id' => $user->section_id,
            'timetable' => $data
        ]);
    }

    // ✅ अगर user Staff model का है
    if ($user instanceof Staff) {

        $data = Timetable::with('subject','section.schoolClass')
            ->where('teacher_id', $user->id)
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();

        return response()->json([
            'status' => true,
            'type' => 'teacher',
            'name' => $user->name,
            'timetable' => $data
        ]);
    }

    return response()->json([
        'status' => false,
        'message' => 'Invalid user type'
    ]);
}
}