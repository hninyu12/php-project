<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use App\Models\TimeTable;

use App\Models\Notice;

use App\Models\Assignment;

use App\Models\Blog;

use App\Models\User;

class UserController extends Controller

{


    public function blogs()

    {



        $blogs = Blog::with(['user', 'comments'])->orderBy('created_at', 'desc')->get();



        return view('user.blogs.index', compact('blogs'));
    }


    public function timetable()

    {

        $user = Auth::user();

        $timetables = collect();

        if ($user->role === 'student') {



            $timetables = TimeTable::where('department_id', $user->department_id)

                ->where('academic_year_id', $user->academic_year_id)

                ->get();
        }

        return view('user.timetables.index', compact('timetables'));
    }



    public function notices()

    {

        $user = Auth::user();


        $notices = Notice::orderBy('created_at', 'desc')->get();



        return view('user.notices.index', compact('notices'));
    }



    public function assignments()

    {

        $user = Auth::user();

        $assignments = collect();

        if ($user->role === 'student') {


            $assignments = Assignment::where('department_id', $user->department_id)

                ->where('academic_year_id', $user->academic_year_id)

                ->orderBy('created_at', 'desc')

                ->get();
        } elseif ($user->role === 'teacher') {



            $assignments = Assignment::where('department_id', $user->department_id)

                ->orderBy('created_at', 'desc')

                ->get();
        }


        return view('user.assignments.index', compact('assignments'));
    }
}
