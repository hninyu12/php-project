<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;

use App\Models\Department;

use App\Models\AcademicYear;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;


class AssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $assignments = Assignment::with('department', 'academicYear')->orderBy('id', 'asc')->get();

        return view('teacher.assignments.index', compact('assignments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $departments = Department::all();

        $academicYears = AcademicYear::orderBy('name', 'desc')->get();

        return view('teacher.assignments.create', compact('departments', 'academicYears'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)

    {

        $request->validate([

            'name' => 'required|string|max:255',

            'deadline' => 'required|date|after:now',

            'department_id' => 'required|exists:departments,id',

            'academic_year_id' => 'required|exists:academic_years,id',

            'assignment_file' => 'required|file|max:10240',

        ]);

        $filePath = null;

        if ($request->hasFile('assignment_file')) {

            $filePath = $request->file('assignment_file')->store('assignments', 'public');
        }

        Assignment::create([

            'name' => $request->name,

            'deadline' => $request->deadline,

            'department_id' => $request->department_id,

            'academic_year_id' => $request->academic_year_id,

            'assignment_file' => $filePath,

        ]);

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment published successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Assignment $assignment)

    {

        $departments = Department::all();

        $academicYears = AcademicYear::orderBy('name', 'desc')->get();

        return view('teacher.assignments.edit', compact('assignment', 'departments', 'academicYears'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Assignment $assignment)

    {

        $request->validate([

            'name' => 'required|string|max:255',

            'deadline' => 'required|date',

            'department_id' => 'required|exists:departments,id',

            'academic_year_id' => 'required|exists:academic_years,id',

            'assignment_file' => 'nullable|file|max:10240',

        ]);

        $filePath = $assignment->assignment_file;



        if ($request->hasFile('assignment_file')) {



            if ($assignment->assignment_file) {

                Storage::disk('public')->delete($assignment->assignment_file);
            }



            $filePath = $request->file('assignment_file')->store('assignments', 'public');
        }



        $assignment->update([

            'name' => $request->name,

            'deadline' => $request->deadline,

            'department_id' => $request->department_id,

            'academic_year_id' => $request->academic_year_id,

            'assignment_file' => $filePath,

        ]);

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function destroy(Assignment $assignment)

    {



        if ($assignment->assignment_file) {

            Storage::disk('public')->delete($assignment->assignment_file);
        }



        $assignment->delete();

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment deleted successfully.');
    }
}
