<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContentTest extends TestCase
{
    use RefreshDatabase;

    private function makePost(array $attrs = []): Post
    {
        $title = $attrs['title'] ?? 'Kigali market update';

        return Post::create($attrs + [
            'type' => 'news', 'title' => $title, 'slug' => Post::uniqueSlug($title),
            'body' => "First paragraph.\n\nSecond <b>paragraph</b>.", 'published_at' => now()->subDay(),
        ]);
    }

    public function test_home_hero_plays_the_featured_video(): void
    {
        Video::create(['title' => 'Older tour', 'url' => 'https://youtu.be/aaaaaaaaaaa', 'sort_order' => 1]);
        Video::create(['title' => 'Our story', 'url' => 'https://www.youtube.com/watch?v=bbbbbbbbbbb', 'sort_order' => 5, 'is_featured' => true]);
        Video::create(['title' => 'Hidden one', 'url' => 'https://youtu.be/ccccccccccc', 'is_published' => false]);

        $this->get('/')->assertOk()
            ->assertSee('data-hero-video="https://www.youtube-nocookie.com/embed/bbbbbbbbbbb?', false)
            ->assertSee('mute=1', false)
            ->assertSee('Watch the film')
            ->assertSee('See Terra in action')
            ->assertSee('Older tour')
            ->assertDontSee('Hidden one');
    }

    public function test_hero_falls_back_to_first_embeddable_video_and_hides_without_videos(): void
    {
        $this->get('/')->assertOk()->assertDontSee('data-hero-video', false)->assertDontSee('See Terra in action');

        Video::create(['title' => 'External', 'url' => 'https://example.com/clip.mp4', 'sort_order' => 0]);
        Video::create(['title' => 'Vimeo tour', 'url' => 'https://vimeo.com/76979871', 'sort_order' => 1]);

        $this->get('/')->assertSee('https://player.vimeo.com/video/76979871?background=1', false);
    }

    public function test_only_one_video_can_be_featured(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $first = Video::create(['title' => 'A', 'url' => 'https://youtu.be/aaaaaaaaaaa', 'is_featured' => true]);

        $this->post('/admin/videos', ['title' => 'B', 'url' => 'https://youtu.be/bbbbbbbbbbb', 'is_published' => '1', 'is_featured' => '1']);

        $this->assertFalse($first->fresh()->is_featured);
        $this->assertTrue(Video::where('title', 'B')->first()->is_featured);
    }

    public function test_home_shows_latest_published_posts(): void
    {
        $this->makePost(['title' => 'Live article']);
        $this->makePost(['title' => 'Draft article', 'published_at' => null]);
        $this->makePost(['title' => 'Future article', 'published_at' => now()->addWeek()]);

        $this->get('/')->assertSee('Latest from Terra')->assertSee('Live article')
            ->assertDontSee('Draft article')->assertDontSee('Future article');
    }

    public function test_news_index_lists_and_filters_published_posts(): void
    {
        $this->makePost(['title' => 'Company news', 'type' => 'news']);
        $this->makePost(['title' => 'Buying guide', 'type' => 'blog']);
        $this->makePost(['title' => 'Unfinished', 'published_at' => null]);

        $this->get('/news')->assertOk()->assertSee('Company news')->assertSee('Buying guide')->assertDontSee('Unfinished');
        $this->get('/news?type=blog')->assertOk()->assertSee('Buying guide')->assertDontSee('Company news');
    }

    public function test_article_page_renders_paragraphs_safely(): void
    {
        $post = $this->makePost();

        $this->get('/news/'.$post->slug)->assertOk()
            ->assertSee('<p>First paragraph.</p>', false)
            ->assertSee('Second &lt;b&gt;paragraph&lt;/b&gt;.', false)
            ->assertSee('property="og:title"', false)
            ->assertDontSee('Preview:');
    }

    public function test_drafts_are_hidden_from_public_but_previewable_by_admins(): void
    {
        $draft = $this->makePost(['title' => 'Secret draft', 'published_at' => null]);

        $this->get('/news/'.$draft->slug)->assertNotFound();
        $this->actingAs(User::factory()->create())->get('/news/'.$draft->slug)->assertNotFound();
        $this->actingAs(User::factory()->admin()->create())->get('/news/'.$draft->slug)
            ->assertOk()->assertSee('Preview:')->assertSee('noindex', false);
    }

    public function test_videos_page_lists_published_videos(): void
    {
        Video::create(['title' => 'Villa tour', 'url' => 'https://youtu.be/aaaaaaaaaaa']);
        Video::create(['title' => 'Not ready', 'url' => 'https://youtu.be/bbbbbbbbbbb', 'is_published' => false]);
        Video::create(['title' => 'External clip', 'url' => 'https://example.com/clip']);

        $this->get('/videos')->assertOk()
            ->assertSee('Villa tour')
            ->assertSee('data-video-src="https://www.youtube-nocookie.com/embed/aaaaaaaaaaa', false)
            ->assertSee('href="https://example.com/clip"', false)
            ->assertDontSee('Not ready');
    }

    public function test_nav_links_to_news(): void
    {
        $this->get('/')->assertSee('href="'.route('news.index').'"', false);
    }

    public function test_home_video_section_plays_inline_with_a_playlist(): void
    {
        Video::create(['title' => 'Villa tour', 'url' => 'https://youtu.be/aaaaaaaaaaa', 'description' => 'Four bedrooms in Kibagabaga.', 'sort_order' => 1]);
        Video::create(['title' => 'Our story', 'url' => 'https://www.youtube.com/watch?v=bbbbbbbbbbb', 'sort_order' => 5, 'is_featured' => true]);
        Video::create(['title' => 'Partner clip', 'url' => 'https://example.com/clip', 'sort_order' => 2]);
        Video::create(['title' => 'Draft video', 'url' => 'https://youtu.be/ccccccccccc', 'is_published' => false]);

        $this->get('/')->assertOk()
            ->assertSee('data-video-showcase', false)
            ->assertSee('See Terra in action')
            // The featured video loads in the player first, ready to autoplay inline on click.
            ->assertSeeInOrder(['data-showcase-title>Our story', 'Playlist', 'Our story', 'Villa tour', 'Partner clip'], false)
            ->assertSee('data-src="https://www.youtube-nocookie.com/embed/bbbbbbbbbbb?rel=0&amp;modestbranding=1&amp;playsinline=1&amp;autoplay=1"', false)
            ->assertSee('https://img.youtube.com/vi/bbbbbbbbbbb/maxresdefault.jpg', false)
            // Links that can't be embedded open on their own site.
            ->assertSee('Opens on example.com')
            ->assertDontSee('Draft video');
    }

    public function test_home_video_section_with_one_video_has_no_playlist(): void
    {
        Video::create(['title' => 'Only film', 'url' => 'https://vimeo.com/76979871']);

        $this->get('/')->assertOk()
            ->assertSee('showcase-grid is-single', false)
            ->assertSee('https://player.vimeo.com/video/76979871?dnt=1&amp;autoplay=1', false)
            ->assertDontSee('Playlist');
    }

    public function test_district_photo_credits_live_on_their_own_page(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('images/districts/gasabo.jpg', false)
            ->assertDontSee('Photos via Wikimedia Commons')
            ->assertSee(route('credits'), false);

        $this->get('/credits')->assertOk()
            ->assertSee('Photo credits')
            ->assertSee('Emmanuel Kwizera')
            ->assertSee('https://creativecommons.org/licenses/by-sa/4.0/', false)
            ->assertSee('https://creativecommons.org/licenses/by/4.0/', false);
    }

    public function test_pages_use_the_terra_logo_as_favicon(): void
    {
        $this->assertGreaterThan(0, filesize(public_path('favicon.ico')));

        foreach (['/', '/login'] as $uri) {
            $this->get($uri)->assertOk()
                ->assertSee('href="https://www.terra.rw/front/assets/img/logo/logo.png"', false)
                ->assertSee('href="'.asset('apple-touch-icon.png').'"', false);
        }

        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin')->assertOk()->assertSee('href="https://www.terra.rw/front/assets/img/logo/logo.png"', false);
    }
}
