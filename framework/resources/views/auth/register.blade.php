@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="auth-card card border-0 shadow-lg overflow-hidden">
    <section class="auth-brand p-4 p-lg-5">
        <img class="auth-logo" src="{{ asset('gymrat-logo.png') }}" alt="GYMRAT">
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
                <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" required>
            </div>
            <div>
                <label class="form-label fw-semibold" for="password_confirmation">Confirm Password</label>
                <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            </div>
            <button class="btn btn-warning btn-lg fw-bold mt-2" type="submit">Register</button>
        </form>
        <p class="mt-4 mb-0 small">Already registered? <a href="/login">Log in</a></p>
    </section>
</div>
@endsection
