<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use Carbon\Carbon;

class StudentAttendanceController extends Controller
{

    // 🔥 1. SUMMARY
    public function summary()
    {
        $student = auth()->user();

        // 👉 session start (change if needed)
        $startDate = Carbon::createFromDate(date('Y'), 4, 1); // April session
        $today = Carbon::today();

        // 👉 total days (attendance records count)
        $totalDays = Attendance::where('student_id', $student->id)
            ->whereBetween('date', [$startDate, $today])
            ->count();

        // 👉 present days
        $presentDays = Attendance::where('student_id', $student->id)
            ->where('status', 'present')
            ->whereBetween('date', [$startDate, $today])
            ->count();

        return response()->json([
            'status' => true,
            'data' => [
                'total_days' => $totalDays,
                'present_days' => $presentDays,
                'absent_days' => $totalDays - $presentDays,
            ]
        ]);
    }


    // 🔥 2. DATE WISE
    public function byDate(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        $student = auth()->user();

        $attendance = Attendance::where('student_id', $student->id)
            ->where('date', $request->date)
            ->first();

        return response()->json([
            'status' => true,
            'data' => [
                'date' => $request->date,
                'status' => $attendance->status ?? 'not_marked'
            ]
        ]);
    }
}