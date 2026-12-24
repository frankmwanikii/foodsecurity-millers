<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnquiryConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, mixed>  $enquiry
     */
    public function __construct(
        public string $kind,
        public array $enquiry,
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->kind === 'partnership'
            ? 'We received your partnership enquiry'
            : 'We received your message';

        return new Envelope(
            replyTo: [
                new Address((string) config('site.email'), (string) config('site.name')),
            ],
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.enquiry-confirmation',
            text: 'mail.enquiry-confirmation-text',
            with: [
                'partnerTypeLabel' => $this->partnerTypeLabel(),
            ],
        );
    }

    private function partnerTypeLabel(): string
    {
        return match ($this->enquiry['partner_type'] ?? null) {
            'distribution' => 'Distribution partner',
            'supplier' => 'Supplier partner',
            'community' => 'Community partner',
            'technology' => 'Technology partner',
            default => (string) ($this->enquiry['partner_type'] ?? ''),
        };
    }
}
