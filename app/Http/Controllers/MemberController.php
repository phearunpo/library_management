<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $query = Member::query();

        if ($request->filled('search')) {
            $term = mb_strtolower(trim($request->string('search')->toString()));
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(full_name) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(member_code) LIKE ?', ["%{$term}%"]);
            });
        }

        $members = $query->orderBy('member_id')->paginate(10)->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create(): View
    {
        $nextCode = Member::generateNextCode();

        return view('members.create', compact('nextCode'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_code' => ['required', 'string', 'max:30', 'unique:members,member_code'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:members,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'joined_at' => ['nullable', 'date'],
        ]);

        $member = Member::create([
            'member_code' => $validated['member_code'],
            'full_name' => $validated['full_name'],
            'email' => ($validated['email'] ?? null) ?: null,
            'phone' => ($validated['phone'] ?? null) ?: null,
            'address' => ($validated['address'] ?? null) ?: null,
            'joined_at' => ($validated['joined_at'] ?? null) ?: now(),
        ]);

        return redirect()
            ->route('members.index')
            ->with('success', "Member \"{$member->full_name}\" added");
    }

    public function show(Member $member): View
    {
        $member->load(['borrowings' => function ($q) {
            $q->with('book')->orderByDesc('borrow_date');
        }]);

        return view('members.show', compact('member'));
    }

    public function edit(Member $member): View
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'member_code' => ['required', 'string', 'max:30', Rule::unique('members', 'member_code')->ignore($member->member_id, 'member_id')],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('members', 'email')->ignore($member->member_id, 'member_id')],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'joined_at' => ['nullable', 'date'],
        ]);

        $member->update([
            'member_code' => $validated['member_code'],
            'full_name' => $validated['full_name'],
            'email' => ($validated['email'] ?? null) ?: null,
            'phone' => ($validated['phone'] ?? null) ?: null,
            'address' => ($validated['address'] ?? null) ?: null,
            'joined_at' => ($validated['joined_at'] ?? null) ?: $member->joined_at,
        ]);

        return redirect()
            ->route('members.index')
            ->with('success', "Member \"{$member->full_name}\" updated");
    }

    public function destroy(Member $member): RedirectResponse
    {
        $name = $member->full_name;
        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', "Member \"{$name}\" deleted");
    }
}
