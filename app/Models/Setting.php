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

    // Helper function to get setting value easily
    public static function get(string $key, $default = null)
    {
        return cache()->rememberForever(
            "setting-{$key}",
            fn () => static::where('key', $key)->first()?->value ?? $default
        );
    }
}
