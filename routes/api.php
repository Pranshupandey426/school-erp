<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Api\StaffAuthController;
// use App\Http\Controllers\Api\StudentAuthController;
use App\Http\Controllers\Api\NoticeController;
use App\Http\Controllers\Api\CommonAuthController;
use App\Http\Controllers\Api\ClassNoticeController;
// use App\Http\Controllers\Api\TeacherTimetableController;
// use App\Http\Controllers\Api\StudentTimetableController;
use App\Http\Controllers\Api\ClassTeacherController;
use App\Http\Controllers\Api\StudentSubjectController;
use App\Http\Controllers\Api\StudentExamController;
use App\Http\Controllers\Api\TeacherAttendanceController;
use App\Http\Controllers\Api\StudentAttendanceController;
use App\Http\Controllers\Api\ClassNoteController;
use App\Http\Controllers\Api\CommonTimetableController;
use App\Http\Controllers\Api\TeacherMarksController;
use App\Http\Controllers\Api\StudentResultController;
use App\Http\Controllers\Api\ClassTeacherTimetableController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('commands/{command?}', function ($command) {
    Illuminate\Support\Facades\Artisan::call($command);
    $outputs[$command] = Illuminate\Support\Facades\Artisan::output();
    return $outputs;
});



// Route::post('/staff/login', [StaffAuthController::class, 'login']);
// Route::post('/student/login', [StudentAuthController::class, 'login']);
// Route::get('/notices', [NoticeController::class, 'index']);
Route::middleware(['auth:sanctum'])->get('/all-notices', [NoticeController::class, 'allNotices']);

Route::post('/login', [CommonAuthController::class, 'login']);


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();


    
});


Route::middleware(['auth:sanctum'])->group(function () {

    // 👨‍🏫 Teacher create notice
    Route::post('/class-notice/store', [ClassNoticeController::class, 'store']);

    // 👨‍🎓 Student get class notices
    // Route::get('/student/class-notices', [ClassNoticeController::class, 'studentNotices']);

    // 👨‍🏫 Teacher own notices
    // Route::get('/teacher/class-notices', [ClassNoticeController::class, 'myNotices']);

    


Route::get('/my-timetable', [CommonTimetableController::class, 'myTimetable']);
Route::middleware('auth:student')->get('/student/class-teacher', [ClassTeacherController::class, 'myClassTeacher']);
Route::middleware('auth:student')->get('/student/subjects', [StudentSubjectController::class, 'mySubjects']);
Route::middleware('auth:sanctum')->get('/student/exams', [StudentExamController::class, 'getExamTimetable']);


 Route::get('/teacher/attendance/students', [TeacherAttendanceController::class, 'getStudents']);

    Route::post('/teacher/attendance/store', [TeacherAttendanceController::class, 'store']);

    Route::get('/teacher/attendance/by-date', [TeacherAttendanceController::class, 'getByDate']);

     Route::get('/student/attendance/summary', [StudentAttendanceController::class, 'summary']);

    Route::get('/student/attendance/by-date', [StudentAttendanceController::class, 'byDate']);
    

     // teacher
    Route::post('/teacher/notes/upload', [ClassNoteController::class, 'upload']);

    // student
    Route::get('/student/notes', [ClassNoteController::class, 'studentNotes']);

    //teacherMarkupload
Route::post('/teacher/get-students', [TeacherMarksController::class, 'getStudents']);
    Route::post('/teacher/store-marks', [TeacherMarksController::class, 'storeMarks']);
Route::get('/student/my-results', [StudentResultController::class, 'myResults']);

// class teacher ko apni class ka timetable dikhega 
Route::get('/teacher/class-timetable', [ClassTeacherTimetableController::class, 'myClassTimetable']);

});



