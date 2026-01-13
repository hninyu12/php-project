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



    .form-select {

        display: block;

        width: 100%;

        padding: .375rem .75rem;

        font-size: 1rem;

        line-height: 1.5;

        color: #495057;

        background-color: #fff;

        background-clip: padding-box;

        border: 1px solid #ced4da;

        border-radius: .25rem;

        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;

    }

</style>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-lg card-pink">
                <div class="card-header">
                    <h3 class="card-title text-pink-main">
                        <i class="bi bi-calendar-check me-2"></i> Edit Academic Year: {{ $academicYear->name }}
                    </h3>
                </div>
                <form action="{{ route('admin.academic_years.update', $academicYear->id) }}" method="POST">

                    @csrf

                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="name">Year Name (e.g., 2024-2025)</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Enter academic year name" value="{{ old('name', $academicYear->name) }}">

                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>

                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="semester">Semester</label>

                            @php $current_semester = old('semester', $academicYear->semester); @endphp
                            <select name="semester" class="form-select @error('semester') is-invalid @enderror" id="semester">
                                <option value="">Select Semester</option>
                                <option value="First Semester" {{ $current_semester == 'First Semester' ? 'selected' : '' }}>First Semester</option>
                                <option value="Second Semester" {{ $current_semester == 'Second Semester' ? 'selected' : '' }}>Second Semester</option>


                            </select>

                            @error('semester')
                            <div class="invalid-feedback">{{ $message }}</div>

                            @enderror
                        </div>
                    </div>


                    <div class="card-footer d-flex justify-content-end">
                        <a href="{{ route('admin.academic_years.index') }}" class="btn btn-default me-2">
                            <i class="bi bi-arrow-left me-1"></i> Cancel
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
