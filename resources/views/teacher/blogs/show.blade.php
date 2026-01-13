@extends('layouts.teacher')

@section('content')
<style>
   

    .bg-light-pink {
        background-color: #fce4ec !important;
    }

   

    .bg-pink-main {
        background-color: #ec407a !important;
        color: white;
    }



    .text-pink-main {
        color: #ec407a !important;
    }

    .border-pink-main {
        border-color: #ec407a !important;
    }

    .btn-pink-main {

        background-color: #ec407a !important;

        border-color: #ec407a !important;

        color: white;

    }

    .btn-pink-main:hover {

        background-color: #d81b60 !important;

        border-color: #d81b60 !important;

    }

    

    .comment-card {

        border-left: 5px solid #f8bbd0;
       

        background-color: #fff;

    }

    .reply-section {

        border-left: 3px solid #fce4ec;


        margin-left: 20px;
      

        padding-left: 10px;

    }

    .reply-form-container,
    .edit-form-container {
       

        border-top: 1px dashed #fce4ec;

        margin-top: 10px;

        padding-top: 10px;

    }

    .input-group .form-control:focus {

        border-color: #f06292;

        box-shadow: 0 0 0 0.25rem rgba(236, 64, 122, 0.25);

    }

</style>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

           
            <div class="card shadow-lg border-pink-main mb-4 card-pink">
                <div class="card-header bg-light-pink border-pink-main">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0 text-pink-main">{{ $blog->title }}</h4>
                            <small class="text-muted">

                                By <strong>{{ $blog->user->name ?? 'teacher' }}</strong>

                                on {{ $blog->created_at->format('M d, Y \a\t h:i A') }}
                            </small>
                        </div>
                        <div>
                            <a href="{{ route('teacher.blogs.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Back to Feed
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">

                    @if ($blog->image)
                    <img src="{{ asset('storage/' . $blog->image) }}" class="img-fluid mb-4 rounded shadow-sm" alt="Blog Image">

                    @endif
                    <div class="post-content">
                        <p>{!! nl2br(e($blog->body)) !!}</p>
                    </div>
                </div>
                <div class="card-footer bg-white border-top">
                    <p class="mb-0 text-muted">{{ $blog->comments->count() }} Comments</p>
                </div>
            </div>

          
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="text-pink-main mb-3">Leave a Comment</h5>

                    @auth
                    <form action="{{ route('teacher.comments.store', $blog) }}" method="POST">

                        @csrf
                        <input type="hidden" name="parent_id" value="">
                        <div class="input-group">
                            <textarea name="body" class="form-control @error('body') is-invalid @enderror" rows="1" placeholder="Write your comment here..." required></textarea>
                            <button type="submit" class="btn btn-pink-main">Post</button>

                            @error('body')
                            <div class="invalid-feedback d-block">{{ $message }}</div>

                            @enderror
                        </div>
                    </form>

                    @else
                    <p class="alert alert-warning">Please <a href="{{ route('login') }}">login</a> to leave a comment.</p>

                    @endauth
                </div>
            </div>

            
            <h5 class="text-pink-main mb-3">{{ $blog->comments->whereNull('parent_id')->count() }} Comments</h5>
            <div class="comments-list">

                @forelse ($blog->comments->whereNull('parent_id') as $comment) 


                <div class="card card-body shadow-sm mb-3 comment-card" id="comment-{{ $comment->id }}">
                    <div class="d-flex justify-content-between">
                        <h6 class="mb-1 text-pink-main">{{ $comment->user->name ?? 'Guest' }}</h6>
                        <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                    </div>

                  
                    <div class="comment-body-view" id="comment-body-{{ $comment->id }}">
                        <p class="mb-2">{{ $comment->body }}</p>
                    </div>

                    
                    <div class="d-flex gap-2 align-items-center">

                        <button class="btn btn-sm text-pink-main p-0 reply-button" data-comment-id="{{ $comment->id }}" title="Reply">
                            <i class="fas fa-reply me-1"></i> Reply
                        </button>

                     

                        @if (auth()->check() && (auth()->id() === $comment->user_id || auth()->user()->role === 'user_id'))


                        <button class="btn btn-sm text-warning p-0 edit-comment-button" data-comment-id="{{ $comment->id }}" title="Edit">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </button>

                       
                        <form action="{{ route('teacher.comments.destroy', $comment) }}" method="POST" class="d-inline">

                            @csrf

                            @method('DELETE')
                            <button type="submit" class="btn btn-sm text-danger p-0 delete-button" onclick="return confirm('Are you sure you want to delete this comment?')" title="Delete">
                                <i class="bi bi-trash me-1"></i> Delete
                            </button>
                        </form>

                        @endif
                    </div>

                
                    <div class="edit-form-container" id="edit-form-{{ $comment->id }}" style="display: none;">
                        <form action="{{ route('teacher.comments.update', $comment) }}" method="POST">

                            @csrf

                            @method('PUT')
                            <div class="input-group input-group-sm">
                                <textarea name="body" class="form-control" rows="1" required>{{ $comment->body }}</textarea>
                                <button type="submit" class="btn btn-pink-main">Save</button>
                                <button type="button" class="btn btn-outline-secondary cancel-edit" data-comment-id="{{ $comment->id }}">Cancel</button>
                            </div>
                        </form>
                    </div>




                    @if ($comment->replies->isNotEmpty())
                    <div class="mt-3 reply-section">

                        @foreach ($comment->replies as $reply)
                        <div class="d-flex align-items-baseline mb-2">
                            <i class="fas fa-level-up-alt fa-rotate-90 me-2 text-pink-main" style="font-size: 0.7rem;"></i>
                            <div class="w-100 p-2 bg-light-pink rounded">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <small class="fw-bold text-pink-main">{{ $reply->user->name ?? 'Guest' }}</small>
                                    <small class="text-muted" style="font-size: 0.7rem;">{{ $reply->created_at->diffForHumans() }}</small>
                                </div>


                                <div class="comment-body-view" id="comment-body-{{ $reply->id }}">
                                    <p class="mb-1 small">{{ $reply->body }}</p>
                                </div>

                               
                                <div class="d-flex gap-2 align-items-center mt-1">



                                    @if (auth()->check() && (auth()->id() === $reply->user_id || auth()->user()->role === 'user_id'))
                                    <button class="btn btn-sm text-warning p-0 edit-comment-button" data-comment-id="{{ $reply->id }}" title="Edit Reply" style="font-size: 0.8rem;">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <form action="{{ route('teacher.comments.destroy', $reply) }}" method="POST" class="d-inline">

                                        @csrf

                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm text-danger p-0 delete-button" onclick="return confirm('Are you sure you want to delete this reply?')" title="Delete Reply" style="font-size: 0.8rem;">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>

                                    @endif
                                </div>


                                <div class="edit-form-container" id="edit-form-{{ $reply->id }}" style="display: none;">
                                    <form action="{{ route('teacher.comments.update', $reply) }}" method="POST">

                                        @csrf

                                        @method('PUT')
                                        <div class="input-group input-group-sm">
                                            <textarea name="body" class="form-control" rows="1" required>{{ $reply->body }}</textarea>
                                            <button type="submit" class="btn btn-pink-main">Save</button>
                                            <button type="button" class="btn btn-outline-secondary cancel-edit" data-comment-id="{{ $reply->id }}">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        @endforeach
                    </div>

                    @endif


                    @auth
                    <div class="reply-form-container reply-form-{{ $comment->id }}" style="display: none;">
                        <form action="{{ route('teacher.comments.store', $blog) }}" method="POST">

                            @csrf
                            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                            <div class="input-group input-group-sm">
                                <textarea name="body" class="form-control" rows="1" placeholder="Write your reply..." required></textarea>
                                <button type="submit" class="btn btn-pink-main">Send</button>
                            </div>
                        </form>
                    </div>

                    @endauth
                </div>

                @empty
                <div class="alert alert-info border-pink-main border-start border-5">

                    No comments yet. Be the first to share your thoughts!
                </div>

                @endforelse
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        console.log('DOM fully loaded and parsed. Initializing listeners...');

     

        const toggleDisplay = (element, show) => {

            if (element) {

                element.style.display = show ? 'block' : 'none';

            }

        };


        document.querySelectorAll('.reply-button').forEach(button => {

            button.addEventListener('click', function(e) {

                e.preventDefault();

                const commentId = this.getAttribute('data-comment-id');

              

                const form = document.querySelector(`.reply-form-${commentId}`);

                if (form) {

                    const isVisible = form.style.display === 'block';

                    toggleDisplay(form, !isVisible);

                    if (!isVisible) {

                        form.querySelector('textarea').focus(); 

                    }

                } else {

                    console.error(`Reply form not found for ID: ${commentId}`);

                }

            });

        });


        document.querySelectorAll('.edit-comment-button').forEach(button => {

            button.addEventListener('click', function(e) {

                e.preventDefault();

                const commentId = this.getAttribute('data-comment-id');

               

                const viewDiv = document.getElementById(`comment-body-${commentId}`);

                const editForm = document.getElementById(`edit-form-${commentId}`);

                if (viewDiv && editForm) {

                    toggleDisplay(viewDiv, false);

                    toggleDisplay(editForm, true);
                    editForm.querySelector('textarea').focus();

                } else {

                    console.error(`Edit elements not found for ID: ${commentId}`);

                }

            });

        });



        document.querySelectorAll('.cancel-edit').forEach(button => {

            button.addEventListener('click', function(e) {

                e.preventDefault();

                const commentId = this.getAttribute('data-comment-id');



                const viewDiv = document.getElementById(`comment-body-${commentId}`);

                const editForm = document.getElementById(`edit-form-${commentId}`);

                if (viewDiv && editForm) {

                    toggleDisplay(viewDiv, true); 

                    toggleDisplay(editForm, false);

                } else {

                    console.error(`Cancel elements not found for ID: ${commentId}`);

                }

            });

        });

    });

</script>

@endpush

@endsection
