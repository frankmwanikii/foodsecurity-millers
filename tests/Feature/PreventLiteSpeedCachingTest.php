<?php

namespace Tests\Feature;

use Tests\TestCase;

class PreventLiteSpeedCachingTest extends TestCase
{
    public function test_pages_tell_litespeed_not_to_cache_them(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertHeader('X-LiteSpeed-Cache-Control', 'no-cache');
    }
}
