<?php

namespace App\Http\Controllers\Admin;

use App\Models\Department;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;

class DepartmentController extends Controller
{

    public function index()
    {
        $departments = Department::orderBy('id', 'asc')->get();

        return view('admin.departments.index', compact('departments'));
    }


    public function create()
    {
        return view('admin.departments.create');
    }


    public function store(StoreDepartmentRequest $request)
    {
        $this->authorize('create', Department::class);
        $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'content' => 'nullable|string',
        ]);
        Department::create($request->all());
        return redirect()->route('admin.departments.index')->with('success', 'Department created successfully.');
    }


    public function show(Department $department)
    {
        //
    }


    public function edit(Department $department)
    {
        return view('admin.departments.edit', compact('department'));
    }


    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $request->validate([

            'name' => 'required|string|max:255|unique:departments,name,' . $department->id,
            'content' => 'nullable|string',
        ]);
        $department->update($request->all());
        return redirect()->route('admin.departments.index')->with('success', 'Department updated successfully.');
    }


    public function destroy(Department $department)
    {

        $department->delete();
        return redirect()->route('admin.departments.index')->with('success', 'Department deleted successfully.');
    }
}
