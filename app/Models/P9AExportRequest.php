<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class P9AExportRequest extends Model
{
    /**
     * Explicit table name to avoid incorrect automatic naming.
     */
    protected $table = 'p9a_export_requests';

    public const STATUS_QUEUED = 'queued';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_FAILED = 'failed';

    public const TYPE_P9A_ZIP = 'p9a_zip';

    public const TYPE_P9A_COMBINED = 'p9a_combined';

    public const TYPE_EMPLOYER_CSV = 'employer_annual_csv';

    public const TYPE_EMPLOYER_PDF = 'employer_annual_pdf';

    protected $fillable = [
        'user_id',
        'company_id',
        'year',
        'export_type',
        'status',
        'total_employees',
        'processed_employees',
        'failed_employees',
        'warnings_count',
        'file_path',
        'file_name',
        'error_message',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'company_id' => 'integer',
            'year' => 'integer',
            'total_employees' => 'integer',
            'processed_employees' => 'integer',
            'failed_employees' => 'integer',
            'warnings_count' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function isFinished(): bool
    {
        return in_array(
            $this->status,
            [
                self::STATUS_COMPLETED,
                self::STATUS_FAILED,
            ],
            true
        );
    }

    public function canDownload(): bool
    {
        return $this->status === self::STATUS_COMPLETED
            && filled($this->file_path)
            && filled($this->file_name);
    }
}