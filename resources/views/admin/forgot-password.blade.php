@extends('layouts.admin-auth')
@section('title', 'Forgot Password')
@section('content')
@php $step2 = session('otp_email'); @endphp
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 col-xl-5">
        <div class="card mt-4">
            <div class="card-body p-4">
                <div class="text-center mt-2">
                    <h5 class="text-primary">Forgot Password?</h5>
                    <p class="text-muted">{{ $step2 ? 'Enter the OTP sent for '.$step2 : 'Enter your admin email to receive a reset OTP' }}</p>
                </div>
                @if (session('otp_preview'))
                    <div class="alert alert-warning text-center">Local OTP: <strong>{{ session('otp_preview') }}</strong></div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <div class="p-2">
                    @if (! $step2)
                    <form method="POST" action="{{ route('admin.password.email') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label" for="resetEmail">Registered Email / Username</label>
                            <input type="email" class="form-control" id="resetEmail" name="email" value="{{ old('email', 'admin@kothasphani.com') }}" required>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Send Reset OTP</button>
                    </form>
                    @else
                    <form method="POST" action="{{ route('admin.password.update') }}">
                        @csrf
                        <input type="hidden" name="email" value="{{ $step2 }}">
                        <div class="mb-3">
                            <label class="form-label">6-Digit OTP</label>
                            <input type="text" class="form-control" name="otp" maxlength="6" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" name="password_confirmation" required>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Update Password</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        <div class="mt-4 text-center">
            <p class="mb-0">Wait, I remember my password... <a href="{{ route('admin.login') }}" class="fw-semibold text-primary text-decoration-underline">Click here</a></p>
        </div>
    </div>
</div>
@endsection
