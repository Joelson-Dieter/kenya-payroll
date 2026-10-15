<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RoleController extends Controller
{
    /**
     * Display a listing of roles.
     */
    public function index(Request $request): View
    {
        $query = Role::query()
            ->withCount([
                'users',
                'permissions',
            ]);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            if ($request->type === 'system') {
                $query->where('is_system', true);
            }

            if ($request->type === 'custom') {
                $query->where('is_system', false);
            }
        }

        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->status === 'active'
            );
        }

        $roles = $query
            ->orderByDesc('is_system')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $totalRoles = Role::count();

        $activeRoles = Role::where('is_active', true)
            ->count();

        $systemRoles = Role::where('is_system', true)
            ->count();

        $customRoles = Role::where('is_system', false)
            ->count();

        return view('roles.index', compact(
            'roles',
            'totalRoles',
            'activeRoles',
            'systemRoles',
            'customRoles',
        ));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create(): View
    {
        $permissions = Permission::query()
            ->active()
            ->orderBy('module')
            ->orderBy('name')
            ->get();

        $permissionGroups = $permissions->groupBy('module');

        return view('roles.create', compact(
            'permissions',
            'permissionGroups',
        ));
    }

    /**
     * Store a newly created role.
     */
    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $permissions = $validated['permissions'] ?? [];

        unset($validated['permissions']);

        if (blank($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $validated['is_system'] = false;

        $role = DB::transaction(function () use ($validated, $permissions) {
            $role = Role::create($validated);

            $role->permissions()->sync($permissions);

            return $role;
        });

        return redirect()
            ->route('roles.show', $role)
            ->with('success', 'Role created successfully.');
    }

    /**
     * Display the specified role.
     */
    public function show(Role $role): View
    {
        $role->load([
            'permissions',
        ]);

        $role->loadCount([
            'users',
            'permissions',
        ]);

        $users = $role->users()
            ->with('company')
            ->latest('users.id')
            ->paginate(10, ['users.*'], 'users_page');

        $permissionGroups = $role->permissions
            ->groupBy('module');

        return view('roles.show', compact(
            'role',
            'users',
            'permissionGroups',
        ));
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $role): View
    {
        $role->load('permissions');

        $permissions = Permission::query()
            ->active()
            ->orderBy('module')
            ->orderBy('name')
            ->get();

        $permissionGroups = $permissions->groupBy('module');

        $assignedPermissionIds = $role->permissions
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return view('roles.edit', compact(
            'role',
            'permissions',
            'permissionGroups',
            'assignedPermissionIds',
        ));
    }

    /**
     * Update the specified role.
     */
    public function update(
        UpdateRoleRequest $request,
        Role $role
    ): RedirectResponse {
        $validated = $request->validated();

        $permissions = $validated['permissions'] ?? [];

        unset($validated['permissions']);

        /*
         * System role slugs should remain stable.
         *
         * This prevents seeded roles such as
         * super-admin from being accidentally renamed
         * into an unusable permission identity.
         */
        if ($role->isSystem()) {
            unset($validated['slug']);

            $validated['is_system'] = true;
        } else {
            if (blank($validated['slug'])) {
                $validated['slug'] = Str::slug($validated['name']);
            }

            $validated['is_system'] = false;
        }

        DB::transaction(function () use (
            $role,
            $validated,
            $permissions
        ) {
            $role->update($validated);

            $role->permissions()->sync($permissions);
        });

        return redirect()
            ->route('roles.show', $role)
            ->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified role.
     */
    public function destroy(Role $role): RedirectResponse
    {
        if ($role->isSystem()) {
            return back()
                ->with('error', 'System roles cannot be deleted.');
        }

        if ($role->users()->exists()) {
            return back()
                ->with(
                    'error',
                    'This role is currently assigned to users and cannot be deleted. Reassign those users first.'
                );
        }

        DB::transaction(function () use ($role) {
            $role->permissions()->detach();
            $role->delete();
        });

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }

    /**
     * Activate a role.
     */
    public function activate(Role $role): RedirectResponse
    {
        $role->update([
            'is_active' => true,
        ]);

        return back()
            ->with('success', 'Role activated successfully.');
    }

    /**
     * Deactivate a role.
     */
    public function deactivate(Role $role): RedirectResponse
    {
        if ($role->isSystem()) {
            return back()
                ->with('error', 'System roles cannot be deactivated.');
        }

        if ($role->users()->exists()) {
            return back()
                ->with(
                    'error',
                    'This role is assigned to users. Reassign the users before deactivating the role.'
                );
        }

        $role->update([
            'is_active' => false,
        ]);

        return back()
            ->with('success', 'Role deactivated successfully.');
    }
}