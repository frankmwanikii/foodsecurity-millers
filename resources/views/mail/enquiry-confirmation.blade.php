@extends('mail.layout')

@section('title', $kind === 'partnership' ? 'Partnership enquiry received' : 'Message received')

@section('heading', $kind === 'partnership' ? 'We received your partnership enquiry' : 'We received your message')

@section('body')
    <p style="margin:0 0 16px;font-family:'Source Sans 3',Arial,Helvetica,sans-serif;font-size:16px;line-height:24px;color:#333333;">
        Hello {{ $enquiry['first_name'] }},
    </p>
    <p style="margin:0 0 20px;font-family:'Source Sans 3',Arial,Helvetica,sans-serif;font-size:16px;line-height:24px;color:#333333;">
        @if ($kind === 'partnership')
            Thank you for writing to {{ $site['name'] }}. We have your partnership enquiry and will respond promptly.
        @else
            Thank you for writing to {{ $site['name'] }}. We have your message and will reply shortly.
        @endif
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 20px;background-color:#F8F6F4;">
        <tr>
            <td style="padding:6px 16px 12px;">
                @include('mail.partials.detail', ['label' => 'Name', 'value' => $enquiry['first_name'].' '.$enquiry['last_name']])
                @include('mail.partials.detail', ['label' => 'Email', 'value' => $enquiry['email']])
                @include('mail.partials.detail', ['label' => 'Phone', 'value' => $enquiry['phone']])

                @if ($kind === 'partnership')
                    @include('mail.partials.detail', ['label' => 'How to partner', 'value' => $partnerTypeLabel])
                    @include('mail.partials.detail', ['label' => 'County', 'value' => $enquiry['county']])
                    @include('mail.partials.detail', ['label' => 'Area', 'value' => $enquiry['ward']])
                @endif
            </td>
        </tr>
    </table>

    @if (filled($enquiry['message'] ?? null))
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 20px;">
            <tr>
                <td style="padding:0 0 8px;font-family:'Source Sans 3',Arial,Helvetica,sans-serif;font-size:13px;line-height:18px;color:#097139;font-weight:600;">Your message</td>
            </tr>
            <tr>
                <td style="padding:16px;background-color:#F8F6F4;font-family:'Source Sans 3',Arial,Helvetica,sans-serif;font-size:16px;line-height:24px;color:#333333;white-space:pre-wrap;word-break:break-word;">{{ $enquiry['message'] }}</td>
            </tr>
        </table>
    @endif

    <p style="margin:0 0 24px;font-family:'Source Sans 3',Arial,Helvetica,sans-serif;font-size:16px;line-height:24px;color:#333333;">
        If you need us sooner, call
        <a href="tel:{{ $site['phone_tel'] }}" style="color:#097139;text-decoration:underline;">{{ $site['phone_display'] }}</a>
        or email
        <a href="mailto:{{ $site['email'] }}" style="color:#097139;text-decoration:underline;">{{ $site['email'] }}</a>.
    </p>
@endsection
