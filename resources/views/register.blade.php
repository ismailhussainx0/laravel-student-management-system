@extends('layout.app')


@section('content')
<div class="container d-flex justify-content-center align-items-center register-container">

    <div class="card register-card">
        <div class="card-body p-4 p-md-5">

            <h2 class="text-center register-title mb-2">
                Create Account
            </h2>

            <p class="text-center text-muted mb-4">
                Register to get started
            </p>

            <form action="/register" method="POST">
                
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Enter your name"
                        value="{{ old('name') }}"
                    >

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                        value="{{ old('email') }}"
                    >

                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Create a password"
                    >

                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                    <input
                        type="password"
                        name="confirm_password"
                        class="form-control"
                        placeholder="Confirm your password"
                    >

                    @error('confirm_password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Register Button -->
                <button type="submit" class="btn btn-primary w-100 register-btn">
                    Create Account
                </button>

            </form>

            <div class="text-center mt-4">
                <span class="text-muted">Already have an account?</span>
                <a href="/login" class="text-decoration-none fw-semibold">
                    Login
                </a>
            </div>

        </div>
    </div>

</div>

@endsection