<?php

namespace Tests\Feature;

use App\Mail\EnquiryConfirmation;
use App\Mail\EnquiryReceived;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EnquiryAjaxTest extends TestCase
{
    public function test_contact_enquiry_json_request_returns_the_success_message(): void
    {
        Storage::fake('local');
        Mail::fake();
        $this->fakePassedRecaptcha();

        $this->postJson(route('contact.store'), [
            'first_name' => 'Amina',
            'last_name' => 'Wanjiku',
            'phone' => '0104506955',
            'email' => 'amina@example.com',
            'message' => 'Please call me about an order.',
            'g-recaptcha-response' => 'passed-token',
        ])
            ->assertOk()
            ->assertJson([
                'message' => 'Thank you. We have received your message and will reply shortly.',
            ]);

        Mail::assertSent(EnquiryReceived::class);
        Mail::assertSent(EnquiryConfirmation::class);
    }

    public function test_empty_contact_json_request_returns_field_errors(): void
    {
        Storage::fake('local');
        Mail::fake();

        $this->postJson(route('contact.store'), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['first_name', 'email', 'message']);

        Mail::assertNothingSent();
        $this->assertSame([], Storage::disk('local')->allFiles('submissions'));
    }

    public function test_newsletter_json_request_returns_the_success_message(): void
    {
        Storage::fake('local');
        Mail::fake();
        $this->fakePassedRecaptcha();

        $this->postJson(route('newsletter.store'), [
            'email' => 'amina@example.com',
            'g-recaptcha-response' => 'passed-token',
        ])
            ->assertOk()
            ->assertJson([
                'message' => 'You are subscribed. We will send mill updates to that email.',
            ]);

        Mail::assertNothingSent();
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
