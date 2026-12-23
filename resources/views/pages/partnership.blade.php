@extends('layouts.site')

@section('title', 'Partnership | Food Security Millers')
@section('description', 'Partner with Food Security Millers as a distributor, supplier, community partner, or technology partner.')

@section('content')
<section class="page-hero">
    <div class="wrap">
        <h1>Partner with us</h1>
        <p>Partner with us to set a new standard of excellence. We are expanding our network and looking for teammates who share our passion for innovation and responsible growth. Help us bring world-class products to the people who need them most.</p>
    </div>
</section>

<section class="section section-white">
    <div class="wrap">
        <h2>Ways to partner with us</h2>
        <p>You can partner with us in the following areas.</p>
        <div class="why-list">
            <article class="why-item">
                <h3>Distribution partners</h3>
                <p>Join us as a strategic distribution partner to expand your market reach, with strong commissions and dedicated support.</p>
            </article>
            <article class="why-item">
                <h3>Supplier partners</h3>
                <p>Provide raw materials or technology solutions that uphold our standards of quality and sustainability.</p>
            </article>
            <article class="why-item">
                <h3>Community partners</h3>
                <p>Work with us on community projects aimed at improving quality of life and strengthening local well-being.</p>
            </article>
            <article class="why-item">
                <h3>Technology partners</h3>
                <p>Partner with us to develop technology solutions that boost production efficiency and elevate product quality.</p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap" style="max-width:40rem;">
        <h2>Fill the form to partner with us</h2>
        <form class="form-grid" method="post" action="{{ route('partnership.store') }}">
            @csrf
            <div class="form-grid two">
                <label>First name
                    <input name="first_name" value="{{ old('first_name') }}" required>
                </label>
                <label>Last name
                    <input name="last_name" value="{{ old('last_name') }}" required>
                </label>
            </div>
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
            <label>Phone
                <input name="phone" value="{{ old('phone') }}" required>
            </label>
            <label>Residence
                <input name="residence" value="{{ old('residence') }}" placeholder="Nanyuki">
            </label>
            <label>How to partner
                <select name="partner_type" required>
                    <option value="">Choose one</option>
                    <option value="distribution" @selected(old('partner_type') === 'distribution')>Distribution partner</option>
                    <option value="supplier" @selected(old('partner_type') === 'supplier')>Supplier partner</option>
                    <option value="community" @selected(old('partner_type') === 'community')>Community partner</option>
                    <option value="technology" @selected(old('partner_type') === 'technology')>Technology partner</option>
                </select>
            </label>
            <label>Message
                <textarea name="message">{{ old('message') }}</textarea>
            </label>
            <button class="btn btn-gold" type="submit">Send partnership enquiry</button>
        </form>
    </div>
</section>
@endsection
