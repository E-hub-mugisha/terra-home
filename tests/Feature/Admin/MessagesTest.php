<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessagesTest extends TestCase
{
    use RefreshDatabase;

    private function message(array $attrs = []): ContactMessage
    {
        return ContactMessage::create($attrs + [
            'first_name' => 'Ana', 'last_name' => 'Kayitesi', 'email' => 'ana@example.com',
            'phone' => '+250 788 000 000', 'subject' => 'buying', 'message' => 'Looking for a plot in Rebero.',
        ]);
    }

    public function test_inbox_lists_filters_and_badges_unread(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->message();
        $this->message(['first_name' => 'Read', 'message' => 'Old one'])->forceFill(['read_at' => now()])->save();

        $this->get('/admin/messages')->assertOk()->assertSee('Ana Kayitesi')->assertSee('Read Kayitesi')
            ->assertSee('1 unread', false);
        $this->get('/admin/messages?status=unread')->assertSee('Ana Kayitesi')->assertDontSee('Read Kayitesi');
        $this->get('/admin/messages?q=Rebero')->assertSee('Ana Kayitesi')->assertDontSee('Read Kayitesi');
    }

    public function test_opening_marks_read_and_can_toggle_and_delete(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $message = $this->message();

        $this->get("/admin/messages/{$message->id}")->assertOk()
            ->assertSee('Looking for a plot in Rebero.')
            ->assertSee('mailto:ana@example.com', false)
            ->assertSee('https://wa.me/250788000000', false);
        $this->assertNotNull($message->fresh()->read_at);

        $this->patch("/admin/messages/{$message->id}/read")->assertRedirect('/admin/messages');
        $this->assertNull($message->fresh()->read_at);

        $this->delete("/admin/messages/{$message->id}")->assertRedirect('/admin/messages');
        $this->assertModelMissing($message);
    }

    public function test_regular_users_cannot_read_messages(): void
    {
        $message = $this->message();
        $this->actingAs(User::factory()->create())->get("/admin/messages/{$message->id}")->assertForbidden();
    }
}
