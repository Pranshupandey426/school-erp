<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Support\Facades\Auth;
use App\Models\ClassNotice;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $notices->map(function ($n) {
                return [
                    'id' => $n->id,
                    'title' => $n->title,
                    'description' => $n->description,
                    'sent_by' => $n->sent_by,
                    'image' => $n->image ? url('storage/notices/' . $n->image) : null,
                    'date' => $n->created_at->format('d M Y')
                ];
            })
        ]);
    }
    public function allNotices()
{
    $user = Auth::user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    // 🔥 ADMIN NOTICES (सबके लिए)
    $adminNotices = Notice::latest()->get()->map(function ($n) {
        return [
            'type' => 'admin',
            'id' => $n->id,
            'title' => $n->title,
            'description' => $n->description,
            'sent_by' => $n->sent_by,
            'image' => $n->image ? url('storage/notices/' . $n->image) : null,
            'date' => $n->created_at->format('d M Y')
        ];
    });

    // 🔥 STUDENT
    if ($user instanceof \App\Models\Student) {

        $classNotices = ClassNotice::where('school_id', $user->school_id)
            ->where('class_id', $user->class_id)
            ->where('section_id', $user->section_id)
            ->latest()
            ->get()
            ->map(function ($n) {
                return [
                    'type' => 'class',
                    'id' => $n->id,
                    'title' => $n->title,
                    'description' => $n->description,
                    'pdf' => $n->pdf ? url('storage/' . $n->pdf) : null,
                    'date' => $n->created_at->format('d M Y')
                ];
            });

        $data = $adminNotices->merge($classNotices);

        return response()->json([
            'success' => true,
            'type' => 'student',
            'data' => $data
        ]);
    }

    // 🔥 STAFF
    if ($user instanceof \App\Models\Staff) {

        $classNotices = ClassNotice::where('staff_id', $user->id)
            ->latest()
            ->get()
            ->map(function ($n) {
                return [
                    'type' => 'class',
                    'id' => $n->id,
                    'title' => $n->title,
                    'description' => $n->description,
                    'pdf' => $n->pdf ? url('storage/' . $n->pdf) : null,
                    'date' => $n->created_at->format('d M Y')
                ];
            });

        $data = $adminNotices->merge($classNotices);

        return response()->json([
            'success' => true,
            'type' => 'staff',
            'data' => $data
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'Invalid user'
    ]);
}
}