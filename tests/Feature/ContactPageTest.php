<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    public function test_contact_page_shows_hero_form_and_map(): void
    {
        $response = $this->get(route('contact'));

        $response->assertOk();
        $response->assertSee('images/contact-manna-hero.jpg', false);
        $response->assertSee('fetchpriority="high"', false);
        $response->assertSee('Contact Us', false);
        $response->assertSee('Always here to help you', false);
        $response->assertSee('0104 506 955', false);
        $response->assertSee('Chat on WhatsApp', false);
        $response->assertSee('Hours of operation', false);
        $response->assertSee('10400 Kimathi Rd, Nanyuki, Kenya', false);
        $response->assertSee('Nanyuki Town along Kimathi Rd, opp hotel 62', false);
        $response->assertSee('Monday to Friday, 9:00am to 6:00pm', false);
        $response->assertSee('Saturday, 9:00am to 4:00pm', false);
        $response->assertSee('Sunday, closed', false);
        $response->assertSee('Send a message', false);
        $response->assertSee('Required fields are marked with an asterisk.', false);
        $response->assertSee('First name <span class="req" aria-hidden="true">*</span>', false);
        $response->assertSee('data-recaptcha', false);
        $response->assertSee('Map of Food Security Millers on Kimathi Road, Nanyuki', false);
        $response->assertSee('https://maps.google.com/maps?q=', false);
        $response->assertSee('Get directions', false);
    }

    public function test_empty_contact_enquiry_shows_field_errors(): void
    {
        Storage::fake('local');
        Mail::fake();

        $response = $this->from(route('contact'))->post(route('contact.store'), []);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHasErrors([
            'first_name' => 'The first name field is required.',
            'last_name' => 'The last name field is required.',
            'phone' => 'The phone field is required.',
            'email' => 'The email field is required.',
            'message' => 'The message field is required.',
            'g-recaptcha-response' => 'Please complete the security check.',
        ]);
        $this->assertSame([], Storage::disk('local')->allFiles('submissions'));

        $this->followingRedirects()
            ->from(route('contact'))
            ->post(route('contact.store'), [])
            ->assertSee('The first name field is required.', false)
            ->assertSee('aria-invalid="true"', false);
    }
}
