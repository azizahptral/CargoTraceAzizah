<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $role = $request->input('role');

        $users = User::query()
            ->when($search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($role, function ($q, $role) {
                $q->where('role', $role);
            })
            ->withCount('shipments')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'role'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => ['required', Rule::in(['admin', 'operator', 'customer'])],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'CREATE_USER',
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'description' => "Admin created new user {$user->name} with role {$user->role}",
        ]);

        return back()->with('success', "User {$user->name} successfully created as {$user->role}!");
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['admin', 'operator', 'customer'])],
        ]);

        // Prevent self-demotion from admin if you are the logged in admin
        if ($user->id === $request->user()->id && $validated['role'] !== 'admin') {
            return back()->with('error', 'You cannot change your own admin role.');
        }

        $oldRole = $user->role;
        $user->update(['role' => $validated['role']]);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'UPDATE_USER_ROLE',
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'description' => "Role for {$user->name} changed from {$oldRole} to {$user->role}",
        ]);

        return back()->with('success', "Role for {$user->name} updated to {$validated['role']}.");
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $userName = $user->name;
        $user->delete();

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'DELETE_USER',
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'description' => "Admin deleted user {$userName}",
        ]);

        return back()->with('success', "User {$userName} has been removed.");
    }
}
