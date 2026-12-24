<?php

namespace Tests\Feature;

use App\Mail\EnquiryConfirmation;
use App\Mail\EnquiryReceived;
use Tests\TestCase;

class EnquiryMailTest extends TestCase
{
    public function test_contact_staff_mail_includes_the_enquiry_and_branded_layout(): void
    {
        $mailable = new EnquiryReceived('contact', $this->contactEnquiry());

        $mailable->assertHasSubject('Contact enquiry from Amina Wanjiku');
        $mailable->assertHasReplyTo('amina@example.com');
        $mailable->assertSeeInHtml('New contact message');
        $mailable->assertSeeInHtml('Please call me about an order.');
        $mailable->assertSeeInHtml('Food Security Millers');
        $mailable->assertSeeInHtml('images/logo-footer-clear.png', false);
        $mailable->assertSeeInHtml('#274923', false);
        $mailable->assertSeeInHtml('#E3A81E', false);
        $mailable->assertSeeInHtml('10400 Kimathi Rd, Nanyuki, Kenya');
        $mailable->assertSeeInHtml('0104 506 955');
        $mailable->assertSeeInHtml('Kind regards,');
        $mailable->assertSeeInHtml('Food Security Millers team');
        $mailable->assertSeeInText('Please call me about an order.');
        $mailable->assertSeeInText('amina@example.com');
        $mailable->assertSeeInText('Kind regards,');
        $mailable->assertSeeInText('Food Security Millers team');
    }

    public function test_contact_confirmation_mail_repeats_the_message_for_the_sender(): void
    {
        $mailable = new EnquiryConfirmation('contact', $this->contactEnquiry());

        $mailable->assertHasSubject('We received your message');
        $mailable->assertHasReplyTo(config('site.email'));
        $mailable->assertSeeInHtml('Hello Amina');
        $mailable->assertSeeInHtml('We have your message and will reply shortly.');
        $mailable->assertSeeInHtml('Please call me about an order.');
        $mailable->assertSeeInHtml('images/logo-footer-clear.png', false);
        $mailable->assertSeeInHtml('Kind regards,');
        $mailable->assertSeeInHtml('Food Security Millers team');
        $mailable->assertSeeInText('We have your message and will reply shortly.');
        $mailable->assertSeeInText('Kind regards,');
        $mailable->assertSeeInText('Food Security Millers team');
    }

    public function test_partnership_mails_include_partner_type_and_place(): void
    {
        $enquiry = $this->partnershipEnquiry();

        $received = new EnquiryReceived('partnership', $enquiry);
        $received->assertHasSubject('Partnership enquiry: Distribution partner');
        $received->assertSeeInHtml('New partnership enquiry');
        $received->assertSeeInHtml('Distribution partner');
        $received->assertSeeInHtml('Laikipia');
        $received->assertSeeInHtml('Nanyuki');
        $received->assertSeeInText('Distribution partner');

        $confirmation = new EnquiryConfirmation('partnership', $enquiry);
        $confirmation->assertHasSubject('We received your partnership enquiry');
        $confirmation->assertSeeInHtml('We have your partnership enquiry and will respond promptly.');
        $confirmation->assertSeeInHtml('Distribution partner');
        $confirmation->assertDontSeeInHtml('Your message');
    }

    public function test_enquiry_mails_escape_dangerous_content(): void
    {
        $enquiry = $this->contactEnquiry();
        $enquiry['first_name'] = "O'Reilly <script>alert('xss')</script>";
        $enquiry['message'] = '<img src=x onerror=alert(1)>';

        $received = new EnquiryReceived('contact', $enquiry);
        $html = $received->render();

        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringNotContainsString("<script>alert('xss')</script>", $html);
        $this->assertStringContainsString('&lt;img src=x onerror=alert(1)&gt;', $html);
        $this->assertStringNotContainsString('<img src=x onerror=alert(1)>', $html);

        $confirmation = new EnquiryConfirmation('contact', $enquiry);
        $confirmationHtml = $confirmation->render();

        $this->assertStringContainsString('&lt;script&gt;', $confirmationHtml);
        $this->assertStringNotContainsString("<script>alert('xss')</script>", $confirmationHtml);
    }

    /**
     * @return array<string, string>
     */
    private function contactEnquiry(): array
    {
        return [
            'first_name' => 'Amina',
            'last_name' => 'Wanjiku',
            'phone' => '0104506955',
            'email' => 'amina@example.com',
            'message' => 'Please call me about an order.',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function partnershipEnquiry(): array
    {
        return [
            'first_name' => 'Amina',
            'last_name' => 'Wanjiku',
            'email' => 'amina@example.com',
            'phone' => '0104506955',
            'county' => 'Laikipia',
            'constituency' => 'Laikipia East',
            'ward' => 'Nanyuki',
            'partner_type' => 'distribution',
        ];
    }
}
