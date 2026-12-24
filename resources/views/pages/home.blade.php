@extends('layouts.site')

@section('title', 'Premium Maize Flour and Animal Feed Manufacturer in Kenya')
@section('description', 'Food Security Millers mills Manna Gold and Manna Premium maize flour and Manna Mifugo animal feed in Nanyuki, Kenya.')

@section('content')
<section class="hero" data-hero>
    <div class="hero-slides" aria-hidden="true">
        <img class="hero-slide is-active" src="{{ asset('images/manna-gates.jpg') }}" alt="" width="1920" height="842" fetchpriority="high">
        <img class="hero-slide" src="{{ asset('images/hero-family.jpg') }}" alt="" width="1219" height="813">
        <img class="hero-slide" src="{{ asset('images/hero-breakfast.jpg') }}" alt="" width="1594" height="1063">
        <img class="hero-slide" src="{{ asset('images/contact-manna-hero.jpg') }}" alt="" width="1024" height="576">
    </div>
    <div class="wrap hero-inner">
        <div class="hero-copy">
            <h1>Premium maize flour and animal feed</h1>
            <p>Food Security Millers makes safe, nutritious and affordable products for households, farmers, shops and partners.</p>
            <div class="hero-actions">
                <a class="btn btn-gold btn-arrow" href="{{ $site['whatsapp'] }}" target="_blank" rel="noopener noreferrer">Order on WhatsApp</a>
                <a class="btn btn-ghost" href="#brands">Our brands</a>
            </div>
        </div>
        <a class="hero-card" href="#brands">
            Manna Premium, Manna Gold<br>and Manna Mifugo
            <span class="hero-card-logos" aria-hidden="true">
                @foreach (['premium', 'gold', 'mifugo'] as $brand)
                    <span><img src="{{ asset('images/manna-'.$brand.($brand === 'mifugo' ? '-mark' : '-logo').'.png') }}" alt="" width="52" height="52"></span>
                @endforeach
            </span>
        </a>
    </div>
</section>

<section class="section section-white">
    <div class="wrap about-intro">
        <div>
            <p class="kicker kicker-dot">Who we are</p>
            <h2>Nourishing families with trusted quality</h2>
            <p>Food Security Millers Ltd is a maize flour and animal feed manufacturer based in Nanyuki, Kenya. We are committed to producing safe, nutritious, and affordable products through careful grain sourcing and modern milling practices.</p>
            <a class="btn btn-mill btn-arrow" href="{{ route('about') }}">Read our story</a>
        </div>
        <div class="about-media">
            <img src="{{ asset('images/about-family.jpg') }}" alt="A family sharing a meal of ugali on a veranda, with a pack of Manna flour on the table" width="1500" height="1000">
        </div>
    </div>
</section>

