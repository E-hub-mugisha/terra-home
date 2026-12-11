<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = ['title', 'url', 'description', 'thumbnail', 'sort_order', 'is_published', 'is_featured'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'is_featured' => 'boolean', 'sort_order' => 'integer'];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderByDesc('id');
    }

    /**
     * The video for the home page hero: the featured one, else the first
     * published video that can be embedded (YouTube or Vimeo).
     */
    public static function forHero(): ?self
    {
        $videos = static::published()->orderByDesc('is_featured')->ordered()->get();

        return $videos->first(fn (self $video) => $video->is_featured && $video->embedUrl())
            ?? $videos->first(fn (self $video) => $video->embedUrl());
    }

    public function vimeoId(): ?string
    {
        return preg_match('~vimeo\.com/(?:video/)?(\d+)~', $this->url, $m) ? $m[1] : null;
    }

    /** YouTube video id for watch, youtu.be, shorts and embed links; null for other hosts. */
    public function youtubeId(): ?string
    {
        $pattern = '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~';

        return preg_match($pattern, $this->url, $m) ? $m[1] : null;
    }

    /** Player URL for an iframe (lightbox / admin preview); null when the host can't be embedded. */
    public function embedUrl(): ?string
    {
        if ($id = $this->youtubeId()) {
            return "https://www.youtube-nocookie.com/embed/{$id}?rel=0&modestbranding=1&playsinline=1";
        }

        return ($id = $this->vimeoId()) ? "https://player.vimeo.com/video/{$id}?dnt=1" : null;
    }

    /** Muted, looping, chrome-less player for the hero background. */
    public function backgroundEmbedUrl(): ?string
    {
        if ($id = $this->youtubeId()) {
            return "https://www.youtube-nocookie.com/embed/{$id}?".http_build_query([
                'autoplay' => 1, 'mute' => 1, 'loop' => 1, 'playlist' => $id, 'controls' => 0,
                'playsinline' => 1, 'rel' => 0, 'modestbranding' => 1, 'disablekb' => 1,
                'iv_load_policy' => 3, 'fs' => 0, 'enablejsapi' => 1,
            ]);
        }

        return ($id = $this->vimeoId()) ? "https://player.vimeo.com/video/{$id}?background=1&dnt=1" : null;
    }

    /**
     * Large poster for the home video player: the custom thumbnail, else
     * YouTube's HD frame (the page falls back to thumbnailUrl() when a video has none).
     */
    public function posterUrl(): ?string
    {
        if (! $this->thumbnail && ($id = $this->youtubeId())) {
            return "https://img.youtube.com/vi/{$id}/maxresdefault.jpg";
        }

        return $this->thumbnailUrl();
    }

    public function thumbnailUrl(): ?string
    {
        if ($this->thumbnail) {
            return Media::url($this->thumbnail);
        }

        return ($id = $this->youtubeId()) ? "https://img.youtube.com/vi/{$id}/hqdefault.jpg" : null;
    }
}
