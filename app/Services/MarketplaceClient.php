<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Reads featured listings from the marketplace app's JSON API.
 *
 * - Results are cached for `cache_minutes`.
 * - When the API fails, the last successful result is served instead.
 * - Every item is normalised and URLs are restricted to http(s), so the
 *   view never has to trust raw API data.
 */
class MarketplaceClient
{
    public const CACHE_KEY = 'terra.marketplace.featured';
    public const STALE_KEY = 'terra.marketplace.featured.last_good';

    public function enabled(): bool
    {
        return filled(config('terra.marketplace_api.url'));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function featuredProperties(): array
    {
        if (! $this->enabled()) {
            return [];
        }

        $ttl = now()->addMinutes(config('terra.marketplace_api.cache_minutes', 10));

        return Cache::remember(self::CACHE_KEY, $ttl, function () {
            $fresh = $this->fetch();

            if ($fresh === null) {
                // API unavailable: fall back to the last good list (may be empty).
                return Cache::get(self::STALE_KEY, []);
            }

            Cache::forever(self::STALE_KEY, $fresh);

            return $fresh;
        });
    }

    /**
     * @return array<int, array<string, mixed>>|null null when the request failed
     */
    private function fetch(): ?array
    {
        $config = config('terra.marketplace_api');

        try {
            $request = Http::acceptJson()
                ->timeout($config['timeout'] ?? 3)
                ->connectTimeout($config['timeout'] ?? 3);

            if (filled($config['token'] ?? null)) {
                $request = $request->withToken($config['token']);
            }

            $response = $request->get(rtrim($config['url'], '/').'/featured-properties', [
                'limit' => $config['limit'] ?? 6,
            ]);

            if (! $response->successful()) {
                Log::warning('Marketplace API returned '.$response->status());

                return null;
            }

            $items = $response->json('data');

            if (! is_array($items)) {
                Log::warning('Marketplace API response has no "data" array');

                return null;
            }

            return collect($items)
                ->map(fn ($item) => is_array($item) ? $this->normalise($item) : null)
                ->filter()
                ->take($config['limit'] ?? 6)
                ->values()
                ->all();
        } catch (Throwable $e) {
            Log::warning('Marketplace API unreachable: '.$e->getMessage());

            return null;
        }
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>|null
     */
    private function normalise(array $item): ?array
    {
        $title = trim((string) Arr::get($item, 'title', ''));
        $url = $this->safeUrl(Arr::get($item, 'url'));

        if ($title === '' || $url === null) {
            return null; // not displayable
        }

        $purpose = Arr::get($item, 'purpose') === 'rent' ? 'rent' : 'sale';
        $price = Arr::get($item, 'price');

        return [
            'title' => $title,
            'url' => $url,
            'image' => $this->safeUrl(Arr::get($item, 'image')),
            'purpose' => $purpose,
            'type' => $this->text(Arr::get($item, 'type')),
            'location' => $this->text(Arr::get($item, 'location')),
            'price' => is_numeric($price) ? (float) $price : null,
            'currency' => $this->text(Arr::get($item, 'currency')) ?? 'RWF',
            'bedrooms' => $this->int(Arr::get($item, 'bedrooms')),
            'bathrooms' => $this->int(Arr::get($item, 'bathrooms')),
            'area_sqm' => $this->int(Arr::get($item, 'area_sqm')),
            'is_verified' => (bool) Arr::get($item, 'is_verified', false),
        ];
    }

    private function safeUrl(mixed $value): ?string
    {
        if (! is_string($value) || ! filter_var($value, FILTER_VALIDATE_URL)) {
            return null;
        }

        if (! in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true)) {
            return null;
        }

        // Percent-encode characters that could break out of CSS url('...') or attributes.
        return strtr($value, ["'" => '%27', '"' => '%22', '(' => '%28', ')' => '%29', ' ' => '%20', '\\' => '%5C']);
    }

    private function text(mixed $value): ?string
    {
        return is_scalar($value) && trim((string) $value) !== '' ? trim((string) $value) : null;
    }

    private function int(mixed $value): ?int
    {
        return is_numeric($value) && $value > 0 ? (int) $value : null;
    }
}
