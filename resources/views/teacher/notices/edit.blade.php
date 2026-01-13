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



    .form-select,
    .custom-file-label {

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



    .custom-file {

        position: relative;

        display: inline-block;

        width: 100%;

        margin-bottom: 0;

    }

    .custom-file-label::after {

        content: "Browse";

    }

    .custom-file-input:focus~.custom-file-label {

        border-color: #f06292;

        box-shadow: 0 0 0 0.25rem rgba(236, 64, 122, 0.25);

    }

    .current-image {

        width: 100px;

        height: auto;

        display: block;

        border-radius: 6px;

        border: 2px solid #f8bbd0;

        margin-top: 5px;

    }

</style>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-lg card-pink">
                <div class="card-header">
                    <h3 class="card-title text-pink-main">
                        <i class="bi bi-megaphone-fill me-2"></i> Edit Notice: {{ Str::limit($notice->event_name, 30) }}
                    </h3>
                </div>
                <form action="{{ route('teacher.notices.update', $notice->id) }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    @method('PUT')
                    <div class="card-body">


                        <div class="form-group mb-3">
                            <label for="event_name">Event Name</label>
                            <input type="text" name="event_name" class="form-control @error('event_name') is-invalid @enderror" value="{{ old('event_name', $notice->event_name) }}" placeholder="Enter event title">

                            @error('event_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group mb-4">
                            <label for="description">Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Enter event description">{{ old('description', $notice->description) }}</textarea>

                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>


                        <h5 class="text-pink-main mb-3 mt-4 pt-2"><i class="bi bi-calendar-event me-1"></i> Event Details</h5>
                        <hr class="mt-0 text-pink-main">
                        <div class="row g-3">
                            <div class="form-group col-md-6">
                                <label for="date">Event Date</label>

                                @php

                                $dateValue = old('date', $notice->date ? \Carbon\Carbon::parse($notice->date)->format('Y-m-d') : '');

                                @endphp
                                <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ $dateValue }}">

                                @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="location">Location</label>
                                <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $notice->location) }}" placeholder="e.g., Main Hall, Zoom Link">

                                @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                       
                        <h5 class="text-pink-main mb-3 mt-4 pt-2"><i class="bi bi-people-fill me-1"></i> Target Audience</h5>
                        <hr class="mt-0 text-pink-main">
                        <div class="row g-3">
                            <div class="form-group col-md-6">
                                <label for="department_id">Department (Target)</label>

                                @php $current_dept = old('department_id', $notice->department_id); @endphp
                                <select name="department_id" class="form-select @error('department_id') is-invalid @enderror"> {{-- form-select ကို ပြောင်းထားသည် --}}
                                    <option value="">All Departments</option>

                                    @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $current_dept == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>

                                    @endforeach
                                </select>

                                @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="academic_year_id">Academic Year (Target)</label>

                                @php $current_year = old('academic_year_id', $notice->academic_year_id); @endphp
                                <select name="academic_year_id" class="form-select @error('academic_year_id') is-invalid @enderror"> {{-- form-select ကို ပြောင်းထားသည် --}}
                                    <option value="">All Years</option>

                                    @foreach ($academicYears as $year)
                                    <option value="{{ $year->id }}" {{ $current_year == $year->id ? 'selected' : '' }}>

                                        {{ $year->name }} ({{ $year->semester }})
                                    </option>

                                    @endforeach
                                </select>

                                @error('academic_year_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>


                        <h5 class="text-pink-main mb-3 mt-4 pt-2"><i class="bi bi-image me-1"></i> Event Image</h5>
                        <hr class="mt-0 text-pink-main">
                        <div class="form-group mb-3">
                            <label for="event_image">Change Event Image</label>
                            <div class="custom-file">
                                <input type="file" name="event_image" class="custom-file-input @error('event_image') is-invalid @enderror" id="customFileEdit">
                                <label class="custom-file-label" for="customFileEdit">Choose new image (or leave empty)</label>
                            </div>

                            @error('event_image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                            @if ($notice->event_image)
                            <p class="mt-2 mb-0">

                                Current Image:
                                <img src="{{ asset('storage/' . $notice->event_image) }}" alt="Current Image" class="current-image">
                            </p>

                            @endif
                        </div>
                    </div>


                    <div class="card-footer d-flex justify-content-end">
                        <a href="{{ route('teacher.notices.index') }}" class="btn btn-default me-2">
                            <i class="bi bi-x-circle me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-pink-main">
                            <i class="bi bi-save-fill me-1"></i> Update Notice
                        </button>
                    </div>
                </form>
            </div>


        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        var customFileInput = document.getElementById('customFileEdit');

        if (customFileInput) {

            customFileInput.addEventListener('change', function(e) {

                var fileName = e.target.files.length > 0 ? e.target.files[0].name : 'Choose new image (or leave empty)';

                var nextSibling = e.target.nextElementSibling;

                if (nextSibling && nextSibling.classList.contains('custom-file-label')) {

                    nextSibling.innerText = fileName;

                }

            });

        }

    });

</script>

@endpush

@endsection
