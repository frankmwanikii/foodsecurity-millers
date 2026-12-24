<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnquiryReceived extends Mailable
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
        $name = trim(($this->enquiry['first_name'] ?? '').' '.($this->enquiry['last_name'] ?? ''));

        $subject = $this->kind === 'partnership'
            ? 'Partnership enquiry: '.$this->partnerTypeLabel()
            : 'Contact enquiry from '.$name;

        return new Envelope(
            replyTo: [
                new Address((string) $this->enquiry['email'], $name),
            ],
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.enquiry-received',
            text: 'mail.enquiry-received-text',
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
