<?php

namespace App\Http\Controllers\Admin;

use App\Models\Comment;

use App\Http\Controllers\Controller;

use App\Models\Blog;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class CommentController extends Controller

{


    public function store(Request $request, Blog $blog)

    {

        $request->validate([

            'body' => 'required|string|max:1000',

            'parent_id' => 'nullable|exists:comments,id',

        ]);



        $data = [

            'user_id' => Auth::id(),
            'blog_id' => $blog->id,

            'parent_id' => $request->parent_id,

            'body' => $request->body,

        ];


        if ($request->parent_id) {
            $parentComment = Comment::find($request->parent_id);
            $parentComment->replies()->create($data);
        } else {

            $blog->comments()->create($data);
        }


        return redirect()->route('admin.blogs.show', $blog)->with('success', 'Comment posted successfully.');
    }



    public function update(Request $request, Comment $comment)

    {



        if (Auth::user()->role !== 'admin' && Auth::id() !== $comment->user_id) {

            return back()->with('error', 'You are not authorized to edit this comment.');
        }

        $request->validate([

            'body' => 'required|string|max:1000',

        ]);

        $comment->update([

            'body' => $request->body,

        ]);



        return back()->with('success', 'Comment updated successfully!');
    }


    public function destroy(Comment $comment)

    {



        if (Auth::user()->role !== 'admin' && Auth::id() !== $comment->user_id) {

            return back()->with('error', 'You are not authorized to delete this comment.');
        }

        $blog = $comment->blog;

        $comment->delete();



        return redirect()->route('admin.blogs.show', $blog)->with('success', 'Comment deleted successfully.');
    }
}
