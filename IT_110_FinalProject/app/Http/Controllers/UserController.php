<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * User Management (Admin only, see routes/web.php).
 *
 * Lets an Admin see every account, add staff accounts, fix a user's
 * name, email or role, and set a new password when someone forgets theirs.
 */
class UserController extends Controller
{
    // List accounts with role counts, search and pagination.
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $users = User::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'total' => User::count(),
            'admins' => User::where('role', User::ROLE_ADMIN)->count(),
            'staff' => User::where('role', User::ROLE_STAFF)->count(),
        ];

        return view('users.index', compact('users', 'counts', 'search'));
    }

    // Show the "add user" form.
    public function create(): View
    {
        return view('users.create');
    }

    // Save a new account created by the Admin.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_STAFF])],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        // "role" is not mass assignable, so it is set explicitly here.
        // The Admin created the account, so the email counts as verified.
        $user = new User([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);
        $user->forceFill([
            'role' => $validated['role'],
            'email_verified_at' => now(),
        ])->save();

        return redirect()->route('users.index')
            ->with('status', "Account for {$user->name} was created.");
    }

    // Show one account and the borrowings it has issued.
    public function show(User $user): View
    {
        $user->loadCount('issuedBorrowings');

        $recentBorrowings = $user->issuedBorrowings()
            ->with(['book', 'member'])
            ->latest('borrowed_at')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('users.show', compact('user', 'recentBorrowings'));
    }

    // Show the edit form (account details and password reset).
    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    // Update name, email and role.
    public function update(Request $request, User $user): RedirectResponse
    {
        $isSelf = $user->is($request->user());

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'lowercase', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            // An Admin cannot change their own role, so the system always keeps an Admin.
            'role' => [Rule::excludeIf($isSelf), 'required', Rule::in([User::ROLE_ADMIN, User::ROLE_STAFF])],
        ]);

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if (! $isSelf) {
            $user->forceFill(['role' => $validated['role']]);
        }

        $user->save();

        return redirect()->route('users.index')
            ->with('status', "{$user->name}'s account was updated.");
    }

    // Set a new password, for users who forgot theirs.
    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        // The model hashes the password. A new remember token signs the user
        // out of any device where they ticked "Remember me".
        $user->forceFill([
            'password' => $validated['password'],
            'remember_token' => Str::random(60),
        ])->save();

        return redirect()->route('users.edit', $user)
            ->with('status', "A new password was set for {$user->name}. Give it to them so they can log in.");
    }

    // Delete an account. Borrowings it issued are kept (issued_by becomes empty).
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot delete your own account here.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('status', "{$user->name}'s account was deleted.");
    }
}
