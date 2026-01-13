@extends('layouts.admin')

@section('content')
<style>
    /* Dashboard အတွက် အဓိက Pink Theme Colors များ */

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

    /* Custom Info Card Style */

    .info-card-pink {

        /* background-color: #f8bbd0; */
        /* Light Pink shade for inner box */

        border-left: 5px solid #ec407a;

        transition: transform 0.3s ease-in-out;

    }

    .info-card-pink:hover {

        transform: translateY(-5px);

        box-shadow: 0 4px 8px rgba(236, 64, 122, 0.2);

    }

    .info-card-pink .icon i {

        color: rgba(236, 64, 122, 0.5);
        /* Icon ကို Pink 50% opacity ပေးထားသည် */

        font-size: 3rem;

    }

</style>
<div class="container-fluid py-4">

    {{-- Welcome Card --}}
    {{-- <div class="row mb-4">
<div class="col-12">
 <div class="card shadow-sm bg-pink-light border-pink border-start border-4">
<div class="card-body">
 <h1 class="text-pink-main mb-1">
<i class="bi bi-heart-fill me-2"></i> Welcome Back, {{ Auth::user()->name }}!
    </h1>
    <p class="mb-0 text-muted">You are viewing the **Admin** dashboard with the stylish Pink Theme.</p>
</div>
</div>
</div>
</div> --}}
<h3 class="mb-3 text-pink-main">System Overview</h3>

{{-- Stat Cards --}}
<div class="row">

    {{-- Total Users/Students Card (AdminLTE Small Box Style Adapted) --}}
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card info-card-pink shadow-lg">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="display-4 fw-bold text-pink-main mb-1">{{ \App\Models\User::count() }}</h2>
                    <p class="lead mb-0 text-muted">Total Users (All Roles)</p>
                </div>
                <div class="icon">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <a href="{{ route('admin.users.index') }}" class="card-footer bg-light-pink text-pink-main fw-bold text-center text-decoration-none border-0">

                Manage Users <i class="fas fa-arrow-circle-right ms-2"></i>
            </a>
        </div>
    </div>

    {{-- Total Blog Posts Card --}}
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card info-card-pink shadow-lg">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="display-4 fw-bold text-pink-main mb-1">{{ \App\Models\Blog::count() }}</h2>
                    <p class="lead mb-0 text-muted">Total Blog Posts</p>
                </div>
                <div class="icon">
                    <i class="bi bi-journal-text"></i>
                </div>
            </div>
            <a href="{{ route('admin.blogs.index') }}" class="card-footer bg-light-pink text-pink-main fw-bold text-center text-decoration-none border-0">

                View Blogs <i class="fas fa-arrow-circle-right ms-2"></i>
            </a>
        </div>
    </div>

    {{-- Total Notices/Events Card --}}
    <div class="col-lg-4 col-md-12 mb-4">
        <div class="card info-card-pink shadow-lg">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="display-4 fw-bold text-pink-main mb-1">{{ \App\Models\Notice::count() }}</h2>
                    <p class="lead mb-0 text-muted">Total Active Notices</p>
                </div>
                <div class="icon">
                    <i class="bi bi-bell-fill"></i>
                </div>
            </div>
            <a href="{{ route('admin.notices.index') }}" class="card-footer bg-light-pink text-pink-main fw-bold text-center text-decoration-none border-0">

                Manage Notices <i class="fas fa-arrow-circle-right ms-2"></i>
            </a>
        </div>
    </div>
</div>
<hr class="text-pink-main my-4">

{{-- Quick Links (using list group with pink highlights) --}}
{{-- <div class="row">
<div class="col-md-6">
<h3 class="mb-3 text-pink-main">Quick Actions</h3>
<div class="list-group shadow-sm">
<a href="{{ route('admin.users.create') }}" class="list-group-item list-group-item-action bg-light-pink d-flex justify-content-between align-items-center">
<span><i class="fas fa-user-plus me-2 text-pink-main"></i> Add New User</span>
<i class="fas fa-chevron-right text-pink-main"></i>
</a>
<a href="{{ route('admin.blogs.create') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
    <span><i class="fas fa-plus-square me-2 text-pink-main"></i> Create New Blog Post</span>
    <i class="fas fa-chevron-right text-pink-main"></i>
</a>
<a href="{{ route('admin.notices.create') }}" class="list-group-item list-group-item-action bg-light-pink d-flex justify-content-between align-items-center">
    <span><i class="fas fa-bullhorn me-2 text-pink-main"></i> Post New Notice/Event</span>
    <i class="fas fa-chevron-right text-pink-main"></i>
</a>
<a href="{{ route('admin.timetables.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
    <span><i class="fas fa-calendar-alt me-2 text-pink-main"></i> View Timetables</span>
    <i class="fas fa-chevron-right text-pink-main"></i>
</a>
</div>
</div>
</div>
</div> --}}

@endsection
