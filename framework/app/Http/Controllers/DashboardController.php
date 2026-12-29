<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = Auth::user();
        $stats = [
            'members' => DB::table('users')->where('role', 'member')->count(),
            'staff' => DB::table('users')->where('role', 'staff')->count(),
            'check_ins' => DB::table('attendance')->whereDate('attendance_date', today())->count(),
            'payments' => DB::table('payments')->where('status', 'Paid')->whereMonth('payment_date', now()->month)->whereYear('payment_date', now()->year)->sum('amount'),
        ];

        $latestWeight = $user->role === 'member'
            ? DB::table('fitness_progress')->where('member_id', $user->id)->orderByDesc('recorded_on')->value('weight_kg')
            : null;

        return view('dashboard', compact('user', 'stats', 'latestWeight'));
    }
}
