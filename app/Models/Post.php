<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Post extends Model
{
    public const TYPES = ['blog' => 'Blog', 'news' => 'News'];

    protected $fillable = ['type', 'title', 'slug', 'excerpt', 'body', 'cover_image', 'published_at'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->isPast();
    }

    public function isScheduled(): bool
    {
        return $this->published_at !== null && $this->published_at->isFuture();
    }

    public function statusLabel(): string
    {
        return match (true) {
            $this->isPublished() => 'Published',
            $this->isScheduled() => 'Scheduled',
            default => 'Draft',
        };
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? Str::headline($this->type);
    }

    /** Body split into paragraphs on blank lines (plain text; escaped when rendered). */
    public function paragraphs(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', (string) $this->body))));
    }

    public function readingMinutes(): int
    {
        return max(1, (int) round(str_word_count(strip_tags((string) $this->body)) / 200));
    }

    /** Summary for cards and meta descriptions. */
    public function summary(int $limit = 160): string
    {
        return Str::limit($this->excerpt ?: Str::squish((string) $this->body), $limit);
    }

    public function url(): string
    {
        return route('news.show', $this->slug);
    }

    public function coverUrl(): ?string
    {
        return Media::url($this->cover_image);
    }

    /** A slug unique across posts, ignoring $exceptId (the post being edited). */
    public static function uniqueSlug(string $value, ?int $exceptId = null): string
    {
        $base = Str::slug($value) ?: 'post';
        $slug = $base;

        for ($i = 2; static::where('slug', $slug)->when($exceptId, fn ($q) => $q->whereKeyNot($exceptId))->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
