<?php

namespace Tests\Feature;

use App\Models\Partner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnersSectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_partner_logos_render_on_home_and_about(): void
    {
        Partner::create(['name' => 'Bank of Kigali', 'logo' => 'images/partners/partner-1.svg', 'url' => 'https://example.com/bk']);
        Partner::create(['name' => 'Text Only Partner']);
        Partner::create(['name' => 'Hidden Partner', 'is_active' => false]);

        foreach (['/', '/about'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('Our partners')
                ->assertSee('alt="Bank of Kigali"', false)
                ->assertSee('href="https://example.com/bk"', false)
                ->assertSee('Text Only Partner')
                ->assertDontSee('Hidden Partner');
        }
    }

    public function test_section_is_hidden_without_partners(): void
    {
        $this->get('/')->assertOk()->assertDontSee('Our partners');
    }
}
