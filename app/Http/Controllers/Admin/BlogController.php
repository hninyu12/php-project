<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{


    public function index()
    {

        $blogs = Blog::with(['user', 'comments'])->orderBy('created_at', 'desc')->get();


        return view('admin.blogs.index', compact('blogs'));
    }


    public function create()
    {
        return view('admin.blogs.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
        }

        Blog::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'body' => $request->body,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post created successfully.');
    }


    public function show(Blog $blog)
    {

        $blog->load('user', 'comments.user');


        return view('admin.blogs.show', compact('blog'));
    }


    public function edit(Blog $blog)
    {

        if (Auth::user()->role !== 'admin' && Auth::id() !== $blog->user_id) {
            return redirect()->route('admin.blogs.index')->with('error', 'You are not authorized to edit this post.');
        }

        return view('admin.blogs.edit', compact('blog'));
    }


    public function update(Request $request, Blog $blog)
    {

        if (Auth::user()->role !== 'admin' && Auth::id() !== $blog->user_id) {
            return redirect()->route('admin.blogs.index')->with('error', 'You are not authorized to update this post.');
        }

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

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post updated successfully.');
    }

    public function destroy(Blog $blog)
    {

        if (Auth::user()->role !== 'admin' && Auth::id() !== $blog->user_id) {
            return redirect()->route('admin.blogs.index')->with('error', 'You are not authorized to delete this post.');
        }


        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }


        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post deleted successfully.');
    }
}
