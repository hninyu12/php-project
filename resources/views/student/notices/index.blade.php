@extends('layouts.student')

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

    .event-image {

        width: 50px;

        height: 50px;

        object-fit: cover;

        border-radius: 4px;

        border: 1px solid #f8bbd0;
        /* Light pink border around image */

    }

    .no-image-text {

        color: #f06292;
        /* Pink text for "No Image" */

        font-style: italic;

        font-size: 0.9em;

    }

</style>
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg card-pink">

                {{-- Card Header --}}
                <div class="card-header">
                    <h3 class="card-title text-pink-main fw-bold">
                        <i class="bi bi-megaphone-fill me-2"></i> Notice/Event List
                    </h3>
                    {{-- <div class="card-tools">
<a href="{{ route('student.notices.create') }}" class="btn btn-sm btn-pink-main">
                    <i class="bi bi-plus-circle me-1"></i> Add New Notice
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
                            <th>Event Name</th>
                            <th>Date</th>
                            <th>Location</th>
                            <th>Department</th>
                            <th>Academic Year</th>
                            <th style="width: 90px">Image</th>

                            <th style="width: 100px">Actions</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($notices as $notice)
                        <tr>
                            <td>{{ $notice->id }}</td>
                            <td><i class="bi bi-calendar-event me-1 text-pink-main"></i> {{ Str::limit($notice->event_name, 30) }}
                            </td>
                            <td>{{ \Carbon\Carbon::parse($notice->date)->format('M d, Y') }}</td>
                            <td>{{ Str::limit($notice->location, 20) }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $notice->department->name ?? 'N/A' }}</span>
                            </td>
                            <td>

                                @php

                                $yearName = $notice->academicYear->name ?? 'N/A';

                                $semester = $notice->academicYear->semester ?? '';

                                $badgeColor = $semester === 'Second Semester' ? 'bg-warning' : 'bg-info';

                                @endphp
                                <span class="badge {{ $badgeColor }}">{{ $yearName }}</span>
                            </td>
                            <td>

                                @if ($notice->event_image)
                                <img src="{{ asset('storage/' . $notice->event_image) }}" alt="Event Image" class="event-image">

                                @else
                                <span class="no-image-text">N/A</span>

                                @endif
                            </td>

                            {{-- <td>
<a href="{{ route('student.notices.edit', $notice->id) }}" class="btn btn-sm btn-warning me-1" title="Edit">
                            <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('student.notices.destroy', $notice->id) }}" method="POST" class="d-inline">

                                @csrf

                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this notice?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            </td> --}}
                            <td>

                                {{-- 📢 NEW: View Button --}}
                                <a href="{{ route('student.notices.show', $notice->id) }}" class="btn btn-sm btn-info me-1" title="View Details">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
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
