<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Setting Types
    |--------------------------------------------------------------------------
    */

    public const TYPE_STRING = 'string';

    public const TYPE_INTEGER = 'integer';

    public const TYPE_DECIMAL = 'decimal';

    public const TYPE_BOOLEAN = 'boolean';

    public const TYPE_TEXT = 'text';

    public const TYPE_JSON = 'json';


    /*
    |--------------------------------------------------------------------------
    | Setting Categories
    |--------------------------------------------------------------------------
    */

    public const CATEGORY_PAYROLL = 'payroll';

    public const CATEGORY_PAYSLIP = 'payslip';

    public const CATEGORY_STATUTORY = 'statutory';

    public const CATEGORY_HR = 'hr';

    public const CATEGORY_NOTIFICATIONS = 'notifications';

    public const CATEGORY_SECURITY = 'security';

    public const CATEGORY_SYSTEM = 'system';


    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'company_id',
        'key',
        'value',
        'type',
        'category',
        'description',
    ];


    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'company_id' => 'integer',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }


    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeForCompany(
        Builder $query,
        int $companyId
    ): Builder {
        return $query->where('company_id', $companyId);
    }

    public function scopeCategory(
        Builder $query,
        string $category
    ): Builder {
        return $query->where('category', $category);
    }

    public function scopeKey(
        Builder $query,
        string $key
    ): Builder {
        return $query->where('key', $key);
    }


    /*
    |--------------------------------------------------------------------------
    | Typed Value
    |--------------------------------------------------------------------------
    |
    | Database values are stored as strings. This accessor converts them
    | back into their appropriate PHP type.
    |
    */

    public function getTypedValueAttribute(): mixed
    {
        return match ($this->type) {
            self::TYPE_BOOLEAN => filter_var(
                $this->value,
                FILTER_VALIDATE_BOOLEAN
            ),

            self::TYPE_INTEGER => (int) $this->value,

            self::TYPE_DECIMAL => (float) $this->value,

            self::TYPE_JSON => $this->decodeJsonValue(),

            default => $this->value,
        };
    }


    /*
    |--------------------------------------------------------------------------
    | JSON Decoder
    |--------------------------------------------------------------------------
    */

    protected function decodeJsonValue(): mixed
    {
        if ($this->value === null || $this->value === '') {
            return null;
        }

        $decoded = json_decode($this->value, true);

        return json_last_error() === JSON_ERROR_NONE
            ? $decoded
            : null;
    }


    /*
    |--------------------------------------------------------------------------
    | Get Setting
    |--------------------------------------------------------------------------
    */

    public static function getValue(
        int $companyId,
        string $key,
        mixed $default = null
    ): mixed {
        $setting = static::query()
            ->forCompany($companyId)
            ->where('key', $key)
            ->first();

        if (! $setting) {
            return $default;
        }

        return $setting->typed_value;
    }


    /*
    |--------------------------------------------------------------------------
    | Save Setting
    |--------------------------------------------------------------------------
    */

    public static function setValue(
        int $companyId,
        string $key,
        mixed $value,
        string $type = self::TYPE_STRING,
        string $category = self::CATEGORY_SYSTEM,
        ?string $description = null
    ): self {
        $storedValue = match ($type) {
            self::TYPE_BOOLEAN => $value ? '1' : '0',

            self::TYPE_INTEGER => (string) ((int) $value),

            self::TYPE_DECIMAL => (string) ((float) $value),

            self::TYPE_JSON => json_encode(
                $value,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            ),

            default => $value !== null
                ? (string) $value
                : null,
        };

        return static::updateOrCreate(
            [
                'company_id' => $companyId,
                'key' => $key,
            ],
            [
                'value' => $storedValue,
                'type' => $type,
                'category' => $category,
                'description' => $description,
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Check Whether Setting Exists
    |--------------------------------------------------------------------------
    */

    public static function has(
        int $companyId,
        string $key
    ): bool {
        return static::query()
            ->forCompany($companyId)
            ->where('key', $key)
            ->exists();
    }


    /*
    |--------------------------------------------------------------------------
    | Delete Setting
    |--------------------------------------------------------------------------
    */

    public static function forget(
        int $companyId,
        string $key
    ): bool {
        return (bool) static::query()
            ->forCompany($companyId)
            ->where('key', $key)
            ->delete();
    }


    /*
    |--------------------------------------------------------------------------
    | Category Label
    |--------------------------------------------------------------------------
    */

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            self::CATEGORY_PAYROLL =>
                'Payroll',

            self::CATEGORY_PAYSLIP =>
                'Payslips',

            self::CATEGORY_STATUTORY =>
                'Statutory',

            self::CATEGORY_HR =>
                'Human Resources',

            self::CATEGORY_NOTIFICATIONS =>
                'Notifications',

            self::CATEGORY_SECURITY =>
                'Security',

            self::CATEGORY_SYSTEM =>
                'System',

            default =>
                ucwords(
                    str_replace(
                        ['_', '-'],
                        ' ',
                        $this->category ?? 'general'
                    )
                ),
        };
    }


    /*
    |--------------------------------------------------------------------------
    | Type Label
    |--------------------------------------------------------------------------
    */

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_BOOLEAN =>
                'Yes / No',

            self::TYPE_INTEGER =>
                'Number',

            self::TYPE_DECIMAL =>
                'Decimal',

            self::TYPE_JSON =>
                'Structured Data',

            self::TYPE_TEXT =>
                'Long Text',

            default =>
                'Text',
        };
    }


    /*
    |--------------------------------------------------------------------------
    | Human-Readable Setting Label
    |--------------------------------------------------------------------------
    */

    public function getLabelAttribute(): string
    {
        return ucwords(
            str_replace(
                ['_', '-'],
                ' ',
                $this->key
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Convenience Helpers
    |--------------------------------------------------------------------------
    */

    public function isBoolean(): bool
    {
        return $this->type === self::TYPE_BOOLEAN;
    }

    public function isNumeric(): bool
    {
        return in_array(
            $this->type,
            [
                self::TYPE_INTEGER,
                self::TYPE_DECIMAL,
            ],
            true
        );
    }

    public function isText(): bool
    {
        return in_array(
            $this->type,
            [
                self::TYPE_STRING,
                self::TYPE_TEXT,
            ],
            true
        );
    }

    public function isJson(): bool
    {
        return $this->type === self::TYPE_JSON;
    }
}
