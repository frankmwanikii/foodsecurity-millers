@php
    $productsActive = request()->routeIs('maize', 'feeds');
@endphp
<header class="site-header" data-header>
    <div class="topbar">
        <div class="wrap">
            <div class="topbar-links">
                <span>To order call:</span>
                <a href="tel:{{ $site['phone_tel'] }}"><span class="icon icon-phone" aria-hidden="true"></span> {{ $site['phone_display'] }}</a>
                <a href="mailto:{{ $site['email'] }}"><span class="icon icon-email" aria-hidden="true"></span> {{ $site['email'] }}</a>
            </div>
            <div class="topbar-social">
                <span>Follow us:</span>
                @foreach ($site['social'] as $social)
                    <a href="{{ $social['href'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['name'] }}">
                        <span class="icon icon-{{ $social['icon'] }}" aria-hidden="true"></span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    <div class="wrap nav-row">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-header.png') }}?v=3" alt="Food Security Millers" width="535" height="269">
        </a>
        <nav class="nav-desktop" aria-label="Primary">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" class="is-active" @endif>Home</a>
            <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About Us</a>
            <div class="products" data-products>
                <button type="button" data-products-toggle aria-expanded="false" aria-controls="products-menu" @if($productsActive) class="is-active" aria-current="true" @endif>Products</button>
                <div class="products-menu" id="products-menu" data-products-menu hidden>
                    <a href="{{ route('maize') }}" data-tone="gold" @if(request()->routeIs('maize')) aria-current="page" @endif>Maize Flour</a>
                    <a href="{{ route('feeds') }}" data-tone="plain" @if(request()->routeIs('feeds')) aria-current="page" @endif>Animal Feeds</a>
                </div>
            </div>
            <a href="{{ route('partnership') }}" @if(request()->routeIs('partnership')) aria-current="page" @endif>Partnership</a>
            <a href="{{ route('media') }}" @if(request()->routeIs('media')) aria-current="page" @endif>Media Centre</a>
            <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact Us</a>
        </nav>
        <div class="nav-actions">
            <a class="btn btn-gold" href="{{ route('partnership') }}">Our Partners</a>
            <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
                <span class="icon icon-menu" aria-hidden="true"></span>
            </button>
        </div>
    </div>
    <div class="menu-panel" id="mobile-menu" data-menu-panel hidden>
        <div class="wrap">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" class="is-active" @endif>Home</a>
            <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About Us</a>
            <button type="button" data-products-toggle aria-expanded="false" aria-controls="mobile-products">Products</button>
            <div class="sub" id="mobile-products" data-products-menu hidden>
                <a href="{{ route('maize') }}" @if(request()->routeIs('maize')) aria-current="page" @endif>Maize Flour</a>
                <a href="{{ route('feeds') }}" @if(request()->routeIs('feeds')) aria-current="page" @endif>Animal Feeds</a>
            </div>
            <a href="{{ route('partnership') }}" @if(request()->routeIs('partnership')) aria-current="page" @endif>Partnership</a>
            <a href="{{ route('media') }}" @if(request()->routeIs('media')) aria-current="page" @endif>Media Centre</a>
            <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact Us</a>
            <a class="btn btn-gold" href="{{ route('partnership') }}" style="margin-top:0.6rem;">Our Partners</a>
        </div>
    </div>
</header>
