<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatutoryReturnItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'statutory_return_id',
        'employee_id',
        'payroll_run_item_id',
        'employee_number',
        'employee_name',
        'id_number',
        'gross_pay',
        'taxable_pay',
        'pensionable_pay',
        'employee_amount',
        'employer_amount',
        'total_amount',
        'breakdown',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'gross_pay' => 'decimal:2',
            'taxable_pay' => 'decimal:2',
            'pensionable_pay' => 'decimal:2',
            'employee_amount' => 'decimal:2',
            'employer_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'breakdown' => 'array',
        ];
    }

    public function statutoryReturn(): BelongsTo
    {
        return $this->belongsTo(StatutoryReturn::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function payrollRunItem(): BelongsTo
    {
        return $this->belongsTo(PayrollRunItem::class);
    }
}
