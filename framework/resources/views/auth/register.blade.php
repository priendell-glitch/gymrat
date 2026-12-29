@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="auth-card card border-0 shadow-lg overflow-hidden">
    <section class="auth-brand p-4 p-lg-5">
        <img class="auth-logo register-logo" src="{{ asset('gymrat-logo.png') }}" alt="GYMRAT">
        <p class="fs-4 mt-5 mb-0">Build a stronger routine, one day at a time.</p>
        <small class="auth-footnote">New accounts join as members.</small>
    </section>
    <section class="auth-form-area p-4 p-lg-5">
        <h1 class="h2 fw-bold mb-1">Create your account</h1>
        <p class="text-secondary mb-4">Start tracking your gym progress.</p>
        @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        <form method="post" action="/register" class="vstack gap-3">
            @csrf
            <div>
                <label class="form-label fw-semibold" for="name">Full Name</label>
                <input class="form-control" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
            </div>
            <div>
                <label class="form-label fw-semibold" for="email">Email Address</label>
                <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
            </div>
            <div>
                <label class="form-label fw-semibold" for="password">Password</label>
                <div class="input-group password-input-group"><input class="form-control" id="password" name="password" type="password" autocomplete="new-password" required><button class="btn password-toggle" type="button" data-password-toggle aria-controls="password" aria-label="Show password" title="Show password" aria-pressed="false"><svg class="eye-on" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg><svg class="eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path d="m3 3 18 18"/></svg></button></div>
            </div>
            <div>
                <label class="form-label fw-semibold" for="password_confirmation">Confirm Password</label>
                <div class="input-group password-input-group"><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required><button class="btn password-toggle" type="button" data-password-toggle aria-controls="password_confirmation" aria-label="Show password" title="Show password" aria-pressed="false"><svg class="eye-on" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg><svg class="eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path d="m3 3 18 18"/></svg></button></div>
            </div>
            <button class="btn btn-warning btn-lg fw-bold mt-2" type="submit">Register</button>
        </form>
        <p class="mt-4 mb-0 small">Already registered? <a href="/login">Log in</a></p>
    </section>
</div>
@endsection
