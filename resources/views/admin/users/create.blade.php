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



    .form-control:focus,
    .form-select:focus {

        border-color: #f06292;

        box-shadow: 0 0 0 0.25rem rgba(236, 64, 122, 0.25);

    }

</style>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-lg card-pink">
                <div class="card-header">
                    <h3 class="card-title text-pink-main">
                        <i class="bi bi-person-plus-fill me-2"></i> Create New User
                    </h3>
                </div>
                <form action="{{ route('admin.users.store') }}" method="POST">

                    @csrf
                    <div class="card-body">


                        <h5 class="text-pink-main mb-3 mt-2"><i class="bi bi-person-vcard me-1"></i> Account & Basic Details</h5>
                        <hr class="mt-0 text-pink-main">
                        <div class="row g-3">
                            <div class="form-group col-md-6">
                                <label for="name">Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter full name">

                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="email">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Enter email address">

                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="password">Password <span class="text-danger">*</span> </label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" value="password">

                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="role">Role <span class="text-danger">*</span></label>
                                <select name="role" id="role" class="form-select @error('role') is-invalid @enderror">
                                    <option value="">Select Role</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                                    <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                                </select>

                                @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- Section 2: Personal Details --}}
                        <h5 class="text-pink-main mb-3 mt-4 pt-2"><i class="bi bi-info-circle me-1"></i> Personal Information</h5>
                        <hr class="mt-0 text-pink-main">
                        <div class="row g-3">
                            <div class="form-group col-md-6">
                                <label for="phone">Phone</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">

                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="age">Age</label>
                                <input type="number" name="age" class="form-control @error('age') is-invalid @enderror" value="{{ old('age') }}">

                                @error('age')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="gender">Gender</label>
                                <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>

                                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="nrc">NRC</label>
                                <input type="text" name="nrc" class="form-control @error('nrc') is-invalid @enderror" value="{{ old('nrc') }}" placeholder="e.g., 12/LAMANA(N)123456">

                                @error('nrc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="father">Father Name</label>
                                <input type="text" name="father" class="form-control @error('father') is-invalid @enderror" value="{{ old('father' ) }}">

                                @error('father')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="address">Address</label>
                                <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}">

                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="department_id">Department</label>
                                <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                                    <option value="">Select Department</option>

                                    @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>

                                    @endforeach
                                </select>

                                @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- Section 3: Student Specific Fields (Conditional) --}}
                        <div class="row g-3 mt-2" id="student-fields" style="display: {{ old('role') == 'student' ? 'flex' : 'none' }};">
                            <h5 class="text-pink-main mb-3 mt-4 pt-2"><i class="bi bi-mortarboard me-1"></i> Student Details</h5>
                            <hr class="mt-0 text-pink-main">
                            <div class="form-group col-md-6">
                                <label for="roll_number">Roll Number</label>
                                <input type="text" name="roll_number" class="form-control @error('roll_number') is-invalid @enderror" value="{{ old('roll_number') }}">

                                @error('roll_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="academic_year_id">Academic Year</label>
                                <select name="academic_year_id" class="form-select @error('academic_year_id') is-invalid @enderror">
                                    <option value="">Select Academic Year</option>

                                    @foreach ($academicYears as $year)
                                    <option value="{{ $year->id }}" {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>{{ $year->name }} ({{ $year->semester }})</option>

                                    @endforeach
                                </select>

                                @error('academic_year_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- JavaScript for conditional fields (unchanged) --}}
                        <script>
                            document.getElementById('role').addEventListener('change', function() {

                                var studentFields = document.getElementById('student-fields');

                                if (this.value === 'student') {

                                    studentFields.style.display = 'flex';

                                } else {

                                    studentFields.style.display = 'none';

                                }

                            });

                        </script>
                    </div>

                    {{-- /.card-body --}}
                    <div class="card-footer d-flex justify-content-end">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-default me-2">
                            <i class="bi bi-arrow-left me-1"></i> Back to List
                        </a>
                        <button type="submit" class="btn btn-pink-main">
                            <i class="bi bi-floppy-fill me-1"></i> Create User
                        </button>
                    </div>
                </form>
            </div>

            {{-- /.card --}}
        </div>
    </div>
</div>

@endsection
