<?php

namespace Tests\Feature;

use Tests\TestCase;

class PartnersSectionTest extends TestCase
{
    public function test_partner_logos_render_on_home_and_about(): void
    {
        config(['terra.partners' => [
            ['name' => 'Bank of Kigali', 'logo' => 'images/partners/partner-1.svg', 'url' => 'https://example.com/bk'],
            ['name' => 'Text Only Partner', 'logo' => null, 'url' => null],
        ]]);

        foreach (['/', '/about'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('Our partners')
                ->assertSee('alt="Bank of Kigali"', false)
                ->assertSee('href="https://example.com/bk"', false)
                ->assertSee('Text Only Partner');
        }
    }

    public function test_section_is_hidden_without_partners(): void
    {
        config(['terra.partners' => []]);

        $this->get('/')->assertOk()->assertDontSee('Our partners');
    }
}
