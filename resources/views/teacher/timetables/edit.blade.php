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
        <div class="col-lg-7 col-md-8">
            <div class="card shadow-lg card-pink">
                <div class="card-header">
                    <h3 class="card-title text-pink-main">
                        <i class="bi bi-clock-history me-2"></i> Edit Timetable Slot
                    </h3>
                </div>
                <form action="{{ route('teacher.timetables.update', $timetable->id) }}" method="POST">

                    @csrf

                    @method('PUT')
                    <div class="card-body">


                        <h5 class="text-pink-main mb-3 pt-2"><i class="bi bi-bullseye me-1"></i> Target Audience</h5>
                        <hr class="mt-0 text-pink-main">
                        <div class="row g-3 mb-4">
                            <div class="form-group col-md-6">
                                <label for="department_id">Department (Target)</label>

                                @php $current_dept = old('department_id', $timetable->department_id); @endphp
                                <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                                    <option value="">All Departments</option>

                                    @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $current_dept == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>

                                    @endforeach
                                </select>

                                @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="academic_year_id">Academic Year (Target)</label>

                                @php $current_year = old('academic_year_id', $timetable->academic_year_id); @endphp
                                <select name="academic_year_id" class="form-select @error('academic_year_id') is-invalid @enderror">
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


                        <h5 class="text-pink-main mb-3 mt-4 pt-2"><i class="bi bi-calendar-check me-1"></i> Slot Timing</h5>
                        <hr class="mt-0 text-pink-main">
                        <div class="form-group mb-3">
                            <label for="day">Day</label>

                            @php $current_day = old('day', $timetable->day); @endphp
                            <select name="day" class="form-select @error('day') is-invalid @enderror">
                                <option value="">Select Day</option>

                                @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                                <option value="{{ $day }}" {{ $current_day == $day ? 'selected' : '' }}>{{ $day }}</option>

                                @endforeach
                            </select>

                            @error('day')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="form-group col-md-6">
                                <label for="start_time">Start Time (HH:MM)</label>
                                <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror" value="{{ old('start_time', $timetable->start_time) }}">

                                @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="end_time">End Time (HH:MM)</label>
                                <input type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror" value="{{ old('end_time', $timetable->end_time) }}">

                                @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>


                        <h5 class="text-pink-main mb-3 mt-4 pt-2"><i class="bi bi-person-fill me-1"></i> Teacher Info</h5>
                        <hr class="mt-0 text-pink-main">
                        <div class="form-group">
                            <label for="teacher_name">Teacher Name</label>
                            <input type="text" name="teacher_name" class="form-control @error('teacher_name') is-invalid @enderror" value="{{ old('teacher_name', $timetable->teacher_name) }}" placeholder="Enter Teacher Name or Subject Name">

                            @error('teacher_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>


                    <div class="card-footer d-flex justify-content-end">
                        <a href="{{ route('teacher.timetables.index') }}" class="btn btn-default me-2">
                            <i class="bi bi-x-circle me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-pink-main">
                            <i class="bi bi-save-fill me-1"></i> Update Slot
                        </button>
                    </div>
                </form>
            </div>


        </div>
    </div>
</div>

@endsection
