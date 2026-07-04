<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $today = $user->tasks()->with('category')
            ->whereDate('due_date', now())
            ->where('is_completed', false)
            ->get();

        $overdue = $user->tasks()->with('category')
            ->where('is_completed', false)
            ->whereDate('due_date', '<', now()->startOfDay())
            ->get();

        $upcoming = $user->tasks()->with('category')
            ->where('is_completed', false)
            ->whereDate('due_date', '>', now())
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        $stats = [
            'total' => $user->tasks()->count(),
            'completed' => $user->tasks()->where('is_completed', true)->count(),
            'pending' => $user->tasks()->where('is_completed', false)->count(),
            'overdue' => $overdue->count(),
        ];

        return view('dashboard', [
            'today' => $today,
            'overdue' => $overdue,
            'upcoming' => $upcoming,
            'stats' => $stats,
        ]);
    }
}
