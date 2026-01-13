<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;

use App\Models\Comment;

use App\Models\Blog;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class CommentController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index()

    {

        //

    }

    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {

        //

    }

    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request, Blog $blog)

    {

        $request->validate([

            'body' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:comments,id',

        ]);

        $blog->comments()->create([

            'user_id' => Auth::id(),

            'blog_id' => $blog->id,

            'body' => $request->body,

            'parent_id' => $request->parent_id,

        ]);



        return redirect()->route('student.blogs.show', $blog)->with('success', 'Comment posted successfully.');
    }

    /**

     * Display the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function show($id)

    {

        //

    }

    /**

     * Show the form for editing the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function edit($id)

    {

        $comment = Comment::findOrFail($id);



        if (Auth::id() !== $comment->user_id) {

            return redirect()->back()->with('error', 'သင်၏ Comment သို့မဟုတ် Reply ကိုသာ ပြင်ဆင်ရန် ခွင့်ပြုချက်ရှိပါသည်။');
        }


        return view('student.comments.edit', compact('comment'));
    }

    /**

     * Update the specified resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function update(Request $request, $id)

    {

        $comment = Comment::findOrFail($id);

        if (Auth::id() !== $comment->user_id) {

            return redirect()->back()->with('error', 'သင်သည် ဤ Comment ကို Update လုပ်ရန် ခွင့်ပြုချက်မရှိပါ။');
        }

        $request->validate([

            'body' => 'required|string|max:1000',

        ]);

        $comment->update([

            'body' => $request->body,

        ]);

        return redirect()->route('student.blogs.show', $comment->blog_id)->with('success', 'Comment updated successfully.');
    }

    /**

     * Remove the specified resource from storage.

     *

     * @param  \App\Models\Comment $comment

     * @return \Illuminate\Http\Response

     */

    public function destroy(Comment $comment)

    {

        $blogId = $comment->blog_id;


        if (Auth::id() !== $comment->user_id) {

            return back()->with('error', 'သင်၏ Comment သို့မဟုတ် Reply ကိုသာ ဖျက်နိုင်ပါသည်။');
        }

        $comment->delete();

        return redirect()->route('student.blogs.show', $blogId)->with('success', 'Comment deleted successfully.');
    }
}
