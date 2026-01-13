<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TimeTable;
use Illuminate\Http\Request;

class TimeTableApiController extends Controller
{
 public function timetables(){
        $timetables = TimeTable::all();
        return response()->json(
            [
                'message' => 'Here are timetables Data',
                'timetables' => $timetables,
            ]
        );
    }

    public function timetableDetail($id){
        $timetable = TimeTable::findOrFail($id);
        return response()->json(
            [
                'message' => 'timetable Data Detail',
                'timetable' => $timetable,
            ]
        );
    }

    public function timetableUpdate($id,Request $request){

        $timetable = TimeTable::findOrFail($id);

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

        return response()->json(
            [
                'message' => 'timetable Data Updated',
                'timetable' => $timetable,
            ]
        );
    }

    public function timetableCreate(Request $request){

   $request->validate([

            'department_id' => 'required|exists:departments,id',

            'academic_year_id' => 'required|exists:academic_years,id',

            'start_time' => 'required|date_format:H:i',

            'end_time' => 'required|date_format:H:i|after:start_time',

            'day' => 'required|in:Mon,Tue,Wed,Thu,Fri,Sat,Sun',

            'teacher_name' => 'required|string|max:255',

        ]);

        $timetable = new TimeTable();
        $timetable->department_id = $request->department_id;
        $timetable->academic__year_id = $request->academic__year_id;
         $timetable->start_time = $request->start_time;
         $timetable->end_time = $request->end_time;
         $timetable->day = $request->day;
         $timetable->teacher_name = $request->teacher_name;
        $timetable->save();

        return response()->json(
            [
                'message' => 'timetable Data Created',
                'timetable' => $timetable,
            ]);
    }
}
