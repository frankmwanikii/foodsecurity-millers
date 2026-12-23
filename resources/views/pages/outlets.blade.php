@extends('layouts.site')

@section('title', 'Outlets | Food Security Millers')
@section('description', 'Find Food Security Millers products through our Nanyuki mill and nationwide distribution.')

@section('content')
<section class="page-hero">
    <div class="wrap">
        <h1>Outlets</h1>
        <p>Buy Manna flour and Manna Mifugo feed from our mill in Nanyuki, or through shops and wholesalers across Kenya.</p>
    </div>
</section>

<section class="section section-white">
    <div class="wrap split">
        <div>
            <h2>Nanyuki mill</h2>
            <p>{{ $site['location_note'] }}.</p>
            <p>{{ $site['address'] }}</p>
            <p>Call {{ $site['phone_display'] }} or WhatsApp us to confirm stock and collection.</p>
            <div class="hero-actions">
                <a class="btn btn-gold" href="tel:{{ $site['phone_tel'] }}">Call the mill</a>
                <a class="btn btn-outline" href="{{ $site['whatsapp'] }}" target="_blank" rel="noopener noreferrer">WhatsApp us</a>
            </div>
        </div>
        <div class="photo-frame">
            <img src="{{ asset('images/manna-gates.jpg') }}" alt="Food Security Millers entrance" width="1920" height="842">
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Nationwide supply</h2>
        <p>With a strong distribution network across Kenya, our products reach retail shops and wholesalers. If you want to stock Manna brands, send a partnership enquiry or call the mill.</p>
        <a class="btn btn-green" href="{{ route('partnership') }}">Become a distribution partner</a>
    </div>
</section>
@endsection
