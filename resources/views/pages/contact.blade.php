@extends('layouts.site')

@section('title', 'Contact Us | Food Security Millers')
@section('description', 'Contact Food Security Millers in Nanyuki. Call 0104 506 955 or email info@foodsecuritymillers.com.')

@php
    $mapQuery = $site['name'].', '.$site['address'];
    $mapEmbed = 'https://maps.google.com/maps?q='.rawurlencode($mapQuery).'&z=16&output=embed';
    $mapLink = 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($mapQuery);
@endphp

@section('content')
<section class="about-hero">
    <div class="about-hero-copy">
        <h1>Contact Us</h1>
        <p>We reply within minutes during working hours.</p>
    </div>
    <img src="{{ asset('images/contact-manna-hero.jpg') }}" alt="Manna Gold maize flour pack with ugali, maize cobs, and flour" width="1024" height="576" fetchpriority="high">
</section>

<section class="section contact-board">
    <div class="wrap contact-board-grid">
        <div class="contact-board-info">
            <h2>Always here to help you</h2>
            <p>Call the mill, send a WhatsApp message, or visit us on Kimathi Road in Nanyuki.</p>
            <ul class="contact-facts">
                <li>
                    <span class="contact-fact-icon" aria-hidden="true"><span class="icon icon-contact-location"></span></span>
                    <div>
                        <h3>Location</h3>
                        <p>
                            <a href="{{ $mapLink }}" target="_blank" rel="noopener noreferrer">{{ $site['address'] }}</a>
                        </p>
                        <p>{{ $site['location_note'] }}.</p>
                    </div>
                </li>
                <li>
                    <span class="contact-fact-icon" aria-hidden="true"><span class="icon icon-contact-phone"></span></span>
                    <div>
                        <h3>Contact</h3>
                        <p><a href="tel:{{ $site['phone_tel'] }}">{{ $site['phone_display'] }}</a></p>
                        <p><a href="{{ $site['whatsapp'] }}" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a></p>
                    </div>
                </li>
                <li>
                    <span class="contact-fact-icon" aria-hidden="true"><span class="icon icon-contact-email"></span></span>
                    <div>
                        <h3>Email</h3>
                        <p><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></p>
                    </div>
                </li>
                <li>
                    <span class="contact-fact-icon" aria-hidden="true"><span class="icon icon-contact-clock"></span></span>
                    <div>
                        <h3>Hours of operation</h3>
                        @foreach ($site['hours'] as $hour)
                            <p>{{ $hour }}</p>
                        @endforeach
                    </div>
                </li>
            </ul>
            <a class="btn btn-mill" href="{{ $mapLink }}" target="_blank" rel="noopener noreferrer">Get directions</a>
        </div>
        <div class="contact-form-panel" id="contact-form">
            <h2>Send a message</h2>
            <p>Required fields are marked with an asterisk.</p>
            <form class="contact-form" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div class="contact-form-row">
                    <div class="contact-field">
                        <label for="first_name">First name <span class="req" aria-hidden="true">*</span></label>
                        <input id="first_name" name="first_name" value="{{ old('first_name') }}" maxlength="80" autocomplete="given-name" required aria-required="true" @error('first_name') aria-invalid="true" aria-describedby="first_name_error" @enderror>
                        <p id="first_name_error" @if (! $errors->has('first_name')) class="field-error is-empty" @else class="field-error" @endif>@error('first_name'){{ $message }}@enderror</p>
                    </div>
                    <div class="contact-field">
                        <label for="last_name">Last name <span class="req" aria-hidden="true">*</span></label>
                        <input id="last_name" name="last_name" value="{{ old('last_name') }}" maxlength="80" autocomplete="family-name" required aria-required="true" @error('last_name') aria-invalid="true" aria-describedby="last_name_error" @enderror>
                        <p id="last_name_error" @if (! $errors->has('last_name')) class="field-error is-empty" @else class="field-error" @endif>@error('last_name'){{ $message }}@enderror</p>
                    </div>
                </div>
                <div class="contact-form-row">
                    <div class="contact-field">
                        <label for="phone">Phone <span class="req" aria-hidden="true">*</span></label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel" inputmode="tel" required aria-required="true" @error('phone') aria-invalid="true" aria-describedby="phone_error" @enderror>
                        <p id="phone_error" @if (! $errors->has('phone')) class="field-error is-empty" @else class="field-error" @endif>@error('phone'){{ $message }}@enderror</p>
                    </div>
                    <div class="contact-field">
                        <label for="email">Email <span class="req" aria-hidden="true">*</span></label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="120" autocomplete="email" required aria-required="true" @error('email') aria-invalid="true" aria-describedby="email_error" @enderror>
                        <p id="email_error" @if (! $errors->has('email')) class="field-error is-empty" @else class="field-error" @endif>@error('email'){{ $message }}@enderror</p>
                    </div>
                </div>
                <div class="contact-field">
                    <label for="message">Message <span class="req" aria-hidden="true">*</span></label>
                    <textarea id="message" name="message" maxlength="4000" required aria-required="true" @error('message') aria-invalid="true" aria-describedby="message_error" @enderror>{{ old('message') }}</textarea>
                    <p id="message_error" @if (! $errors->has('message')) class="field-error is-empty" @else class="field-error" @endif>@error('message'){{ $message }}@enderror</p>
                </div>
                <x-recaptcha />
                <button class="btn btn-gold" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>

<section class="section contact-map-section">
    <div class="wrap">
        <div class="contact-map-head">
            <div>
                <h2>Find us</h2>
                <p>{{ $site['location_note'] }}.</p>
            </div>
            <a class="btn btn-mill" href="{{ $mapLink }}" target="_blank" rel="noopener noreferrer">Get directions</a>
        </div>
        <div class="contact-map-frame">
            <iframe
                class="contact-map"
                title="Map of Food Security Millers on Kimathi Road, Nanyuki"
                src="{{ $mapEmbed }}"
                width="1152"
                height="420"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
        </div>
    </div>
</section>
@endsection
