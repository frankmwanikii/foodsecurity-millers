<?php

namespace Tests\Feature;

use Tests\TestCase;

class FeedsPageTest extends TestCase
{
    public function test_feeds_page_is_served_at_manna_mifugo(): void
    {
        $response = $this->get('/manna-mifugo');

        $response->assertOk();
        $response->assertSee('Manna Mifugo', false);
        $response->assertSee('Maize Germ', false);
        $response->assertSee('images/feed-maize-germ.jpg', false);
        $response->assertSee('images/feed-kienyeji-mash.jpg', false);
    }

    public function test_old_feeds_address_redirects_to_manna_mifugo(): void
    {
        $response = $this->get('/manna-mifugo-feed-suppliers-nanyuki');

        $response->assertRedirect('/manna-mifugo');
        $response->assertStatus(301);
    }
}
