@extends('layouts.user')

@section('content')
<div class="container-fluid">
<div class="row">
<div class="col-12">
<div class="card">
<div class="card-header">
<h3 class="card-title">Timetable List</h3>
<div class="card-tools">
<a href="{{ route('admin.timetables.create') }}" class="btn btn-sm btn-primary">
<i class="bi bi-plus-circle"></i> Add New Timetable
</a>
</div>
</div>
<div class="card-body table-responsive p-0">

                    @if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>

                    @endif
<table class="table table-hover text-nowrap">

<thead>
<tr>
<th>ID</th>
<th>Department</th>
<th>Academic Year</th>
<th>Day</th>
<th>Time</th>
<th>Teacher</th>
<th>Actions</th>
</tr>
</thead>
<tbody>

    @foreach ($timetables as $timetable)
<tr>
<td>{{ $timetable->id }}</td>
<td>{{ $timetable->department->name ?? 'N/A' }}</td>
<td>{{ $timetable->academicYear->name ?? 'N/A' }}</td>
<td>{{ $timetable->day }}</td>
<td>{{ date('H:i', strtotime($timetable->start_time)) }} - {{ date('H:i', strtotime($timetable->end_time)) }}</td>
<td>{{ $timetable->teacher_name }}</td>
<td>
<a href="{{ route('admin.timetables.edit', $timetable->id) }}" class="btn btn-sm btn-warning">
<i class="bi bi-pencil"></i>
</a>
<form action="{{ route('admin.timetables.destroy', $timetable->id) }}" method="POST" class="d-inline">

                                        @csrf

                                        @method('DELETE')
<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this department?')">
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
 