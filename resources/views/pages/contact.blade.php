@extends('layouts.site')

@section('title', 'Contact Us | Food Security Millers')
@section('description', 'Contact Food Security Millers in Nanyuki. Call 0104 506 955 or email info@foodsecuritymillers.com.')

@section('content')
<section class="page-hero">
    <div class="wrap">
        <h1>Get in touch</h1>
        <p>We reply within minutes during working hours.</p>
    </div>
</section>

<section class="section">
    <div class="wrap contact-layout">
        <div>
            <div class="contact-cards">
                <div class="contact-card">
                    <span class="icon icon-location" aria-hidden="true"></span>
                    <div>
                        <strong>Visit us</strong>
                        <p>{{ $site['address'] }}</p>
                    </div>
                </div>
                <div class="contact-card">
                    <span class="icon icon-email" aria-hidden="true"></span>
                    <div>
                        <strong>Mail us</strong>
                        <p><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></p>
                    </div>
                </div>
                <div class="contact-card">
                    <span class="icon icon-phone" aria-hidden="true"></span>
                    <div>
                        <strong>Call us</strong>
                        <p><a href="tel:{{ $site['phone_tel'] }}">{{ $site['phone_display'] }}</a></p>
                    </div>
                </div>
                <div class="contact-card">
                    <span class="icon icon-whatsapp" aria-hidden="true"></span>
                    <div>
                        <strong>WhatsApp</strong>
                        <p><a href="{{ $site['whatsapp'] }}" target="_blank" rel="noopener noreferrer">Chat with us</a></p>
                    </div>
                </div>
            </div>
            <h2 style="margin-top:1.6rem;">Opening hours</h2>
            <ul>
                @foreach ($site['hours'] as $hour)
                    <li>{{ $hour }}</li>
                @endforeach
            </ul>
        </div>
        <div>
            <h2>Send a message</h2>
            <form class="form-grid" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div class="form-grid two">
                    <label>First name
                        <input name="first_name" value="{{ old('first_name') }}" required>
                    </label>
                    <label>Last name
                        <input name="last_name" value="{{ old('last_name') }}" required>
                    </label>
                </div>
                <label>Phone
                    <input name="phone" value="{{ old('phone') }}" required>
                </label>
                <label>Email
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </label>
                <label>Message
                    <textarea name="message" required>{{ old('message') }}</textarea>
                </label>
                <button class="btn btn-gold" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
