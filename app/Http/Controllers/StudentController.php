<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use Yajra\DataTables\DataTables;
use App\Models\SchoolClass;
use App\Models\Section;

class StudentController extends Controller
{
    public function index()
{
    $user = auth()->user();

    $students = Student::where('school_id', $user->school_id)->latest()->get();

    // ✅ ADD THESE
    $classes = SchoolClass::where('school_id', $user->school_id)->get();
    $sections = Section::where('school_id', $user->school_id)->get();

    return view('admin.students.index', compact('students','classes','sections'));
}

    public function create()
{
    $user = auth()->user();

    $classes = SchoolClass::where('school_id', $user->school_id)->get();
    $sections = Section::where('school_id', $user->school_id)->get();

    return view('admin.students.create', compact('classes', 'sections'));
}

    public function store(Request $request)
    {
        $request->validate([
    'name' => 'required',
    'class_id' => 'required|exists:school_classes,id',
    'section_id' => 'required|exists:sections,id',
]);
// 🔥 LIMIT CHECK START
$schoolId = auth()->user()->school_id;

$school = \App\Models\School::find($schoolId);

$currentStudents = Student::where('school_id', $schoolId)->count();

if ($currentStudents >= $school->max_students) {
    return response()->json([
        'success' => false,
        'message' => 'Student limit reached!'
    ], 403);
}
// 🔥 LIMIT CHECK END
        // ✅ IMAGE HANDLE
$filename = null;

if ($request->hasFile('photo')) {
    $original = $request->file('photo')->getClientOriginalName();
    $cleanName = str_replace(' ', '_', $original);
    $filename = time() . '_' . $cleanName;

    $request->file('photo')->storeAs('public/student_photos', $filename);
}

        // ✅ Generate UNIQUE EMAIL
        do {
            $email = strtolower(str_replace(' ', '', $request->name)) . rand(100,999) . '@student.com';
        } while (Student::where('email', $email)->exists());

        // ✅ Generate PASSWORD
        $plainPassword = Str::random(8);

        // ✅ SAVE
        Student::create([
            'school_id' => auth()->user()->school_id,
            'name' => $request->name,
            'email' => $email,
            'password' => $plainPassword,          // plain store
            'plain_password' => $plainPassword,    // superadmin ke liye
            'phone' => $request->phone,
            'roll_number' => $request->roll_number,
            'class_id' => $request->class_id,
    'section_id' => $request->section_id,
            'dob' => $request->dob,
            'photo' => $filename,
            'gender' => $request->gender,
            'address' => $request->address,
            'status' => 'active'

            
        ]);

        return response()->json([
            'success' => true,
            'email' => $email,
            'password' => $plainPassword
        ]);
    }

    public function show(Request $request)
    {
        if ($request->ajax()) {
            $query = Student::with(['schoolClass','sectionRel'])
    ->where('school_id', auth()->user()->school_id);

if ($request->class_id) {
    $query->where('class_id', $request->class_id);
}

if ($request->section_id) {
    $query->where('section_id', $request->section_id);
}

$data = $query->latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('class_name', function ($row) {
    return $row->schoolClass->name ?? '-';
})

->addColumn('section_name', function ($row) {
    return $row->sectionRel->section_name ?? '-';
})
                ->editColumn('gender', fn($row) => ucfirst($row->gender ?? 'N/A'))
                ->addColumn('action', function ($row) {
                    return '
                        <a href="' . route('students.edit', $row->id) . '" class="btn btn-sm btn-dark"><i class="ri-edit-box-line"></i></a>
                        <a href="' . route('students.invoice', $row->id) . '" class="btn btn-sm btn-info"><i class="ri-file-list-2-line"></i></a>
                        <form action="' . route('students.destroy', $row->id) . '" method="POST" style="display:inline-block;">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button class="btn btn-sm btn-danger" onclick="return confirm(\'Delete this student?\')">
                                <i class="ri-delete-bin-line"></i>
                            </button>
                        </form>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

   public function edit(Student $student)
{
    return view('admin.students.edit', compact('student')); // ✅ REMOVE sections
}

    public function update(Request $request, Student $student)
    {
       $data = [
    'name' => $request->name,
    'phone' => $request->phone,
    'roll_number' => $request->roll_number,
    'class_id' => $request->class_id,
    'section_id' => $request->section_id,
    'dob' => $request->dob,
    'gender' => $request->gender,
    'address' => $request->address,
];

// ✅ password update (plain)
if ($request->filled('password')) {
    $data['password'] = $request->password;
    $data['plain_password'] = $request->password;
}

$student->update($data);

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->back()->with('success', 'Student deleted successfully!');
    }

    public function invoice($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.students.invoice', compact('student'));
    }
}