<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Staff;
use App\Models\ClassTeacherAssignment;

class ClassTeacherAssignmentController extends Controller
{
    public function create()
    {
       $schoolId = auth()->user()->school_id;

$classes = SchoolClass::where('school_id', $schoolId)->get();
$sections = Section::where('school_id', $schoolId)->get();
$staffs = Staff::where('school_id', $schoolId)->get();

        return view('admin.class_teacher.assign', compact('classes','schoolId','sections','staffs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'section_id' => 'required',
            'staff_id' => 'required',
            'email' => 'required|email',
            'mobile' => 'required'
        ]);

        ClassTeacherAssignment::updateOrCreate(
            [
                'class_id' => $request->class_id,
                'section_id' => $request->section_id
            ],
            [
                'staff_id' => $request->staff_id,
                'email' => $request->email,
                'mobile' => $request->mobile 
            ]
        );

        return back()->with('success', 'Class Teacher Assigned Successfully');
    }
    public function getSections($class_id)
{
    $schoolId = auth()->user()->school_id;

     $sections = Section::where('school_class_id', $class_id)
                    ->where('school_id', $schoolId)
                    ->get();

    return response()->json($sections);
}

    public function index()
    {
        $data = ClassTeacherAssignment::with(['class','section','staff'])->get();

        return view('admin.class_teacher.list', compact('data'));
    }

    // 🔥 AJAX for email filtering
    public function getEmails($staff_id)
    {
        $emails = Staff::where('id', $staff_id)->pluck('email');

        return response()->json($emails);
    }
public function getMobile($staff_id)
{
    $mobiles = Staff::where('id', $staff_id)->pluck('mobile');

    return response()->json($mobiles);
}

}