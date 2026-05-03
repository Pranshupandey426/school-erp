<?php

namespace App\Http\Controllers;
use App\Models\Subject;
use Yajra\DataTables\Facades\DataTables;

use Illuminate\Http\Request;

class SubjectController extends Controller
{
      public function index()
    {
        $subjects = Subject::where('school_id', auth()->user()->school_id)->latest()->get();
        return view('admin.subjects.index', compact('subjects'));
    }

    

public function show(Request $request)
{
    if ($request->ajax()) {
        $data = Subject::with([
    'class:id,name',
    'section:id,section_name'
])
->where('school_id', auth()->user()->school_id)
->latest()
->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('status', function ($row) {
                $badge = $row->status ? 'success' : 'danger';
                $text = $row->status ? 'Active' : 'Inactive';
                return '<span class="badge badge-soft-' . $badge . '">' . $text . '</span>';
            })
            ->addColumn('action', function ($row) {
                $editUrl = route('subjects.edit', $row->id);
                $deleteUrl = route('subjects.destroy', $row->id);
                return '
                <div class="d-flex gap-1">
                    <a href="' . $editUrl . '">
                        <button class="btn btn-dark btn-sm" title="Edit">
                            <i class="ri-edit-box-line"></i>
                        </button>
                    </a>
                    <form action="' . $deleteUrl . '" method="POST" style="display:inline-block;">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button class="btn btn-danger btn-sm" onclick="return confirm(\'Delete this subject?\')" title="Delete">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                    </form>
                </div>';
            })
            ->addColumn('class', function ($row) {
    return optional($row->class)->name ?? '-';
})
->addColumn('section', function ($row) {
    return optional($row->section)->section_name ?? '-';
})
            ->rawColumns(['status', 'action'])
            ->make(true);
    }
}


    public function create()
    {
       $classes = \App\Models\SchoolClass::where('school_id', auth()->user()->school_id)->get();

return view('admin.subjects.create', compact('classes'));
    }

public function store(Request $request)
{
   $request->validate([
    'name' => 'required|string|max:255',
    'class_id' => 'required', 
    'section_id' => 'required'
]);

    Subject::create([
    'school_id' => auth()->user()->school_id,
    'class_id' => (int) $request->class_id, 
    'section_id' => $request->section_id,
    'name' => $request->name,
    'code' => $request->code,
    'type' => $request->type,
    'credit' => $request->credit,
    'status' => $request->has('status') ? 1 : 0,
]);

    return redirect()->route('subjects.index')->with('success', 'Subject added successfully.');
}


    public function edit(Subject $subject)
    {
        $classes = \App\Models\SchoolClass::where('school_id', auth()->user()->school_id)->get();

return view('admin.subjects.edit', compact('subject','classes'));
    }

  public function update(Request $request, Subject $subject)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'code' => 'nullable|string|max:50',
        'type' => 'required|in:Theory,Practical',
        'credit' => 'nullable|integer',
        'status' => 'nullable|boolean',
    ]);

    // Default value for checkbox (if not set, treat as 0)
    $validated['status'] = $request->status ?? 0;

    $subject->update([
    'class_id' => $request->class_id,
    'section_id' => $request->section_id,
    'name' => $request->name,
    'code' => $request->code,
    'type' => $request->type,
    'credit' => $request->credit,
    'status' => $request->status ?? 0,
]);

    return redirect()->route('subjects.index')->with('success', 'Subject updated successfully.');
}

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully.');
    }
}
