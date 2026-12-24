<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>@yield('title', $site['name'])</title>
    <style>
        @media only screen and (max-width: 620px) {
            .email-shell { width: 100% !important; }
            .email-pad { padding-left: 20px !important; padding-right: 20px !important; }
            .email-title { font-size: 22px !important; line-height: 28px !important; }
            .email-logo { width: 180px !important; height: auto !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background-color:#F8F6F4;color:#333333;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F8F6F4;">
        <tr>
            <td align="center" style="padding:24px 12px;">
                <table role="presentation" class="email-shell" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background-color:#FFFFFF;">
                    <tr>
                        <td class="email-pad" style="padding:24px 32px;background-color:#274923;">
                            <a href="{{ url('/') }}" style="text-decoration:none;">
                                <img class="email-logo" src="{{ asset('images/logo-footer-clear.png') }}" alt="{{ $site['name'] }}" width="220" height="107" style="display:block;width:220px;height:107px;border:0;">
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:4px;line-height:4px;font-size:0;background-color:#E3A81E;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="email-pad" style="padding:28px 32px 8px;background-color:#FFFFFF;">
                            <h1 class="email-title" style="margin:0 0 12px;font-family:'Libre Franklin',Arial,Helvetica,sans-serif;font-size:26px;line-height:32px;font-weight:700;color:#097139;">@yield('heading')</h1>
                            @yield('body')
                            <p style="margin:8px 0 0;font-family:'Source Sans 3',Arial,Helvetica,sans-serif;font-size:16px;line-height:24px;color:#333333;">Kind regards,</p>
                            <p style="margin:0 0 28px;font-family:'Libre Franklin',Arial,Helvetica,sans-serif;font-size:16px;line-height:24px;font-weight:700;color:#274923;">{{ $site['name'] }} team</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:4px;line-height:4px;font-size:0;background-color:#E3A81E;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="email-pad" style="padding:24px 32px 28px;background-color:#274923;">
                            <p style="margin:0 0 6px;font-family:'Libre Franklin',Arial,Helvetica,sans-serif;font-size:18px;line-height:24px;font-weight:700;color:#FFFFFF;">{{ $site['name'] }}</p>
                            <p style="margin:0 0 16px;font-family:'Source Sans 3',Arial,Helvetica,sans-serif;font-size:14px;line-height:20px;color:#FFFFFF;">{{ $site['tagline'] }}</p>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="padding:16px 0 0;border-top:2px solid #E3A81E;">
                                        <p style="margin:0 0 6px;font-family:'Source Sans 3',Arial,Helvetica,sans-serif;font-size:15px;line-height:22px;color:#FFFFFF;">{{ $site['address'] }}</p>
                                        <p style="margin:0 0 4px;font-family:'Source Sans 3',Arial,Helvetica,sans-serif;font-size:15px;line-height:22px;">
                                            <a href="tel:{{ $site['phone_tel'] }}" style="color:#FFFFFF;text-decoration:underline;">{{ $site['phone_display'] }}</a>
                                        </p>
                                        <p style="margin:0 0 14px;font-family:'Source Sans 3',Arial,Helvetica,sans-serif;font-size:15px;line-height:22px;">
                                            <a href="mailto:{{ $site['email'] }}" style="color:#FFFFFF;text-decoration:underline;">{{ $site['email'] }}</a>
                                        </p>
                                        @foreach ($site['hours'] as $hour)
                                            <p style="margin:0 0 2px;font-family:'Source Sans 3',Arial,Helvetica,sans-serif;font-size:14px;line-height:20px;color:#FFFFFF;">{{ $hour }}</p>
                                        @endforeach
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
