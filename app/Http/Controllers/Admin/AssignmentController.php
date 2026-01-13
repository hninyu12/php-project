<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
// app/Http/Controllers/Admin/AssignmentController.php

use App\Models\Assignment;

use App\Models\Department;

use App\Models\AcademicYear;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller

{


    public function index()

    {

        $assignments = Assignment::with('department', 'academicYear')->orderBy('id', 'asc')->get();

        return view('admin.assignments.index', compact('assignments'));
    }


    public function create()

    {

        $departments = Department::all();

        $academicYears = AcademicYear::orderBy('name', 'desc')->get();

        return view('admin.assignments.create', compact('departments', 'academicYears'));
    }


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

        return redirect()->route('admin.assignments.index')->with('success', 'Assignment published successfully.');
    }



    public function edit(Assignment $assignment)

    {

        $departments = Department::all();

        $academicYears = AcademicYear::orderBy('name', 'desc')->get();

        return view('admin.assignments.edit', compact('assignment', 'departments', 'academicYears'));
    }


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

        return redirect()->route('admin.assignments.index')->with('success', 'Assignment updated successfully.');
    }



    public function destroy(Assignment $assignment)

    {



        if ($assignment->assignment_file) {

            Storage::disk('public')->delete($assignment->assignment_file);
        }



        $assignment->delete();

        return redirect()->route('admin.assignments.index')->with('success', 'Assignment deleted successfully.');
    }
}
