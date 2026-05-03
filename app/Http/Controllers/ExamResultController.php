<?php

namespace App\Http\Controllers;
use App\Models\Student;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Subject;
use Illuminate\Http\Request;

class ExamResultController extends Controller
{


public function marksheet()
{
    $results = ExamResult::get();

    $student = Student::get();
    $exam = Exam::get();

    return view('admin.exam_results.marksheet', compact('results', 'student', 'exam'));
}


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    $exams = Exam::all();
    $students = Student::all();
    $subjects = Subject::all();
    return view('admin.exam_results.create', compact('exams', 'students', 'subjects'));
}

public function store(Request $request)
{
    $data = $request->all();
$data['school_id'] = auth()->user()->school_id;

ExamResult::create($data);
    return back()->with('success', 'Result saved!');
}

    /**
     * Display the specified resource.
     */
    public function show(ExamResult $examResult)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ExamResult $examResult)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ExamResult $examResult)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExamResult $examResult)
    {
        //
    }
}
