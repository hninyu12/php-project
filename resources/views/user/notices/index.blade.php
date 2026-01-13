@extends('layouts.user')

@section('content')
<div class="container-fluid">
<div class="row">
<div class="col-12">
<div class="card">
<div class="card-header">
<h3 class="card-title">Notice/Event List</h3>
<div class="card-tools">
    {{-- 💡 Policy Check: Notice Model ကို Create လုပ်ခွင့်ရှိသူ (Admin/Teacher) မှသာ Button ကို မြင်ရမည် --}}
    @can('create', App\Models\Notice::class) 
        <a href="{{ route('admin.notices.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Notice
        </a>
    @endcan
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
<th>Event Name</th>
<th>Date</th>
<th>Location</th>
<th>Department</th>
<th>Academic Year</th>
<th>Image</th>
<th style="width: 150px">Actions</th>
</tr>
</thead>
<tbody>

                            @foreach ($notices as $notice)
<tr>
<td>{{ $notice->id }}</td>
<td>{{ Str::limit($notice->event_name, 30) }}</td>
<td>{{ \Carbon\Carbon::parse($notice->date)->format('M d, Y') }}</td>
<td>{{ $notice->location }}</td>
<td>{{ $notice->department->name ?? 'N/A' }}</td>
<td>{{ $notice->academicYear->name ?? 'N/A' }}</td>
<td>

                                    @if ($notice->event_image)
<img src="{{ asset('storage/' . $notice->event_image) }}" alt="Event Image" style="width: 50px; height: 50px; object-fit: cover;">

                                    @else

                                        No Image

                                    @endif
</td>
<td>
    {{-- Edit Button (Update Check) --}}
    @can('update', $notice)
        <a href="{{ route('admin.notices.edit', $notice->id) }}" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil"></i>
        </a>
    @endcan

    {{-- Delete Button (Delete Check) --}}
    @can('delete', $notice)
        <form action="{{ route('admin.notices.destroy', $notice->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this notice?')">
                <i class="bi bi-trash"></i>
            </button>
        </form>
    @endcan
    
    {{-- 💡 View Button (အားလုံး မြင်ရသည်) --}}
     {{-- @if (Auth::user()->role === 'student' || Auth::user()->role === 'teacher')
        <a href="{{ route('notices.show', $notice->id) }}" class="btn btn-sm btn-info">
            <i class="bi bi-eye"></i>
        </a>
    @endif  --}}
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
 