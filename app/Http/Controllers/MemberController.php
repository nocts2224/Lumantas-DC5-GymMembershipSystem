<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class MemberController extends Controller
{
    /**
     * Display a paginated, searchable list of members.
     */
    public function index(Request $request): Response
    {
        $search = $request->input('search');

        $members = Member::with('plan')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Members/Index', [
            'members' => $members,
            'filters' => ['search' => $search],
        ]);
    }

    /**
     * Show the create form.
     */
    public function create(): Response
    {
        return Inertia::render('Members/Create', [
            'plans' => Plan::where('is_active', true)->get(),
        ]);
    }

    /**
     * Persist a new member.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'email'         => 'required|email|unique:members,email',
            'phone'         => 'required|string|max:20',
            'date_of_birth' => 'required|date|before:today',
            'gender'        => 'required|in:male,female,other',
            'address'       => 'nullable|string|max:500',
            'plan_id'       => 'required|exists:plans,id',
            'joined_at'     => 'required|date',
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);
        $validated['expires_at'] = \Carbon\Carbon::parse($validated['joined_at'])
            ->addDays($plan->duration_days);
        $validated['status'] = 'active';

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member registered successfully.');
    }

    /**
     * Display a single member.
     */
    public function show(Member $member): Response
    {
        return Inertia::render('Members/Show', [
            'member' => $member->load('plan'),
        ]);
    }

    /**
     * Show the edit form.
     */
    public function edit(Member $member): Response
    {
        return Inertia::render('Members/Edit', [
            'member' => $member,
            'plans'  => Plan::where('is_active', true)->get(),
        ]);
    }

    /**
     * Update an existing member.
     */
    public function update(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'email'         => 'required|email|unique:members,email,' . $member->id,
            'phone'         => 'required|string|max:20',
            'date_of_birth' => 'required|date|before:today',
            'gender'        => 'required|in:male,female,other',
            'address'       => 'nullable|string|max:500',
            'plan_id'       => 'required|exists:plans,id',
            'joined_at'     => 'required|date',
            'status'        => 'required|in:active,expired,suspended',
        ]);

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member updated successfully.');
    }

    /**
     * Delete a member.
     */
    public function destroy(Member $member): RedirectResponse
    {
        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Member removed successfully.');
    }
}
