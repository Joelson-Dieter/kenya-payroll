<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request): View
    {
        $this->ensureAdministrator();

        $actor = auth()->user();

        $query = User::query()
            ->with([
                'company',
                'roles',
            ]);

        /*
         * Company administrators can only manage users
         * belonging to their own company.
         */
        $this->applyCompanyScope($query, $actor);

        /*
         * Search
         */
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($companyQuery) use ($search) {
                        $companyQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('trading_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('roles', function ($roleQuery) use ($search) {
                        $roleQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        /*
         * Company filter
         */
        if ($request->filled('company_id')) {
            $companyId = $request->integer('company_id');

            /*
             * A company administrator cannot use the filter
             * to access another company.
             */
            if ($actor->isSuperAdmin()) {
                $query->where('company_id', $companyId);
            } else {
                $query->where('company_id', $actor->company_id);
            }
        }

        /*
         * Role filter
         */
        if ($request->filled('role_id')) {
            $roleId = $request->integer('role_id');

            $query->whereHas('roles', function ($roleQuery) use ($roleId) {
                $roleQuery->where('roles.id', $roleId);
            });
        }

        /*
         * Verification/status filter.
         *
         * There is currently no dedicated is_active column
         * on users, so verification status is used here.
         */
        if ($request->filled('status')) {
            if ($request->input('status') === 'active') {
                $query->whereNotNull('email_verified_at');
            }

            if ($request->input('status') === 'unverified') {
                $query->whereNull('email_verified_at');
            }
        }

        $users = $query
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        /*
         * Companies available to the current administrator.
         */
        $companiesQuery = Company::query()
            ->active()
            ->orderBy('name');

        if (! $actor->isSuperAdmin()) {
            $companiesQuery->where('id', $actor->company_id);
        }

        $companies = $companiesQuery->get([
            'id',
            'name',
            'trading_name',
        ]);

        /*
         * Active roles.
         */
        $roles = Role::query()
            ->active()
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'slug',
            ]);

        /*
         * Dashboard statistics.
         */
        $statisticsQuery = User::query();

        $this->applyCompanyScope($statisticsQuery, $actor);

        $totalUsers = (clone $statisticsQuery)->count();

        $verifiedUsers = (clone $statisticsQuery)
            ->whereNotNull('email_verified_at')
            ->count();

        $unverifiedUsers = (clone $statisticsQuery)
            ->whereNull('email_verified_at')
            ->count();

        $administrators = (clone $statisticsQuery)
            ->whereHas('roles', function ($query) {
                $query
                    ->whereIn('slug', [
                        'super-admin',
                        'company-admin',
                    ])
                    ->where('roles.is_active', true);
            })
            ->count();

        return view('users.index', compact(
            'users',
            'companies',
            'roles',
            'totalUsers',
            'verifiedUsers',
            'unverifiedUsers',
            'administrators',
        ));
    }


    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        $this->ensureAdministrator();

        $actor = auth()->user();

        /*
         * Super administrators can create users for any
         * active company.
         *
         * Company administrators can only create users
         * within their own company.
         */
        $companiesQuery = Company::query()
            ->active()
            ->orderBy('name');

        if (! $actor->isSuperAdmin()) {
            $companiesQuery->where('id', $actor->company_id);
        }

        $companies = $companiesQuery->get([
            'id',
            'name',
            'trading_name',
        ]);

        /*
         * Only active roles are available.
         *
         * Company administrators should not be able to
         * create another administrator account.
         */
        $rolesQuery = Role::query()
            ->active()
            ->orderBy('name');

        if (! $actor->isSuperAdmin()) {
            $rolesQuery->whereNotIn('slug', [
                'super-admin',
                'company-admin',
            ]);
        }

        $roles = $rolesQuery->get([
            'id',
            'name',
            'slug',
            'description',
            'is_system',
        ]);

        return view('users.create', compact(
            'companies',
            'roles',
        ));
    }


    /**
     * Store a newly created user.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->ensureAdministrator();

        $actor = auth()->user();

        $validated = $request->validated();

        /*
         * The create Blade currently submits role_id.
         *
         * The controller also supports roles[] so the system
         * can later evolve into multi-role assignment.
         */
        $roles = $validated['roles'] ?? [];

        if (empty($roles) && $request->filled('role_id')) {
            $roles = [
                $request->integer('role_id'),
            ];
        }

        /*
         * Normalize role IDs.
         */
        $roles = collect($roles)
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        unset($validated['roles'], $validated['role_id']);

        /*
         * Company administrators can only create users
         * under their own company.
         */
        if (! $actor->isSuperAdmin()) {
            $validated['company_id'] = $actor->company_id;
        }

        /*
         * Validate the selected company.
         */
        $company = Company::query()
            ->active()
            ->find($validated['company_id'] ?? null);

        if (! $company) {
            return back()
                ->withInput()
                ->with('error', 'The selected company is not available.');
        }

        /*
         * Validate role assignment.
         */
        $roleModels = Role::query()
            ->active()
            ->whereIn('id', $roles)
            ->get();

        if ($roleModels->count() !== count($roles)) {
            return back()
                ->withInput()
                ->with('error', 'One or more selected roles are invalid or inactive.');
        }

        /*
         * Company administrators cannot assign administrator roles.
         */
        if (! $actor->isSuperAdmin()) {
            $restrictedRoleExists = $roleModels->contains(function ($role) {
                return in_array($role->slug, [
                    'super-admin',
                    'company-admin',
                ], true);
            });

            if ($restrictedRoleExists) {
                return back()
                    ->withInput()
                    ->with('error', 'You are not authorized to assign administrator roles.');
            }
        }

        /*
         * Password must be hashed before persistence.
         */
        $validated['password'] = Hash::make($validated['password']);

        $user = DB::transaction(function () use ($validated, $roles) {
            $user = User::create($validated);

            if (! empty($roles)) {
                $user->roles()->sync($roles);
            }

            return $user;
        });

        return redirect()
            ->route('users.show', $user)
            ->with('success', 'User account created successfully.');
    }


    /**
     * Display the specified user.
     */
    public function show(User $user): View
    {
        $this->ensureAdministrator();

        $this->ensureCanManageUser($user);

        $user->load([
            'company',
            'roles.permissions',
        ]);

        $permissionGroups = $user->roles
            ->flatMap(fn ($role) => $role->permissions)
            ->unique('id')
            ->groupBy('module');

        return view('users.show', compact(
            'user',
            'permissionGroups',
        ));
    }


    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        $this->ensureAdministrator();

        $this->ensureCanManageUser($user);

        $actor = auth()->user();

        $user->load('roles');

        /*
         * Companies available to the current administrator.
         */
        $companiesQuery = Company::query()
            ->active()
            ->orderBy('name');

        if (! $actor->isSuperAdmin()) {
            $companiesQuery->where('id', $actor->company_id);
        }

        $companies = $companiesQuery->get([
            'id',
            'name',
            'trading_name',
        ]);

        /*
         * Available roles.
         */
        $rolesQuery = Role::query()
            ->active()
            ->orderBy('name');

        /*
         * Company administrators cannot assign administrator
         * roles while editing users.
         */
        if (! $actor->isSuperAdmin()) {
            $rolesQuery->whereNotIn('slug', [
                'super-admin',
                'company-admin',
            ]);
        }

        /*
         * If editing a Super Administrator as Super Admin,
         * keep the current system role visible.
         */
        $roles = $rolesQuery->get([
            'id',
            'name',
            'slug',
            'description',
            'is_system',
        ]);

        $assignedRoleIds = $user->roles
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return view('users.edit', compact(
            'user',
            'companies',
            'roles',
            'assignedRoleIds',
        ));
    }


    /**
     * Update the specified user.
     */
    public function update(
        UpdateUserRequest $request,
        User $user
    ): RedirectResponse {
        $this->ensureAdministrator();

        $this->ensureCanManageUser($user);

        $actor = auth()->user();

        $validated = $request->validated();

        /*
         * Support both:
         *
         * roles[]
         *
         * and:
         *
         * role_id
         */
        $roles = $validated['roles'] ?? [];

        if (empty($roles) && $request->filled('role_id')) {
            $roles = [
                $request->integer('role_id'),
            ];
        }

        $roles = collect($roles)
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        unset(
            $validated['roles'],
            $validated['role_id']
        );

        /*
         * Company administrators cannot move users between
         * companies.
         */
        if (! $actor->isSuperAdmin()) {
            $validated['company_id'] = $actor->company_id;
        }

        /*
         * Validate company.
         */
        $company = Company::query()
            ->active()
            ->find($validated['company_id'] ?? $user->company_id);

        if (! $company) {
            return back()
                ->withInput()
                ->with('error', 'The selected company is not available.');
        }

        /*
         * Validate roles.
         */
        $roleModels = Role::query()
            ->active()
            ->whereIn('id', $roles)
            ->get();

        if ($roleModels->count() !== count($roles)) {
            return back()
                ->withInput()
                ->with('error', 'One or more selected roles are invalid or inactive.');
        }

        /*
         * Company administrators cannot assign administrator roles.
         */
        if (! $actor->isSuperAdmin()) {
            $restrictedRoleExists = $roleModels->contains(function ($role) {
                return in_array($role->slug, [
                    'super-admin',
                    'company-admin',
                ], true);
            });

            if ($restrictedRoleExists) {
                return back()
                    ->withInput()
                    ->with('error', 'You are not authorized to assign administrator roles.');
            }
        }

        /*
         * Prevent a Super Administrator from accidentally
         * losing the Super Administrator role.
         */
        if (
            $user->hasRole('super-admin')
            && ! in_array(
                $user->roles()
                    ->where('slug', 'super-admin')
                    ->value('roles.id'),
                $roles,
                true
            )
        ) {
            if (! $actor->isSuperAdmin() || $actor->id !== $user->id) {
                /*
                 * Keep the existing Super Administrator role.
                 */
                $superAdminRoleId = $user->roles()
                    ->where('slug', 'super-admin')
                    ->value('roles.id');

                if ($superAdminRoleId) {
                    $roles[] = (int) $superAdminRoleId;
                }
            }
        }

        /*
         * Password is optional during updates.
         */
        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make(
                $validated['password']
            );
        }

        DB::transaction(function () use ($user, $validated, $roles) {
            $user->update($validated);

            $user->roles()->sync($roles);
        });

        return redirect()
            ->route('users.show', $user)
            ->with('success', 'User account updated successfully.');
    }


    /**
     * Remove the specified user.
     */
    public function destroy(User $user): RedirectResponse
    {
        $this->ensureAdministrator();

        $this->ensureCanManageUser($user);

        /*
         * Never allow the currently authenticated user
         * to delete their own account.
         */
        if (auth()->id() === $user->id) {
            return back()
                ->with('error', 'You cannot delete your own account.');
        }

        /*
         * Super Administrator accounts are protected.
         */
        if ($user->hasRole('super-admin')) {
            return back()
                ->with('error', 'Super Administrator accounts cannot be deleted from this screen.');
        }

        /*
         * Company administrators cannot delete another
         * company administrator.
         */
        if (
            ! auth()->user()->isSuperAdmin()
            && $user->hasRole('company-admin')
        ) {
            return back()
                ->with('error', 'You are not authorized to delete a Company Administrator.');
        }

        DB::transaction(function () use ($user) {
            $user->roles()->detach();
            $user->delete();
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'User account removed successfully.');
    }


    /**
     * Verify a user's email/account.
     */
    public function verify(User $user): RedirectResponse
    {
        $this->ensureAdministrator();

        $this->ensureCanManageUser($user);

        if ($user->email_verified_at === null) {
            $user->forceFill([
                'email_verified_at' => now(),
            ])->save();
        }

        return back()
            ->with('success', 'User account verified successfully.');
    }


    /**
     * Remove a user's role assignments.
     */
    public function clearRoles(User $user): RedirectResponse
    {
        $this->ensureAdministrator();

        $this->ensureCanManageUser($user);

        /*
         * Never allow the Super Administrator role to be
         * removed through this action.
         */
        if ($user->hasRole('super-admin')) {
            return back()
                ->with('error', 'Super Administrator role assignments cannot be cleared.');
        }

        /*
         * Company administrators cannot clear another
         * Company Administrator's roles.
         */
        if (
            ! auth()->user()->isSuperAdmin()
            && $user->hasRole('company-admin')
        ) {
            return back()
                ->with('error', 'You are not authorized to clear this administrator\'s roles.');
        }

        $user->roles()->detach();

        return back()
            ->with('success', 'User role assignments cleared.');
    }


    /*
    |--------------------------------------------------------------------------
    | Security Helpers
    |--------------------------------------------------------------------------
    */


    /**
     * Ensure the current user has administrator privileges.
     */
    protected function ensureAdministrator(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->isAdministrator(),
            403,
            'You are not authorized to manage users.'
        );
    }


    /**
     * Ensure the current administrator can manage the target user.
     */
    protected function ensureCanManageUser(User $user): void
    {
        $actor = auth()->user();

        /*
         * Super Administrators can manage users across
         * the entire payroll system.
         */
        if ($actor->isSuperAdmin()) {
            return;
        }

        /*
         * Company administrators are restricted to their
         * own company.
         */
        if (
            $actor->isCompanyAdmin()
            && $actor->company_id
            && (int) $actor->company_id === (int) $user->company_id
        ) {
            return;
        }

        abort(
            403,
            'You are not authorized to manage this user.'
        );
    }


    /**
     * Apply the appropriate company scope to a query.
     */
    protected function applyCompanyScope($query, User $actor): void
    {
        /*
         * Super Administrators can see all companies.
         */
        if ($actor->isSuperAdmin()) {
            return;
        }

        /*
         * Company administrators can only see their
         * own company's users.
         */
        $query->where('company_id', $actor->company_id);
    }
}