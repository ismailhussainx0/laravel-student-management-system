
@extends('layout.app')


@section('content')
    <div class="container d-flex justify-content-center">

        <div class="card login-card">
            <div class="card-body p-4 p-md-5">

                <h2 class="text-center login-title mb-2">
                    Welcome Back!
                </h2>

                <p class="text-center text-muted mb-4">
                    Login to access your account
                </p>

                <form action="/login" method="POST">
                    @csrf

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>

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
                        <label class="form-label">Password</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                        >

                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Login Error -->
                    @error('login')
                        <div class="alert alert-danger py-2">
                            {{ $message }}
                        </div>
                    @enderror

                    <!-- Login Button -->
                    <button type="submit" class="btn btn-primary w-100 login-btn">
                        Login
                    </button>

                </form>

                <div class="text-center mt-4">
                    <span class="text-muted">Don't have an account?</span>
                    <a href="/register" class="text-decoration-none fw-semibold">
                        Register
                    </a>
                </div>

            </div>
        </div>

    </div>

@endsection
