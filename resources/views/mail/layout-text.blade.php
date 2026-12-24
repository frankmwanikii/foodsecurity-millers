{{ $site['name'] }}

@yield('body')

Kind regards,
{{ $site['name'] }} team

{{ $site['address'] }}
{{ $site['phone_display'] }}
{{ $site['email'] }}
@foreach ($site['hours'] as $hour)
{{ $hour }}
@endforeach
