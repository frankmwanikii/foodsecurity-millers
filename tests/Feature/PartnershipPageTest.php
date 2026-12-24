<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PartnershipPageTest extends TestCase
{
    public function test_partnership_page_shows_hero_image_and_required_field_marks(): void
    {
        $response = $this->get(route('partnership'));

        $response->assertOk();
        $response->assertSee('images/media-4.jpg', false);
        $response->assertSee('We are expanding our network.', false);
        $response->assertSee('A new standard of excellence', false);
        $response->assertSee('Help us bring world-class products to the people who need them most.', false);
        $response->assertSee('partner-tick', false);
        $response->assertSee('Required fields are marked with an asterisk.', false);
        $response->assertSee('First name <span class="req" aria-hidden="true">*</span>', false);
        $response->assertSee('Last name <span class="req" aria-hidden="true">*</span>', false);
        $response->assertSee('Email <span class="req" aria-hidden="true">*</span>', false);
        $response->assertSee('Phone <span class="req" aria-hidden="true">*</span>', false);
        $response->assertSee('How to partner <span class="req" aria-hidden="true">*</span>', false);
        $response->assertSee('County <span class="req" aria-hidden="true">*</span>', false);
        $response->assertSee('Area <span class="req" aria-hidden="true">*</span>', false);
        $response->assertSee('>Laikipia</option>', false);
        $response->assertSee('Nanyuki', false);
        $response->assertSee('Rumuruti Township', false);
        $response->assertDontSee('Residence <span class="optional">Optional</span>', false);
        $response->assertSee('Message <span class="optional">Optional</span>', false);
        $response->assertSee('data-recaptcha', false);
    }

    public function test_empty_partnership_enquiry_is_rejected_and_stores_nothing(): void
    {
        Storage::fake('local');
        Mail::fake();

        $response = $this->from(route('partnership'))->post(route('partnership.store'), []);

        $response->assertRedirect(route('partnership'));
        $response->assertSessionHasErrors([
            'first_name' => 'The first name field is required.',
            'last_name' => 'The last name field is required.',
            'email' => 'The email field is required.',
            'phone' => 'The phone field is required.',
            'county' => 'The county field is required.',
            'ward' => 'The ward field is required.',
            'partner_type' => 'The partner type field is required.',
            'g-recaptcha-response' => 'Please complete the security check.',
        ]);
        $this->assertSame([], Storage::disk('local')->allFiles('submissions'));

        $this->followingRedirects()
            ->from(route('partnership'))
            ->post(route('partnership.store'), [])
            ->assertSee('The first name field is required.', false)
            ->assertSee('aria-invalid="true"', false);
    }

    public function test_partnership_enquiry_with_invalid_email_is_rejected(): void
    {
        Storage::fake('local');
        Mail::fake();
        $this->fakePassedRecaptcha();

        $response = $this->from(route('partnership'))->post(route('partnership.store'), [
            'first_name' => 'Amina',
            'last_name' => 'Wanjiku',
            'email' => 'not-an-email',
            'phone' => '0104506955',
            'county' => 'Laikipia',
            'ward' => 'Laikipia East|Nanyuki',
            'partner_type' => 'distribution',
            'g-recaptcha-response' => 'passed-token',
        ]);

        $response->assertRedirect(route('partnership'));
        $response->assertSessionHasErrors([
            'email' => 'The email field must be a valid email address.',
        ]);
        $this->assertSame([], Storage::disk('local')->allFiles('submissions'));
    }

    public function test_partnership_enquiry_with_unknown_partner_type_is_rejected(): void
    {
        Storage::fake('local');
        Mail::fake();
        $this->fakePassedRecaptcha();

        $response = $this->from(route('partnership'))->post(route('partnership.store'), [
            'first_name' => 'Amina',
            'last_name' => 'Wanjiku',
            'email' => 'amina@example.com',
            'phone' => '0104506955',
            'county' => 'Laikipia',
            'ward' => 'Laikipia East|Nanyuki',
            'partner_type' => 'wholesale',
            'g-recaptcha-response' => 'passed-token',
        ]);

        $response->assertRedirect(route('partnership'));
        $response->assertSessionHasErrors([
            'partner_type' => 'The selected partner type is invalid.',
        ]);
        $this->assertSame([], Storage::disk('local')->allFiles('submissions'));
    }

    public function test_valid_partnership_enquiry_is_stored(): void
    {
        Storage::fake('local');
        Mail::fake();
        $this->fakePassedRecaptcha();

        $response = $this->from(route('partnership'))->post(route('partnership.store'), [
            'first_name' => 'Amina',
            'last_name' => 'Wanjiku',
            'email' => 'amina@example.com',
            'phone' => '0104506955',
            'county' => 'Laikipia',
            'ward' => 'Laikipia East|Nanyuki',
            'partner_type' => 'distribution',
            'g-recaptcha-response' => 'passed-token',
        ]);

        $response->assertRedirect(route('partnership'));
        $response->assertSessionHas('status', 'Thank you. We have received your partnership enquiry and will respond promptly.');

        $files = Storage::disk('local')->allFiles('submissions');
        $this->assertCount(1, $files);

        $payload = json_decode(Storage::disk('local')->get($files[0]), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('partnership', $payload['type']);
        $this->assertSame('Amina', $payload['data']['first_name']);
        $this->assertSame('distribution', $payload['data']['partner_type']);
        $this->assertSame('Laikipia', $payload['data']['county']);
        $this->assertSame('Laikipia East', $payload['data']['constituency']);
        $this->assertSame('Nanyuki', $payload['data']['ward']);
        $this->assertArrayNotHasKey('residence', $payload['data']);
        $this->assertArrayNotHasKey('message', $payload['data']);
        $this->assertArrayNotHasKey('g-recaptcha-response', $payload['data']);
    }

    public function test_partnership_enquiry_with_area_outside_county_is_rejected(): void
    {
        Storage::fake('local');
        Mail::fake();
        $this->fakePassedRecaptcha();

        $response = $this->from(route('partnership'))->post(route('partnership.store'), [
            'first_name' => 'Amina',
            'last_name' => 'Wanjiku',
            'email' => 'amina@example.com',
            'phone' => '0104506955',
            'county' => 'Laikipia',
            'ward' => 'Nakuru Town East|Biashara',
            'partner_type' => 'distribution',
            'g-recaptcha-response' => 'passed-token',
        ]);

        $response->assertRedirect(route('partnership'));
        $response->assertSessionHasErrors([
            'ward' => 'Choose an area in the selected county.',
        ]);
        $this->assertSame([], Storage::disk('local')->allFiles('submissions'));
    }

    private function fakePassedRecaptcha(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
                'hostname' => parse_url((string) config('app.url'), PHP_URL_HOST),
            ]),
        ]);
    }
}
