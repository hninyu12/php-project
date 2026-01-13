@extends('layouts.teacher')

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

    

    .form-select,
    .custom-file-label {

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

    

    .custom-file-input:focus~.custom-file-label {

        border-color: #f06292;

        box-shadow: 0 0 0 0.25rem rgba(236, 64, 122, 0.25);

    }

   

    .custom-file {

        position: relative;

        display: inline-block;

        width: 100%;

        margin-bottom: 0;

    }

    .custom-file-label::after {

        content: "Browse";

    }

</style>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-lg card-pink">
                <div class="card-header">
                    <h3 class="card-title text-pink-main">
                        <i class="bi bi-journal-plus me-2"></i> Create New Assignment
                    </h3>
                </div>
                <form action="{{ route('teacher.assignments.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf
                    <div class="card-body">


                        <div class="form-group mb-4">
                            <label for="name">Assignment Title/Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter assignment title">

                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                       
                        <h5 class="text-pink-main mb-3 mt-4 pt-2"><i class="bi bi-bullseye me-1"></i> Target Audience</h5>
                        <hr class="mt-0 text-pink-main">
                        <div class="row g-3">
                            <div class="form-group col-md-6">
                                <label for="department_id">Department (Target)</label>
                                <select name="department_id" class="form-select @error('department_id') is-invalid @enderror"> {{-- form-select ကို ပြောင်းထားသည် --}}
                                    <option value="">Select Department</option>

                                    @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>

                                    @endforeach
                                </select>

                                @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="academic_year_id">Academic Year (Target)</label>
                                <select name="academic_year_id" class="form-select @error('academic_year_id') is-invalid @enderror"> {{-- form-select ကို ပြောင်းထားသည် --}}
                                    <option value="">Select Year and Semester</option>

                                    @foreach ($academicYears as $year)
                                    <option value="{{ $year->id }}" {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>

                                        {{ $year->name }} ({{ $year->semester }})
                                    </option>

                                    @endforeach
                                </select>

                                @error('academic_year_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                       
                        <h5 class="text-pink-main mb-3 mt-4 pt-2"><i class="bi bi-clock me-1"></i> Deadline & File</h5>
                        <hr class="mt-0 text-pink-main">
                        <div class="form-group mb-3">
                            <label for="deadline">Submission Deadline</label>
                            <input type="datetime-local" name="deadline" class="form-control @error('deadline') is-invalid @enderror" value="{{ old('deadline') }}">
                            <small class="form-text text-muted">Date and time when assignment is due.</small>

                            @error('deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="assignment_file">Assignment File (PDF, DOCX, ZIP, etc.)</label>

                          
                            <div class="custom-file">
                                <input type="file" name="assignment_file" class="custom-file-input @error('assignment_file') is-invalid @enderror" id="customFile">
                                <label class="custom-file-label" for="customFile">Choose file (Max: 10MB)</label>
                            </div>

                            

                            @error('assignment_file')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>


                    <div class="card-footer d-flex justify-content-end">
                        <a href="{{ route('teacher.assignments.index') }}" class="btn btn-default me-2">
                            <i class="bi bi-arrow-left me-1"></i> Back to List
                        </a>
                        <button type="submit" class="btn btn-pink-main">
                            <i class="bi bi-send-fill me-1"></i> Publish Assignment
                        </button>
                    </div>
                </form>
            </div>

           
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        var customFileInput = document.getElementById('customFile');

        if (customFileInput) {

            customFileInput.addEventListener('change', function(e) {

                var fileName = e.target.files.length > 0 ? e.target.files[0].name : 'Choose file (Max: 10MB)';

                var nextSibling = e.target.nextElementSibling;

                if (nextSibling && nextSibling.classList.contains('custom-file-label')) {

                    nextSibling.innerText = fileName;

                }

            });

        }

    });

</script>

@endpush

@endsection
