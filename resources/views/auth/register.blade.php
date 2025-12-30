@extends('layouts.app')

@section('content')
<style>
    body {
        background: url('{{ asset('images/bg-register.jpg') }}') no-repeat center center fixed;
        background-size: cover;
        position: relative;
        min-height: 100vh;
        margin: 0;
    }

    /* Overlay effect */
    body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(124, 58, 237, 0.2); /* soft purple transparent overlay */
        backdrop-filter: blur(4px);
        z-index: 0;
    }

    .register-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(124, 58, 237, 0.25);
        border: 1px solid #e9d5ff;
        overflow: hidden;
        position: relative;
        z-index: 1;
    }

    .register-card .card-header {
        background: linear-gradient(90deg, #7c3aed, #8b5cf6);
        color: white;
        font-size: 1.25rem;
        font-weight: 600;
        text-align: center;
        padding: 15px;
    }

    .register-card .form-label {
        font-weight: 600;
        color: #4c1d95;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #d8b4fe;
        padding: 10px 12px;
        font-size: 0.95rem;
        transition: border-color 0.3s, box-shadow 0.3s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #7c3aed;
        box-shadow: 0 0 0 0.2rem rgba(124, 58, 237, 0.25);
    }

    .btn-purple {
        background: linear-gradient(90deg, #7c3aed, #8b5cf6);
        color: white;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 30px;
        border: none;
        transition: background 0.3s ease, transform 0.2s;
    }
    .btn-purple:hover {
        background: linear-gradient(90deg, #6d28d9, #7c3aed);
        transform: translateY(-2px);
    }
</style>

<div class="container py-5" style="position: relative; z-index: 1;">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card register-card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">{{ __('Name') }}</label>
                            <input id="name" type="text" 
                                class="form-control @error('name') is-invalid @enderror" 
                                name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                            @error('name')
                                <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('Email Address') }}</label>
                            <input id="email" type="email" 
                                class="form-control @error('email') is-invalid @enderror" 
                                name="email" value="{{ old('email') }}" required autocomplete="email">
                            @error('email')
                                <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <input id="password" type="password" 
                                class="form-control @error('password') is-invalid @enderror" 
                                name="password" required autocomplete="new-password">
                            @error('password')
                                <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                            <input id="password-confirm" type="password" 
                                class="form-control" 
                                name="password_confirmation" required autocomplete="new-password">
                        </div>

                        <div class="mb-4">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" name="is_admin" id="role" required>
                                <option selected disabled>Choose Role</option>
                                <option value="1">Admin</option>
                                <option value="0">User</option>
                            </select>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-purple w-100">
                                {{ __('Register') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