<section class="section" id="brands">
    <div class="wrap">
        <div class="brands-head">
            <div>
                <h2>Quality you recognize, brands you trust</h2>
            </div>
        </div>
        <div class="brand-cards">
            @foreach ([
                ['name' => 'Manna Gold', 'slug' => 'gold', 'pack' => 'manna-gold-pack-clear.png', 'alt' => 'Manna Gold maize flour pack', 'href' => route('maize').'#manna-gold', 'link' => 'View Manna Gold maize flour', 'text' => 'Bring golden quality to your kitchen. Manna Gold ensures soft, smooth ugali and consistent performance for all your recipes.'],
                ['name' => 'Manna Premium', 'slug' => 'premium', 'pack' => 'manna-premium-pack-clear.png', 'alt' => 'Manna Premium maize flour pack', 'href' => route('maize').'#manna-premium', 'link' => 'View Manna Premium maize flour', 'text' => 'Crafted from the finest grains sourced locally, Manna Premium flour guarantees freshness, nutrition, and a taste that your family will love.'],
                ['name' => 'Manna Mifugo', 'slug' => 'mifugo', 'pack' => 'manna-mifugo-pack.jpeg', 'alt' => 'Manna Mifugo animal feed range', 'href' => route('feeds'), 'link' => 'View Manna Mifugo animal feeds', 'text' => 'Made from carefully selected ingredients, Manna Mifugo ensures your livestock receive wholesome nutrition every day.'],
            ] as $brand)
                <article class="brand-card">
                    <div class="brand-card-media brand-card-media-{{ $brand['slug'] }}">
                        <img src="{{ asset('images/'.$brand['pack']) }}" alt="{{ $brand['alt'] }}" loading="lazy">
                    </div>
                    <div class="brand-card-body">
                        <span class="brand-card-logo">
                            <img src="{{ asset('images/manna-'.$brand['slug'].($brand['slug'] === 'mifugo' ? '-mark' : '-logo').'.png') }}" alt="" width="96" height="96">
                        </span>
                        <h3>{{ $brand['name'] }}</h3>
                        <p>{{ $brand['text'] }}</p>
                        <a class="card-arrow" href="{{ $brand['href'] }}" aria-label="{{ $brand['link'] }}"></a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="wrap">
        <h2 class="why-title">Why choose Food Security Millers</h2>
        <div class="why-us">
            <article class="why-proof">
                <h3>Certification</h3>
                <p>Our ISO 22000 and ISO 45001 certifications underscore our dedication to safe, high-quality production. Supported by a modern laboratory and rigorous testing protocols, we ensure every batch meets international food safety and occupational health standards.</p>
                <div class="badge-row" role="group" aria-label="Certifications and awards" tabindex="0">
                    <div class="badge-track">
                        <div class="badge-set">
                            <img src="{{ asset('images/iso-22000.webp') }}" alt="ISO 22000" width="150" height="150">
                            <img src="{{ asset('images/iso-45001.webp') }}" alt="ISO 45001" width="150" height="150">
                            <img src="{{ asset('images/iso-14001.webp') }}" alt="ISO 14001" width="150" height="150">
                            <img src="{{ asset('images/iso-9001.webp') }}" alt="ISO 9001" width="150" height="150">
                            <img src="{{ asset('images/superbrand.png') }}" alt="Superbrand" width="262" height="248">
                        </div>
                        <div class="badge-set" aria-hidden="true">
                            <img src="{{ asset('images/iso-22000.webp') }}" alt="" width="150" height="150">
                            <img src="{{ asset('images/iso-45001.webp') }}" alt="" width="150" height="150">
                            <img src="{{ asset('images/iso-14001.webp') }}" alt="" width="150" height="150">
                            <img src="{{ asset('images/iso-9001.webp') }}" alt="" width="150" height="150">
                            <img src="{{ asset('images/superbrand.png') }}" alt="" width="262" height="248">
                        </div>
                    </div>
                </div>
            </article>
            <div class="why-rows">
                <article class="why-row">
                    <h3><span class="icon icon-check-circle" aria-hidden="true"></span>Toxin safe</h3>
                    <p>Our milling process follows strict hygiene and safety standards to ensure every pack of flour is free from harmful contaminants. We use advanced screening and quality control systems to guarantee clean, safe, and healthy products for your family.</p>
                </article>
                <article class="why-row">
                    <h3><span class="icon icon-check-circle" aria-hidden="true"></span>Corporate social responsibility</h3>
                    <p>We are committed to uplifting our community through ethical sourcing, farmer support, and sustainable practices. Our CSR efforts focus on creating long-term impact by supporting local livelihoods and promoting environmental responsibility.</p>
                </article>
                <article class="why-row">
                    <h3><span class="icon icon-check-circle" aria-hidden="true"></span>Nationwide reach</h3>
                    <p>With a strong distribution network across Kenya, Food Security Millers ensures our products are accessible wherever you are. From retail shops to wholesalers, we deliver reliable supply and consistent quality nationwide.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="partner-cta" aria-labelledby="partner-cta-title">
    <img src="{{ asset('images/hero.jpg') }}" alt="" width="2560" height="1707" loading="lazy">
    <div class="wrap">
        <h2 id="partner-cta-title">Partner with us</h2>
        <p>We are always open to building new partnerships. If you would like to collaborate with us, get in touch and we will respond promptly.</p>
        <a class="btn btn-gold btn-arrow" href="{{ route('partnership') }}">Become a partner</a>
    </div>
