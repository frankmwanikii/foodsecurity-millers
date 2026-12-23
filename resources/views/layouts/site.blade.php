<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $site['name'])</title>
    <meta name="description" content="@yield('description', 'Food Security Millers is a maize flour and animal feed manufacturer in Nanyuki, Kenya.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('images/logo-512.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#content">Skip to content</a>
    @include('partials.header')
    @if (session('status') || $errors->any())
        <div class="wrap flash-wrap">
            @include('partials.status')
        </div>
    @endif
    <main id="content">
        @yield('content')
    </main>
    @include('partials.footer')
    <a class="whatsapp-float" href="{{ $site['whatsapp'] }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp us">
        <span class="icon icon-whatsapp" aria-hidden="true"></span>
    </a>
</body>
</html>
