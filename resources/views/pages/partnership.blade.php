@extends('layouts.site')

@section('title', 'Partnership | Food Security Millers')
@section('description', 'Partner with Food Security Millers as a distributor, supplier, community partner, or technology partner.')

@section('content')
<section class="about-hero partner-hero">
    <div class="about-hero-copy">
        <h1>Partner with us</h1>
        <p>We are expanding our network.</p>
    </div>
    <img src="{{ asset('images/media-4.jpg') }}" alt="A retail shop with staff holding Manna maize flour packs" width="1440" height="808" fetchpriority="high">
</section>

<section class="partner-intro">
    <div class="wrap">
        <h2>A new standard of excellence</h2>
        <p>Partner with us to set a new standard of excellence. We are expanding our network and looking for teammates who share our passion for innovation and responsible growth. Help us bring world-class products to the people who need them most.</p>
    </div>
</section>

<section class="section partner-ways">
    <div class="wrap">
        <h2>Ways to partner with us</h2>
        <p>You can partner with us in the following areas.</p>
        <div class="partner-ways-list">
            <article>
                <h3><span class="partner-tick" aria-hidden="true"><span class="icon icon-check"></span></span>Distribution partners</h3>
                <p>Join us as a strategic distribution partner to expand your market reach, with strong commissions and dedicated support.</p>
            </article>
            <article>
                <h3><span class="partner-tick" aria-hidden="true"><span class="icon icon-check"></span></span>Supplier partners</h3>
                <p>Provide raw materials or technology solutions that uphold our standards of quality and sustainability.</p>
            </article>
            <article>
                <h3><span class="partner-tick" aria-hidden="true"><span class="icon icon-check"></span></span>Community partners</h3>
                <p>Work with us on community projects aimed at improving quality of life and strengthening local well-being.</p>
            </article>
            <article>
                <h3><span class="partner-tick" aria-hidden="true"><span class="icon icon-check"></span></span>Technology partners</h3>
                <p>Partner with us to develop technology solutions that boost production efficiency and elevate product quality.</p>
            </article>
        </div>
    </div>
</section>

<section class="section partner-enquiry" id="partner-form">
    <div class="wrap">
        <h2>Fill the form to partner with us</h2>
        <p class="partner-required-note">Required fields are marked with an asterisk.</p>
        <form class="partner-form" method="post" action="{{ route('partnership.store') }}" data-partner-form novalidate>
            @csrf
            <div class="partner-form-row">
                <div class="partner-field">
                    <label for="first_name">First name <span class="req" aria-hidden="true">*</span></label>
                    <input id="first_name" name="first_name" value="{{ old('first_name') }}" maxlength="80" autocomplete="given-name" required aria-required="true" @error('first_name') aria-invalid="true" aria-describedby="first_name_error" @enderror>
                    <p id="first_name_error" @if (! $errors->has('first_name')) class="field-error is-empty" @else class="field-error" @endif>@error('first_name'){{ $message }}@enderror</p>
                </div>
                <div class="partner-field">
                    <label for="last_name">Last name <span class="req" aria-hidden="true">*</span></label>
                    <input id="last_name" name="last_name" value="{{ old('last_name') }}" maxlength="80" autocomplete="family-name" required aria-required="true" @error('last_name') aria-invalid="true" aria-describedby="last_name_error" @enderror>
                    <p id="last_name_error" @if (! $errors->has('last_name')) class="field-error is-empty" @else class="field-error" @endif>@error('last_name'){{ $message }}@enderror</p>
                </div>
            </div>
            <div class="partner-form-row">
                <div class="partner-field">
                    <label for="email">Email <span class="req" aria-hidden="true">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="120" autocomplete="email" required aria-required="true" @error('email') aria-invalid="true" aria-describedby="email_error" @enderror>
                    <p id="email_error" @if (! $errors->has('email')) class="field-error is-empty" @else class="field-error" @endif>@error('email'){{ $message }}@enderror</p>
                </div>
                <div class="partner-field">
                    <label for="phone">Phone <span class="req" aria-hidden="true">*</span></label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel" inputmode="tel" required aria-required="true" @error('phone') aria-invalid="true" aria-describedby="phone_error" @enderror>
                    <p id="phone_error" @if (! $errors->has('phone')) class="field-error is-empty" @else class="field-error" @endif>@error('phone'){{ $message }}@enderror</p>
                </div>
            </div>
            <div class="partner-form-row">
                <div class="partner-field">
                    <label for="county">County <span class="req" aria-hidden="true">*</span></label>
                    <select id="county" name="county" required aria-required="true" autocomplete="address-level1" @error('county') aria-invalid="true" aria-describedby="county_error" @enderror>
                        <option value="">Choose a county</option>
                        @foreach ($counties as $county)
                            <option value="{{ $county }}" @selected(old('county') === $county)>{{ $county }}</option>
                        @endforeach
                    </select>
                    <p id="county_error" @if (! $errors->has('county')) class="field-error is-empty" @else class="field-error" @endif>@error('county'){{ $message }}@enderror</p>
                </div>
                <div class="partner-field">
                    <label for="ward">Area <span class="req" aria-hidden="true">*</span></label>
                    <select id="ward" name="ward" required aria-required="true" @error('ward') aria-invalid="true" aria-describedby="ward_error" @enderror>
                        <option value="">{{ old('county') ? 'Choose an area' : 'Choose a county first' }}</option>
                        @foreach ($locationAreas[old('county')] ?? [] as $constituency => $wards)
                            <optgroup label="{{ $constituency }}">
                                @foreach ($wards as $ward)
                                    <option value="{{ \App\KenyaLocations::value($constituency, $ward) }}" @selected(old('ward') === \App\KenyaLocations::value($constituency, $ward))>{{ $ward }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <p id="ward_error" @if (! $errors->has('ward')) class="field-error is-empty" @else class="field-error" @endif>@error('ward'){{ $message }}@enderror</p>
                </div>
            </div>
            <script type="application/json" id="kenya-locations">@json($locationAreas)</script>
            <div class="partner-field">
                <label for="partner_type">How to partner <span class="req" aria-hidden="true">*</span></label>
                <select id="partner_type" name="partner_type" required aria-required="true" @error('partner_type') aria-invalid="true" aria-describedby="partner_type_error" @enderror>
                    <option value="">Choose one</option>
                    <option value="distribution" @selected(old('partner_type') === 'distribution')>Distribution partner</option>
                    <option value="supplier" @selected(old('partner_type') === 'supplier')>Supplier partner</option>
                    <option value="community" @selected(old('partner_type') === 'community')>Community partner</option>
                    <option value="technology" @selected(old('partner_type') === 'technology')>Technology partner</option>
                </select>
                <p id="partner_type_error" @if (! $errors->has('partner_type')) class="field-error is-empty" @else class="field-error" @endif>@error('partner_type'){{ $message }}@enderror</p>
            </div>
            <div class="partner-field">
                <label for="message">Message <span class="optional">Optional</span></label>
                <textarea id="message" name="message" maxlength="4000" @error('message') aria-invalid="true" aria-describedby="message_error" @enderror>{{ old('message') }}</textarea>
                <p id="message_error" @if (! $errors->has('message')) class="field-error is-empty" @else class="field-error" @endif>@error('message'){{ $message }}@enderror</p>
            </div>
            <x-recaptcha />
            <button class="btn btn-gold" type="submit">Send partnership enquiry</button>
        </form>
    </div>
</section>
@endsection
