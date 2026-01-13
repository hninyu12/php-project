<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentApiController extends Controller
{
     public function comments(){
        $comments = Comment::all();
        return response()->json(
            [
                'message' => 'Here are comments Data',
                'comments' => $comments,
            ]
        );
    }

    public function commentDetail($id){
        $comment = Comment::findOrFail($id);
        return response()->json(
            [
                'message' => 'comment Data Detail',
                'comment' => $comment,
            ]
        );
    }

    public function commentUpdate($id,Request $request){

        $comment = Comment::findOrFail($id);

         $request->validate([

            'body' => 'required|string|max:1000',

        ]);

        $comment->update([

            'body' => $request->body,

        ]);


        return response()->json(
            [
                'message' => 'comment Data Updated',
                'comment' => $comment,
            ]
        );
    }

    public function commentCreate(Request $request){

        $request->validate([
            'body' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        $comment = new Comment();
        $comment->body = $request->body;

        $comment->save();

        return response()->json(
            [
                'message' => 'comment Data Created',
                'comment' => $comment,
            ]);
    }
}
