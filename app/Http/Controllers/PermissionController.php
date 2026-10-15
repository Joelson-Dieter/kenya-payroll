<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermissionController extends Controller
{
    /**
     * Display all available permissions.
     */
    public function index(Request $request): View
    {
        $query = Permission::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%");
            });
        }

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->status === 'active'
            );
        }

        $permissions = $query
            ->orderBy('module')
            ->orderBy('name')
            ->paginate(50)
            ->withQueryString();

        $modules = Permission::query()
            ->whereNotNull('module')
            ->distinct()
            ->orderBy('module')
            ->pluck('module');

        $totalPermissions = Permission::count();

        $activePermissions = Permission::where('is_active', true)
            ->count();

        $modulesCount = Permission::query()
            ->whereNotNull('module')
            ->distinct('module')
            ->count('module');

        return view('permissions.index', compact(
            'permissions',
            'modules',
            'totalPermissions',
            'activePermissions',
            'modulesCount',
        ));
    }

    /**
     * Display a single permission.
     */
    public function show(Permission $permission): View
    {
        $permission->loadCount('roles');

        $roles = $permission->roles()
            ->orderBy('name')
            ->get();

        return view('permissions.show', compact(
            'permission',
            'roles',
        ));
    }
}