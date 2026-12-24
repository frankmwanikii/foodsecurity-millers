<?php

namespace Tests\Feature;

use Tests\TestCase;

class MediaPageTest extends TestCase
{
    public function test_media_page_shows_the_roadshow_photos_immediately(): void
    {
        $response = $this->get(route('media'));

        $response->assertOk();
        $response->assertSee('images/media-1.jpg', false);
        $response->assertSee('fetchpriority="high"', false);
        $response->assertSee('Manna Gold Premium Roadshow', false);
        $response->assertSee('gallery-mosaic', false);
        $response->assertSee('data-gallery-open', false);
        $response->assertSee('data-lightbox', false);
        $response->assertSee('images/media-7.jpg', false);
        $response->assertSee('data-gallery-index="7"', false);
        $response->assertSee('hidden', false);
        $response->assertDontSee('Search galleries', false);
        $response->assertDontSee('Find galleries', false);
        $response->assertDontSee('1 gallery', false);
        $response->assertDontSee('Back to galleries', false);
        $response->assertDontSee('Photos from the Manna Gold Premium roadshow.', false);
        $response->assertDontSee('7 photos', false);
        $response->assertDontSee('gallery-head', false);
        $response->assertDontSee('gallery-status', false);
        $response->assertSee('aria-label="Previous page"', false);
        $response->assertSee('aria-label="Next page"', false);
        $response->assertDontSee('Page 1 of 2', false);
    }

    public function test_media_page_shows_the_nyumbani_photos_on_the_second_page(): void
    {
        $response = $this->get(route('media', ['page' => 2]));

        $response->assertOk();
        $response->assertSee('aria-current="page"', false);
        $response->assertSee('aria-label="Previous page"', false);
        $response->assertSee('images/media-8.jpg', false);
        $response->assertSee('images/media-9.jpg', false);
        $response->assertSee('Manna distributor container with flour bags and a Karibu Nyumbani sign', false);
        $response->assertSee('Side of the Manna Nyumbani distributor container with flour bags on the shelves', false);
        $response->assertSee('data-gallery-index="0"', false);
        $response->assertSee('data-gallery-index="7"', false);
        $response->assertSee('data-gallery-index="8"', false);
    }

    public function test_roadshow_gallery_query_still_shows_mosaic_photos_and_lightbox(): void
    {
        $response = $this->get(route('media', ['gallery' => 'manna-gold-premium-roadshow']));

        $response->assertOk();
        $response->assertDontSee('Search photos', false);
        $response->assertDontSee('Find photos', false);
        $response->assertSee('gallery-mosaic', false);
        $response->assertSee('data-gallery-open', false);
        $response->assertSee('data-lightbox', false);
        $response->assertSee('aria-label="Previous photo"', false);
        $response->assertSee('aria-label="Next photo"', false);
        $response->assertDontSee('data-lightbox-caption', false);
        $response->assertSee('data-gallery-index="6"', false);
        $response->assertSee('images/media-1.jpg', false);
        $response->assertSee('images/media-7.jpg', false);
        $response->assertSee('aria-label="Next page"', false);
        $response->assertDontSee('Page 1 of 2', false);
    }

    public function test_photo_page_past_the_last_page_redirects_to_the_media_page(): void
    {
        $response = $this->get(route('media', [
            'page' => 9,
        ]));

        $response->assertRedirect(route('media', ['page' => 2]));
    }

    public function test_photo_search_filters_the_roadshow_photos(): void
    {
        $response = $this->get(route('media', [
            'q' => 'dancers',
        ]));

        $response->assertOk();
        $response->assertSee('images/media-7.jpg', false);
        $response->assertSee('Dancers performing in front of the Manna roadshow truck', false);
        $response->assertDontSee('images/media-2.jpg', false);
        $response->assertDontSee('Page 1 of 2', false);
    }

    public function test_photo_search_with_no_matches_shows_an_empty_state(): void
    {
        $response = $this->get(route('media', [
            'q' => 'zzzz-no-match',
        ]));

        $response->assertOk();
        $response->assertSee('No photos match that search.', false);
        $response->assertDontSee('data-gallery-open', false);
    }

    public function test_caption_sort_changes_the_first_roadshow_photo(): void
    {
        $response = $this->get(route('media', [
            'sort' => 'title-asc',
        ]));

        $response->assertOk();
        $galleryHtml = strstr($response->getContent(), 'class="media-gallery gallery-board gallery-mosaic"');

        $response->assertSee('data-gallery-index="0"', false);
        $this->assertNotFalse($galleryHtml);
        $this->assertTrue(
            strpos($galleryHtml, 'Dancers performing in front of the Manna roadshow truck')
            < strpos($galleryHtml, 'People holding Manna maize meal bags beside the roadshow truck')
        );
    }

    public function test_unknown_gallery_shows_an_error_state(): void
    {
        $response = $this->get(route('media', ['gallery' => 'missing-gallery']));

        $response->assertOk();
        $response->assertSee('That gallery is not in the media centre.', false);
        $response->assertSee('View the photos', false);
        $response->assertDontSee('gallery-mosaic', false);
    }

    public function test_photo_search_query_is_escaped(): void
    {
        $response = $this->get(route('media', [
            'q' => '<script>alert(1)</script>',
        ]));

        $response->assertOk();
        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertSee('No photos match that search.', false);
    }
}
