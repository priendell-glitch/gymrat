<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = Auth::user();
        $today = Carbon::today();
        $todayString = $today->toDateString();
        $monthStart = $today->copy()->startOfMonth()->toDateString();
        $monthEnd = $today->copy()->endOfMonth()->toDateString();
        $cards = [];

        if ($user->role === 'admin') {
            $totalMembers = DB::table('users')->where('role', 'member')->count();
            $activeMembers = DB::table('member_memberships')
                ->where('status', 'Active')
                ->whereDate('end_date', '>=', $todayString)
                ->distinct()
                ->count('member_id');
            $totalStaff = DB::table('users')->where('role', 'staff')->count();
            $shopSalesRow = DB::table('shop_sales')
                ->whereBetween('sold_at', [$monthStart, $monthEnd])
                ->selectRaw('COALESCE(SUM(quantity * unit_price), 0) AS total')
                ->first();
            $shopSales = (float) ($shopSalesRow->total ?? 0);

            $cards = [
                ['label' => 'Total Members', 'value' => number_format($totalMembers), 'detail' => 'Registered member accounts'],
                ['label' => 'Active Members', 'value' => number_format($activeMembers), 'detail' => 'Current memberships'],
                ['label' => 'Total Staff', 'value' => number_format($totalStaff), 'detail' => 'Registered staff accounts'],
                ['label' => 'Shop Sales', 'value' => '₱' . number_format($shopSales, 2), 'detail' => 'This month'],
            ];
        } elseif ($user->role === 'staff') {
            $membersToday = DB::table('attendance')
                ->whereDate('attendance_date', $todayString)
                ->where('status', 'Present')
                ->distinct()
                ->count('member_id');
            $checkInsToday = DB::table('attendance')->whereDate('attendance_date', $todayString)->count();
            $paymentsToday = (float) DB::table('payments')
                ->whereDate('payment_date', $todayString)
                ->where('status', 'Paid')
                ->sum('amount');
            $shopOrdersToday = DB::table('shop_sales')->whereDate('sold_at', $todayString)->count();

            $cards = [
                ['label' => 'Members Today', 'value' => number_format($membersToday), 'detail' => 'Members checked in'],
                ['label' => 'Check-ins', 'value' => number_format($checkInsToday), 'detail' => 'Today'],
                ['label' => 'Payments', 'value' => '₱' . number_format($paymentsToday, 2), 'detail' => 'Collected today'],
                ['label' => 'Shop Orders', 'value' => number_format($shopOrdersToday), 'detail' => 'Today'],
            ];
        } else {
            $membership = DB::table('member_memberships as membership')
                ->join('membership_plans as plan', 'plan.id', '=', 'membership.plan_id')
                ->where('membership.member_id', $user->id)
                ->orderByDesc('membership.start_date')
                ->orderByDesc('membership.id')
                ->select('membership.status', 'membership.end_date', 'plan.plan_name')
                ->first();
            $membershipIsActive = $membership !== null
                && $membership->status === 'Active'
                && $membership->end_date >= $todayString;
            $membershipValue = $membershipIsActive
                ? 'Active'
                : ($membership ? ($membership->status === 'Cancelled' ? 'Cancelled' : 'Expired') : 'None');
            $membershipDetail = $membership
                ? $membership->plan_name . ' · ' . ($membershipIsActive ? 'Ends ' . Carbon::parse($membership->end_date)->format('M j, Y') : 'No active plan')
                : 'No membership assigned';
            $attendanceThisMonth = DB::table('attendance')
                ->where('member_id', $user->id)
                ->whereBetween('attendance_date', [$monthStart, $monthEnd])
                ->where('status', 'Present')
                ->distinct()
                ->count('attendance_date');
            $goalProgress = DB::table('fitness_goals')
                ->where('member_id', $user->id)
                ->orderByDesc('created_at')
                ->value('progress_percent');
            $shopOrders = DB::table('shop_sales')
                ->where('member_id', $user->id)
                ->whereBetween('sold_at', [$monthStart, $monthEnd])
                ->count();

            $cards = [
                ['label' => 'Membership', 'value' => $membershipValue, 'detail' => $membershipDetail],
                ['label' => 'Attendance', 'value' => number_format($attendanceThisMonth) . ' days', 'detail' => 'This month'],
                ['label' => 'Fitness Goal', 'value' => number_format((int) ($goalProgress ?? 0)) . '%', 'detail' => $goalProgress === null ? 'Add a goal to begin' : 'Latest goal progress'],
                ['label' => 'Shop Orders', 'value' => number_format($shopOrders), 'detail' => 'This month'],
            ];
        }

        $activities = [];
        $addActivity = static function (array &$items, string $title, string $detail, string $createdAt): void {
            $items[] = [
                'title' => $title,
                'detail' => $detail,
                'time' => Carbon::parse($createdAt)->format('M j, g:i A'),
                'sort_at' => $createdAt,
            ];
        };

        $attendanceQuery = DB::table('attendance as attendance')
            ->join('users as member', 'member.id', '=', 'attendance.member_id')
            ->where('attendance.status', 'Present')
            ->select('member.name', 'attendance.attendance_date', 'attendance.check_in', 'attendance.created_at')
            ->orderByDesc('attendance.created_at');
        if ($user->role === 'member') {
            $attendanceQuery->where('attendance.member_id', $user->id);
        }
        if ($record = $attendanceQuery->first()) {
            $title = $user->role === 'member' ? 'Your check-in recorded' : 'Member check-in recorded';
            $detail = $user->role === 'member'
                ? Carbon::parse($record->attendance_date)->format('M j') . ' · ' . Carbon::parse($record->check_in)->format('g:i A')
                : $record->name . ' · ' . Carbon::parse($record->attendance_date)->format('M j');
            $addActivity($activities, $title, $detail, (string) $record->created_at);
        }

        $paymentQuery = DB::table('payments as payment')
            ->join('users as member', 'member.id', '=', 'payment.member_id')
            ->select('member.name', 'payment.amount', 'payment.status', 'payment.created_at')
            ->orderByDesc('payment.created_at');
        if ($user->role === 'member') {
            $paymentQuery->where('payment.member_id', $user->id);
        }
        if ($record = $paymentQuery->first()) {
            $detail = $user->role === 'member'
                ? '₱' . number_format((float) $record->amount, 2) . ' · ' . $record->status
                : $record->name . ' · ₱' . number_format((float) $record->amount, 2);
            $addActivity($activities, $user->role === 'member' ? 'Payment received' : 'Payment recorded', $detail, (string) $record->created_at);
        }

        if ($user->role === 'member') {
            $workout = DB::table('member_workout_plans as member_plan')
                ->join('workout_plans as workout', 'workout.id', '=', 'member_plan.workout_plan_id')
                ->where('member_plan.member_id', $user->id)
                ->select('workout.plan_name', 'member_plan.assigned_at as created_at')
                ->orderByDesc('member_plan.assigned_at')
                ->first();
        } else {
            $workout = DB::table('workout_plans')
                ->select('plan_name', 'created_at')
                ->orderByDesc('created_at')
                ->first();
        }
        if ($workout) {
            $addActivity($activities, 'Workout plan updated', $workout->plan_name, (string) $workout->created_at);
        }

        $shopQuery = DB::table('shop_sales as sale')
            ->join('shop_products as product', 'product.id', '=', 'sale.product_id')
            ->select('product.product_name', 'sale.quantity', 'sale.created_at')
            ->orderByDesc('sale.created_at');
        if ($user->role === 'member') {
            $shopQuery->where('sale.member_id', $user->id);
        }
        if ($record = $shopQuery->first()) {
            $addActivity($activities, 'Shop order recorded', $record->product_name . ' · Qty ' . $record->quantity, (string) $record->created_at);
        }

        usort($activities, static fn (array $left, array $right): int => strcmp($right['sort_at'], $left['sort_at']));
        $activities = array_slice($activities, 0, 4);
        foreach ($activities as &$activity) {
            unset($activity['sort_at']);
        }
        unset($activity);

        $quickLinks = $user->role === 'member'
            ? [['label' => 'My Workout Plans', 'url' => '/my-workouts'], ['label' => 'Recent Activity', 'url' => '#recent-activity']]
            : [['label' => 'Members', 'url' => '/members'], ['label' => 'Recent Activity', 'url' => '#recent-activity']];

        return view('dashboard', compact('user', 'cards', 'activities', 'quickLinks'));
    }
}
