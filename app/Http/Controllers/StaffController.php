<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;

use Illuminate\Support\Str;


class StaffController extends Controller
{
    
    public function index()
    {
       $staff = Staff::where('school_id', auth()->user()->school_id)->get();
        return view('admin.staff.index', compact('staff'));
    }


    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.staff.create');
    }

    /**
     * Store a newly created resource in storage.
     */
 

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        
        'mobile' => 'nullable|string|max:20',
        'department' => 'nullable|string|max:100',
        'designation' => 'nullable|string|max:100',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        'status' => 'required|in:active,inactive',
    ]);
    // 🔥 LIMIT CHECK START
$schoolId = auth()->user()->school_id;

$school = \App\Models\School::find($schoolId);

$currentStaff = \App\Models\Staff::where('school_id', $schoolId)->count();

if ($currentStaff >= $school->max_staff) {
    return response()->json([
        'success' => false,
        'message' => 'Staff limit reached!'
    ], 403);
}
// 🔥 LIMIT CHECK END

    // ✅ 1. Generate UNIQUE EMAIL
    do {
        $email = strtolower(str_replace(' ', '', $request->name)) . rand(100,999) . '@school.com';
    } while (Staff::where('email', $email)->exists());

    // ✅ 2. Generate PASSWORD
    $plainPassword = Str::random(8);

    $staff = new Staff();
    $staff->name = $request->name;
    $staff->school_id = auth()->user()->school_id;
    $staff->email = $email; // AUTO GENERATED
    $staff->mobile = $request->mobile;
    $staff->department = $request->department;
    $staff->designation = $request->designation;
    $staff->password = $plainPassword;        // plain
$staff->plain_password = $plainPassword;  // store for superadmin
    $staff->status = $request->status;

    // Photo
    if ($request->hasFile('photo')) {
        $original = $request->file('photo')->getClientOriginalName();
        $cleanName = str_replace(' ', '_', $original);
        $filename = time() . '_' . $cleanName;
        $request->file('photo')->storeAs('public/staff_photos', $filename);
        $staff->photo = $filename;
    }

    $staff->save();

    // ✅ RETURN GENERATED LOGIN DETAILS
    return response()->json([
        'success' => true,
        'email' => $email,
        'password' => $plainPassword
    ]);
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
     public function edit($id)
    {
        $staff = Staff::findOrFail($id);
        return view('admin.staff.edit', compact('staff'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    $staff = Staff::findOrFail($id);

    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:staff,email,' . $id,
        'mobile' => 'nullable|string|max:20',
        'department' => 'nullable|string|max:100',
        'designation' => 'nullable|string|max:100',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        'status' => 'required|in:active,inactive',
    ]);

    $staff->name = $request->name;
    $staff->email = $request->email;
    $staff->mobile = $request->mobile;
    $staff->department = $request->department;
    $staff->designation = $request->designation;
    $staff->status = $request->status;

    if ($request->filled('password')) {
    $staff->password = $request->password;          // plain
    $staff->plain_password = $request->password;    // show
}

    // Handle new photo upload
    if ($request->hasFile('photo')) {
        $filename = time() . '_' . $request->file('photo')->getClientOriginalName();
        $request->file('photo')->storeAs('public/staff_photos', $filename);
        $staff->photo = $filename;
    }

    $staff->save();

    return redirect()->route('staff.index')->with('success', 'Staff updated successfully');
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Staff::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Staff deleted');
    }

    public function invoice($id)
{
    $staff = Staff::findOrFail($id);
    return view('admin.staff.invoice', compact('staff'));
}



}
