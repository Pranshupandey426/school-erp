<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notice;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::where('school_id', auth()->user()->school_id)->latest()->get();
        return view('admin.notices.index', compact('notices'));
    }

    public function create()
    {
        return view('admin.notices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $notice = new Notice();
        $notice->school_id = auth()->user()->school_id;
        $notice->title = $request->title;
        $notice->description = $request->description;
        $notice->sent_by = $request->sent_by;

        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->file('image')->extension();
            $request->file('image')->storeAs('public/notices', $filename);
            $notice->image = $filename;
        }

        $notice->save();

        return redirect()->route('notices.index')->with('success', 'Notice created');
    }

    public function edit($id)
    {
        $notice = Notice::findOrFail($id);
        return view('admin.notices.edit', compact('notice'));
    }

    public function update(Request $request, $id)
    {
        $notice = Notice::findOrFail($id);

        $notice->title = $request->title;
        $notice->description = $request->description;
        $notice->sent_by = $request->sent_by;

        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->file('image')->extension();
            $request->file('image')->storeAs('public/notices', $filename);
            $notice->image = $filename;
        }

        $notice->save();

        return redirect()->route('notices.index')->with('success', 'Updated');
    }

    public function destroy($id)
    {
        Notice::findOrFail($id)->delete();
        return back()->with('success', 'Deleted');
    }
}