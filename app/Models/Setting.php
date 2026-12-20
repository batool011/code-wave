<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected $casts = [
        'value' => 'json',
    ];

    /** Loaded once per request. */
    protected static ?array $loaded = null;

    protected static function booted(): void
    {
        static::saved(fn () => static::$loaded = null);
        static::deleted(fn () => static::$loaded = null);
    }

    public static function allValues(): array
    {
        if (static::$loaded === null) {
            try {
                static::$loaded = static::query()->get()
                    ->mapWithKeys(fn (Setting $s) => [$s->key => $s->value])
                    ->all();
            } catch (\Throwable $e) {
                // Table not migrated yet — don't break the page/artisan.
                static::$loaded = [];
            }
        }

        return static::$loaded;
    }

    public static function put(string $key, mixed $value): self
    {
        return static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
