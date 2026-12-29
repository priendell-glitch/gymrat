@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-title mb-4">
    <p class="text-warning text-uppercase fw-bold small mb-2">Laravel · Bootstrap</p>
    <h1 class="display-6 fw-bold mb-1">Welcome, {{ $user->name }}!</h1>
    <p class="text-secondary mb-0">Your GYMRAT dashboard is connected to the gymrat_db MySQL database.</p>
</div>

<div class="row g-3">
    @if($user->role === 'admin')
        <div class="col-12 col-md-6 col-xl-3"><div class="stat-card card h-100"><div class="card-body"><p class="text-secondary mb-2">Total Members</p><strong>{{ number_format($stats['members']) }}</strong></div></div></div>
        <div class="col-12 col-md-6 col-xl-3"><div class="stat-card card h-100"><div class="card-body"><p class="text-secondary mb-2">Total Staff</p><strong>{{ number_format($stats['staff']) }}</strong></div></div></div>
        <div class="col-12 col-md-6 col-xl-3"><div class="stat-card card h-100"><div class="card-body"><p class="text-secondary mb-2">Today’s Check-ins</p><strong>{{ number_format($stats['check_ins']) }}</strong></div></div></div>
        <div class="col-12 col-md-6 col-xl-3"><div class="stat-card card h-100"><div class="card-body"><p class="text-secondary mb-2">Paid This Month</p><strong>₱{{ number_format((float) $stats['payments'], 2) }}</strong></div></div></div>
    @elseif($user->role === 'staff')
        <div class="col-12 col-md-6"><div class="stat-card card h-100"><div class="card-body"><p class="text-secondary mb-2">Today’s Check-ins</p><strong>{{ number_format($stats['check_ins']) }}</strong></div></div></div>
        <div class="col-12 col-md-6"><div class="stat-card card h-100"><div class="card-body"><p class="text-secondary mb-2">Paid This Month</p><strong>₱{{ number_format((float) $stats['payments'], 2) }}</strong></div></div></div>
    @else
        <div class="col-12 col-md-6"><div class="stat-card card h-100"><div class="card-body"><p class="text-secondary mb-2">Account Type</p><strong>{{ ucfirst($user->role) }}</strong></div></div></div>
        <div class="col-12 col-md-6"><div class="stat-card card h-100"><div class="card-body"><p class="text-secondary mb-2">Latest Weight</p><strong>{{ $latestWeight !== null ? number_format((float) $latestWeight, 1) . ' kg' : '—' }}</strong></div></div></div>
    @endif
</div>

<section class="card welcome-panel mt-4">
    <div class="card-body p-4">
        <h2 class="h5 fw-bold">Framework is ready</h2>
        <p class="text-secondary mb-3">This Laravel app uses Bootstrap components and your existing GYMRAT user roles.</p>
        @if(in_array($user->role, ['admin', 'staff'], true))
            <a class="btn btn-warning fw-bold" href="/members">Open Members</a>
        @endif
    </div>
</section>
@endsection
