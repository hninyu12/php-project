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



    .table-pink thead th {

        background-color: #ec407a;

        color: white;

        border-color: #d81b60;

    }



    .table-pink tbody tr:hover {

        background-color: #fce4ec !important;

    }

</style>
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-8">
            <div class="card shadow-lg card-pink">


                <div class="card-header">
                    <h3 class="card-title text-pink-main fw-bold">
                        <i class="bi bi-calendar-check me-2"></i> Academic Year List
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.academic_years.create') }}" class="btn btn-sm btn-pink-main">
                            <i class="bi bi-plus-circle me-1"></i> Add New Academic Year
                        </a>
                    </div>
                </div>


                <div class="card-body">

                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">

                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                    @endif


                    <div class="table-responsive">
                        <table id="academicYearTable" class="table table-bordered table-hover table-pink">
                            <thead>
                                <tr>
                                    <th style="width: 10px">#</th>
                                    <th>Year Name</th>
                                    <th>Semester</th>
                                    <th style="width: 150px">Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($academicYears as $year)
                                <tr>
                                    <td class="fw-bold">{{ $loop->iteration }}</td>
                                    <td>{{ $year->name }}</td>
                                    <td>

                                        @php
                                        $badgeColor = 'bg-info';
                                        if ($year->semester === 'Second Semester') {
                                        $badgeColor = 'bg-danger';
                                        }

                                        @endphp
                                        <span class="badge {{ $badgeColor }}">{{ $year->semester }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.academic_years.edit', $year->id) }}" class="btn btn-sm btn-warning me-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.academic_years.destroy', $year->id) }}" method="POST" class="d-inline">

                                            @csrf

                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete {{ $year->name }}?')">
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
</div>

@endsection
