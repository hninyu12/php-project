@extends('layouts.guest')

@section('content')
    <style>
            :root {

                --light-pink: #f8e8e8; /* Card Background */

                --soft-pink: #e8a0bf;  /* Highlight/Glow Base */

                --dark-pink: #dc3545;  /* Button/Accent (Bootstrap danger-like) */

                --text-color: #495057; /* Dark Gray Text */

                }


            @keyframes subtle-glow {

                0% { box-shadow: 0 0 15px rgba(232, 160, 191, 0.4), 0 0 40px rgba(232, 160, 191, 0.1); }

                50% { box-shadow: 0 0 25px rgba(232, 160, 191, 0.7), 0 0 60px rgba(232, 160, 191, 0.2); }

                100% { box-shadow: 0 0 15px rgba(232, 160, 191, 0.4), 0 0 40px rgba(232, 160, 191, 0.1); }

                }

            .custom-login-card {

                animation: subtle-glow 4s infinite alternate;
                background-color: var(--light-pink) !important;
                border: 1px solid rgba(232, 160, 191, 0.5); 

                }

            .login-button:active {

                transform: scale(0.98);

                box-shadow: none !important;

                }

            .custom-input-field {

                

                box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);

               

                color: var(--text-color); 

                background-color: #fffdfdff; 

                border-color: #ced4da;

                }

            .custom-input-field:focus {

                border-color: var(--soft-pink); 

                box-shadow: 0 0 0 0.25rem rgba(232, 160, 191, 0.4);

                }

            .form-check-input:checked {

                background-color: var(--soft-pink);

                border-color: var(--soft-pink);

                }
    </style>

    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-7 col-lg-5"> 
                <div class="card p-4 shadow-lg custom-login-card border-0"> 

                            <div class="card-header border-0 bg-transparent text-center pb-0">
                                <h1 class="h3 font-weight-bold text-dark mt-2 text-uppercase" style="letter-spacing: 2px;">University Management</h1>
                                    <p class="text-secondary small">Log in Form</p>
                            </div>
                            <div class="card-body pt-3">
                                @if (session('status'))
                                <div class="alert alert-success small" role="alert">
                                {{ session('status') }}
                                </div>
                                @endif

                                @if ($errors->any())
                                <div class="alert alert-danger small" role="alert">
                                    <ul class="mb-0">

                                        @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>

                                        @endforeach
                                    </ul>
                                </div>

                                @endif

                                    <form method="POST" action="{{ route('login') }}">
                                    @csrf

                                    <div class="mb-3">
                                    <label for="email" class="form-label" style="color: var(--text-color);">{{ __('Email') }}</label>
                                    <input id="email" class="form-control custom-input-field" type="email" name="email" value="{{ old('email') }}" required autofocus>
                                    </div>

                                    <div class="mb-3">
                                    <label for="password" class="form-label" style="color: var(--text-color);">{{ __('Password') }}</label>
                                    <input id="password" class="form-control custom-input-field" type="password" name="password" required autocomplete="current-password">
                                    </div>
{{-- 
                                    <div class="mb-3 form-check">
                                    <input id="remember_me"  type="checkbox"  class="form-check-input"  name="remember">
                                    <label for="remember_me" class="form-check-label text-secondary small"> {{ __('Remember me') }} </label>
                                    </div> --}}

                                    <div class="d-flex align-items-center justify-content-between mt-4">
                                        {{-- @if (Route::has('password.request'))
                                            <a class="small text-decoration-none" style="color: var(--soft-pink);" href="{{ route('password.request') }}"> {{ __('Forgot your password?') }} </a>

                                        @endif --}}
                                        <button type="submit" class="btn shadow-sm text-white login-button text-uppercase font-weight-bold"  style="padding: 10px 25px; background-color: var(--soft-pink); border-color: var(--soft-pink);"> {{ __('Log in') }}
                                        </button>
                                    </div>

                                    {{-- @if (Route::has('register'))
                                    <div class="mt-4 text-center">
                                    <a class="text-secondary small text-decoration-none hover-underline" href="{{ route('register') }}">
                                        အကောင့်မရှိသေးဘူးလား? စာရင်းသွင်းရန်
                                    </a>
                                    </div>

                                    @endif --}}
                                    </form>
                    </div> 
                </div> 
            </div> 
        </div> 
    </div> 
@endsection
 