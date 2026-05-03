<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\StudentFee;

class StudentFeeController extends Controller
{
    // 📌 STEP 1: student list with filter
    public function index(Request $request)
    {
        $query = Student::where('school_id', auth()->user()->school_id);

        if ($request->class) {
            $query->where('class', $request->class);
        }

        if ($request->section) {
            $query->where('section', $request->section);
        }

        $students = $query->get();

        return view('admin.fees.index', compact('students'));
    }

    // 📌 STEP 2: particular student fees
    public function show($id)
{
    $student = Student::findOrFail($id);

    $paidFees = StudentFee::where('student_id', $id)->get()->keyBy('month');

    // ✅ ALL MONTHS
    $months = [
        'Jan','Feb','Mar','Apr','May','Jun',
        'Jul','Aug','Sep','Oct','Nov','Dec'
    ];

    return view('admin.fees.show', compact('student', 'paidFees', 'months'));
}
    // 📌 STEP 3: store fee
    public function store(Request $request)
{
    // ✅ VALIDATION
    $request->validate([
        'student_id' => 'required',
        'month' => 'required',
        'amount' => 'required|numeric'
    ]);

    // ❌ DUPLICATE CHECK
    $exists = StudentFee::where('student_id', $request->student_id)
        ->where('month', $request->month)
        ->exists();

    if ($exists) {
        return back()->with('error', 'Fee already added for this month');
    }

    // ✅ SAVE
    StudentFee::create([
        'student_id' => $request->student_id,
        'month' => $request->month,
        'amount' => $request->amount,
        'conveyance' => $request->conveyance ?? 0,
        'fine_amount' => $request->fine_amount ?? 0,
        'fine_reason' => $request->fine_reason ?? 'NA',
        'paid_date' => now()
    ]);

    return back()->with('success', 'Fee added successfully');
}
}