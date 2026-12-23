@extends('layouts.site')

@section('title', 'About Us | Food Security Millers')
@section('description', 'Learn about Food Security Millers, a Kenyan milling and feed manufacturer in Nanyuki.')

@section('content')
<section class="inner-hero">
    <img src="{{ asset('images/about-hero.jpg') }}" alt="Food Security Millers team and mill" width="1000" height="667">
    <div class="wrap">
        <h1>About Us</h1>
        <p>A proudly Kenyan milling and feed manufacturing company in Nanyuki.</p>
    </div>
</section>

<section class="section section-white">
    <div class="wrap split">
        <div>
            <h2>Who we are</h2>
            <p>Food Security Millers is a proudly Kenyan milling and feed manufacturing company committed to delivering safe, nutritious and reliable products for households, farmers and businesses.</p>
            <p>Based in Nanyuki, we combine modern production standards with honest sourcing, hygiene, and quality, so every bag that leaves our facility meets the expectations of the communities we serve.</p>
        </div>
        <div class="photo-frame">
            <img src="{{ asset('images/gate.jpeg') }}" alt="Food Security Millers gate" width="1600" height="702">
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Our story</h2>
        <p>Food Security Millers was founded with a simple belief: quality food and quality feed are essential building blocks of a healthy nation. From our early days as a small local operation to our current, fast-growing footprint, we have stayed true to our vision to support food security in Kenya through accessible, nutritious and consistently dependable products.</p>
        <p>What began as a focus on maize meal has grown into a diversified portfolio of human and animal nutrition brands trusted across counties.</p>
    </div>
</section>

<section class="section section-white">
    <div class="wrap">
        <h2>Why choose us</h2>
        <div class="why-list">
            <article class="why-item">
                <h3>Consistent quality control</h3>
                <p>Every stage, from grain selection to packaging, undergoes rigorous checks to guarantee safety, hygiene and nutrition.</p>
            </article>
            <article class="why-item">
                <h3>Modern production standards</h3>
                <p>We use efficient and reliable milling technology designed to improve product consistency and reduce contamination risks.</p>
            </article>
            <article class="why-item">
                <h3>True commitment to food security</h3>
                <p>Our name reflects our purpose: to provide accessible, safe, and affordable nutrition to households and farmers across Kenya.</p>
            </article>
            <article class="why-item">
                <h3>Community-centered approach</h3>
                <p>We partner with local suppliers, support neighborhood farmers, and create employment opportunities within Nanyuki and surrounding counties.</p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap split">
        <div>
            <p class="kicker">Our direction</p>
            <h2>Leading the way in sustainable manufacturing</h2>
            <h3>Our mission</h3>
            <p>To deliver nutritious, safe, and premium maize flour and animal feed through innovation, quality assurance, and sustainable practices that support farmers, households, and businesses.</p>
            <h3>Vision</h3>
            <p>To be the most trusted provider of high-quality maize flour and animal feed in Kenya, driving food security and sustainable growth for communities.</p>
        </div>
        <div>
            <h2>Our values</h2>
            <p>Our work is guided by four core principles:</p>
            <div class="values">
                <div class="value"><strong>Integrity.</strong> We do the right thing, even when no one is watching.</div>
                <div class="value"><strong>Quality.</strong> No shortcuts, no compromises, only dependable products.</div>
                <div class="value"><strong>Community impact.</strong> We uplift local farmers, families and youth.</div>
                <div class="value"><strong>Sustainability.</strong> Efficient processes, reduced waste, and respectful sourcing.</div>
            </div>
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="wrap">
        <p class="kicker">Leadership</p>
        <h2>Meet our leadership</h2>
        <article class="leader">
            <img src="{{ asset('images/sam-wangombe.jpg') }}" alt="Samuel W. Gitonga, Managing Director" width="1366" height="2048">
            <div>
                <h3>Samuel W. Gitonga</h3>
                <p>Managing Director</p>
                <p><a href="tel:{{ $site['phone_tel'] }}">{{ $site['phone_display'] }}</a></p>
                <p><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></p>
                <p><a href="https://www.facebook.com/samuel.w.gitonga" target="_blank" rel="noopener noreferrer">Facebook</a></p>
            </div>
        </article>
    </div>
</section>

<section class="section partner-band">
    <div class="wrap">
        <h2>Want to know us even better?</h2>
        <p>We are always open to receiving questions concerning our company.</p>
        <a class="btn btn-gold" href="{{ route('contact') }}">Contact Us</a>
    </div>
</section>
@endsection
