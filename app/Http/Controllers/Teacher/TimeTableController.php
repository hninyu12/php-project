<?php

namespace App\Http\Controllers\Teacher;

use App\Models\TimeTable;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\AcademicYear;
use App\Http\Requests\StoreTimeTableRequest;
use App\Http\Requests\UpdateTimeTableRequest;

use Illuminate\Http\Request;


class TimetableController extends Controller

{


    public function index()

    {

        $timetables = TimeTable::with('department', 'academicYear')->orderBy('id', 'asc')->get();

        return view('teacher.timetables.index', compact('timetables'));
    }



    public function create()

    {

        $departments = Department::all();

        $academicYears = AcademicYear::orderBy('name', 'desc')->get();

        return view('teacher.timetables.create', compact('departments', 'academicYears'));
    }


    public function store(Request $request)

    {

        $request->validate([

            'department_id' => 'required|exists:departments,id',

            'academic_year_id' => 'required|exists:academic_years,id',

            'start_time' => 'required|date_format:H:i',

            'end_time' => 'required|date_format:H:i|after:start_time',

            'day' => 'required|in:Mon,Tue,Wed,Thu,Fri,Sat,Sun',

            'teacher_name' => 'required|string|max:255',

        ]);



        $exists = TimeTable::where('department_id', $request->department_id)

            ->where('academic_year_id', $request->academic_year_id)

            ->where('day', $request->day)

            ->where('start_time', $request->start_time)

            ->exists();

        if ($exists) {

            return back()->withErrors(['day' => 'A class already exists at this time, day, department, and year.'])->withInput();
        }



        TimeTable::create($request->all());

        return redirect()->route('teacher.timetables.index')->with('success', 'Timetable record created successfully.');
    }



    public function edit(TimeTable $timetable)
    {

        $departments = Department::all();

        $academicYears = AcademicYear::orderBy('id', 'asc')->get();


        return view('teacher.timetables.edit', compact('timetable', 'departments', 'academicYears'));
    }



    public function update(Request $request, TimeTable $timetable)

    {

        $request->validate([

            'department_id' => 'required|exists:departments,id',

            'academic_year_id' => 'required|exists:academic_years,id',

            'start_time' => 'required|date_format:H:i',

            'end_time' => 'required|date_format:H:i|after:start_time',

            'day' => 'required|in:Mon,Tue,Wed,Thu,Fri,Sat,Sun',

            'teacher_name' => 'required|string|max:255',

        ]);



        $exists = TimeTable::where('department_id', $request->department_id)

            ->where('academic_year_id', $request->academic_year_id)

            ->where('day', $request->day)

            ->where('start_time', $request->start_time)

            ->where('id', '!=', $timetable->id)

            ->exists();

        if ($exists) {

            return back()->withErrors(['day' => 'A class already exists at this time, day, department, and year.'])->withInput();
        }

        $timetable->update($request->all());

        return redirect()->route('teacher.timetables.index')->with('success', 'Timetable record updated successfully.');
    }


    public function destroy(TimeTable $timetable)

    {


        $timetable->delete();

        return redirect()->route('teacher.timetables.index')->with('success', 'Timetable record deleted successfully.');
    }
}
