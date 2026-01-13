<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\User;

use App\Models\Department;

use App\Models\AcademicYear;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;

use Illuminate\Validation\Rule;

use Illuminate\Support\Facades\Auth;

class UserController extends Controller

{

    public function index()

    {

        $users = User::with('department', 'academicYear')->orderBy('id', 'asc')->get();

        return view('admin.users.index', compact('users'));
    }



    public function create()

    {

        $departments = Department::all();

        $academicYears = AcademicYear::all();

        return view('admin.users.create', compact('departments', 'academicYears'));
    }



    public function store(Request $request)

    {

        $rules = [

            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email',

            'password' => 'required|string|min:8',

            'phone' => 'nullable|string|max:20',

            'role' => 'required|in:admin,teacher,student',

            'department_id' => 'required|exists:departments,id',

            'roll_number' => 'nullable|string|max:50|unique:users,roll_number',

            'academic_year_id' => 'nullable|exists:academic_years,id',

        ];



        if ($request->role === 'student') {

            $rules['roll_number'] = 'required|string|max:50|unique:users,roll_number';

            $rules['academic_year_id'] = 'required|exists:academic_years,id';
        }

        $request->validate($rules);

        $data = $request->all();

        $data['password'] = Hash::make($request->password);



        if ($request->role !== 'student') {

            $data['roll_number'] = null;

            $data['academic_year_id'] = null;
        }

        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }


    public function edit(User $user)

    {

        $departments = Department::all();

        $academicYears = AcademicYear::all();

        return view('admin.users.edit', compact('user', 'departments', 'academicYears'));
    }


    public function update(Request $request, User $user)

    {

        $rules = [

            'name' => 'required|string|max:255',



            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],

            'password' => 'nullable|string|min:8',

            'phone' => 'nullable|string|max:20',

            'department_id' => 'required|exists:departments,id',

            'roll_number' => ['nullable', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],

            'academic_year_id' => 'nullable|exists:academic_years,id',

        ];



        $role = $user->id === Auth::user()->id ? $user->role : $request->role;



        if ($role === 'student') {

            $rules['roll_number'] = ['required', 'string', 'max:50', Rule::unique('users')->ignore($user->id)];

            $rules['academic_year_id'] = 'required|exists:academic_years,id';
        }



        if (!$request->has('role')) {

            $request->merge(['role' => $user->role]);
        }



        if ($user->id === Auth::user()->id && $request->role !== $user->role) {

            return back()->withErrors(['role' => 'You cannot change your own role.'])->withInput();
        }

        $request->validate($rules);

        $data = $request->except('password');

        if ($request->filled('password')) {

            $data['password'] = Hash::make($request->password);
        }



        if ($role !== 'student') {

            $data['roll_number'] = null;

            $data['academic_year_id'] = null;
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }



    public function destroy(User $user)

    {



        if ($user->role === 'admin') {

            return back()->with('error', 'Cannot delete an Admin user.');
        }


        if ($user->id === Auth::user()->id) {

            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
