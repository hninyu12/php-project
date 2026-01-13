@extends('layouts.admin')

@section('content')
<style>
    /* Pink Theme Variables */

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

    .btn-pink-main {

        background-color: #ec407a !important;

        border-color: #ec407a !important;

        color: white;

    }

    .btn-pink-main:hover {

        background-color: #d81b60 !important;

        border-color: #d81b60 !important;

    }

    /* Card Custom Style */

    .card-pink {

        border-top: 5px solid #ec407a;
        /* Pink top border */

    }

    .card-pink .card-header {

        background-color: #f8bbd0;
        /* Lighter Pink Header */

        color: #ec407a;

        font-weight: bold;

    }

    /* Custom Form Control Design (Focus State) */

    .form-control:focus,
    .form-select:focus {

        border-color: #f06292;
        /* Focus border in Pink */

        box-shadow: 0 0 0 0.25rem rgba(236, 64, 122, 0.25);
        /* Pink shadow */

    }

    /* Select input style to match form-control */

    .form-select {

        display: block;

        width: 100%;

        padding: .375rem .75rem;

        font-size: 1rem;

        line-height: 1.5;

        color: #495057;

        background-color: #fff;

        background-clip: padding-box;

        border: 1px solid #ced4da;

        border-radius: .25rem;

        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;

    }

</style>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-lg card-pink">
                <div class="card-header">
                    <h3 class="card-title text-pink-main">
                        <i class="bi bi-person-fill-gear me-2"></i> Edit User: {{ $user->name }}
                    </h3>
                </div>
                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">

                    @csrf

                    @method('PUT')
                    <div class="card-body">

                        {{-- Section 1: Account & Role Info --}}
                        <h5 class="text-pink-main mb-3 mt-2"><i class="bi bi-person-vcard me-1"></i> Account & Role Details</h5>
                        <hr class="mt-0 text-pink-main">
                        <div class="row g-3"> {{-- g-3 for consistent gap --}}
                            <div class="form-group col-md-6">
                                <label for="name">Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}">

                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="email">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}">

                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="password">New Password (Leave blank if not changing)</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Optional">

                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="role">Role</label>

                                @php $current_role = old('role', $user->role); @endphp
                                <select name="role" id="role-edit" class="form-select @error('role') is-invalid @enderror" {{ $user->id === Auth::user()->id ? 'disabled' : '' }}>
                                    <option value="">Select Role</option>
                                    <option value="admin" {{ $current_role == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="teacher" {{ $current_role == 'teacher' ? 'selected' : '' }}>Teacher</option>
                                    <option value="student" {{ $current_role == 'student' ? 'selected' : '' }}>Student</option>
                                </select>

                                @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror

                                @if ($user->id === Auth::user()->id)
                                <small class="text-danger">Cannot change your own role.</small>
                                <input type="hidden" name="role" value="{{ $user->role }}">

                                @endif
                            </div>
                        </div>

                        {{-- Section 2: Personal Details --}}
                        <h5 class="text-pink-main mb-3 mt-4 pt-2"><i class="bi bi-info-circle me-1"></i> Personal Information</h5>
                        <hr class="mt-0 text-pink-main">
                        <div class="row g-3">
                            <div class="form-group col-md-6">
                                <label for="phone">Phone</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}">

                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="age">Age</label>
                                <input type="number" name="age" class="form-control @error('age') is-invalid @enderror" value="{{ old('age', $user->age) }}">

                                @error('age')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="gender">Gender</label>
                                <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ old('gender', $user->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender', $user->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender', $user->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>

                                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="nrc">NRC</label>
                                <input type="text" name="nrc" class="form-control @error('nrc') is-invalid @enderror" value="{{ old('nrc', $user->nrc) }}" placeholder="e.g., 12/LAMANA(N)123456">

                                @error('nrc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="father">Father Name</label>
                                <input type="text" name="father" class="form-control @error('father') is-invalid @enderror" value="{{ old('father', $user->father) }}">

                                @error('father')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="address">Address</label>
                                <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $user->address) }}">

                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="department_id">Department</label>

                                @php $current_dept = old('department_id', $user->department_id); @endphp
                                <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                                    <option value="">Select Department</option>

                                    @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $current_dept == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>

                                    @endforeach
                                </select>

                                @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- Section 3: Student Specific Fields (Conditional) --}}

                        @php $display = $current_role == 'student' ? 'flex' : 'none'; @endphp
                        <div class="row g-3 mt-2" id="student-fields-edit" style="display: {{ $display }};">
                            <h5 class="text-pink-main mb-3 mt-4 pt-2"><i class="bi bi-mortarboard me-1"></i> Student Details</h5>
                            <hr class="mt-0 text-pink-main">
                            <div class="form-group col-md-6">
                                <label for="roll_number">Roll Number</label>
                                <input type="text" name="roll_number" class="form-control @error('roll_number') is-invalid @enderror" value="{{ old('roll_number', $user->roll_number) }}">

                                @error('roll_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="academic_year_id">Academic Year</label>

                                @php $current_year = old('academic_year_id', $user->academic_year_id); @endphp
                                <select name="academic_year_id" class="form-select @error('academic_year_id') is-invalid @enderror">
                                    <option value="">Select Academic Year</option>

                                    @foreach ($academicYears as $year)
                                    <option value="{{ $year->id }}" {{ $current_year == $year->id ? 'selected' : '' }}>{{ $year->name }} ({{ $year->semester }})</option>

                                    @endforeach
                                </select>

                                @error('academic_year_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- JavaScript for conditional fields (unchanged) --}}
                        <script>
                            document.getElementById('role-edit').addEventListener('change', function() {

                                var studentFields = document.getElementById('student-fields-edit');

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
                            <i class="bi bi-arrow-left me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-pink-main">
                            <i class="bi bi-save-fill me-1"></i> Update User
                        </button>
                    </div>
                </form>
            </div>

            {{-- /.card --}}
        </div>
    </div>
</div>

@endsection
