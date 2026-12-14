<?php

namespace App\Models;

use App\Support\PublicAsset;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'author_id',
        'title',
        'slug',
        'category',
        'excerpt',
        'cover_image_path',
        'content',
        'reading_time_minutes',
        'status',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reading_time_minutes' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at');
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (empty($this->cover_image_path)) {
            return null;
        }

        if (str_starts_with($this->cover_image_path, 'http') || str_starts_with($this->cover_image_path, '/')) {
            return asset(ltrim($this->cover_image_path, '/'));
        }

        if (PublicAsset::path($this->cover_image_path) !== null) {
            return PublicAsset::url($this->cover_image_path);
        }

        return asset('storage/'.$this->cover_image_path);
    }
}
