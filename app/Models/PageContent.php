<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PageContent extends Model
{
    protected $fillable = ['key', 'page', 'type', 'value'];

    protected static function cacheKey(string $key): string
    {
        return "page_content:{$key}";
    }

    public static function valueFor(string $key): ?string
    {
        return Cache::rememberForever(static::cacheKey($key), function () use ($key) {
            return static::where('key', $key)->value('value');
        });
    }

    public static function store(string $key, string $page, string $type, ?string $value): self
    {
        $record = static::updateOrCreate(
            ['key' => $key],
            ['page' => $page, 'type' => $type, 'value' => $value]
        );

        Cache::forget(static::cacheKey($key));

        return $record;
    }
}
