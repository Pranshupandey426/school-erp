<?php

namespace App\Http\Controllers;
use App\Models\Timetable;
use App\Models\Section;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
class TimetableController extends Controller
{


    public function ajax()
{
    $user = Auth::guard('web')->user() ?? Auth::guard('staff')->user();

$timetables = Timetable::where('school_id', $user->school_id)
    ->with('section.schoolClass', 'subject', 'teacher')
    ->latest();

    return DataTables::of($timetables)
        ->addIndexColumn()
        ->addColumn('school_class', function($row){
            return $row->section->schoolClass->name ?? '-';
        })
        ->addColumn('section', function($row){
            return $row->section->section_name ?? '-';
        })
       ->addColumn('subject', function($row){
    return $row->subject->name ?? '-';
})
->addColumn('teacher', function($row){
    return $row->teacher->name ?? '-';
})
        ->addColumn('action', function($row){
            $edit = route('timetables.edit', $row->id);
            $delete = route('timetables.destroy', $row->id);
            return '
                <a href="'.$edit.'" class="btn btn-sm btn-dark me-1"><i class="ri-edit-box-line"></i></a>
                <form action="'.$delete.'" method="POST" class="d-inline-block" onsubmit="return confirm(\'Delete this entry?\')">
                    '.csrf_field().method_field('DELETE').'
                    <button class="btn btn-sm btn-danger"><i class="ri-delete-bin-line"></i></button>
                </form>
            ';
        })
        ->rawColumns(['action'])
        ->make(true);
}



    public function index()
    {
        $user = Auth::guard('web')->user() ?? Auth::guard('staff')->user();

$sections = Section::where('school_id', $user->school_id)->get();

$timetables = Timetable::where('school_id', $user->school_id)
    ->with('section.schoolClass', 'subject', 'teacher')
    ->get();
        return view('admin.timetables.index', compact('timetables', 'sections'));
    }

    public function create()
{
    $user = Auth::guard('web')->user() ?? Auth::guard('staff')->user();

$sections = Section::where('school_id', $user->school_id)
    ->with('schoolClass')
    ->get();

$staff = \App\Models\Staff::where('school_id', $user->school_id)->get();

    return view('admin.timetables.create', compact('sections','staff'));
}
 public function store(Request $request)
{
    $user = Auth::guard('web')->user() ?? Auth::guard('staff')->user();

    foreach ($request->entries as $entry) {

        $isLunch = $entry['subject_id'] === 'lunch';

        // 🔥 CHECK ONLY IF NOT LUNCH
        if (!$isLunch) {
            $exists = \App\Models\Timetable::where('school_id', $user->school_id)
                ->where('teacher_id', $entry['teacher_id'])
                ->where('day', $request->day)
                ->where(function ($q) use ($entry) {
                    $q->where('start_time', '<', $entry['end_time'])
                      ->where('end_time', '>', $entry['start_time']);
                })
                ->exists();

            if ($exists) {
                return back()->with('error', 'Teacher already busy ❌');
            }
        }

        Timetable::create([
            'school_id' => $user->school_id,
            'section_id' => $request->section_id,
            'day' => $request->day,
            'is_lunch' => $isLunch,
            'subject_id' => $isLunch ? null : $entry['subject_id'],
            'teacher_id' => $isLunch ? null : $entry['teacher_id'],
            'start_time' => $entry['start_time'],
            'end_time' => $entry['end_time'],
        ]);
    }

    return redirect()->route('timetables.index')->with('success', 'Timetable added.');
}

    public function edit($id)
    {
        $timetable = Timetable::findOrFail($id);
        $user = Auth::user();

$sections = Section::where('school_id', $user->school_id)
    ->with('schoolClass')
    ->get();
        return view('admin.timetables.edit', compact('timetable', 'sections'));
    }

    public function update(Request $request, $id)
    {
        // $request->validate([
        //     'section_id' => 'required|exists:sections,id',
        //     'day' => 'required|string',
        //     'subject' => 'required|string',
        //     'teacher_name' => 'required|string',
        //     'start_time' => 'required|date_format:H:i',
        //     'end_time' => 'required|date_format:H:i|after:start_time',
        // ]);

        $timetable = Timetable::findOrFail($id);
        $timetable->update($request->all());
        return redirect()->route('timetables.index')->with('success', 'Timetable updated.');
    }

    public function destroy($id)
    {
        Timetable::findOrFail($id)->delete();
        return redirect()->route('timetables.index')->with('success', 'Timetable entry deleted.');
    }


    public function getSubjects($class_id)
{
    $user = Auth::guard('web')->user() ?? Auth::guard('staff')->user();

    $subjects = \App\Models\Subject::where('class_id', $class_id)
        ->where('school_id', $user->school_id) // 🔥 ADD THIS
        ->get();

    return response()->json($subjects);
}

public function chart($class_id, $section_id)
{
    $user = Auth::guard('web')->user() ?? Auth::guard('staff')->user();

    $data = Timetable::with('subject','teacher','section.schoolClass')
    ->where('school_id', $user->school_id)
    ->where('section_id', $section_id)
    ->whereHas('section', function($q) use ($class_id) {
        $q->where('school_class_id', $class_id);
    })
    ->get();

    return response()->json($data);
}


}
