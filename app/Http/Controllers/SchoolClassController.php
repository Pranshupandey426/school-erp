<?php

namespace App\Http\Controllers;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use DataTables;


class SchoolClassController extends Controller
{



public function ajax(Request $request)
{
    if ($request->ajax()) {
        $data = SchoolClass::where('school_id', auth()->user()->school_id)->select(['id', 'name']);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $editBtn = '<a href="' . route('school-classes.edit', $row->id) . '" class="btn btn-sm btn-dark me-1" title="Edit"><i class="ri-edit-box-line"></i></a>';
                $deleteBtn = '<form action="' . route('school-classes.destroy', $row->id) . '" method="POST" style="display:inline-block;" onsubmit="return confirm(\'Are you sure to delete this class?\')">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button class="btn btn-sm btn-danger" title="Delete"><i class="ri-delete-bin-line"></i></button>
                              </form>';
                return $editBtn . $deleteBtn;
            })
            ->rawColumns(['action']) // Allows HTML in action column
            ->make(true);
    }
}


     public function index()
    {
        $classes = SchoolClass::where('school_id', auth()->user()->school_id)->get();
        return view('admin.school_classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.school_classes.create');
    }

   public function store(Request $request)
{
    $request->validate([
    'name' => 'required|string|max:50'
]);

// 🔥 LIMIT CHECK START
$schoolId = auth()->user()->school_id;

$school = \App\Models\School::find($schoolId);

if (!$school) {
    return back()->with('error', 'School not found! Please contact admin.');
}

$currentClasses = \App\Models\SchoolClass::where('school_id', $schoolId)->count();

if ($currentClasses >= $school->max_classes) {
    return redirect()->back()->with('error', 'Class limit reached!');
}
// 🔥 LIMIT CHECK END

    $name = $request->name;

// 🔥 Auto format if numeric
if (is_numeric($name)) {
    $name = 'Class ' . $name;
}

SchoolClass::create([
    'name' => $name,
    'school_id' => auth()->user()->school_id,
]);
    return redirect()->route('school-classes.index')->with('success', 'Class created successfully.');
}


    public function edit($id)
    {
        $class = SchoolClass::findOrFail($id);
        return view('admin.school_classes.edit', compact('class'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required']);
        $class = SchoolClass::findOrFail($id);
        $name = $request->name;

// 🔥 Auto format if numeric
if (is_numeric($name)) {
    $name = 'Class ' . $name;
}

$class->update([
    'name' => $name
]);
        return redirect()->route('school-classes.index')->with('success', 'Class updated successfully.');
    }

    public function destroy($id)
    {
        SchoolClass::findOrFail($id)->delete();
        return redirect()->route('school-classes.index')->with('success', 'Class deleted successfully.');
    }
}
