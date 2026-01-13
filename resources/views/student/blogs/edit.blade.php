@extends('layouts.student')

@section('content')
<style>
    /* Light Pink Theme Custom CSS (Optional: သင့်ရဲ့ main CSS file ထဲမှာ ထည့်သွင်းသင့်သည်) */
    .bg-light-pink {
        background-color: #fce4ec;
    }

    /* Lighter Pink */
    .border-pink {
        border-color: #f06292 !important;
    }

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

    .text-pink {
        color: #ec407a;
    }

</style>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-pink">
                <div class="card-header bg-light-pink border-pink">
                    <h4 class="card-title text-pink mb-0">Edit Blog Post: {{ $blog->title }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('student.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label text-pink">Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $blog->title) }}" required>
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="body" class="form-label text-pink">Content (Body)</label>
                            <textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body" rows="8" required>{{ old('body', $blog->body) }}</textarea>
                            @error('body')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label text-pink">Image (Optional - Leave blank to keep current)</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image">
                            @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('student.blogs.index') }}" class="btn btn-outline-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-pink shadow">Update Post</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
