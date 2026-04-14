<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Plan;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        // Data passing: Laravel → Vue via Inertia props
        return Inertia::render('Dashboard', [
            'stats' => [
                'total_members'   => Member::count(),
                'active_members'  => Member::where('status', 'active')->count(),
                'expired_members' => Member::where('status', 'expired')->count(),
                'total_plans'     => Plan::where('is_active', true)->count(),
                'monthly_revenue' => Member::with('plan')
                    ->whereMonth('joined_at', now()->month)
                    ->get()
                    ->sum(fn ($m) => $m->plan?->price ?? 0),
            ],
            'recent_members' => Member::with('plan')->latest()->take(5)->get(),
        ]);
    }
}
