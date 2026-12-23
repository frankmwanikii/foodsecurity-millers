@php
    $productsActive = request()->routeIs('maize', 'feeds');
@endphp
<header class="site-header" data-header>
    <div class="wrap nav-row">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-header.png') }}?v=3" alt="Food Security Millers" width="535" height="269">
        </a>
        <nav class="nav-desktop" aria-label="Primary">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" class="is-active" @endif>Home</a>
            <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About Us</a>
            <div class="products" data-products>
                <button type="button" data-products-toggle aria-expanded="false" aria-controls="products-menu" @if($productsActive) class="is-active" aria-current="true" @endif>Products <span class="nav-caret" aria-hidden="true"></span></button>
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
            <a class="nav-phone" href="tel:{{ $site['phone_tel'] }}">
                <span class="icon icon-phone-call" aria-hidden="true"></span>
                <span><strong>{{ $site['phone_display'] }}</strong><small>{{ $site['hours_short'] }}</small></span>
            </a>
            <a class="btn btn-mill btn-arrow" href="{{ route('partnership') }}">Our Partners</a>
            <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
                <span class="icon icon-menu" aria-hidden="true"></span>
            </button>
        </div>
    </div>
    <dialog class="menu-panel" id="mobile-menu" data-menu-panel aria-label="Menu">
        <div class="menu-drawer">
            <div class="menu-head">
                <a class="menu-brand" href="{{ route('home') }}">
                    <img src="{{ asset('images/logo-header.png') }}?v=3" alt="Food Security Millers" width="535" height="269">
                </a>
                <button class="menu-close" type="button" data-menu-close aria-label="Close menu" autofocus>
                    <span class="icon icon-close" aria-hidden="true"></span>
                </button>
            </div>
            <a class="menu-link{{ request()->routeIs('home') ? ' is-active' : '' }}" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            <a class="menu-link" href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About Us</a>
            <button class="menu-link{{ $productsActive ? ' is-active' : '' }}" type="button" data-products-toggle aria-expanded="false" aria-controls="mobile-products" @if($productsActive) aria-current="true" @endif>Products <span class="nav-caret" aria-hidden="true"></span></button>
            <div class="sub" id="mobile-products" data-products-menu hidden>
                <a href="{{ route('maize') }}" data-tone="gold" @if(request()->routeIs('maize')) aria-current="page" @endif>Maize Flour</a>
                <a href="{{ route('feeds') }}" data-tone="plain" @if(request()->routeIs('feeds')) aria-current="page" @endif>Animal Feeds</a>
            </div>
            <a class="menu-link" href="{{ route('partnership') }}" @if(request()->routeIs('partnership')) aria-current="page" @endif>Partnership</a>
            <a class="menu-link" href="{{ route('media') }}" @if(request()->routeIs('media')) aria-current="page" @endif>Media Centre</a>
            <a class="menu-link" href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact Us</a>
            <a class="nav-phone" href="tel:{{ $site['phone_tel'] }}">
                <span class="icon icon-phone-call" aria-hidden="true"></span>
                <span><strong>{{ $site['phone_display'] }}</strong><small>{{ $site['hours_short'] }}</small></span>
            </a>
            <a class="btn btn-mill btn-arrow" href="{{ route('partnership') }}">Our Partners</a>
        </div>
    </dialog>
</header>
