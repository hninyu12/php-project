@extends('layouts.user') 
@section('content')
<style>
    /* Light Pink Theme Custom CSS (Optional: သင့်ရဲ့ main CSS file ထဲမှာ ထည့်သွင်းသင့်သည်) */
    .bg-light-pink { background-color: #fce4ec; } /* Lighter Pink */
    .border-pink { border-color: #f06292 !important; }
    .btn-pink { 
        background-color: #ec407a; 
        border-color: #ec407a;
        color: white; 
    }
    .btn-pink:hover { 
        background-color: #d81b60; 
        border-color: #d81b60;
        color: white;
    }
    .text-pink { color: #ec407a; }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-pink">Blog Posts Feed</h3>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-pink shadow-sm">
            <i class="fas fa-plus me-1"></i> New Post
        </a>
    </div>

    <div class="row justify-content-center">
        @if ($blogs->isEmpty())
            <div class="col-md-8">
                <div class="alert alert-info border-pink border-start border-5" role="alert">
                    No blog posts found yet. Create the first one!
                </div>
            </div>
        @endif

        @foreach ($blogs as $blog)
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-pink">
                <div class="card-header bg-light-pink border-pink">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0 text-pink">{{ $blog->title }}</h5>
                            <small class="text-muted">
                                Posted by <strong>{{ $blog->user->name ?? 'Admin' }}</strong> 
                                on {{ $blog->created_at->format('M d, Y \a\t h:i A') }}
                            </small>
                        </div>
                        
                        <div>
                            <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-sm btn-outline-pink me-1">
                                <i class="fas fa-edit">Edit</i>
                            </a>
                            <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                    onclick="return confirm('Are you sure you want to delete this post?')">
                                    <i class="fas fa-trash-alt">Delete</i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    @if ($blog->image)
                        <img src="{{ asset('storage/' . $blog->image) }}" class="img-fluid mb-3 rounded" alt="Blog Image">
                    @endif
                    
                    <p class="card-text">{{ Str::limit($blog->body, 500) }}</p>

                    @if (strlen($blog->body) > 500)
                        <a href="{{ route('admin.blogs.show', $blog) }}" class="text-pink fw-bold">...See More</a>
                    @endif
                </div>

                <div class="card-footer bg-white border-pink border-top-0">
                    <div class="d-flex justify-content-between text-muted mb-2">
                        <small>{{ $blog->comments->count() }} Comments</small>
                      {{-- <small>Share Link</small> --}}
                    </div>

                    <div class="comments-preview border-top pt-2">
                        @forelse ($blog->comments->take(2) as $comment)
                        <div class="d-flex align-items-start mb-2">
                            <small class="fw-bold me-2 text-pink">{{ $comment->user->name ?? 'Guest' }}:</small>
                            <small class="text-secondary">{{ $comment->body }}</small></div>
                        @empty
                            <small class="text-muted">No comments yet. Be the first!</small>
                        @endforelse
                        
                        @if ($blog->comments->count() > 2)
                             <a href="{{ route('admin.blogs.show', $blog) }}" class="btn btn-link btn-sm text-pink ps-0">View all comments</a>
                        @endif
                    </div>
                    
                    <a href="{{ route('admin.blogs.show', $blog) }}" class="btn btn-outline-pink btn-sm w-100 mt-3">
                        <i class="far fa-comment-alt me-1">Add Comment</i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection