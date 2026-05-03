<?php

namespace App\Http\Controllers;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ClassroomController extends Controller
{

    public function ajaxList(Request $request)
{
    if ($request->ajax()) {
        $data = Classroom::where('school_id', auth()->user()->school_id)->latest()->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $editBtn = '<a href="' . route('classrooms.edit', $row->id) . '" class="btn btn-sm btn-dark me-1" title="Edit">
                              <i class="ri-edit-box-line"></i>
                            </a>';

                $deleteBtn = '<form action="' . route('classrooms.destroy', $row->id) . '" method="POST" class="d-inline-block" onsubmit="return confirm(\'Delete this classroom?\')">'
                    . csrf_field() . method_field('DELETE') . '
                    <button class="btn btn-sm btn-danger" title="Delete"><i class="ri-delete-bin-line"></i></button>
                    </form>';

                return $editBtn . $deleteBtn;
            })
            ->rawColumns(['action']) // required for rendering HTML
            ->make(true);
    }
}


     public function index()
    {
        $classrooms = Classroom::where('school_id', auth()->user()->school_id)->get();
        return view('admin.classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        return view('admin.classrooms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_number' => 'required',
            'building' => 'nullable',
            'capacity' => 'nullable|integer',
        ]);

        $data = $request->all();
$data['school_id'] = auth()->user()->school_id;

Classroom::create($data);
        return redirect()->route('classrooms.index')->with('success', 'Classroom created successfully.');
    }

    public function edit($id)
    {
        $classroom = Classroom::findOrFail($id);
        return view('admin.classrooms.edit', compact('classroom'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'room_number' => 'required',
            'building' => 'nullable',
            'capacity' => 'nullable|integer',
        ]);

        $classroom = Classroom::findOrFail($id);
        $classroom->update($request->all());
        return redirect()->route('classrooms.index')->with('success', 'Classroom updated successfully.');
    }

    public function destroy($id)
    {
        Classroom::findOrFail($id)->delete();
        return redirect()->route('classrooms.index')->with('success', 'Classroom deleted successfully.');
    }
}
