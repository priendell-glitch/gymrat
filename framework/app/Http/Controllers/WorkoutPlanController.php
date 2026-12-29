<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WorkoutPlanController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        abort_unless($user->role === 'member', 403);

        $plans = DB::table('member_workout_plans as member_plan')
            ->join('workout_plans as workout', 'workout.id', '=', 'member_plan.workout_plan_id')
            ->where('member_plan.member_id', $user->id)
            ->orderByDesc('member_plan.assigned_at')
            ->select('workout.plan_name', 'workout.target', 'workout.schedule', 'workout.duration', 'member_plan.status', 'member_plan.assigned_at')
            ->get();

        return view('workouts.index', compact('plans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user->role === 'member', 403);

        $data = $request->validate([
            'plan_name' => ['required', 'string', 'max:120'],
            'focus' => ['required', 'string', 'max:80'],
            'schedule' => ['required', 'string', 'max:100'],
            'duration' => ['required', 'string', 'max:60'],
        ]);

        DB::transaction(function () use ($data, $user): void {
            $workoutId = DB::table('workout_plans')->insertGetId([
                'plan_name' => trim($data['plan_name']),
                'target' => trim($data['focus']),
                'schedule' => trim($data['schedule']),
                'duration' => trim($data['duration']),
                'status' => 'Active',
                'created_by' => $user->id,
            ]);

            DB::table('member_workout_plans')->insert([
                'member_id' => $user->id,
                'workout_plan_id' => $workoutId,
                'status' => 'Active',
            ]);
        });

        return redirect('/my-workouts')->with('status', 'Your workout plan was added.');
    }
}
