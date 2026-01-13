@extends('layouts.user')

@section('content')
<div class="container-fluid">
<div class="row">
<div class="col-12">
<div class="card">
<div class="card-header">
<h3 class="card-title">Assignment List</h3>
<div class="card-tools">
<a href="{{ route('admin.assignments.create') }}" class="btn btn-sm btn-primary">
<i class="bi bi-plus-circle"></i> Create New Assignment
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
<td>{{ $assignment->department->name ?? 'N/A' }}</td>
<td>{{ $assignment->academicYear->name ?? 'N/A' }}</td>
<td>{{ \Carbon\Carbon::parse($assignment->deadline)->format('M d, Y h:i A') }}</td>
<td>

                                    @if ($assignment->assignment_file)
<a href="{{ asset('storage/' . $assignment->assignment_file) }}" target="_blank" class="text-primary">
<i class="bi bi-file-earmark-arrow-down"></i> Download
</a>

                                    @else

                                        No File

                                    @endif
</td>
<td>
<a href="{{ route('admin.assignments.edit', $assignment->id) }}" class="btn btn-sm btn-warning">
<i class="bi bi-pencil"></i>
</a>
<form action="{{ route('admin.assignments.destroy', $assignment->id) }}" method="POST" class="d-inline">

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
 