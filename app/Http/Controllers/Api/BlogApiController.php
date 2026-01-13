<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogApiController extends Controller
{
     public function blogs(){
        $blogs = Blog::all();
        return response()->json(
            [
                'message' => 'Here are blogs Data',
                'blogs' => $blogs,
            ]
        );
    }

    public function blogDetail($id){
        $blog = Blog::findOrFail($id);
        return response()->json(
            [
                'message' => 'blog Data Detail',
                'blog' => $blog,
            ]
        );
    }

    public function blogUpdate($id,Request $request){

        $blog = Blog::findOrFail($id);

   $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['title', 'body']);

        if ($request->hasFile('image')) {

            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }

            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($data);


        return response()->json(
            [
                'message' => 'blog Data Updated',
                'blog' => $blog,
            ]
        );
    }

    public function blogCreate(Request $request){

  $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $blog = new blog();
        $blog->title = $request->title;
        $blog->body = $request->body;
        $blog->save();

        return response()->json(
            [
                'message' => 'blog Data Created',
                'blog' => $blog,
            ]);
    }
}
