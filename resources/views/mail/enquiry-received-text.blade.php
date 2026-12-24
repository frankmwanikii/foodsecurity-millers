@extends('mail.layout-text')

@section('body')
@if ($kind === 'partnership')
New partnership enquiry
@else
New contact message
@endif

Reply to this email to write back to {{ $enquiry['first_name'] }} {{ $enquiry['last_name'] }}.

Name: {{ $enquiry['first_name'] }} {{ $enquiry['last_name'] }}
Email: {{ $enquiry['email'] }}
Phone: {{ $enquiry['phone'] }}
@if ($kind === 'partnership')
How to partner: {{ $partnerTypeLabel }}
County: {{ $enquiry['county'] }}
Constituency: {{ $enquiry['constituency'] }}
Area: {{ $enquiry['ward'] }}
@endif
@if (filled($enquiry['message'] ?? null))

Message:
{{ $enquiry['message'] }}
@endif
@endsection
