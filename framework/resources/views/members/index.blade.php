@extends('layouts.app')

@section('title', 'Members')

@section('content')
<div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Members</h1>
        <p class="text-secondary mb-0">Member accounts loaded from your GYMRAT database.</p>
    </div>
    <span class="badge text-bg-warning fs-6">{{ $members->count() }} total</span>
</div>
<div class="card table-card">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th></tr></thead>
            <tbody>
            @forelse($members as $member)
                <tr>
                    <td class="fw-semibold">{{ $member->name }}</td>
                    <td>{{ $member->email ?: '—' }}</td>
                    <td>{{ $member->phone ?: '—' }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($member->created_at)->format('M j, Y') }}</td>
                </tr>
            @empty
                <tr><td class="text-center text-secondary py-5" colspan="4">No members found yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
