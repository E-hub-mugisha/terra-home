<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Partner;
use App\Models\Post;
use App\Models\User;
use App\Models\Video;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
        $this->actingAs($this->admin);
    }

    public function test_user_crud(): void
    {
        $this->post('/admin/users', [
            'name' => 'Jane', 'email' => 'jane@example.com',
            'password' => 'secret-pass', 'password_confirmation' => 'secret-pass', 'is_admin' => '1',
        ])->assertRedirect('/admin/users');

        $jane = User::where('email', 'jane@example.com')->firstOrFail();
        $this->assertTrue($jane->is_admin);
        $this->assertNotNull($jane->email_verified_at);

        $this->put("/admin/users/{$jane->id}", ['name' => 'Jane D', 'email' => 'jane@example.com'])
            ->assertRedirect('/admin/users');
        $this->assertSame('Jane D', $jane->fresh()->name);
        $this->assertFalse($jane->fresh()->is_admin);

        $this->delete("/admin/users/{$jane->id}")->assertRedirect('/admin/users');
        $this->assertModelMissing($jane);
    }

    public function test_admin_cannot_demote_or_delete_themselves(): void
    {
        $this->put("/admin/users/{$this->admin->id}", ['name' => 'Me', 'email' => $this->admin->email]);
        $this->assertTrue($this->admin->fresh()->is_admin);

        $this->delete("/admin/users/{$this->admin->id}")->assertSessionHas('error');
        $this->assertModelExists($this->admin);
    }

    public function test_video_crud(): void
    {
        $this->post('/admin/videos', [
            'title' => 'Tour', 'url' => 'https://youtu.be/dQw4w9WgXcQ', 'is_published' => '1',
        ])->assertRedirect('/admin/videos');

        $video = Video::firstOrFail();
        $this->assertSame('dQw4w9WgXcQ', $video->youtubeId());
        $this->assertStringContainsString('dQw4w9WgXcQ', $video->thumbnailUrl());

        $this->put("/admin/videos/{$video->id}", ['title' => 'Tour 2', 'url' => 'https://example.com/v'])
            ->assertRedirect('/admin/videos');
        $this->assertSame('Tour 2', $video->fresh()->title);
        $this->assertFalse($video->fresh()->is_published);

        $this->post('/admin/videos', ['title' => 'Bad', 'url' => 'not a url'])->assertSessionHasErrors('url');

        $this->delete("/admin/videos/{$video->id}");
        $this->assertModelMissing($video);
    }

    public function test_partner_crud_with_logo_upload(): void
    {
        Storage::fake('public');

        $this->post('/admin/partners', [
            'name' => 'BK', 'url' => 'https://bk.rw', 'is_active' => '1',
            'logo' => UploadedFile::fake()->image('bk.png', 200, 80),
        ])->assertRedirect('/admin/partners');

        $partner = Partner::firstOrFail();
        Storage::disk('public')->assertExists($partner->logo);

        $this->get('/')->assertSee($partner->logoUrl(), false);

        $this->put("/admin/partners/{$partner->id}", ['name' => 'BK', 'remove_logo' => '1', 'is_active' => '1']);
        Storage::disk('public')->assertMissing($partner->logo);
        $this->assertNull($partner->fresh()->logo);

        $this->delete("/admin/partners/{$partner->id}");
        $this->assertModelMissing($partner);
    }

    public function test_svg_logo_upload_is_rejected(): void
    {
        $svg = UploadedFile::fake()->createWithContent('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');

        $this->post('/admin/partners', ['name' => 'X', 'logo' => $svg])->assertSessionHasErrors('logo');
    }

    public function test_post_crud_and_publishing(): void
    {
        $this->post('/admin/posts', [
            'type' => 'news', 'title' => 'Hello Kigali', 'body' => 'Body', 'status' => 'draft',
        ])->assertRedirect('/admin/posts');

        $post = Post::firstOrFail();
        $this->assertSame('hello-kigali', $post->slug);
        $this->assertSame($this->admin->id, $post->user_id);
        $this->assertSame('Draft', $post->statusLabel());

        $this->put("/admin/posts/{$post->id}", [
            'type' => 'news', 'title' => 'Hello Kigali', 'body' => 'Body', 'status' => 'published',
        ]);
        $this->assertSame('Published', $post->fresh()->statusLabel());

        $this->put("/admin/posts/{$post->id}", [
            'type' => 'news', 'title' => 'Hello Kigali', 'body' => 'Body', 'status' => 'published',
            'published_at' => now()->addWeek()->format('Y-m-d\TH:i'),
        ]);
        $this->assertSame('Scheduled', $post->fresh()->statusLabel());

        // A second post with the same title gets a unique slug
        $this->post('/admin/posts', ['type' => 'blog', 'title' => 'Hello Kigali', 'body' => 'x', 'status' => 'draft']);
        $this->assertTrue(Post::where('slug', 'hello-kigali-2')->exists());

        $this->get('/admin/posts?type=news&status=scheduled')->assertSee('Hello Kigali');

        $this->delete("/admin/posts/{$post->id}");
        $this->assertModelMissing($post);
    }

    public function test_faq_crud_drives_public_pages(): void
    {
        $this->post('/admin/faqs', [
            'category' => 'general', 'question' => 'Is Terra free?', 'answer' => 'Browsing is free.',
            'is_active' => '1', 'show_on_home' => '1',
        ])->assertRedirect('/admin/faqs');

        $faq = Faq::firstOrFail();
        $this->get('/')->assertSee('Is Terra free?');
        $this->get('/faq')->assertSee('Browsing is free.');

        $this->put("/admin/faqs/{$faq->id}", [
            'category' => 'general', 'question' => 'Is Terra free?', 'answer' => 'Yes.', 'is_active' => '1',
        ]);
        $this->get('/')->assertDontSee('Is Terra free?');
        $this->get('/faq')->assertSee('Is Terra free?');

        $this->post('/admin/faqs', ['category' => 'nope', 'question' => 'Q', 'answer' => 'A'])
            ->assertSessionHasErrors('category');

        $this->delete("/admin/faqs/{$faq->id}");
        $this->get('/faq')->assertDontSee('Is Terra free?');
    }

    public function test_overview_and_lists_render_with_content(): void
    {
        $this->seed(ContentSeeder::class);
        Video::create(['title' => 'Site tour', 'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ']);
        Post::create(['type' => 'blog', 'title' => 'Buying land 101', 'slug' => 'land', 'body' => 'x', 'published_at' => now()]);
        ContactMessage::create(['first_name' => 'Ana', 'last_name' => 'K', 'email' => 'a@k.rw', 'subject' => 'buying', 'message' => 'Hi']);

        $this->get('/admin')->assertOk()->assertSee('Buying land 101')->assertSee('Ana K');
        $this->get('/admin/videos')->assertOk()->assertSee('Site tour')->assertSee('img.youtube.com', false);
        $this->get('/admin/partners')->assertOk()->assertSee('Partner 01');
        $this->get('/admin/posts')->assertOk()->assertSee('Buying land 101')->assertSee('Published');
        $this->get('/admin/faqs?category=support')->assertOk()->assertSee('What are your working hours?')->assertDontSee('Which areas does Terra cover?');
        $this->get('/admin/users?q='.urlencode($this->admin->email))->assertOk()->assertSee($this->admin->email);
        $this->get('/faq')->assertOk()->assertSee('Which areas does Terra cover?');
    }
}
