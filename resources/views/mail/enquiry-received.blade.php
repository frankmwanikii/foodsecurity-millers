@extends('mail.layout')

@section('title', $kind === 'partnership' ? 'Partnership enquiry' : 'Contact enquiry')

@section('heading', $kind === 'partnership' ? 'New partnership enquiry' : 'New contact message')

@section('body')
    <p style="margin:0 0 20px;font-family:'Source Sans 3',Arial,Helvetica,sans-serif;font-size:16px;line-height:24px;color:#333333;">
        Reply to this email to write back to {{ $enquiry['first_name'] }} {{ $enquiry['last_name'] }}.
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
                    @include('mail.partials.detail', ['label' => 'Constituency', 'value' => $enquiry['constituency']])
                    @include('mail.partials.detail', ['label' => 'Area', 'value' => $enquiry['ward']])
                @endif
            </td>
        </tr>
    </table>

    @if (filled($enquiry['message'] ?? null))
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 24px;">
            <tr>
                <td style="padding:0 0 8px;font-family:'Source Sans 3',Arial,Helvetica,sans-serif;font-size:13px;line-height:18px;color:#097139;font-weight:600;">Message</td>
            </tr>
            <tr>
                <td style="padding:16px;background-color:#F8F6F4;font-family:'Source Sans 3',Arial,Helvetica,sans-serif;font-size:16px;line-height:24px;color:#333333;white-space:pre-wrap;word-break:break-word;">{{ $enquiry['message'] }}</td>
            </tr>
        </table>
    @endif
@endsection
