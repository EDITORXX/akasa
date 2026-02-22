<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display list of users based on current user's role.
     */
    public function index()
    {
        $currentUser = auth()->user();
        
        // Super Admin can see all users (except broker employees)
        if ($currentUser->isSuperAdmin()) {
            $users = User::whereNotIn('role', ['broker']) // Exclude broker role (broker employees are separate)
                ->with('assignedBy')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        } else {
            // Regular Admin can see CRM, Manager, and Support users
            $users = User::whereIn('role', ['crm', 'manager', 'support'])
                ->with('assignedBy')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        }
        
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show form to create user.
     */
    public function create()
    {
        $currentUser = auth()->user();
        $allowedRoles = [];
        
        if ($currentUser->isSuperAdmin()) {
            // Super Admin can create all roles
            $allowedRoles = ['admin', 'manager', 'crm', 'support'];
        } else {
            // Regular Admin can create CRM, Manager, Support
            $allowedRoles = ['crm', 'manager', 'support'];
        }
        
        return view('admin.users.create', compact('allowedRoles'));
    }

    /**
     * Store new user.
     */
    public function store(Request $request)
    {
        $currentUser = auth()->user();
        
        // Determine allowed roles based on current user
        $allowedRoles = $currentUser->isSuperAdmin() 
            ? ['admin', 'manager', 'crm', 'support'] 
            : ['crm', 'manager', 'support'];
        
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'phone_number' => 'required|string|max:20|unique:users',
            'email' => 'nullable|email|max:255|unique:users',
            'pin' => 'required|string|min:4|max:10',
            'role' => ['required', 'in:' . implode(',', $allowedRoles)],
            'is_active' => 'boolean',
        ]);

        User::create([
            'username' => $request->username,
            'phone_number' => $request->phone_number,
            'email' => $request->email,
            'pin' => $request->pin,
            'role' => $request->role,
            'assigned_by' => auth()->id(), // Admin who created this user
            'is_active' => $request->has('is_active') ? $request->is_active : true,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', ucfirst($request->role) . ' user created successfully.');
    }

    /**
     * Edit user.
     */
    public function edit($id)
    {
        $currentUser = auth()->user();
        $user = User::findOrFail($id);
        
        // Super Admin can edit all users (except other Super Admins)
        if ($currentUser->isSuperAdmin()) {
            if ($user->isSuperAdmin() && $user->id !== $currentUser->id) {
                abort(403, 'You cannot edit another Super Admin.');
            }
        } else {
            // Regular Admin can only edit CRM, Manager, Support
            if (!in_array($user->role, ['crm', 'manager', 'support'])) {
                abort(403, 'You do not have permission to edit this user.');
            }
        }
        
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update user.
     */
    public function update(Request $request, $id)
    {
        $currentUser = auth()->user();
        $user = User::findOrFail($id);
        
        // Super Admin can update all users (except other Super Admins)
        if ($currentUser->isSuperAdmin()) {
            if ($user->isSuperAdmin() && $user->id !== $currentUser->id) {
                abort(403, 'You cannot update another Super Admin.');
            }
        } else {
            // Regular Admin can only update CRM, Manager, Support
            if (!in_array($user->role, ['crm', 'manager', 'support'])) {
                abort(403, 'You do not have permission to update this user.');
            }
        }
        
        $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($id)],
            'phone_number' => ['required', 'string', 'max:20', Rule::unique('users')->ignore($id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users')->ignore($id)],
            'pin' => 'required|string|min:4|max:10',
            'is_active' => 'boolean',
            // NOTE: Role cannot be changed after creation
        ]);

        $user->update([
            'username' => $request->username,
            'phone_number' => $request->phone_number,
            'email' => $request->email,
            'pin' => $request->pin,
            'is_active' => $request->has('is_active') ? $request->is_active : $user->is_active,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Delete user.
     */
    public function destroy($id)
    {
        $currentUser = auth()->user();
        $user = User::findOrFail($id);
        
        // Prevent deleting Super Admin
        if ($user->isSuperAdmin()) {
            abort(403, 'Super Admin users cannot be deleted. You can only deactivate them.');
        }
        
        // Super Admin can delete all other users
        if ($currentUser->isSuperAdmin()) {
            // Log activity
            $activityLogService = app(\App\Services\ActivityLogService::class);
            $activityLogService->log(
                'user_deleted',
                "Super Admin deleted user: {$user->username} (Role: {$user->role})",
                'User',
                $user->id,
                $user->toArray(),
                null,
                ['deleted_by' => $currentUser->id, 'deleted_user_role' => $user->role]
            );
            
            $user->delete();
        } else {
            // Regular Admin can only delete CRM, Manager, Support
            if (!in_array($user->role, ['crm', 'manager', 'support'])) {
                abort(403, 'You do not have permission to delete this user.');
            }
            $user->delete();
        }

        return back()->with('success', 'User deleted successfully.');
    }
}

