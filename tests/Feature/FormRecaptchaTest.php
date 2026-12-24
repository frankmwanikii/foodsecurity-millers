<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FormRecaptchaTest extends TestCase
{
    public function test_public_forms_show_the_security_check(): void
    {
        $this->get(route('partnership'))
            ->assertOk()
            ->assertSee('data-recaptcha', false)
            ->assertSee('Fill the form to partner with us', false);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('data-recaptcha', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-recaptcha', false);
    }

    public function test_contact_enquiry_without_security_check_is_rejected(): void
    {
        Storage::fake('local');
        Mail::fake();

        $response = $this->from(route('contact'))->post(route('contact.store'), [
            'first_name' => 'Amina',
            'last_name' => 'Wanjiku',
            'phone' => '0104506955',
            'email' => 'amina@example.com',
            'message' => 'Please call me about an order.',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHasErrors([
            'g-recaptcha-response' => 'Please complete the security check.',
        ]);
        $this->assertSame([], Storage::disk('local')->allFiles('submissions'));
    }

    public function test_newsletter_signup_without_security_check_is_rejected(): void
    {
        Storage::fake('local');

        $response = $this->from(route('home'))->post(route('newsletter.store'), [
            'email' => 'amina@example.com',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHasErrors([
            'g-recaptcha-response' => 'Please complete the security check.',
        ]);
        $this->assertSame([], Storage::disk('local')->allFiles('submissions'));
    }

    public function test_partnership_enquiry_with_failed_security_check_is_rejected(): void
    {
        Storage::fake('local');
        Mail::fake();
        Http::preventStrayRequests();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['invalid-input-response'],
            ]),
        ]);

        $response = $this->from(route('partnership'))->post(route('partnership.store'), [
            'first_name' => 'Amina',
            'last_name' => 'Wanjiku',
            'email' => 'amina@example.com',
            'phone' => '0104506955',
            'county' => 'Laikipia',
            'ward' => 'Laikipia East|Nanyuki',
            'partner_type' => 'distribution',
            'g-recaptcha-response' => 'bad-token',
        ]);

        $response->assertRedirect(route('partnership'));
        $response->assertSessionHasErrors([
            'g-recaptcha-response' => 'Please complete the security check.',
        ]);
        $this->assertSame([], Storage::disk('local')->allFiles('submissions'));
    }

    public function test_contact_enquiry_with_passed_security_check_is_stored(): void
    {
        Storage::fake('local');
        Mail::fake();
        $this->fakePassedRecaptcha();

        $response = $this->from(route('contact'))->post(route('contact.store'), [
            'first_name' => 'Amina',
            'last_name' => 'Wanjiku',
            'phone' => '0104506955',
            'email' => 'amina@example.com',
            'message' => 'Please call me about an order.',
            'g-recaptcha-response' => 'passed-token',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('status', 'Thank you. We have received your message and will reply shortly.');

        $files = Storage::disk('local')->allFiles('submissions');
        $this->assertCount(1, $files);

        $payload = json_decode(Storage::disk('local')->get($files[0]), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('contact', $payload['type']);
        $this->assertSame('amina@example.com', $payload['data']['email']);
        $this->assertArrayNotHasKey('g-recaptcha-response', $payload['data']);
    }

    public function test_newsletter_signup_with_passed_security_check_is_stored(): void
    {
        Storage::fake('local');
        $this->fakePassedRecaptcha();

        $response = $this->from(route('home'))->post(route('newsletter.store'), [
            'email' => 'amina@example.com',
            'g-recaptcha-response' => 'passed-token',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('status', 'You are subscribed. We will send mill updates to that email.');

        $files = Storage::disk('local')->allFiles('submissions');
        $this->assertCount(1, $files);

        $payload = json_decode(Storage::disk('local')->get($files[0]), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('newsletter', $payload['type']);
        $this->assertSame('amina@example.com', $payload['data']['email']);
        $this->assertArrayNotHasKey('g-recaptcha-response', $payload['data']);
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
