<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveType extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'code',
        'description',
        'default_entitlement_days',
        'is_paid',
        'requires_documentation',
        'carry_forward_allowed',
        'max_carry_forward_days',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'default_entitlement_days' => 'decimal:2',
            'max_carry_forward_days' => 'decimal:2',
            'is_paid' => 'boolean',
            'requires_documentation' => 'boolean',
            'carry_forward_allowed' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function entitlements(): HasMany
    {
        return $this->hasMany(EmployeeLeaveEntitlement::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(LeaveApplication::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
