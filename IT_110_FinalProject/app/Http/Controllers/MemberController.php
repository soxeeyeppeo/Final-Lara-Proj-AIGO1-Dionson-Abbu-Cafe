<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $members = Member::query()
            ->withCount(['borrowings as active_loans' => fn ($q) => $q->where('status', 'borrowed')])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('member_no', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['active', 'suspended']), fn ($q) => $q->where('status', $status))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_no' => 'required|string|max:20|unique:members,member_no',
            'name'      => 'required|string|max:255',
            'email'     => 'nullable|email|max:255|unique:members,email',
            'phone'     => 'nullable|string|max:30',
            'address'   => 'nullable|string|max:500',
            'status'    => 'required|in:active,suspended',
            'joined_at' => 'required|date|before_or_equal:today',
        ]);

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member added successfully.');
    }

    public function show(Member $member)
    {
        $borrowings = $member->borrowings()
            ->with('book')
            ->latest('borrowed_at')
            ->get();

        return view('members.show', compact('member', 'borrowings'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'member_no' => ['required', 'string', 'max:20', Rule::unique('members', 'member_no')->ignore($member->id)],
            'name'      => 'required|string|max:255',
            'email'     => ['nullable', 'email', 'max:255', Rule::unique('members', 'email')->ignore($member->id)],
            'phone'     => 'nullable|string|max:30',
            'address'   => 'nullable|string|max:500',
            'status'    => 'required|in:active,suspended',
            'joined_at' => 'required|date|before_or_equal:today',
        ]);

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        // Only Admin can delete records
        abort_unless(auth()->user()->hasRole('admin'), 403, 'Only an Admin can delete records.');

        // A member with borrowing history cannot be deleted (keeps the records intact)
        if ($member->borrowings()->exists()) {
            return redirect()->route('members.index')
                ->with('error', 'Cannot delete this member because they have borrowing records. Suspend them instead.');
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Member deleted successfully.');
    }
}
