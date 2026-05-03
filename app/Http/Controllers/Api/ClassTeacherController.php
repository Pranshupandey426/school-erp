<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassTeacherAssignment;

class ClassTeacherController extends Controller
{
    public function myClassTeacher(Request $request)
    {
        $student = $request->user();

        $data = ClassTeacherAssignment::with('staff')
            ->where('class_id', $student->class_id)
            ->where('section_id', $student->section_id)
            ->first();

        if (!$data) {
            return response()->json([
                'status' => false,
                'message' => 'No class teacher assigned'
            ]);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'name' => $data->staff->name ?? '',
                'email' => $data->email,
                'mobile' => $data->mobile
            ]
        ]);
    }
}