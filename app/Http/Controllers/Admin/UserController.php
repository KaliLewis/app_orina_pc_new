<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display all administrative users.
     */
    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            ->with('roles')
            ->latest()
            ->paginate(20);

        $roles = Role::query()
            ->where('guard_name', 'web')
            ->whereIn('name', ['admin', 'it'])
            ->orderBy('name')
            ->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    /**
     * Store a new user.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $user = User::query()->create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'email_verified_at' => now(),
            ]);

            $user->assignRole($validated['role']);

            return $user;
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', "User {$user->name} created successfully.");
    }

    /**
     * Display one user.
     */
    public function show(User $user): View
    {
        $this->authorize('view', $user);

        $user->load('roles');

        return view('admin.users.show', compact('user'));
    }

    /**
     * Update a user.
     */
    public function update(
        UpdateUserRequest $request,
        User $user
    ): RedirectResponse {
        $this->authorize('update', $user);

        $validated = $request->validated();

        DB::transaction(function () use ($user, $validated): void {
            $attributes = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            /*
             * An empty password means the current password remains unchanged.
             */
            if (! empty($validated['password'])) {
                $attributes['password'] = $validated['password'];
            }

            $user->update($attributes);

            $user->syncRoles([
                $validated['role'],
            ]);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', "User {$user->name} updated successfully.");
    }

    /**
     * Manually verify a user's email address.
     */
    public function verifyEmail(User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        return back()->with('status', "{$user->name}'s email address has been verified.");
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        $name = $user->name;

        DB::transaction(function () use ($user): void {
            $user->syncRoles([]);
            $user->delete();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', "User {$name} deleted successfully.");
    }
}
