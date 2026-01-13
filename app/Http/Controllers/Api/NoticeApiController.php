<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NoticeApiController extends Controller
{
    public function notices()
    {
        $notices = Notice::all();
        return response()->json(
            [
                'message' => 'Here are Noticeps Data',
                'notices' => $notices,
            ]
        );
    }

    public function noticeDetail($id)
    {
        $notice = notice::findOrFail($id);
        return response()->json(
            [
                'message' => 'notice Data Detail',
                'notice' => $notice,
            ]
        );
    }

    public function noticeUpdate($id, Request $request)
    {

        $notice = notice::findOrFail($id);

        $request->validate([

            'event_name' => 'required|string|max:255',

            'description' => 'required|string',

            'date' => 'required|date',

            'location' => 'nullable|string|max:255',

            'department_id' => 'nullable|exists:departments,id',

            'academic_year_id' => 'nullable|exists:academic_years,id',

             'event_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

        ]);

        $imagePath = $notice->event_image;



        if ($request->hasFile('event_image')) {



            if ($notice->event_image) {

                Storage::disk('public')->delete($notice->event_image);
            }



            $imagePath = $request->file('event_image')->store('notices', 'public');
        }



        $notice->update([

            'event_name' => $request->event_name,

            'description' => $request->description,

            'date' => $request->date,

            'location' => $request->location,

            'department_id' => $request->department_id,

            'academic_year_id' => $request->academic_year_id,

            'event_image' => $imagePath,

        ]);

        return response()->json(
            [
                'message' => 'notice Data Updated',
                'notice' => $notice,
            ]
        );
    }

    public function noticeCreate(Request $request)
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

        $notice = new Notice();
        $notice->event_name = $request->event_name;
        $notice->description = $request->description;
        $notice->date = $request->date;
        $notice->location = $request->location;
        $notice->department_id = $request->department_id;
        $notice->academic__year_id = $request->academic__year_id;
        $notice->save();


        return response()->json(
            [
                'message' => 'notice Data Created',
                'notice' => $notice,
            ]
        );
    }
}
