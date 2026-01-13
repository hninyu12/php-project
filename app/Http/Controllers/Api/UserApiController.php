<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use Illuminate\Validation\Rule;

use Illuminate\Support\Facades\Auth;


class UserApiController extends Controller
{
       public function users()
    {
        $users = User::all();
        return response()->json(
            [
                'message' => 'Here are userps Data',
                'users' => $users,
            ]
        );
    }
      public function userDetail($id)
    {
        $user = User::findOrFail($id);
        return response()->json(
            [
                'message' => 'user Data Detail',
                'user' => $user,
            ]
        );
    }

    public function userUpdate($id, Request $request)
    {

        $user = User::findOrFail($id);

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

        return response()->json(
            [
                'message' => 'user Data Updated',
                'user' => $user,
            ]
        );
    }

    public function userCreate(Request $request)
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

        $user = new User();
        $user->event_name = $request->event_name;
        $user->description = $request->description;
        $user->date = $request->date;
        $user->location = $request->location;
        $user->department_id = $request->department_id;
        $user->academic__year_id = $request->academic__year_id;
        $user->save();


        return response()->json(
            [
                'message' => 'user Data Created',
                'user' => $user,
            ]
        );
    }
}
