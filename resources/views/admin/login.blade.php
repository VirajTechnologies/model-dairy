@extends('layouts.admin-auth')
@section('title', 'Admin Login')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 col-xl-5">
        <div class="card mt-4">
            <div class="card-body p-4">
                <div class="text-center mt-2">
                    <h5 class="text-primary">Welcome Back!</h5>
                    <p class="text-muted">Sign in to continue to the admin panel.</p>
                </div>
                <div class="p-2 mt-4">
                    <form method="POST" action="{{ route('admin.login.submit') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="adminUser" class="form-label">Username / Email</label>
                            <input type="email" class="form-control" id="adminUser" name="email" value="{{ old('email', 'admin@kothasphani.com') }}" required>
                        </div>
                        <div class="mb-3">
                            <div class="float-end"><a href="{{ route('admin.password.forgot') }}" class="text-muted">Forgot password?</a></div>
                            <label class="form-label" for="adminPass">Password</label>
                            <div class="position-relative auth-pass-inputgroup mb-3">
                                <input type="password" class="form-control pe-5 password-input" name="password" value="Admin@123" id="adminPass" required>
                                <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                            </div>
                        </div>
                        @if ($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="auth-remember-check" checked>
                            <label class="form-check-label" for="auth-remember-check">Remember me</label>
                        </div>
                        <div class="mt-4">
                            <button class="btn btn-primary w-100" type="submit">Sign In</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="mt-4 text-center">
            <p class="mb-0">Field staff? <a href="{{ route('employee.login') }}" class="fw-semibold text-primary text-decoration-underline">Open Employee App</a></p>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('admin-theme/assets/js/pages/password-addon.init.js') }}"></script>
@endpush
