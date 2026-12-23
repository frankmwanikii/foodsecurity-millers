@extends('layouts.site')

@section('title', 'Manna Gold sifted maize flour | Food Security Millers')
@section('description', 'Manna Gold and Manna Premium maize flour from Food Security Millers in Nanyuki. Pendo la Mama.')

@section('content')
<section class="inner-hero">
    <img src="{{ asset('images/maize-hero.jpg') }}" alt="Manna Gold maize flour packs" width="1920" height="1072">
    <div class="wrap">
        <p class="kicker" style="color:#fec42d;">Pendo la Mama</p>
        <h1>Manna Gold</h1>
        <p>Manna Gold and Manna Premium maize flour, crafted for everyday family meals.</p>
    </div>
</section>

<section class="section section-white">
    <div class="wrap">
        <p>At Food Security Millers, our Manna Gold and Manna Premium maize flour lines are crafted to deliver dependable quality for everyday family meals. Manna Gold offers a wholesome, well-processed flour ideal for consistent cooking performance, while Manna Premium provides an even finer, fortified option for those seeking superior texture and enhanced nutrition. Both products undergo thorough quality checks to ensure safety, freshness, and a rich maize flavor that meets the standards of today’s households.</p>
    </div>
</section>

<section class="section" id="manna-gold">
    <div class="wrap flour-block">
        <img src="{{ asset('images/manna-gold-pack-clear.png') }}" alt="Manna Gold pack" width="902" height="1280">
        <div>
            <h2>Manna Gold</h2>
            <p>Manna Gold is a nutritious maize meal made from carefully selected Kenyan grains. It undergoes dependable quality checks and hygienic processing to deliver a flavorful, wholesome, and reliable product suitable for everyday family use.</p>
            <h3>Properties</h3>
            <ul class="two-col-list">
                <li><span class="icon icon-check" aria-hidden="true"></span> Toxin-safe and thoroughly screened</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Consistent texture for smooth, firm ugali</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Absorbs water efficiently for even cooking</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Creamy natural color</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Rich aroma with a classic maize flavor</li>
            </ul>
            <h3>Nutritional benefits</h3>
            <ul class="two-col-list">
                <li><span class="icon icon-check" aria-hidden="true"></span> Supports digestive health and overall wellness</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Provides long-lasting energy for daily activity</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Promotes heart and gut health</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Strengthens the immune system</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Enhances healthy metabolism and cell function</li>
            </ul>
            <h3>Uses</h3>
            <p>Perfect for preparing traditional, firm, and flavorful ugali.</p>
            <h3>Packaging sizes</h3>
            <div class="chip-row">
                <span class="chip">2kg</span>
                <span class="chip">5kg</span>
                <span class="chip">10kg</span>
                <span class="chip">20kg</span>
            </div>
        </div>
    </div>
</section>

<section class="section section-white" id="manna-premium">
    <div class="wrap flour-block">
        <div>
            <h2>Manna Premium</h2>
            <p>Manna Premium is a high-quality fortified sifted maize meal produced from carefully selected Kenyan maize. It undergoes rigorous quality checks and is processed under strict hygiene standards to deliver a nutritious, safe, and consistently superior product for your family.</p>
            <h3>Properties</h3>
            <ul class="two-col-list">
                <li><span class="icon icon-check" aria-hidden="true"></span> Toxin-safe and thoroughly screened</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Absorbs water up to twice its weight</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Smooth, lump-free consistency</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Creamy white appearance</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Rich aroma with a naturally sweet flavor</li>
            </ul>
            <h3>Nutritional benefits</h3>
            <ul class="two-col-list">
                <li><span class="icon icon-check" aria-hidden="true"></span> Supports brain development</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Enhances normal cell function</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Promotes heart and digestive health</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Strengthens the nervous system</li>
                <li><span class="icon icon-check" aria-hidden="true"></span> Boosts immunity and supports good vision</li>
            </ul>
            <h3>Uses</h3>
            <p>Perfect for preparing soft, firm, or extra-firm ugali with a consistently smooth texture.</p>
            <h3>Packaging sizes</h3>
            <div class="chip-row">
                <span class="chip">2kg</span>
                <span class="chip">5kg</span>
                <span class="chip">10kg</span>
                <span class="chip">20kg</span>
            </div>
        </div>
        <img src="{{ asset('images/manna-premium-pack-clear.png') }}" alt="Manna Premium pack" width="902" height="1280">
    </div>
</section>

<section class="section partner-band">
    <div class="wrap">
        <h2>Choose Manna Gold today</h2>
        <p>Experience the balance of quality and taste. Call {{ $site['phone_display'] }} or WhatsApp us to order.</p>
        <div class="hero-actions">
            <a class="btn btn-gold" href="tel:{{ $site['phone_tel'] }}">Order now</a>
            <a class="btn btn-ghost" href="{{ $site['whatsapp'] }}" target="_blank" rel="noopener noreferrer">WhatsApp us</a>
        </div>
    </div>
</section>
@endsection
