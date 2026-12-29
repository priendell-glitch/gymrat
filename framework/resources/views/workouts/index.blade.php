@extends('layouts.app')

@section('title', 'My Workout Plans')

@section('content')
<div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
    <div>
        <p class="text-warning text-uppercase fw-bold small mb-2">YOUR ROUTINE</p>
        <h1 class="h2 fw-bold mb-1">My Workout Plans</h1>
        <p class="text-secondary mb-0">Create a plan and keep its focus, schedule, and duration together.</p>
    </div>
    <a class="btn btn-warning fw-bold" href="#add-workout-plan">+ Add Workout Plan</a>
</div>

<div class="row g-4">
    <div class="col-12 col-xl-7">
        <section class="card table-card h-100">
            <div class="card-body p-0">
                <div class="p-4 pb-2"><h2 class="h5 fw-bold mb-1">My plan list</h2><p class="text-secondary small mb-0">{{ $plans->count() }} saved {{ $plans->count() === 1 ? 'plan' : 'plans' }}</p></div>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead><tr><th>Workout</th><th>Focus</th><th>Schedule</th><th>Duration</th><th>Status</th></tr></thead>
                        <tbody>
                        @forelse($plans as $plan)
                            <tr><td class="fw-semibold">{{ $plan->plan_name }}</td><td>{{ $plan->target }}</td><td>{{ $plan->schedule ?: '—' }}</td><td>{{ $plan->duration }}</td><td><span class="badge text-bg-success">{{ $plan->status }}</span></td></tr>
                        @empty
                            <tr><td class="text-center text-secondary py-5" colspan="5">No workout plans yet. Add your first one here.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <div class="col-12 col-xl-5" id="add-workout-plan">
        <section class="card workout-form-card">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold mb-1">Add a workout plan</h2>
                <p class="text-secondary small mb-4">Set a focus and a schedule that works for you.</p>
                @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
                <form method="post" action="/my-workouts" class="vstack gap-3">
                    @csrf
                    <div><label class="form-label fw-semibold" for="plan_name">Plan Name</label><input class="form-control" id="plan_name" name="plan_name" value="{{ old('plan_name') }}" placeholder="Beginner Strength" maxlength="120" required></div>
                    <div><label class="form-label fw-semibold" for="focus">Focus</label><input class="form-control" id="focus" name="focus" value="{{ old('focus') }}" placeholder="Full body strength" maxlength="80" required></div>
                    <div><label class="form-label fw-semibold" for="schedule">Schedule</label><input class="form-control" id="schedule" name="schedule" value="{{ old('schedule') }}" placeholder="Mon / Wed / Fri" maxlength="100" required></div>
                    <div><label class="form-label fw-semibold" for="duration">Duration</label><input class="form-control" id="duration" name="duration" value="{{ old('duration') }}" placeholder="4 weeks" maxlength="60" required></div>
                    <button class="btn btn-warning fw-bold mt-1" type="submit">Save Workout Plan</button>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection
