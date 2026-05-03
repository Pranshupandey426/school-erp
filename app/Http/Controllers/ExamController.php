<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ExamController extends Controller
{
    // Exam List with AJAX DataTables
// public function ajax()
// {
//     $exams = Exam::where('school_id', auth()->user()->school_id)->latest()->get();

//     return DataTables::of($exams)
//         ->addIndexColumn()
//         ->addColumn('title', fn($row) => $row->title)
//         ->addColumn('exam_date', fn($row) => $row->exam_date)
//         ->addColumn('start_time', fn($row) => $row->start_time)
//         ->addColumn('end_time', fn($row) => $row->end_time)
//         ->addColumn('class', fn($row) => $row->class->name ?? '-')
//         ->addColumn('section', fn($row) => $row->section->section_name ?? '-')
//         ->addColumn('subject', fn($row) => $row->subject->name ?? '-')
//         ->addColumn('action', function ($row) {
//             $editUrl = route('exams.edit', $row->id);
//             $deleteUrl = route('exams.destroy', $row->id);
//             return '
//                 <a href="'.$editUrl.'" class="btn btn-sm btn-dark me-1">
//                         <i class="ri-edit-box-line"></i>
//                 </a>
//                 <form action="'.$deleteUrl.'" method="POST" style="display:inline-block;">
//                     '.csrf_field().method_field('DELETE').'
//                     <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm(\'Delete this exam?\')">
//                         <i class="ri-delete-bin-line"></i>
//                     </button>
//                 </form>
//             ';
//         })
//         ->rawColumns(['action'])
//         ->make(true);
// }

public function ajax(Request $request)
{
    $query = Exam::with(['class','section','subject'])
        ->where('school_id', auth()->user()->school_id);

    // 🔥 FILTER BY CLASS
    if ($request->class_id) {
        $query->where('class_id', $request->class_id);
    }

    // 🔥 FILTER BY SECTION
    if ($request->section_id) {
        $query->where('section_id', $request->section_id);
    }

    $exams = $query->latest()->get();

    return DataTables::of($exams)
        ->addIndexColumn()
        ->addColumn('title', fn($row) => $row->title)
        ->addColumn('exam_date', fn($row) => $row->exam_date)
        ->addColumn('start_time', fn($row) => $row->start_time)
        ->addColumn('end_time', fn($row) => $row->end_time)

        ->addColumn('class', fn($row) => $row->class->name ?? '-')
        ->addColumn('section', fn($row) => $row->section->section_name ?? '-')
        ->addColumn('subject', fn($row) => $row->subject->name ?? '-')

        ->addColumn('action', function ($row) {
            $editUrl = route('exams.edit', $row->id);
            $deleteUrl = route('exams.destroy', $row->id);
            return '
                <a href="'.$editUrl.'" class="btn btn-sm btn-dark me-1">
                        <i class="ri-edit-box-line"></i>
                </a>
                <form action="'.$deleteUrl.'" method="POST" style="display:inline-block;">
                    '.csrf_field().method_field('DELETE').'
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Delete this exam?\')">
                        <i class="ri-delete-bin-line"></i>
                    </button>
                </form>
            ';
        })
        ->rawColumns(['action'])
        ->make(true);
}


    // Show Exam List Page (with DataTable)
    public function index()
    {
       $exams = Exam::with(['class','section','subject'])
    ->where('school_id', auth()->user()->school_id)
    ->latest()
    ->get();
        return view('admin.exams.index', compact('exams'));
    }

    // Show Create Form
    public function create()
{
    $schoolId = auth()->user()->school_id;

    $classes = \App\Models\SchoolClass::where('school_id', $schoolId)->get();

    return view('admin.exams.create', compact('classes'));
}

    // Store New Exam
public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'class_id' => 'required',
        'section_id' => 'required',
        'entries' => 'required|array'
    ]);

    foreach ($request->entries as $entry) {

        Exam::create([
            'school_id' => auth()->user()->school_id,
            'title' => $request->title,
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            'subject_id' => $entry['subject_id'],
            'exam_date' => $entry['exam_date'],
            'start_time' => $entry['start_time'],
            'end_time' => $entry['end_time'],
        ]);
    }

    return redirect()->route('exams.index')->with('success', 'Exam sheet created!');
}


    // Show Edit Form
    public function edit(Exam $exam)
    {
        return view('admin.exams.edit', compact('exam'));
    }

    // Update Exam
    public function update(Request $request, Exam $exam)
    {
        $request->validate([
            'title' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'class' => 'required',
            'section' => 'nullable',
        ]);

        $exam->update($request->all());

        return redirect()->route('exams.index')->with('success', 'Exam updated successfully!');
    }

    public function getSectionsByClass($class_id)
{
    $schoolId = auth()->user()->school_id;

    return \App\Models\Section::where('school_class_id', $class_id) 
        ->where('school_id', $schoolId)
        ->select('id', 'section_name')
        ->get();
}

    // Delete Exam
    public function destroy(Exam $exam)
    {
        $exam->delete();
        return redirect()->route('exams.index')->with('success', 'Exam deleted successfully!');
    }
}
