<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'company_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'last_activity_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Company that owns this user account.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Roles assigned to the user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)
            ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Role & Permission Checks
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether the user has one or more roles.
     */
    public function hasRole(string|array $roles): bool
    {
        $roles = is_array($roles)
            ? $roles
            : [$roles];

        return $this->roles()
            ->whereIn('slug', $roles)
            ->where('roles.is_active', true)
            ->exists();
    }

    /**
     * Determine whether the user has a specific permission.
     */
    public function hasPermission(string $permission): bool
    {
        return $this->roles()
            ->where('roles.is_active', true)
            ->whereHas('permissions', function ($query) use ($permission) {
                $query
                    ->where('slug', $permission)
                    ->where('permissions.is_active', true);
            })
            ->exists();
    }

    /**
     * Determine whether the user has at least one
     * permission from the supplied list.
     */
    public function hasAnyPermission(array $permissions): bool
    {
        if (empty($permissions)) {
            return false;
        }

        return $this->roles()
            ->where('roles.is_active', true)
            ->whereHas('permissions', function ($query) use ($permissions) {
                $query
                    ->whereIn('slug', $permissions)
                    ->where('permissions.is_active', true);
            })
            ->exists();
    }

    /**
     * Determine whether the user has all supplied permissions.
     */
    public function hasAllPermissions(array $permissions): bool
    {
        if (empty($permissions)) {
            return true;
        }

        foreach ($permissions as $permission) {
            if (! $this->hasPermission($permission)) {
                return false;
            }
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Administrator Checks
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether the user is a system Super Administrator.
     */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super-admin');
    }

    /**
     * Determine whether the user is a Company Administrator.
     */
    public function isCompanyAdmin(): bool
    {
        return $this->hasRole('company-admin');
    }

    /**
     * Determine whether the user has administrative access.
     */
    public function isAdministrator(): bool
    {
        return $this->hasAnyRole([
            'super-admin',
            'company-admin',
        ]);
    }

    /**
     * Determine whether the user has at least one of the
     * supplied roles.
     */
    public function hasAnyRole(array $roles): bool
    {
        if (empty($roles)) {
            return false;
        }

        return $this->roles()
            ->whereIn('slug', $roles)
            ->where('roles.is_active', true)
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | Account Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether the user's email has been verified.
     *
     * This is intentionally separate from account status.
     * Email verification does not mean the account is active.
     */
    public function isEmailVerified(): bool
    {
        return $this->email_verified_at !== null;
    }

    /**
     * Determine whether the account has never logged in.
     */
    public function hasNeverLoggedIn(): bool
    {
        return $this->last_login_at === null;
    }

    /**
     * Get a human-readable last-login value.
     */
    public function getLastLoginLabelAttribute(): string
    {
        if (! $this->last_login_at) {
            return 'Never';
        }

        return $this->last_login_at->diffForHumans();
    }

    /**
     * Get the user's primary role.
     *
     * This is useful for compact tables and profile displays.
     */
    public function getPrimaryRoleAttribute(): ?Role
    {
        return $this->roles->first();
    }

    /**
     * Get a comma-separated list of role names.
     */
    public function getRoleNamesAttribute(): string
    {
        return $this->roles
            ->pluck('name')
            ->filter()
            ->implode(', ');
    }

    /**
     * Get the company display name.
     */
    public function getCompanyNameAttribute(): string
    {
        return $this->company?->display_name
            ?? $this->company?->trading_name
            ?? $this->company?->name
            ?? 'No company assigned';
    }
}