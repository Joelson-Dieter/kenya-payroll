<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class P10ReturnRevision extends Model
{
    protected $fillable = [
        'statutory_return_id',
        'revision_number',
        'return_type',
        'status',
        'employer_pin',
        'entity_type',
        'period_start',
        'period_end',
        'supersedes_revision_id',
        'submission_reference',
        'submitted_at',
        'amendment_reason',
        'declarations',
        'summary_snapshot',
        'generated_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'revision_number' => 'integer',
            'period_start' => 'date',
            'period_end' => 'date',
            'submitted_at' => 'datetime',
            'generated_at' => 'datetime',
            'declarations' => 'array',
            'summary_snapshot' => 'array',
        ];
    }

    public function statutoryReturn(): BelongsTo
    {
        return $this->belongsTo(StatutoryReturn::class);
    }

    public function employeeDetails(): HasMany
    {
        return $this->hasMany(P10EmployeeDetail::class);
    }

    public function lumpSumPayments(): HasMany
    {
        return $this->hasMany(P10LumpSumPayment::class);
    }

    public function fringeBenefits(): HasMany
    {
        return $this->hasMany(P10FringeBenefit::class);
    }

    public function supersedes(): BelongsTo
    {
        return $this->belongsTo(
            self::class,
            'supersedes_revision_id'
        );
    }

    public function supersededBy(): HasMany
    {
        return $this->hasMany(
            self::class,
            'supersedes_revision_id'
        );
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeOriginal($query)
    {
        return $query->where('return_type', 'original');
    }

    public function scopeAmended($query)
    {
        return $query->where('return_type', 'amended');
    }

    public function scopeLatestFirst($query)
    {
        return $query->orderByDesc('revision_number');
    }
}
