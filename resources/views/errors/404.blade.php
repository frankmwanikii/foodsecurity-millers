@extends('layouts.site')

@section('title', 'Page not found | Food Security Millers')

@section('content')
<section class="page-hero">
    <div class="wrap">
        <h1>Page not found</h1>
        <p>That page is not on this site. Go back home or contact the mill.</p>
        <div class="hero-actions">
            <a class="btn btn-gold" href="{{ route('home') }}">Home</a>
            <a class="btn btn-ghost" href="{{ route('contact') }}">Contact Us</a>
        </div>
    </div>
</section>
@endsection
