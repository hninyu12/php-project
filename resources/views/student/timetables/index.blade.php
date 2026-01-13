@extends('layouts.student')

@section('content')
<style>
    /* Pink Theme Variables */

    .bg-light-pink {
        background-color: #fce4ec !important;
    }

    /* Pink 50 */

    .bg-pink-main {
        background-color: #ec407a !important;
        color: white;
    }

    /* Pink 400 */

    .text-pink-main {
        color: #ec407a !important;
    }

    .border-pink {
        border-color: #f06292 !important;
    }

    /* Pink 300 */

    .btn-pink-main {

        background-color: #ec407a !important;

        border-color: #ec407a !important;

        color: white;

    }

    .btn-pink-main:hover {

        background-color: #d81b60 !important;

        border-color: #d81b60 !important;

    }

    /* Card Custom Style */

    .card-pink {

        border-top: 5px solid #ec407a;
        /* Pink top border */

    }

    .card-pink .card-header {

        background-color: #f8bbd0;
        /* Lighter Pink Header */

        color: #ec407a;

        font-weight: bold;

    }

    /* Table Header (Thead) Style */

    .table-pink thead th {

        background-color: #ec407a;
        /* Pink Main */

        color: white;

        border-color: #d81b60;

    }

    /* Hover Row Effect */

    .table-pink tbody tr:hover {

        background-color: #fce4ec !important;
        /* Light Pink on hover */

    }

    /* Ensure no vertical borders, only horizontal separator for header */

    .table-pink:not(.table-bordered) th,
    .table-pink:not(.table-bordered) td {

        border-top: none;

        border-bottom: none;

    }

    .table-pink thead th {

        border-bottom: 2px solid #d81b60 !important;

    }

</style>
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg card-pink">

                {{-- Card Header --}}
                <div class="card-header">
                    <h3 class="card-title text-pink-main fw-bold">
                        <i class="bi bi-clock-history me-2"></i> Timetable List
                    </h3>
                    {{-- <div class="card-tools">
<a href="{{ route('student.timetables.create') }}" class="btn btn-sm btn-pink-main">
                    <i class="bi bi-plus-circle me-1"></i> Add New Timetable Slot
                    </a>
                </div> --}}
            </div>

            {{-- Status Message --}}
            <div class="card-body table-responsive p-0">

                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mx-3 mt-2" role="alert">

                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                @endif

                {{-- Table --}}
                <table class="table table-hover text-nowrap table-pink">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Department</th>
                            <th>Academic Year</th>
                            <th>Day</th>
                            <th>Time</th>
                            <th>student/Subject</th>
                            {{-- <th style="width: 150px">Actions</th> --}}
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($timetables as $timetable)
                        <tr>
                            <td>{{ $timetable->id }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $timetable->department->name ?? 'N/A' }}</span>
                            </td>
                            <td>

                                @php

                                $yearName = $timetable->academicYear->name ?? 'N/A';

                                $semester = $timetable->academicYear->semester ?? '';

                                $badgeColor = $semester === 'Second Semester' ? 'bg-warning' : 'bg-info';

                                @endphp
                                <span class="badge {{ $badgeColor }}">{{ $yearName }} -  {{ $semester}}</span>
                            </td>
                            <td class="fw-bold">{{ $timetable->day }}</td>
                            <td>
                                <i class="bi bi-clock me-1 text-pink-main"></i>

                                {{ date('H:i', strtotime($timetable->start_time)) }} - {{ date('H:i', strtotime($timetable->end_time)) }}
                            </td>
                            <td>{{ $timetable->teacher_name }}</td>
                            {{-- <td>
<a href="{{ route('student.timetables.edit', $timetable->id) }}" class="btn btn-sm btn-warning me-1" title="Edit">
                            <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('student.timetables.destroy', $timetable->id) }}" method="POST" class="d-inline">

                                @csrf

                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this timetable slot?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            </td> --}}
                        </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- /.card-body --}}
        </div>

        {{-- /.card --}}
    </div>
</div>
</div>

@endsection
