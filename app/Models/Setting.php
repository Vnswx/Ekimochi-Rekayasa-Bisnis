<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Ambil nilai setting, dengan fallback bila belum disimpan.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        static $cache = null;

        if ($cache === null) {
            $cache = self::pluck('value', 'key')->toArray();
        }

        return $cache[$key] ?? $default;
    }

    /**
     * Simpan satu nilai setting (insert or update by key).
     */
    public static function set(string $key, ?string $value): void
    {
        self::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
