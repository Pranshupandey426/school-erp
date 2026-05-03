<?php

namespace App\Http\Controllers;
use App\Models\Section;
use App\Models\SchoolClass;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
class SectionController extends Controller
{


    
public function ajax()
{
    try {
        $sections = Section::where('school_id', auth()->user()->school_id)->with(['schoolClass', 'classroom'])->latest();

        return DataTables::of($sections)
            ->addIndexColumn()
            ->addColumn('school_class', function($row){
                return $row->schoolClass->name ?? '-';
            })
            ->addColumn('classroom', function($row){
                return $row->classroom->room_number ?? '-';
            })
            ->addColumn('action', function($row){
                $editUrl = route('sections.edit', $row->id);
                $deleteUrl = route('sections.destroy', $row->id);
                return '
                    <a href="'.$editUrl.'" class="btn btn-sm btn-dark me-1">
                        <i class="ri-edit-box-line"></i>
                    </a>
                    <form action="'.$deleteUrl.'" method="POST" class="d-inline-block" onsubmit="return confirm(\'Delete this section?\')">
                        '.csrf_field().method_field('DELETE').'
                        <button class="btn btn-sm btn-danger"><i class="ri-delete-bin-line"></i></button>
                    </form>';
            })
            ->rawColumns(['action'])
            ->make(true);

    } catch (\Exception $e) {
        return response()->json([
            'error' => true,
            'message' => $e->getMessage()
        ]);
    }
}


public function show()
{
    
}


   public function index()
    {
        $sections = Section::where('school_id', auth()->user()->school_id)
                   ->with('schoolClass', 'classroom')
                   ->get();
        return view('admin.sections.index', compact('sections'));
    }

    public function create()
{
    $user = auth()->user();

    $classes = SchoolClass::where('school_id', $user->school_id)->get();
    $classrooms = Classroom::where('school_id', $user->school_id)->get();

    return view('admin.sections.create', compact('classes', 'classrooms'));
}

   public function store(Request $request)
{
    // $request->validate([
    //     'school_class_id' => 'required|exists:school_classes,id',
    //     'section_name' => 'required|string|max:10',
    // ]);
// echo "<pre>";
//     dd($request->all()); // ⛳ Check if values are coming
// die;
    Section::create([
    'section_name' => $request->section_name,
    'school_class_id' => $request->school_class_id, // 🔥 IMPORTANT
    'classroom_id' => $request->classroom_id,
    'school_id' => auth()->user()->school_id
]);
    return redirect()->route('sections.index')->with('success', 'Section created successfully.');
}


    public function edit($id)
{
    $section = Section::findOrFail($id);
    $user = auth()->user();

    $classes = SchoolClass::where('school_id', $user->school_id)->get();
    $classrooms = Classroom::where('school_id', $user->school_id)->get();

    return view('admin.sections.edit', compact('section', 'classes', 'classrooms'));
}

    public function update(Request $request, $id)
    {
        // $request->validate([
        //     'school_class_id' => 'required|exists:school_classes,id',
        //     'section_name' => 'required|string|max:10',
        // ]);

        $section = Section::findOrFail($id);
        $section->update($request->all());
        return redirect()->route('sections.index')->with('success', 'Section updated successfully.');
    }

    public function destroy($id)
    {
        Section::findOrFail($id)->delete();
        return redirect()->route('sections.index')->with('success', 'Section deleted successfully.');
    }
}
