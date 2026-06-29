<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(): View
    {
        return view('dashboard.index', [
            'user' => request()->user(),
            'stats' => [
                'total_users' => \App\Models\User::count(),
                'verified_users' => \App\Models\User::whereNotNull('email_verified_at')->count(),
                'new_users_today' => \App\Models\User::whereDate('created_at', today())->count(),
            ],
        ]);
    }
}