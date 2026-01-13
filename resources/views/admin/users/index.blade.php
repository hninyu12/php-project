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

    

    .table-pink thead th {

        background-color: #ec407a;


        color: white;

        border-color: #d81b60;

    }



    .table-pink tbody tr:hover {

        background-color: #fce4ec !important;

    }

    

    .card-pink-header {

        background-color: #f8bbd0;
      

        border-bottom: 3px solid #ec407a;


    }

</style>
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg">

             
                <div class="card-header card-pink-header">
                    <h3 class="card-title text-pink-main fw-bold">
                        <i class="bi bi-people-fill me-2"></i> User List ({{ $users->count() }})
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-sm bg-pink-main">
                            <i class="bi bi-plus-circle me-1"></i> Add New User
                        </a>
                    </div>
                </div>


                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show m-4" role="alert">

                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                @endif

              
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap table-pink">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>

                                <th>Email</th>
                                <th>Role</th>
                                <th>Age</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Father Name</th>
                                <th>Gender</th>
                                <th>NRC</th>
                                <th>Department</th>
                                <th>Academic Year</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($users as $user)
                            <tr>


                                <td class="fw-bold">{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>

                                <td>{{ $user->email }}</td>


                                <td>

                                    @php

                                    $roleColor = match($user->role) {

                                    'admin' => 'bg-pink-main',

                                    'teacher' => 'bg-warning',

                                    default => 'bg-info',

                                    };

                                    @endphp
                                    <span class="badge {{ $roleColor }}">{{ Str::upper($user->role) }}</span>
                                </td>
                                <td>{{ $user->age}}</td>
                                <td>{{ $user->phone}}</td>
                                <td>{{ $user->address}}</td>
                                <td>{{ $user->father}}</td>
                                <td>{{ $user->gender}}</td>
                                <td>{{ $user->nrc}}</td>
                                <td>{{ $user->department->name ?? 'N/A' }}</td>
                                <td>
                                    @if ($user->academicYear && $user->academicYear->semester)
                                    {{ $user->academicYear->name }} - {{ $user->academicYear->semester }}
                                    @elseif ($user->academicYear)
                                    {{ $user->academicYear->name }} (N/A)
                                    @else
                                    N/A
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    @if (Auth::user()->id !== $user->id && $user->role !== 'admin')
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline">

                                        @csrf

                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete {{ $user->name }}?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                    @endif
                                </td>
                            </tr>

                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- /.card-body --}}
                {{-- <div class="card-footer clearfix border-pink d-flex justify-content-end">
                    {{ $users->links() }}
            </div> --}}
        </div>

        {{-- /.card --}}
    </div>
</div>
</div>

@endsection
