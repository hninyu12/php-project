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

   

    .table-pink thead th {

        background-color: #ec407a;
        

        color: white;

        border-color: #d81b60;

    }



    .table-pink tbody tr:hover {

        background-color: #fce4ec !important;


    }



    .badge-no-file {

        background-color: #fce4ec;
    

        color: #ec407a;


        border: 1px solid #f06292;

    }

</style>
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg card-pink">


                <div class="card-header">
                    <h3 class="card-title text-pink-main fw-bold">
                        <i class="bi bi-journal-check me-2"></i> Assignment List
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('teacher.assignments.create') }}" class="btn btn-sm btn-pink-main">
                            <i class="bi bi-plus-circle me-1"></i> Create New Assignment
                        </a>
                    </div>
                </div>


                <div class="card-body table-responsive p-0">

                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mx-3 mt-2" role="alert">

                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                    @endif


                    <table class="table table-hover text-nowrap table-pink">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Academic Year</th>
                                <th>Deadline</th>
                                <th>File</th>
                                <th style="width: 150px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($assignments as $assignment)
                            <tr>
                                <td>{{ $assignment->id }}</td>
                                <td>{{ Str::limit($assignment->name, 40) }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $assignment->department->name ?? 'N/A' }}</span>
                                </td>
                                <td>

                                    @php

                                    $yearName = $assignment->academicYear->name ?? 'N/A';

                                    $semester = $assignment->academicYear->semester ?? '';

                                    $badgeColor = $semester === 'Second Semester' ? 'bg-warning' : 'bg-info';

                                    @endphp
                                    <span>{{ $yearName }} - {{ $semester }}</span>
                                </td>
                                <td>
                                    <i class="bi bi-clock me-1"></i> {{ \Carbon\Carbon::parse($assignment->deadline)->format('M d, Y h:i A') }}
                                </td>
                                <td>

                                    @if ($assignment->assignment_file)
                                    <a href="{{ asset('storage/' . $assignment->assignment_file) }}" target="_blank" class="text-pink-main fw-bold">
                                        <i class="bi bi-file-earmark-arrow-down"></i> Download
                                    </a>

                                    @else
                                    <span class="badge badge-no-file">

                                        No File
                                    </span>

                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('teacher.assignments.edit', $assignment->id) }}" class="btn btn-sm btn-warning me-1" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('teacher.assignments.destroy', $assignment->id) }}" method="POST" class="d-inline">

                                        @csrf

                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this assignment?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            @endforeach
                        </tbody>
                    </table>
                </div>

               
            </div>


        </div>
    </div>
</div>

@endsection
