<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use Illuminate\Http\Request;

class AssignmentApiController extends Controller
{
      public function assignments(){
        $assignments = Assignment::all();
        return response()->json(
            [
                'message' => 'Here are Assignments Data',
                'assignments' => $assignments,
            ]
        );
    }

    public function assignmentDetail($id){
        $assignment = Assignment::findOrFail($id);
        return response()->json(
            [
                'message' => 'assignment Data Detail',
                'assignment' => $assignment,
            ]
        );
    }

    public function assignmentUpdate($id,Request $request){

        $assignment = Assignment::findOrFail($id);

              $request->validate([

            'name' => 'required|string|max:255',

            'deadline' => 'required|date',

            'department_id' => 'required|exists:departments,id',

            'academic_year_id' => 'required|exists:academic_years,id',

            // 'assignment_file' => 'nullable|file|max:10240',
        ]);

        // $filePath = $assignment->assignment_file;



        // if ($request->hasFile('assignment_file')) {



        //     if ($assignment->assignment_file) {

        //         Storage::disk('public')->delete($assignment->assignment_file);
        //     }



        //     $filePath = $request->file('assignment_file')->store('assignments', 'public');
        // }



        $assignment->update([

            'name' => $request->name,

            'deadline' => $request->deadline,

            'department_id' => $request->department_id,

            'academic_year_id' => $request->academic_year_id,

            // 'assignment_file' => $filePath,

        ]);

        return response()->json(
            [
                'message' => 'assignment Data Updated',
                'assignment' => $assignment,
            ]
        );
    }

    public function assignmentCreate(Request $request){

       $request->validate([

            'name' => 'required|string|max:255',

            'deadline' => 'required|date',

            'department_id' => 'required|exists:departments,id',

            'academic_year_id' => 'required|exists:academic_years,id',

            'assignment_file' => 'nullable|file|max:10240',
        ]);

        $assignment = new Assignment();
        $assignment->name = $request->name;
        $assignment->deadline = $request->deadline;
        $assignment->department_id = $request->department_id;
        $assignment->academic__year_id = $request->academic__year_id;
        $assignment->save();

        return response()->json(
            [
                'message' => 'assignment Data Created',
                'assignment' => $assignment,
            ]);
    }
}
