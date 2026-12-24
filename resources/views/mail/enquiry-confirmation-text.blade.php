@extends('mail.layout-text')

@section('body')
@if ($kind === 'partnership')
We received your partnership enquiry
@else
We received your message
@endif

Hello {{ $enquiry['first_name'] }},

@if ($kind === 'partnership')
Thank you for writing to {{ $site['name'] }}. We have your partnership enquiry and will respond promptly.
@else
Thank you for writing to {{ $site['name'] }}. We have your message and will reply shortly.
@endif

Name: {{ $enquiry['first_name'] }} {{ $enquiry['last_name'] }}
Email: {{ $enquiry['email'] }}
Phone: {{ $enquiry['phone'] }}
@if ($kind === 'partnership')
How to partner: {{ $partnerTypeLabel }}
County: {{ $enquiry['county'] }}
Area: {{ $enquiry['ward'] }}
@endif
@if (filled($enquiry['message'] ?? null))

Your message:
{{ $enquiry['message'] }}
@endif

If you need us sooner, call {{ $site['phone_display'] }} or email {{ $site['email'] }}.
@endsection
