<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        abort_unless(in_array(Auth::user()->role, ['admin', 'staff'], true), 403);

        $members = DB::table('users')
            ->select('id', 'name', 'email', 'phone', 'created_at')
            ->where('role', 'member')
            ->orderBy('name')
            ->get();

        return view('members.index', compact('members'));
    }
}
