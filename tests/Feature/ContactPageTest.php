<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Aline',
            'last_name' => 'Uwase',
            'email' => 'aline@example.com',
            'phone' => '+250 788 000 000',
            'subject' => 'buying',
            'message' => 'I am looking for a 3-bedroom house in Kicukiro.',
        ], $overrides);
    }

    public function test_public_pages_render(): void
    {
        foreach (['/', '/about', '/faq', '/contact'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_home_links_to_terra_subdomains(): void
    {
        $this->get('/')
            ->assertSee('https://marketplace.terra.rw/', false)
            ->assertSee('https://rent.terra.rw/', false)
            ->assertSee('https://brokerage.terra.rw/', false);
    }

    public function test_contact_message_is_saved_and_emailed(): void
    {
        Mail::fake();

        $this->post('/contact', $this->validPayload())
            ->assertRedirect(route('contact').'#message')
            ->assertSessionHas('contact_sent');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'aline@example.com',
            'subject' => 'buying',
        ]);

        Mail::assertSent(ContactMessageReceived::class, fn ($mail) => $mail->hasTo(config('terra.contact.inbox'))
            && $mail->hasReplyTo('aline@example.com'));
    }

    public function test_contact_form_validates_input(): void
    {
        Mail::fake();

        $this->post('/contact', $this->validPayload([
            'email' => 'not-an-email',
            'subject' => 'hacking',
            'message' => 'short',
        ]))->assertSessionHasErrors(['email', 'subject', 'message']);

        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingSent();
    }

    public function test_honeypot_submissions_are_discarded(): void
    {
        Mail::fake();

        $this->post('/contact', $this->validPayload(['website' => 'http://spam.example']))
            ->assertSessionHas('contact_sent');

        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingSent();
    }
}
