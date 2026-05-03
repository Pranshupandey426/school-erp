<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminPanelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ExamResultController;
use App\Http\Controllers\StudentFeeController;
use App\Http\Controllers\SuperAdmin\SuperAdminController;
use App\Http\Controllers\Admin\ClassTeacherAssignmentController;
use App\Http\Controllers\TeacherTimetableController;
use App\Http\Controllers\TeacherSubjectAssignmentController;



Route::get('commands/{command?}', function ($command) {
    Illuminate\Support\Facades\Artisan::call($command);
    $outputs[$command] = Illuminate\Support\Facades\Artisan::output();
    return $outputs;
});

// ADMIN--AREAR---HERE----------------
Route::prefix('admin')->middleware(['auth', 'check.block', 'check.session'])->group(function () {
    Route::get('/dashboard', [AdminPanelController::class, 'dashboard'])->name('admin.dashboard');
    Route::match(['get', 'post'], '/profile', [AdminpanelController::class, 'profile'])->name('profile');
    Route::post('updateprofileadmin', [AdminpanelController::class, 'updateprofileadmin'])->name('updateprofileadmin');
    Route::post('/change-password', [AdminpanelController::class, 'change_password'])->name('change_password');

    Route::resource('staff', StaffController::class);

    Route::get('admin/staff/{id}/invoice', [StaffController::class, 'invoice'])->name('staff.invoice');

    // students---ARAEA--HERE----
    Route::resource('students', StudentController::class);
    Route::get('students-ajax', [StudentController::class, 'show'])->name('students.ajax');
    Route::get('students/{id}/invoice', [StudentController::class, 'invoice'])->name('students.invoice');

    // sujects--AREA--HERE---
    Route::get('subjects-ajax', [SubjectController::class, 'show'])->name('subjects.ajax');
    Route::resource('subjects', SubjectController::class);

    // coresee---areea--here---
    Route::resource('courses', \App\Http\Controllers\CourseController::class);
    Route::get('ajax/courses', [\App\Http\Controllers\CourseController::class, 'show'])->name('courses.ajax');
 
    // School-classes--AREAR-HERE---
    Route::resource('school-classes', SchoolClassController::class);
    Route::get('school-classes-ajax', [SchoolClassController::class, 'ajax'])->name('school-classes.ajax');
    // Section-ARAEA--HERE--
    Route::get('/sections/ajax', [SectionController::class, 'ajax'])->name('sections.ajax');
    Route::resource('sections', SectionController::class);
    // Class-Room-ARAE--HERE--
    Route::get('/classrooms-ajax', [ClassroomController::class, 'ajaxList'])->name('classrooms.ajax');
    Route::resource('classrooms', ClassroomController::class);
    // time--table--AREA--HERE
    Route::get('/timetables/ajax', [TimetableController::class, 'ajax'])->name('timetables.ajax');
    Route::resource('timetables', TimetableController::class);
    Route::get('/timetable-chart/{class_id}/{section_id}', [TimetableController::class, 'chart']);
// Route::get('/get-subjects/{class_id}', [TimetableController::class, 'getSubjects']);



// 👇 ADD HERE (inside first admin group)

Route::get('/assign-class-teacher', [ClassTeacherAssignmentController::class, 'create']);
Route::post('/assign-class-teacher', [ClassTeacherAssignmentController::class, 'store']);
Route::get('/class-teacher-list', [ClassTeacherAssignmentController::class, 'index']);
Route::get('/get-sections/{class_id}', [ClassTeacherAssignmentController::class, 'getSections']);
Route::get('/get-staff-mobile/{staff_id}', [ClassTeacherAssignmentController::class, 'getMobile']);
Route::get('/get-staff-email/{staff_id}', [ClassTeacherAssignmentController::class, 'getEmails']);

// 🔥 TEACHER TIMETABLE
Route::get('/teacher-timetable', [TeacherTimetableController::class, 'index']);
Route::get('/teacher-timetable-data/{id}', [TeacherTimetableController::class, 'getData']);
Route::post('/teacher-timetable-store', [TeacherTimetableController::class, 'store']);
Route::get('/admin/teacher-timetable-data/{id}', [TeacherTimetableController::class, 'getData']);
Route::get('/admin/available-teachers', [TeacherTimetableController::class, 'availableTeachers']);

Route::get('/get-subjects/{class_id}/{section_id}', function ($class_id, $section_id) {

    return \App\Models\Subject::where('class_id', $class_id)
        ->where('section_id', $section_id)
        ->select('id', 'name')
        ->get();
});

    // 👇 ADD THIS
    Route::get('/get-teachers', function () {

    $user = auth()->user();

    return \App\Models\Staff::where('school_id', $user->school_id)
        ->select('id', 'name')
        ->get();
});
// Route::get('/get-sections-by-class/{class_id}', function ($class_id) {

//     $user = auth()->user();

//     return \App\Models\Section::where('school_class_id', $class_id)
//         ->where('school_id', $user->school_id) 
//         ->get();

// });
Route::get('/get-sections-by-class/{class_id}', function ($class_id) {

    $user = auth()->user();

    return \App\Models\Section::where('school_class_id', $class_id)
        ->where('school_id', $user->school_id)
        ->select('id', 'section_name')
        ->get();

});

// Route::get('/get-sections/{class_id}', [ClassTeacherAssignmentController::class, 'getSections']);


Route::get('/exam/get-sections/{class_id}', [ExamController::class, 'getSectionsByClass']);
    // Exam---ARAE---HERE--
    Route::get('exams/ajax', [ExamController::class, 'ajax'])->name('exams.ajax');
    Route::resource('exams', ExamController::class);



    // EXAM-REGULT--ARAE--HERE---
    Route::get('exam-results/create', [ExamResultController::class, 'create'])->name('exam-results.create');
    Route::post('exam-results/store', [ExamResultController::class, 'store'])->name('exam-results.store');
    Route::get('/marksheets', [ExamResultController::class, 'marksheet'])->name('marksheet.show');


    // notice 
    Route::resource('notices', \App\Http\Controllers\NoticeController::class);
 
    //studentfee
    Route::get('/fees', [StudentFeeController::class, 'index'])->name('fees.index');
Route::get('/fees/{id}', [StudentFeeController::class, 'show'])->name('fees.show');
Route::post('/fees/store', [StudentFeeController::class, 'store'])->name('fees.store');
 

// teacherAssignSubjects
Route::get('/assign-subject', [TeacherSubjectAssignmentController::class, 'create']);
Route::post('/assign-subject', [TeacherSubjectAssignmentController::class, 'store']);

Route::get('/get-sections/{class_id}', [TeacherSubjectAssignmentController::class, 'getSections']);
Route::get('/get-subjects/{class_id}/{section_id}', [TeacherSubjectAssignmentController::class, 'getSubjects']);

//classteacherassign



});

