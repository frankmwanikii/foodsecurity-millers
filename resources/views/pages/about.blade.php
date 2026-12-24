@extends('layouts.site')

@section('title', 'About Us | Food Security Millers')
@section('description', 'Learn about Food Security Millers, a Kenyan milling and feed manufacturer in Nanyuki.')

@section('content')
<section class="about-hero">
    <div class="about-hero-copy">
        <h1>About Us</h1>
        <p>A proudly Kenyan milling and feed manufacturing company in Nanyuki.</p>
    </div>
    <img src="{{ asset('images/about-manna-hero.jpg') }}" alt="Manna Gold maize flour pack in a field below a snow peak, with the words Hii ni ya home" width="1024" height="683" fetchpriority="high">
</section>

<section class="about-who">
    <div class="wrap about-who-grid">
        <div>
            <h2>Who we are</h2>
            <p>Food Security Millers is a proudly Kenyan milling and feed manufacturing company committed to delivering safe, nutritious and reliable products for households, farmers and businesses.</p>
            <p>Based in Nanyuki, we combine modern production standards with honest sourcing, hygiene, and quality, so every bag that leaves our facility meets the expectations of the communities we serve.</p>
        </div>
        <figure class="about-who-photo">
            <img src="{{ asset('images/gate.jpeg') }}" alt="Food Security Millers gate" width="1600" height="702">
        </figure>
    </div>
    <div class="about-facts">
        <ul class="wrap">
            <li><strong>6+</strong><span>years of experience</span></li>
            <li><strong>3,000+</strong><span>happy customers</span></li>
            <li><strong>7+</strong><span>professional awards</span></li>
        </ul>
    </div>
</section>

<section class="section about-story">
    <div class="wrap">
        <h2>Our story</h2>
        <p>Food Security Millers was founded with a simple belief: quality food and quality feed are essential building blocks of a healthy nation. From our early days as a small local operation to our current, fast-growing footprint, we have stayed true to our vision to support food security in Kenya through accessible, nutritious and consistently dependable products.</p>
        <p>What began as a focus on maize meal has grown into a diversified portfolio of human and animal nutrition brands trusted across counties.</p>
    </div>
</section>

<section class="section about-why">
    <div class="wrap">
        <h2>Why choose us</h2>
        <div class="why-list">
            <article class="why-item">
                <span class="about-icon icon icon-shield" aria-hidden="true"></span>
                <h3>Consistent quality control</h3>
                <p>Every stage, from grain selection to packaging, undergoes rigorous checks to guarantee safety, hygiene and nutrition.</p>
            </article>
            <article class="why-item">
                <span class="about-icon icon icon-gear" aria-hidden="true"></span>
                <h3>Modern production standards</h3>
                <p>We use efficient and reliable milling technology designed to improve product consistency and reduce contamination risks.</p>
            </article>
            <article class="why-item">
                <span class="about-icon icon icon-grains" aria-hidden="true"></span>
                <h3>True commitment to food security</h3>
                <p>Our name reflects our purpose: to provide accessible, safe, and affordable nutrition to households and farmers across Kenya.</p>
            </article>
            <article class="why-item">
                <span class="about-icon icon icon-people" aria-hidden="true"></span>
                <h3>Community-centered approach</h3>
                <p>We partner with local suppliers, support neighborhood farmers, and create employment opportunities within Nanyuki and surrounding counties.</p>
            </article>
        </div>
    </div>
</section>

<section class="section about-direction">
    <div class="wrap">
        <p class="kicker">Our direction</p>
        <h2>Leading the way in sustainable manufacturing</h2>
        <div class="about-aims">
            <article>
                <span class="about-icon icon icon-target" aria-hidden="true"></span>
                <h3>Our mission</h3>
                <p>To deliver nutritious, safe, and premium maize flour and animal feed through innovation, quality assurance, and sustainable practices that support farmers, households, and businesses.</p>
            </article>
            <article>
                <span class="about-icon icon icon-eye" aria-hidden="true"></span>
                <h3>Vision</h3>
                <p>To be the most trusted provider of high-quality maize flour and animal feed in Kenya, driving food security and sustainable growth for communities.</p>
            </article>
        </div>
        <h2>Our values</h2>
        <p>Our work is guided by four core principles:</p>
        <div class="values">
            <div class="value"><span class="value-head"><span class="icon icon-check-circle" aria-hidden="true"></span><strong>Integrity.</strong></span> We do the right thing, even when no one is watching.</div>
            <div class="value"><span class="value-head"><span class="icon icon-check-circle" aria-hidden="true"></span><strong>Quality.</strong></span> No shortcuts, no compromises, only dependable products.</div>
            <div class="value"><span class="value-head"><span class="icon icon-check-circle" aria-hidden="true"></span><strong>Community impact.</strong></span> We uplift local farmers, families and youth.</div>
            <div class="value"><span class="value-head"><span class="icon icon-check-circle" aria-hidden="true"></span><strong>Sustainability.</strong></span> Efficient processes, reduced waste, and respectful sourcing.</div>
        </div>
    </div>
</section>

<section class="section section-white about-leadership">
    <div class="wrap">
        <p class="kicker">Leadership</p>
        <h2>Meet our leadership</h2>
        <article class="about-leader">
            <img src="{{ asset('images/sam-wangombe.jpg') }}" alt="Samuel W. Gitonga, Managing Director" width="1366" height="2048" loading="lazy">
            <div class="about-leader-body">
                <h3>Samuel W. Gitonga</h3>
                <p class="about-leader-role">Managing Director</p>
                <ul class="about-leader-contacts">
                    <li>
                        <a href="tel:{{ $site['director_phone_tel'] }}">
                            <span class="icon icon-phone-call" aria-hidden="true"></span>
                            <span class="about-leader-contact">
                                <span class="about-leader-label">Phone</span>
                                <span>{{ $site['director_phone_display'] }}</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:{{ $site['email'] }}">
                            <span class="icon icon-footer-email" aria-hidden="true"></span>
                            <span class="about-leader-contact">
                                <span class="about-leader-label">Email</span>
                                <span>{{ $site['email'] }}</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.facebook.com/samuel.w.gitonga" target="_blank" rel="noopener noreferrer">
                            <span class="icon icon-facebook" aria-hidden="true"></span>
                            <span class="about-leader-contact">
                                <span>Facebook</span>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </article>
    </div>
</section>

<section class="partner-cta">
    <img src="{{ asset('images/hero.jpg') }}" alt="" width="2560" height="1707" loading="lazy">
    <div class="wrap">
        <h2>Want to know us even better?</h2>
        <p>We are always open to receiving questions concerning our company.</p>
        <a class="btn btn-gold btn-arrow" href="{{ route('contact') }}">Contact Us</a>
    </div>
</section>
@endsection
