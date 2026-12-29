@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-view">
    <header class="dashboard-heading mb-4">
        <div>
            <p class="dashboard-eyebrow">{{ strtoupper($user->role) }} DASHBOARD</p>
            <h1>Welcome, {{ $user->role === 'member' ? 'Member' : ucfirst($user->role) }}!</h1>
            <p class="dashboard-subtitle">{{ $user->role === 'member' ? 'Here is your gym progress overview.' : 'Here is your gym management overview.' }}</p>
        </div>
        <span class="dashboard-date">{{ now()->format('M j, Y') }}</span>
    </header>

    <section class="row g-3 dashboard-stats" aria-label="Your gym summary">
        @foreach($cards as $card)
            <div class="col-12 col-sm-6 col-xl-3">
                <article class="card stat-card dashboard-stat-card h-100">
                    <div class="card-body">
                        <p class="dashboard-stat-label">{{ $card['label'] }}</p>
                        <strong class="dashboard-stat-value">{{ $card['value'] }}</strong>
                        <small class="dashboard-stat-detail">{{ $card['detail'] }}</small>
                    </div>
                </article>
            </div>
        @endforeach
    </section>

    <section class="row g-3 mt-1" aria-label="Dashboard overview">
        <div class="col-12 col-xl-8" id="recent-activity">
            <article class="card dashboard-panel h-100">
                <div class="card-body p-4">
                    <div class="dashboard-panel-heading"><div><h2>Overview</h2><p>Recent activity</p></div><span class="dashboard-live-dot" aria-label="Live account activity"></span></div>
                    @forelse($activities as $activity)
                        <div class="dashboard-activity-row">
                            <span class="dashboard-activity-check" aria-hidden="true">✓</span>
                            <div class="dashboard-activity-copy"><strong>{{ $activity['title'] }}</strong><small>{{ $activity['detail'] }}</small></div>
                            <time>{{ $activity['time'] }}</time>
                        </div>
                    @empty
                        <p class="dashboard-empty mb-0">Your recent gym activity will appear here.</p>
                    @endforelse
                </div>
            </article>
        </div>
        <div class="col-12 col-xl-4">
            <article class="card dashboard-panel h-100">
                <div class="card-body p-4">
                    <div class="dashboard-panel-heading"><div><h2>Quick Links</h2><p>Jump to a section</p></div></div>
                    <nav class="dashboard-quick-links" aria-label="Dashboard quick links">
                        @foreach($quickLinks as $link)
                            <a href="{{ $link['url'] }}"><span>{{ $link['label'] }}</span><b aria-hidden="true">›</b></a>
                        @endforeach
                    </nav>
                </div>
            </article>
        </div>
    </section>
</div>
@endsection
