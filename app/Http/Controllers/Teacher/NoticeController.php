<?php

namespace App\Http\Controllers\teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoticeRequest;
use App\Http\Requests\UpdateNoticeRequest;


use App\Models\Notice;

use App\Models\Department;

use App\Models\AcademicYear;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

class NoticeController extends Controller

{

    public function index()

    {

        $notices = Notice::with('department', 'academicYear')->orderBy('id', 'asc')->get();

        return view('teacher.notices.index', compact('notices'));
    }

    /**

     * Show the form for creating a new resource.

     */

    public function create()

    {

        $departments = Department::all();

        $academicYears = AcademicYear::orderBy('name', 'asc')->get();

        return view('teacher.notices.create', compact('departments', 'academicYears'));
    }

    /**

     * Store a newly created resource in storage.

     */

    public function store(Request $request)

    {

        $request->validate([

            'event_name' => 'required|string|max:255',

            'description' => 'required|string',

            'date' => 'required|date',

            'location' => 'nullable|string|max:255',

            'department_id' => 'nullable|exists:departments,id',

            'academic_year_id' => 'nullable|exists:academic_years,id',

            'event_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

        ]);

        $imagePath = null;

        if ($request->hasFile('event_image')) {

            $imagePath = $request->file('event_image')->store('notices', 'public');
        }

        Notice::create([

            'event_name' => $request->event_name,

            'description' => $request->description,

            'date' => $request->date,

            'location' => $request->location,

            'department_id' => $request->department_id,

            'academic_year_id' => $request->academic_year_id,

            'event_image' => $imagePath,

        ]);

        return redirect()->route('teacher.notices.index')->with('success', 'Notice published successfully.');
    }


    /**

     * Show the form for editing the specified resource.

     */

    public function edit(Notice $notice)

    {

        $departments = Department::all();

        $academicYears = AcademicYear::orderBy('name', 'desc')->get();

        return view('teacher.notices.edit', compact('notice', 'departments', 'academicYears'));
    }

    /**

     * Update the specified resource in storage.

     */

    public function update(Request $request, Notice $notice)

    {

        $request->validate([

            'event_name' => 'required|string|max:255',

            'description' => 'required|string',

            'date' => 'required|date',

            'location' => 'nullable|string|max:255',

            'department_id' => 'nullable|exists:departments,id',

            'academic_year_id' => 'nullable|exists:academic_years,id',

            'event_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

        ]);

        $imagePath = $notice->event_image;

        if ($request->hasFile('event_image')) {


            if ($notice->event_image) {

                Storage::disk('public')->delete($notice->event_image);
            }


            $imagePath = $request->file('event_image')->store('notices', 'public');
        }


        $notice->update([

            'event_name' => $request->event_name,

            'description' => $request->description,

            'date' => $request->date,

            'location' => $request->location,

            'department_id' => $request->department_id,

            'academic_year_id' => $request->academic_year_id,

            'event_image' => $imagePath,

        ]);

        return redirect()->route('teacher.notices.index')->with('success', 'Notice updated successfully.');
    }

    /**

     * Remove the specified resource from storage.

     */

    public function destroy(Notice $notice)

    {

        if ($notice->event_image) {

            Storage::disk('public')->delete($notice->event_image);
        }


        $notice->delete();

        return redirect()->route('teacher.notices.index')->with('success', 'Notice deleted successfully.');
    }

    public function show(Notice $notice)
    {
        return view('teacher.notices.show', compact('notice'));
    }
}
