<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101827">
    <title>@yield('title', 'GYMRAT') · GYMRAT</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/gymrat-bootstrap.css">
</head>
<body>
@auth
    <div class="gymrat-shell">
        <aside class="gymrat-sidebar">
            <a class="gymrat-brand" href="/dashboard"><img src="/gymrat-logo.png" alt="GYMRAT"></a>
            <div class="gymrat-menu-label">{{ strtoupper(auth()->user()->role) }} MENU</div>
            <nav class="nav flex-column gap-2" aria-label="Main menu">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="/dashboard">Dashboard</a>
                @if(in_array(auth()->user()->role, ['admin', 'staff'], true))
                    <a class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}" href="/members">Members</a>
                @endif
                @if(auth()->user()->role === 'member')
                    <a class="nav-link {{ request()->routeIs('workouts.*') ? 'active' : '' }}" href="/my-workouts">My Workout Plans</a>
                @endif
            </nav>
            <form class="mt-auto pt-4" method="post" action="/logout">
                @csrf
                <button class="btn btn-warning w-100 fw-bold" type="submit">Log Out</button>
            </form>
        </aside>
        <main class="gymrat-main">
            <header class="d-flex justify-content-end align-items-center gap-2 mb-4">
                <span class="small fw-semibold">{{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role) }}</span>
                <span class="online-dot" aria-label="Signed in"></span>
            </header>
            @if(session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
            @yield('content')
        </main>
    </div>
@else
    <main class="guest-shell">@yield('content')</main>
@endauth
<script src="/js/bootstrap.bundle.min.js" defer></script>
<script src="/js/auth.js" defer></script>
</body>
</html>
