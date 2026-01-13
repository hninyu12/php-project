<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DepartmentResource;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentApiController extends Controller
{
    public function departments(){
        $departments = Department::all()
        ->filter(fn($department) => $department->id % 2 == 0) // Even only
        ->values(); // re-index
 
    return DepartmentResource::collection($departments);
        // $departments = Department::all();
        // return response()->json(
        //     [
        //         'message' => 'Here are Departments Data',
        //         'departments' => $departments,
        //     ]
        // );
    }

    public function departmentDetail($id){
        $department = Department::findOrFail($id);
        return new DepartmentResource($department);
    }

    public function departmentUpdate($id,Request $request){

        $department = Department::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:departments,name,' . $department->id,
            'content' => 'nullable|string',
        ]);

        $department->update($request->all());

        return response()->json(
            [
                'message' => 'Department Data Updated',
                'department' => $department,
            ]
        );
    }

    public function departmentCreate(Request $request){

        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        $department = new Department();
        $department->name = $request->name;
        $department->content = $request->content;
        $department->save();

        return response()->json(
            [
                'message' => 'Department Data Created',
                'department' => $department,
            ]);
    }


}
