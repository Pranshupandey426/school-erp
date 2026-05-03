<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Course;
use Yajra\DataTables\DataTables;


class CourseController extends Controller
{
    


    public function show(Request $request)
    {
        if ($request->ajax()) {
            $data = Course::where('school_id', auth()->user()->school_id)->latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('fees', fn($row) => '₹' . number_format($row->fees))
                ->editColumn('mode', fn($row) => ucfirst($row->mode))
                ->editColumn('status', function ($row) {
                    $badge = $row->status == 'Y' ? 'success' : 'danger';
                    $text = $row->status == 'Y' ? 'Active' : 'Inactive';
                    return '<span class="badge badge-soft-' . $badge . '">' . $text . '</span>';
                })
                ->addColumn('action', function ($row) {
                    $editUrl = route('courses.edit', $row->id);
                    $deleteUrl = route('courses.destroy', $row->id);

                    return '
                    <div class="d-flex gap-1">
                        <a href="' . $editUrl . '">
                            <button class="btn btn-dark btn-sm" title="Edit"><i class="ri-edit-box-line"></i></button>
                        </a>
                        <form action="' . $deleteUrl . '" method="POST" onsubmit="return confirm(\'Delete this course?\')">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button class="btn btn-danger btn-sm" title="Delete"><i class="ri-delete-bin-line"></i></button>
                        </form>
                    </div>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        abort(404);
    }


    // Show all courses
    public function index()
    {
        $courses = Course::where('school_id', auth()->user()->school_id)->get();
        return view('admin.courses.index', compact('courses'));
    }

    // Show create form
    public function create()
    {
        return view('admin.courses.create');
    }

    // Store new course
   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'fees' => 'nullable|numeric',
        'duration' => 'nullable|string|max:255',
        'mode' => 'nullable|in:online,offline,hybrid',
        'status' => 'required|in:Y,N',
    ]);

    $validated['school_id'] = auth()->user()->school_id;

$course = Course::create($validated);

    if ($request->ajax()) {
        return response()->json(['success' => true, 'message' => 'Course added successfully.', 'course' => $course]);
    }

    return redirect()->route('courses.index')->with('success', 'Course added successfully.');
}

    // Show edit form
    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    // Update course
   public function update(Request $request, Course $course)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'fees' => 'nullable|numeric',
        'duration' => 'nullable|string|max:255',
        'mode' => 'nullable|in:online,offline,hybrid',
        'status' => 'required|in:Y,N',
    ]);

    $course->update($validated);

    if ($request->ajax()) {
        return response()->json(['success' => true, 'message' => 'Course updated successfully.', 'course' => $course]);
    }

    return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
}

    // Delete course
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }


}
