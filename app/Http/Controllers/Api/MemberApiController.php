<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Plan;
use Illuminate\Http\JsonResponse;

class MemberApiController extends Controller
{
    /**
     * GET /api/members
     * Public endpoint returning all members with their plan.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => Member::with('plan')->get(),
        ]);
    }

    /**
     * GET /api/members/{member}
     */
    public function show(Member $member): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $member->load('plan'),
        ]);
    }

    /**
     * GET /api/plans
     * Public endpoint listing active plans (useful for a landing page pricing table).
     */
    public function plans(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => Plan::where('is_active', true)->get(),
        ]);
    }

    /**
     * GET /api/stats
     * Public aggregate statistics.
     */
    public function stats(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'total_members'  => Member::count(),
                'active_members' => Member::where('status', 'active')->count(),
                'total_plans'    => Plan::where('is_active', true)->count(),
            ],
        ]);
    }
}
