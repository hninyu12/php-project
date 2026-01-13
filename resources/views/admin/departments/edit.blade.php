@extends('layouts.admin')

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

    .border-pink {
        border-color: #f06292 !important;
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


    .card-pink {
        border-top: 5px solid #ec407a;
    }

    .card-pink .card-header {
        background-color: #f8bbd0;
        color: #ec407a;
        font-weight: bold;
    }


    .form-control:focus,
    .form-select:focus {
        border-color: #f06292;
        box-shadow: 0 0 0 0.25rem rgba(236, 64, 122, 0.25);
    }

</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-lg card-pink">
                <div class="card-header">
                    <h3 class="card-title text-pink-main">
                        <i class="bi bi-building-fill-gear me-2"></i> Edit Department: {{ $department->name }}
                    </h3>
                </div>

                <form action="{{ route('admin.departments.update', $department->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">

                        <div class="form-group mb-3">
                            <label for="name">Department Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Enter department name" value="{{ old('name', $department->name) }}">
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="content">Description</label>
                            <textarea name="content" class="form-control @error('content') is-invalid @enderror" id="content" rows="4" placeholder="Enter description">{{ old('content', $department->content) }}</textarea>
                            @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>


                    <div class="card-footer d-flex justify-content-end">
                        <a href="{{ route('admin.departments.index') }}" class="btn btn-default me-2">
                            <i class="bi bi-x-circle me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-pink-main">
                            <i class="bi bi-save-fill me-1"></i> Update
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
