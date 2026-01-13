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

    .border-start-pink {
        border-left: 5px solid #ec407a !important;
    }

    .notice-card {

        border-radius: 12px;

        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);

        overflow: hidden;

    }

    .notice-header {

        background-color: #f8bbd0;
      

        padding: 20px;

    }

    .detail-item {

        margin-bottom: 15px;

        padding-left: 10px;

        border-left: 3px solid #fce4ec;
     

    }

    .detail-label {

        font-weight: bold;

        color: #ec407a;

        font-size: 0.9em;

        display: block;

    }

    .detail-value {

        color: #495057;

        font-size: 1em;

    }

    .notice-image {

        max-height: 400px;

        width: 100%;

        object-fit: cover;

        border-radius: 8px;

    }

    .description-box {

        background-color: #fce4ec;

        border-radius: 8px;

        padding: 15px;

        white-space: pre-wrap;

    }

</style>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="text-pink-main fw-bold">
                    <i class="bi bi-file-text me-2"></i> Notice Details
                </h3>
                <a href="{{ route('student.notices.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Notices
                </a>
            </div>
            <div class="card notice-card border-start-pink">

               
                <div class="card-header notice-header">
                    <h2 class="text-pink-main fw-bolder mb-0">

                        {{ $notice->event_name }}
                    </h2>
                    <small class="text-muted">

                        Published on: {{ \Carbon\Carbon::parse($notice->created_at)->format('M d, Y') }}
                    </small>
                </div>
                <div class="card-body">
                    <div class="row">

                      
                        <div class="col-md-5 mb-4 mb-md-0">

                            @if ($notice->event_image)
                            <img src="{{ asset('storage/' . $notice->event_image) }}" alt="Event Image" class="notice-image shadow-sm">

                            @else
                            <div class="bg-light-pink d-flex align-items-center justify-content-center p-5 rounded" style="height: 400px;">
                                <span class="text-pink-main fw-bold fs-5">No Image Available</span>
                            </div>

                            @endif
                        </div>

                       
                        <div class="col-md-7">
                            <h5 class="text-pink-main mb-3 border-bottom pb-1">Event Information</h5>
                            <div class="row">
                                <div class="col-6 detail-item">
                                    <span class="detail-label"><i class="bi bi-calendar-check me-1"></i> Event Date:</span>
                                    <span class="detail-value">{{ \Carbon\Carbon::parse($notice->date)->format('F d, Y') }}</span>
                                </div>
                                <div class="col-6 detail-item">
                                    <span class="detail-label"><i class="bi bi-geo-alt-fill me-1"></i> Location:</span>
                                    <span class="detail-value">{{ $notice->location }}</span>
                                </div>
                                <div class="col-6 detail-item">
                                    <span class="detail-label"><i class="bi bi-building-fill me-1"></i> Department:</span>
                                    <span class="badge bg-pink-main">{{ $notice->department->name ?? 'N/A' }}</span>
                                </div>
                                <div class="col-6 detail-item">
                                    <span class="detail-label"><i class="bi bi-clock-fill me-1"></i> Academic Year:</span>
                                    <span class="badge bg-info">{{ $notice->academicYear->name ?? 'N/A' }}</span>
                                </div>
                            </div>
                            <h5 class="text-pink-main mb-3 border-bottom pb-1 mt-3">Event Description</h5>
                            <div class="description-box">
                                <p class="mb-0 text-muted">{{ $notice->description }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card Footer: Actions --}}
                {{-- <div class="card-footer bg-white d-flex justify-content-end gap-2">
<a href="{{ route('student.notices.edit', $notice->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i> Edit Notice
                </a>
                <form action="{{ route('student.notices.destroy', $notice->id) }}" method="POST" class="d-inline">

                    @csrf

                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this notice?')">
                        <i class="bi bi-trash me-1"></i> Delete
                    </button>
                </form>
            </div> --}}
        </div>
    </div>
</div>
</div>

@endsection
