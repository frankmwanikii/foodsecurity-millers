@extends('layouts.site')

@section('title', 'Vacancies | Food Security Millers')
@section('description', 'Vacancies at Food Security Millers in Nanyuki.')

@section('content')
<section class="page-hero">
    <div class="wrap">
        <h1>Vacancies</h1>
        <p>We hire people who care about safe food, careful milling, and reliable supply.</p>
    </div>
</section>

<section class="section section-white">
    <div class="wrap" style="max-width:40rem;">
        <h2>No openings listed right now</h2>
        <p>There are no current vacancies published on this page. If you would like to be considered when a role opens, email your CV to <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a> or call <a href="tel:{{ $site['phone_tel'] }}">{{ $site['phone_display'] }}</a>.</p>
        <a class="btn btn-gold" href="mailto:{{ $site['email'] }}">Email your CV</a>
    </div>
</section>
@endsection
