<?php

namespace Tests\Feature;

use App\Services\MarketplaceClient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FeaturedPropertiesTest extends TestCase
{
    use RefreshDatabase;

    private const API = 'https://marketplace.test/api';

    protected function setUp(): void
    {
        parent::setUp();
        config(['terra.marketplace_api.url' => self::API, 'cache.default' => 'array']);
        Cache::flush();
    }

    private function sample(array $overrides = []): array
    {
        return array_merge([
            'id' => 42,
            'title' => '4-bedroom villa in Kibagabaga',
            'url' => 'https://marketplace.test/properties/42',
            'image' => 'https://cdn.test/42.jpg',
            'purpose' => 'sale',
            'type' => 'house',
            'location' => 'Kibagabaga, Gasabo',
            'price' => 250000000,
            'currency' => 'RWF',
            'bedrooms' => 4,
            'bathrooms' => 3,
            'area_sqm' => 420,
            'is_verified' => true,
        ], $overrides);
    }

    public function test_home_shows_featured_properties_from_the_api(): void
    {
        Http::fake([self::API.'/featured-properties*' => Http::response(['data' => [
            $this->sample(),
            $this->sample(['title' => 'Furnished apartment in Kacyiru', 'purpose' => 'rent', 'price' => 800000, 'url' => 'https://marketplace.test/properties/7']),
        ]])]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Featured properties')
            ->assertSee('4-bedroom villa in Kibagabaga')
            ->assertSee('RWF 250,000,000')
            ->assertSee('Furnished apartment in Kacyiru')
            ->assertSee('/ month');

        Http::assertSent(fn ($request) => str_starts_with($request->url(), self::API.'/featured-properties')
            && $request['limit'] == config('terra.marketplace_api.limit'));
    }

    public function test_section_is_hidden_when_api_is_not_configured(): void
    {
        config(['terra.marketplace_api.url' => null]);
        Http::fake();

        $this->get('/')->assertOk()->assertDontSee('Featured properties');
        Http::assertNothingSent();
    }

    public function test_section_is_hidden_when_api_fails_and_nothing_is_cached(): void
    {
        Http::fake([self::API.'/*' => Http::response('Server error', 500)]);

        $this->get('/')->assertOk()->assertDontSee('Featured properties');
    }

    public function test_last_good_result_is_served_when_api_goes_down(): void
    {
        Http::fake([self::API.'/*' => Http::sequence()
            ->push(['data' => [$this->sample()]])
            ->push('Server error', 500)]);

        $client = app(MarketplaceClient::class);
        $this->assertCount(1, $client->featuredProperties());

        Cache::forget(MarketplaceClient::CACHE_KEY); // simulate cache expiry

        $this->assertSame('4-bedroom villa in Kibagabaga', $client->featuredProperties()[0]['title']);
    }

    public function test_unsafe_or_incomplete_items_are_dropped(): void
    {
        Http::fake([self::API.'/*' => Http::response(['data' => [
            $this->sample(['url' => 'javascript:alert(1)']),
            $this->sample(['title' => '']),
            $this->sample(['image' => "https://cdn.test/a.jpg');background:url('x"]),
            'not-an-object',
        ]])]);

        $items = app(MarketplaceClient::class)->featuredProperties();

        $this->assertCount(1, $items);
        $this->assertStringNotContainsString("'", $items[0]['image']);
        $this->assertStringNotContainsString('(', $items[0]['image']);
    }
}
