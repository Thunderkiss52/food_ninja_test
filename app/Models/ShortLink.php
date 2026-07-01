<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShortLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'original_url',
        'slug',
        'clicks_count',
        'last_visited_at',
    ];

    protected $appends = [
        'short_url',
    ];

    protected function casts(): array
    {
        return [
            'clicks_count' => 'integer',
            'last_visited_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    public function getShortUrlAttribute(): string
    {
        return rtrim(config('app.url'), '/').'/'.$this->slug;
    }
}
