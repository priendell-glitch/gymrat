@extends('layouts.app')

@section('title', 'Log In')

@section('content')
<div class="auth-card card border-0 shadow-lg overflow-hidden">
    <section class="auth-brand p-4 p-lg-5">
        <img class="auth-logo" src="{{ asset('gymrat-logo.png') }}" alt="GYMRAT">
        <p class="fs-4 mt-5 mb-0">A smarter way to organize gym operations.</p>
        <small class="auth-footnote">Small steps everyday lead to big changes</small>
    </section>
    <section class="auth-form-area p-4 p-lg-5">
        <h1 class="h2 fw-bold mb-1">Welcome back</h1>
        <p class="text-secondary mb-4">Sign in to continue to your account.</p>
        @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        <form method="post" action="/login" class="vstack gap-3">
            @csrf
            <div>
                <label class="form-label fw-semibold" for="email">Email Address</label>
                <input class="form-control form-control-lg" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            </div>
            <div>
                <label class="form-label fw-semibold" for="password">Password</label>
                <input class="form-control form-control-lg" id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <p class="small text-secondary mb-0">Your account type is detected from your registered email.</p>
            <button class="btn btn-warning btn-lg fw-bold mt-2" type="submit">Log In</button>
        </form>
        <p class="mt-4 mb-0 small">Don’t have an account? <a href="/register">Register here</a></p>
    </section>
</div>
@endsection
