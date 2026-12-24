<?php

namespace Tests\Feature;

use App\Mail\EnquiryConfirmation;
use App\Mail\EnquiryReceived;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EnquirySubmissionMailTest extends TestCase
{
    public function test_contact_enquiry_sends_staff_notice_and_sender_confirmation(): void
    {
        Storage::fake('local');
        Mail::fake();
        $this->fakePassedRecaptcha();

        $this->from(route('contact'))->post(route('contact.store'), [
            'first_name' => 'Amina',
            'last_name' => 'Wanjiku',
            'phone' => '0104506955',
            'email' => 'amina@example.com',
            'message' => 'Please call me about an order.',
            'g-recaptcha-response' => 'passed-token',
        ])->assertRedirect(route('contact'));

        Mail::assertSent(EnquiryReceived::class, function (EnquiryReceived $mail): bool {
            return $mail->hasTo(config('site.email'))
                && $mail->kind === 'contact'
                && $mail->enquiry['email'] === 'amina@example.com';
        });
        Mail::assertSent(EnquiryConfirmation::class, function (EnquiryConfirmation $mail): bool {
            return $mail->hasTo('amina@example.com')
                && $mail->kind === 'contact';
        });
        Mail::assertSentCount(2);
    }

    public function test_partnership_enquiry_sends_staff_notice_and_sender_confirmation(): void
    {
        Storage::fake('local');
        Mail::fake();
        $this->fakePassedRecaptcha();

        $this->from(route('partnership'))->post(route('partnership.store'), [
            'first_name' => 'Amina',
            'last_name' => 'Wanjiku',
            'email' => 'amina@example.com',
            'phone' => '0104506955',
            'county' => 'Laikipia',
            'ward' => 'Laikipia East|Nanyuki',
            'partner_type' => 'distribution',
            'g-recaptcha-response' => 'passed-token',
        ])->assertRedirect(route('partnership'));

        Mail::assertSent(EnquiryReceived::class, function (EnquiryReceived $mail): bool {
            return $mail->hasTo(config('site.email'))
                && $mail->kind === 'partnership'
                && $mail->enquiry['ward'] === 'Nanyuki';
        });
        Mail::assertSent(EnquiryConfirmation::class, function (EnquiryConfirmation $mail): bool {
            return $mail->hasTo('amina@example.com')
                && $mail->kind === 'partnership';
        });
        Mail::assertSentCount(2);
    }

    public function test_rejected_contact_enquiry_sends_no_mail(): void
    {
        Storage::fake('local');
        Mail::fake();

        $this->from(route('contact'))->post(route('contact.store'), [
            'first_name' => 'Amina',
            'last_name' => 'Wanjiku',
            'phone' => '0104506955',
            'email' => 'amina@example.com',
            'message' => 'Please call me about an order.',
        ])->assertRedirect(route('contact'));

        Mail::assertNothingSent();
    }

    public function test_newsletter_signup_sends_no_mail(): void
    {
        Storage::fake('local');
        Mail::fake();
        $this->fakePassedRecaptcha();

        $this->from(route('home'))->post(route('newsletter.store'), [
            'email' => 'amina@example.com',
            'g-recaptcha-response' => 'passed-token',
        ])->assertRedirect(route('home'));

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
