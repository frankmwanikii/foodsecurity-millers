{{ $site['name'] }}

@yield('body')

{{ $site['address'] }}
{{ $site['phone_display'] }}
{{ $site['email'] }}
@foreach ($site['hours'] as $hour)
{{ $hour }}
@endforeach