Route::get('/register', function () {
    abort(404);
});

// Sttaff--AREAR---HERE----------------
Route::middleware(['staff.auth'])->prefix('staff')->group(function () {
    Route::get('/dashboard', [AdminPanelController::class, 'staffdashboard'])->name('staff.dashboard');
});


// Basic Login & Register (Auth work)--AREAR--HERE-----
// SUPERADMIN LOGIN ----------------
Route::match(['get', 'post'], '/superadmin-login', [AuthController::class, 'superadminLogin'])->name('superadmin.login');
Route::match(['get', 'post'], '/admin-login', [AuthController::class, 'login'])->name('login');
Route::match(['get', 'post'], '/forgot-password', [AuthController::class, 'fotgotpassword'])->name('fotgotpassword');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');
Route::match(['get', 'post'], 'reset-password/{token}', [AuthController::class, 'ResetPassword'])->name('reset-password');


Route::get('/', function () {
    return redirect('/superadmin-login');
});



// SUPER ADMIN AREA ----------------
Route::prefix('superadmin')->middleware(['auth:web', 'is_admin'])->group(function () {

    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('superadmin.dashboard');

    Route::get('/create-school', [SuperAdminController::class, 'createSchool'])->name('superadmin.create.school');
    Route::post('/store-school', [SuperAdminController::class, 'storeSchool'])->name('superadmin.store.school');

    Route::get('/admin-list', [SuperAdminController::class, 'adminList'])->name('superadmin.admin.list');

    Route::get('/toggle-admin/{id}', [SuperAdminController::class, 'toggleAdmin'])->name('superadmin.toggle.admin');
    Route::get('/admin-details/{id}', [SuperAdminController::class, 'adminDetails'])->name('superadmin.admin.details');

    Route::get('/plans', [SuperAdminController::class, 'plans'])->name('superadmin.plans');
    Route::get('/edit-plan/{id}', [SuperAdminController::class, 'editPlan']);

    Route::post('/update-plan/{id}', [SuperAdminController::class, 'updatePlan']);


});


