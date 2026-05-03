<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\User;
use Illuminate\Support\Str;
use App\Models\Plan;
use App\Models\Student;
use App\Models\Staff;
use App\Models\SchoolClass;

class SuperAdminController extends Controller
{
    // ✅ Dashboard (ONLY ONE FUNCTION)
    public function dashboard()
    {
        $totalAdmins = User::where('role', 'admin')->count();
        $totalStudents = Student::count();
        $totalStaff = Staff::count();
        $totalClasses = SchoolClass::count();

        return view('superadmin.dashboard', compact(
            'totalAdmins',
            'totalStudents',
            'totalStaff',
            'totalClasses'
        ));
    }

    // Create School
    public function createSchool()
    {
        $plans = Plan::all();
        return view('superadmin.create_school', compact('plans'));
    }

    // Store School
    public function storeSchool(Request $request)
    {
        $request->validate([
    'name' => 'required',
    'address' => 'required',
    'principal_name' => 'required',
    'principal_phone' => 'required',
    'plan_id' => 'required|exists:plans,id',
]);

$plan = Plan::findOrFail($request->plan_id);

       $school = School::create([
    'name' => $request->name,
    'address' => $request->address,
    'principal_name' => $request->principal_name,
    'principal_phone' => $request->principal_phone,
    'status' => 1,

    // 🔥 PLAN APPLY
    'max_classes' => $plan->max_classes,
    'max_students' => $plan->max_students,
    'max_staff' => $plan->max_staff,
    'plan_id' => $plan->id,
]);

        $email = strtolower(str_replace(' ', '', $request->name)) . rand(100,999) . '@gmail.com';
        $password = Str::random(8);

        User::create([
            'name' => $request->principal_name,
            'email' => $email,
            'password' => $password,
            'plain_password' => $password,
            'phone' => $request->principal_phone,
            'address' => $request->address,
            'role' => 'admin',
            'school_id' => $school->id,
            'is_block' => 0,
        ]);

        return back()->with('success', "Admin Created! Email: $email Password: $password");
    }

    // Admin List
    public function adminList()
    {
        $admins = User::where('role', 'admin')->with('school')->get();
        return view('superadmin.admin_list', compact('admins'));
    }

    // Block / Unblock
    public function toggleAdmin($id)
    {
        $admin = User::findOrFail($id);

        $admin->is_block = !$admin->is_block;
        $admin->save();

        $admin->school->update([
            'status' => $admin->is_block ? 0 : 1
        ]);

        return back()->with('success', 'Status Updated');
    }

    // Admin Details
    public function adminDetails($id)
    {
        $admin = User::with('school')->findOrFail($id);

        $students = Student::where('school_id', $admin->school_id)->get();
        $staff = Staff::where('school_id', $admin->school_id)->get();

        return view('superadmin.admin_details', compact('admin', 'students', 'staff'));
    }

    // Plans
    public function plans()
    {
        $plans = Plan::all();
        return view('superadmin.plans', compact('plans'));
    }

    public function editPlan($id)
    {
        $plan = Plan::findOrFail($id);
        return view('superadmin.edit_plan', compact('plan'));
    }

    public function updatePlan(Request $request, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'max_students' => 'required|integer',
            'max_staff' => 'required|integer',
            'max_classes' => 'required|integer',
        ]);

        $plan = Plan::findOrFail($id);

        $plan->update([
            'price' => $request->price,
            'max_students' => $request->max_students,
            'max_staff' => $request->max_staff,
            'max_classes' => $request->max_classes,
        ]);

        return back()->with('success', 'Plan updated successfully');
    }
}