</section>

<section class="section">
    <div class="wrap faq-layout">
        <h2>General FAQs</h2>
        <div class="faq-list">
            <article class="faq-item" data-faq>
                <button type="button" aria-expanded="true">Where is Food Security Millers located?</button>
                <div data-faq-panel>We are located in Nanyuki Town along Kimathi Rd, Opp. Hotel 62.</div>
            </article>
            <article class="faq-item" data-faq>
                <button type="button" aria-expanded="false">How can I contact Food Security Millers?</button>
                <div data-faq-panel hidden>You can reach us on {{ $site['phone_display'] }} or email {{ $site['email'] }}.</div>
            </article>
            <article class="faq-item" data-faq>
                <button type="button" aria-expanded="false">What does Food Security Millers do?</button>
                <div data-faq-panel hidden>We are a manufacturing company specializing in maize flour and animal feed production.</div>
            </article>
            <article class="faq-item" data-faq>
                <button type="button" aria-expanded="false">What quantities of maize flour do you pack?</button>
                <div data-faq-panel hidden>We pack flour in 2kg, 5kg, 10kg, and 20kg sizes. Larger quantity packages can also be requested.</div>
            </article>
            <article class="faq-item" data-faq>
                <button type="button" aria-expanded="false">What are Food Security Millers brands?</button>
                <div data-faq-panel hidden>We have three brands: Manna Premium, Manna Gold, and Manna Mifugo.</div>
            </article>
        </div>
    </div>
</section>

<section class="section testimonials">
    <div class="wrap">
        <p class="kicker">Client feedback</p>
        <h2>What customers say</h2>
        <div class="quote-rail">
            <blockquote class="quote">
                <p>What impressed me most is the hygiene and freshness. You can literally feel the difference when cooking ugali. My kids even ask for Manna by name now.</p>
                <footer>Beatrice Mwikali, Meru</footer>
            </blockquote>
            <blockquote class="quote">
                <p>I switched to Manna Gold last year and I have never looked back. The texture is consistent, it cooks evenly, and my family loves the taste. It genuinely feels like a higher-quality flour.</p>
                <footer>Mary Wanjiku, Nyeri</footer>
            </blockquote>
            <blockquote class="quote">
                <p>As a shop owner, I stock several brands, but Manna products move the fastest. Customers always come back for them because the quality is reliable. It has boosted my sales a lot.</p>
                <footer>David Otieno, Nanyuki</footer>
            </blockquote>
            <blockquote class="quote">
                <p>Food Security Millers has maintained a standard that is hard to find these days. Whether it is the maize flour or animal feeds, the results are always consistent. Truly dependable products.</p>
                <footer>Samuel Kiprotich, Timau</footer>
            </blockquote>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="subscribe">
            <div>
                <h2>Subscribe to our newsletter</h2>
                <p>Do not miss our future updates. Subscribe to get the latest news. No spam, we promise.</p>
            </div>
            <form class="newsletter" method="post" action="{{ route('newsletter.store') }}">
                @csrf
                <label>Email
                    <input id="newsletter_email" type="email" name="email" required placeholder="Your email" aria-describedby="newsletter_email_error">
                </label>
                <p id="newsletter_email_error" class="field-error is-empty"></p>
                <button class="btn btn-green" type="submit">Subscribe</button>
                <x-recaptcha />
            </form>
        </div>
    </div>
</section>
@endsection
